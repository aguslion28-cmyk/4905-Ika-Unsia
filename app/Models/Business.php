<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Business extends Model { protected $fillable=['user_id','name','category','description','logo','website','contact','is_verified','is_published']; protected function casts():array{return ['is_verified'=>'boolean','is_published'=>'boolean'];} public function user(){return $this->belongsTo(User::class);} }
