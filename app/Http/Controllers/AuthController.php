<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
class AuthController extends Controller {
 public function loginForm(){return view('auth.login');}
 public function login(Request $r){$data=$r->validate(['email'=>'required|email','password'=>'required|string']); if(!Auth::attempt($data,$r->boolean('remember'))) return back()->withErrors(['email'=>'Email atau password tidak sesuai.'])->onlyInput('email'); $r->session()->regenerate(); return redirect()->intended(route('home')); }
 public function registerForm(){return view('auth.register');}
 public function register(Request $r){$data=$r->validate(['name'=>'required|string|max:120','email'=>'required|email|max:190|unique:users','password'=>['required','confirmed',Password::min(10)->letters()->numbers()]]); $user=User::create([...$data,'role'=>'alumni','is_active'=>true]); Auth::login($user); $r->session()->regenerate(); return redirect()->route('profile.edit');}
 public function logout(Request $r){Auth::logout();$r->session()->invalidate();$r->session()->regenerateToken();return redirect()->route('home');}
}
