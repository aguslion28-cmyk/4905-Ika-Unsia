<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AlumniProfile extends Model { protected $fillable=['user_id','nim','angkatan','program_studi','pekerjaan','bidang_pekerjaan','domisili','bio','photo','is_public','is_verified']; protected function casts(): array{return ['is_public'=>'boolean','is_verified'=>'boolean'];} public function user(){return $this->belongsTo(User::class);} }
