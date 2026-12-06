<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(){
        return view ('login');
    }

    public function loginProcess(Request $req){
        if(Auth::attempt(['email'=>$req->Email,'password'=>$req->Password])){
            if(Auth::user()->user_type==1){
                return redirect('/user-dashboard')->with('msg','User Login Successful');
            }
            elseif(Auth::user()->user_type==2){
                return redirect('/manager-dashboard')->with('msg','Manager Login Successful');
            }
            else{
                return redirect('/admin-dashboard')->with('msg','Admin Login Successful');
            }
        }
        else{
            return redirect('/')->with('error','Invalid Username or Password!');
        }
    }
    public function register(){
        return view ('register');
    }

    public function registerProcess(Request $req){
        User::create([
            'name'=>$req->name,
            'contact'=>$req->contact,
            'email'=>$req->email,
            'password' => Hash::make($req->password),
            'user_type'=>$req->user_type
        ]);
        return redirect('/login')->with('msg','Registration Successful');
    }

    public function logout() {
        \Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/login')->with('msg', 'Logged out successfully');
    }
}
