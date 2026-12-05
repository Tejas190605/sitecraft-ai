<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Website extends Model {protected $guarded=[]; protected $casts=['draft'=>'array','published'=>'array','published_at'=>'datetime'];public function sources(){return $this->hasMany(Source::class);}public function facts(){return $this->hasMany(Fact::class);}public function versions(){return $this->hasMany(WebsiteVersion::class);}}
