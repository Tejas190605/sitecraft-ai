<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\{Source, User, Website};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
class StudioTest extends TestCase {
 use RefreshDatabase;
 private function project(): array {$u=User::create(['name'=>'Tester','email'=>'test@example.org','password'=>bcrypt('password123')]);$this->actingAs($u)->post('/sites',['name'=>'Test Bakery','city'=>'Mumbai'])->assertRedirect();return [$u,Website::firstOrFail()];}
 public function test_identity_conflict_blocks_generation():void {[, $s]=$this->project();$f=$s->facts()->create(['field'=>'name','value'=>'Other Bakery','status'=>'pending']);$this->post('/sites/'.$s->id.'/generate')->assertSessionHasErrors('facts');$this->post('/sites/'.$s->id.'/facts/'.$f->id,['status'=>'rejected'])->assertRedirect();$this->assertDatabaseHas('facts',['id'=>$f->id,'status'=>'rejected']);}
 public function test_search_is_candidate_not_approved():void {[, $s]=$this->project();config(['sitecraft.tavily_key'=>'test']);Http::fake(['https://api.tavily.com/search'=>Http::response(['results'=>[['url'=>'https://business.org','title'=>'Candidate','content'=>'A different shop']]])]);$this->post('/sites/'.$s->id.'/research')->assertRedirect();$this->assertDatabaseHas('sources',['website_id'=>$s->id,'url'=>'https://business.org','approved'=>false,'status'=>'candidate']);}
 public function test_generation_publish_and_snapshot():void {[, $s]=$this->project();config(['sitecraft.gemini_key'=>'test']);Http::fake(['https://generativelanguage.googleapis.com/*'=>Http::response(['candidates'=>[['content'=>['parts'=>[['text'=>json_encode(['theme'=>'artisan','sections'=>['hero'=>['heading_index'=>1,'fact_ids'=>[999999]]]])]]]]]])]);$this->post('/sites/'.$s->id.'/generate')->assertRedirect(route('editor',$s));$s->refresh();$this->assertNotContains(999999,$s->draft['hero']['fact_ids']);$this->post('/sites/'.$s->id.'/publish')->assertRedirect();$this->get('/s/'.$s->slug)->assertOk()->assertSee('Test Bakery');$before=$s->fresh()->published;$this->post('/sites/'.$s->id.'/editor/hero',['title'=>'Changed draft','theme'=>'studio','visible'=>1])->assertRedirect();$this->assertSame($before,$s->fresh()->published);$this->post('/sites/'.$s->id.'/unpublish')->assertRedirect();$this->get('/s/'.$s->slug)->assertNotFound();}
 public function test_cross_account_access_is_denied():void {[, $s]=$this->project();$other=User::create(['name'=>'Other','email'=>'other@example.org','password'=>bcrypt('password123')]);$this->actingAs($other)->get('/sites/'.$s->id)->assertNotFound();$this->post('/sites/'.$s->id.'/publish')->assertNotFound();}
 public function test_unsafe_link_rejected():void {[$u,$s]=$this->project();$this->post('/sites/'.$s->id.'/sources',['url'=>'http://127.0.0.1/admin'])->assertSessionHasErrors('url');}

 public function test_auth_registration_login_and_logout():void {
  $this->get('/dashboard')->assertRedirect('/login');
  $this->post('/register',['name'=>'Ada','email'=>'ada@example.org','password'=>'secret1234','password_confirmation'=>'secret1234'])->assertRedirect('/dashboard');
  $this->assertAuthenticated();
  $this->post('/logout')->assertRedirect('/');
  $this->assertGuest();
  $this->post('/login',['email'=>'ada@example.org','password'=>'secret1234'])->assertRedirect('/dashboard');
  $this->assertAuthenticated();
 }

 public function test_empty_name_defaults_to_untitled_without_name_fact():void {
  $u=User::create(['name'=>'Tester','email'=>'empty@example.org','password'=>bcrypt('password123')]);
  $this->actingAs($u)->post('/sites',['name'=>'','city'=>''])->assertRedirect();
  $s=Website::firstOrFail();
  $this->assertSame('Untitled business',$s->name);
  $this->assertNull($s->city);
  $this->assertDatabaseMissing('facts',['website_id'=>$s->id,'field'=>'name']);
 }

