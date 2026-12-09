<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up():void {Schema::create('promotions',function(Blueprint $t){$t->id();$t->string('title');$t->text('description')->nullable();$t->string('image')->nullable();$t->string('button_label')->nullable();$t->string('button_url')->nullable();$t->string('kind')->default('business');$t->date('starts_at')->nullable();$t->date('ends_at')->nullable();$t->boolean('is_published')->default(false);$t->unsignedInteger('sort_order')->default(0);$t->timestamps();});} public function down():void{Schema::dropIfExists('promotions');} };
