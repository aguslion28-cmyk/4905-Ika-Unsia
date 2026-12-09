<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class ProfileController extends Controller {
 public function edit(Request $r){$profile=$r->user()->alumniProfile;return view('profile.edit',compact('profile'));}
 public function card(Request $r){$user=$r->user();$profile=$user->alumniProfile;return view('pages.card',compact('user','profile'));}
 public function update(Request $r){$data=$r->validate(['name'=>'required|string|max:150','nim'=>'nullable|string|max:40','angkatan'=>'nullable|integer|min:1950|max:2100','program_studi'=>'nullable|string|max:150','pekerjaan'=>'nullable|string|max:150','bidang_pekerjaan'=>'nullable|string|max:150','domisili'=>'nullable|string|max:150','bio'=>'nullable|string|max:1000','is_public'=>'nullable|boolean']);$r->user()->update(['name'=>$data['name']]);unset($data['name']);$data['is_public']=$r->boolean('is_public');$r->user()->alumniProfile()->updateOrCreate([], $data);return back()->with('success','Profil alumni berhasil diperbarui.');}
}