 public function test_section_regeneration_only_updates_target_section():void {
  [, $s]=$this->project();
  $s->facts()->create(['field'=>'about','value'=>'Freshly baked sourdough daily.','evidence'=>'Freshly baked sourdough daily.','status'=>'approved']);
  $s->update(['draft'=>['hero'=>['title'=>'Custom Hero','fact_ids'=>[],'visible'=>true],'about'=>['title'=>'About us','fact_ids'=>[],'visible'=>true]]]);
  config(['sitecraft.gemini_key'=>'test']);
  Http::fake(['https://generativelanguage.googleapis.com/*'=>Http::response(['candidates'=>[['content'=>['parts'=>[['text'=>json_encode(['heading_index'=>2,'fact_ids'=>[]])]]]]]])]);
  $this->post('/sites/'.$s->id.'/regenerate/about')->assertRedirect();
  $s->refresh();
  $this->assertSame('Custom Hero',$s->draft['hero']['title']);
  $this->assertSame('Our business',$s->draft['about']['title']);
 }

 public function test_photo_upload_and_public_access_control():void {
  [$u,$s]=$this->project();
  $png=base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
  $file=UploadedFile::fake()->createWithContent('shop.png',$png);
  $this->post('/sites/'.$s->id.'/sources',['file'=>$file])->assertRedirect();
  $src=Source::where('website_id',$s->id)->where('kind','file')->firstOrFail();
  $this->get('/assets/'.$s->id.'/'.$src->id)->assertOk();
  auth()->logout();
  $this->get('/assets/'.$s->id.'/'.$src->id)->assertNotFound();
  $this->actingAs($u)->post('/sites/'.$s->id.'/sources/'.$src->id,['action'=>'approve'])->assertRedirect();
  config(['sitecraft.gemini_key'=>'test']);
  Http::fake(['https://generativelanguage.googleapis.com/*'=>Http::response(['candidates'=>[['content'=>['parts'=>[['text'=>json_encode(['theme'=>'modern','sections'=>[]])]]]]]])]);
  $this->post('/sites/'.$s->id.'/generate')->assertRedirect();
  $this->post('/sites/'.$s->id.'/publish')->assertRedirect();
  auth()->logout();
  $this->get('/assets/'.$s->id.'/'.$src->id)->assertOk();
 }

 public function test_provider_errors_and_ungrounded_facts_handled_gracefully():void {
  [, $s]=$this->project();
  $src=$s->sources()->create(['kind'=>'manual','label'=>'Menu','content'=>'Espresso Rs 120','status'=>'read','approved'=>true]);
  config(['sitecraft.gemini_key'=>'test','sitecraft.tavily_key'=>'test']);
  Http::fake([
   'https://generativelanguage.googleapis.com/*'=>Http::sequence()
    ->push(['candidates'=>[['content'=>['parts'=>[['text'=>json_encode(['facts'=>[['field'=>'price','value'=>'Latte Rs 999','evidence'=>'Latte Rs 999']]])]]]]]],200)
    ->push([],429),
   'https://api.tavily.com/extract'=>Http::response(['results'=>[['raw_content'=>'']]],200),
  ]);
  $this->post('/sites/'.$s->id.'/sources/'.$src->id,['action'=>'extract'])->assertRedirect();
  $this->assertDatabaseMissing('facts',['website_id'=>$s->id,'value'=>'Latte Rs 999']);
  $this->post('/sites/'.$s->id.'/generate')->assertSessionHasErrors('ai');
  $link=$s->sources()->create(['kind'=>'link','label'=>'Blocked','url'=>'https://instagram.com/test']);
  $this->post('/sites/'.$s->id.'/sources/'.$link->id,['action'=>'read'])->assertRedirect();
  $this->assertSame('failed',$link->fresh()->status);
 }
}
