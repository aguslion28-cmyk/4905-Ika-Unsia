<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Event extends Model { protected $fillable=['title','description','starts_at','ends_at','location','meeting_url','status','is_published','cover']; protected function casts():array{return ['starts_at'=>'datetime','ends_at'=>'datetime','is_published'=>'boolean'];} }
