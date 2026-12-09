<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up():void {Schema::create('forum_posts',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->string('title');$t->longText('body');$t->boolean('is_published')->default(false);$t->timestamps();});} public function down():void{Schema::dropIfExists('forum_posts');} };
