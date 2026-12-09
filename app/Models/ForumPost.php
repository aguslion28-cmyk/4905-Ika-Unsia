<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ForumPost extends Model { protected $fillable=['user_id','title','body','is_published']; protected function casts():array{return ['is_published'=>'boolean'];} public function user(){return $this->belongsTo(User::class);} }
