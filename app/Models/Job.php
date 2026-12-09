<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Job extends Model { protected $fillable=['title','company','employment_type','location','description','requirements','apply_url','deadline','is_published']; protected function casts():array{return ['deadline'=>'date','is_published'=>'boolean'];} }
