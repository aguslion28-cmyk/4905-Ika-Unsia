<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up():void {Schema::create('businesses',function(Blueprint $t){$t->id();$t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();$t->string('name');$t->string('category');$t->text('description')->nullable();$t->string('logo')->nullable();$t->string('website')->nullable();$t->string('contact')->nullable();$t->boolean('is_verified')->default(false);$t->boolean('is_published')->default(false);$t->timestamps();});} public function down():void{Schema::dropIfExists('businesses');} };
