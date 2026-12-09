<?php
namespace App\Http\Controllers;
use App\Models\{Job,Event,Business,Promotion,OrganizationSetting,AlumniProfile};
use Illuminate\Http\Request;
class AdminController extends Controller {
 public function index(){return view('admin.index',['stats'=>['Alumni'=>AlumniProfile::count(),'Lowongan'=>Job::count(),'Agenda'=>Event::count(),'Bisnis'=>Business::count()]]);}
 public function storeJob(Request $r){$d=$r->validate(['title'=>'required|max:180','company'=>'required|max:180','employment_type'=>'required|in:Full-time,Part-time,Freelance,Contract','location'=>'nullable|max:180','description'=>'required','requirements'=>'nullable','apply_url'=>'nullable|url','deadline'=>'nullable|date']);Job::create($d+['is_published'=>$r->boolean('is_published')]);return back()->with('success','Lowongan disimpan.');}
 public function storeEvent(Request $r){$d=$r->validate(['title'=>'required|max:180','description'=>'nullable','starts_at'=>'required|date','ends_at'=>'nullable|date|after_or_equal:starts_at','location'=>'nullable|max:180','meeting_url'=>'nullable|url']);Event::create($d+['status'=>'Mendatang','is_published'=>$r->boolean('is_published')]);return back()->with('success','Agenda disimpan.');}
 public function storeBusiness(Request $r){$d=$r->validate(['user_id'=>'nullable|exists:users,id','name'=>'required|max:180','category'=>'required|max:100','description'=>'nullable','website'=>'nullable|url','contact'=>'nullable|max:180']);Business::create($d+['is_verified'=>$r->boolean('is_verified'),'is_published'=>$r->boolean('is_published')]);return back()->with('success','Bisnis disimpan.');}
 public function storePromotion(Request $r){$d=$r->validate(['title'=>'required|max:180','description'=>'nullable','kind'=>'required|in:business,sponsor','button_label'=>'nullable|max:80','button_url'=>'nullable|url','starts_at'=>'nullable|date','ends_at'=>'nullable|date|after_or_equal:starts_at']);Promotion::create($d+['is_published'=>$r->boolean('is_published')]);return back()->with('success','Promosi disimpan.');}
 public function settings(Request $r){$d=$r->validate(['about_title'=>'required|max:180','about_description'=>'required|max:1000']);foreach($d as $k=>$v)OrganizationSetting::updateOrCreate(['key'=>$k],['value'=>$v]);return back()->with('success','Informasi organisasi diperbarui.');}
}
