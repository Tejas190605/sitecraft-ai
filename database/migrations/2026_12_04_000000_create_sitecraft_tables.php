<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('users', function(Blueprint $t){$t->id();$t->string('name');$t->string('email')->unique();$t->string('password');$t->rememberToken();$t->timestamps();});
  Schema::create('websites', function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->string('name');$t->string('city')->nullable();$t->string('slug')->unique();$t->string('theme')->default('studio');$t->json('draft')->nullable();$t->json('published')->nullable();$t->timestamp('published_at')->nullable();$t->timestamps();});
  Schema::create('sources', function(Blueprint $t){$t->id();$t->foreignId('website_id')->constrained()->cascadeOnDelete();$t->string('kind');$t->string('label',500);$t->text('url')->nullable();$t->longText('content')->nullable();$t->string('status')->default('pending');$t->text('error')->nullable();$t->string('mime')->nullable();$t->longText('payload')->nullable();$t->boolean('approved')->default(false);$t->timestamps();});
  Schema::create('facts',function(Blueprint $t){$t->id();$t->foreignId('website_id')->constrained()->cascadeOnDelete();$t->foreignId('source_id')->nullable()->constrained()->nullOnDelete();$t->string('field');$t->text('value');$t->text('evidence')->nullable();$t->string('status')->default('pending');$t->timestamps();});
  Schema::create('website_versions',function(Blueprint $t){$t->id();$t->foreignId('website_id')->constrained()->cascadeOnDelete();$t->json('snapshot');$t->timestamps();});
 }
 public function down(): void {foreach(['website_versions','facts','sources','websites','users'] as $table) Schema::dropIfExists($table);}
};
