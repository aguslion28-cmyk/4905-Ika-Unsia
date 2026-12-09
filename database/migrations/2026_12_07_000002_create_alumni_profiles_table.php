<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up():void {Schema::create('alumni_profiles',function(Blueprint $t){$t->id();$t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();$t->string('nim',40)->nullable()->index();$t->unsignedSmallInteger('angkatan')->nullable()->index();$t->string('program_studi')->nullable()->index();$t->string('pekerjaan')->nullable();$t->string('bidang_pekerjaan')->nullable()->index();$t->string('domisili')->nullable()->index();$t->text('bio')->nullable();$t->string('photo')->nullable();$t->boolean('is_public')->default(false);$t->boolean('is_verified')->default(false);$t->timestamps();});} public function down():void{Schema::dropIfExists('alumni_profiles');} };
