<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{HomeController,AuthController,ProfileController,AdminController};
Route::get('/',[HomeController::class,'index'])->name('home');
Route::get('/direktori-alumni',[HomeController::class,'alumni'])->name('alumni.index');
Route::view('/tentang-ika','pages.about')->name('about');
Route::view('/karier','pages.jobs')->name('jobs.index');
Route::view('/bisnis-alumni','pages.business')->name('business.index');
Route::view('/agenda','pages.events')->name('events.index');
Route::view('/forum','pages.forum')->name('forum.index');
Route::middleware('guest')->group(function(){Route::get('/masuk',[AuthController::class,'loginForm'])->name('login');Route::post('/masuk',[AuthController::class,'login'])->name('login.store');Route::get('/daftar',[AuthController::class,'registerForm'])->name('register');Route::post('/daftar',[AuthController::class,'register'])->name('register.store');});
Route::post('/keluar',[AuthController::class,'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function(){Route::get('/profil',[ProfileController::class,'edit'])->name('profile.edit');Route::put('/profil',[ProfileController::class,'update'])->name('profile.update');Route::get('/kartu-alumni',[ProfileController::class,'card'])->name('alumni.card');});
Route::prefix('admin')->name('admin.')->middleware(['auth','role:admin,superadmin,manager'])->group(function(){
 Route::get('/',[AdminController::class,'index'])->name('index');
 Route::post('/lowongan',[AdminController::class,'storeJob'])->name('jobs.store');
 Route::post('/agenda',[AdminController::class,'storeEvent'])->name('events.store');
 Route::post('/bisnis',[AdminController::class,'storeBusiness'])->name('business.store');
 Route::post('/promosi',[AdminController::class,'storePromotion'])->name('promotions.store');
 Route::post('/informasi',[AdminController::class,'settings'])->name('settings');
});
