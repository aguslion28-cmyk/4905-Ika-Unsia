<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Promotion extends Model { protected $fillable=['title','description','image','button_label','button_url','kind','starts_at','ends_at','is_published','sort_order']; protected function casts():array{return ['starts_at'=>'date','ends_at'=>'date','is_published'=>'boolean'];} }
