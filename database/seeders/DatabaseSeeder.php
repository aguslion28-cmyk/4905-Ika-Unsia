<?php
namespace Database\Seeders;
use App\Models\{User,OrganizationSetting,Job,Event,Promotion};
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder {
 public function run():void {
  User::firstOrCreate(['email'=>'admin@ikaunsia.ac.id'],['name'=>'Administrator IKA','password'=>'ChangeMe123!','role'=>'superadmin','is_active'=>true]);
  OrganizationSetting::updateOrCreate(['key'=>'about_title'],['value'=>'Tentang IKA UNSIA']);
  OrganizationSetting::updateOrCreate(['key'=>'about_description'],['value'=>'IKA UNSIA adalah wadah resmi bagi seluruh alumni Universitas Siber Asia untuk terhubung, berkolaborasi, dan berkontribusi bagi almamater.']);
 }
}
