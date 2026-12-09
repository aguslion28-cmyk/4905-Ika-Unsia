<?php
namespace App\Http\Controllers;
use App\Models\{AlumniProfile,Job,Event,Business,Promotion,OrganizationSetting};
use Illuminate\Http\Request;
class HomeController extends Controller {
 public function index(Request $request) {
  $jobs=Job::where('is_published',true)->where(fn($q)=>$q->whereNull('deadline')->orWhereDate('deadline','>=',today()))->latest()->take(4)->get();
  $events=Event::where('is_published',true)->where('starts_at','>=',now())->orderBy('starts_at')->take(5)->get();
  $businesses=Business::where('is_published',true)->where('is_verified',true)->latest()->take(3)->get();
  $promotions=Promotion::where('is_published',true)->where(fn($q)=>$q->whereNull('starts_at')->orWhereDate('starts_at','<=',today()))->where(fn($q)=>$q->whereNull('ends_at')->orWhereDate('ends_at','>=',today()))->orderBy('sort_order')->take(2)->get();
  $settings=OrganizationSetting::pluck('value','key');
  return view('home',compact('jobs','events','businesses','promotions','settings'));
 }
 public function alumni(Request $request) {
  $q=AlumniProfile::with('user')->where('is_public',true)->where('is_verified',true);
  if($s=$request->string('q')->toString()) $q->where(fn($x)=>$x->whereHas('user',fn($u)=>$u->where('name','like',"%$s%"))->orWhere('nim','like',"%$s%"));
  foreach(['angkatan','program_studi','bidang_pekerjaan','domisili'] as $field) if($v=$request->input($field)) $q->where($field,$v);
  $alumni=$q->latest()->paginate(12)->withQueryString();
  return view('alumni.index',compact('alumni'));
 }
}
