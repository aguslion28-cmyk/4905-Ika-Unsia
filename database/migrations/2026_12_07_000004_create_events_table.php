<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up():void {Schema::create('events',function(Blueprint $t){$t->id();$t->string('title');$t->longText('description')->nullable();$t->dateTime('starts_at');$t->dateTime('ends_at')->nullable();$t->string('location')->nullable();$t->string('meeting_url')->nullable();$t->string('status')->default('Mendatang');$t->boolean('is_published')->default(false);$t->string('cover')->nullable();$t->timestamps();});} public function down():void{Schema::dropIfExists('events');} };
