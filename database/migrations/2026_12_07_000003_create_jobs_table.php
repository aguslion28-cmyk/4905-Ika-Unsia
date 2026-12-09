<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up():void {Schema::create('jobs',function(Blueprint $t){$t->id();$t->string('title');$t->string('company');$t->string('employment_type');$t->string('location')->nullable();$t->longText('description');$t->longText('requirements')->nullable();$t->string('apply_url')->nullable();$t->date('deadline')->nullable();$t->boolean('is_published')->default(false);$t->timestamps();});} public function down():void{Schema::dropIfExists('jobs');} };
