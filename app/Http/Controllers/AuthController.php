<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(){
        return view ('auth/login');
    }

    public function loginProses(Request $request){
        $request->validate([
            'email'     => 'required',
            'password'  => 'required|min:8',
        ],[
            'email.required'    => 'The email field is required. !',
            'password.required'    => 'The password field is required. !',
            'password.min'    => 'The password field must be at least 8 characters. !',
        ]);

        $data = array(
            'email'         => $request->email,
            'password'      => $request->password,
        );

        if (Auth::attempt($data)) {
            return redirect()->route('dashboard')->with('success','You are Login !');
        }else {
            return redirect()->back()->with('error',
            'Wrong Password !');
        }
    }
    
    public function logout(){
        Auth::logout();

        return redirect()->route('login')->with('success','You are Logout !');
    }
}
