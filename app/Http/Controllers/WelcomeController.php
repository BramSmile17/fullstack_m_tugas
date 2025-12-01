<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Hash;

class WelcomeController extends Controller
{
    public function index() {

        return view('welcome');
    }

    public function createUser(){
        return view ('auth/create_user');
    }

    public function createUserProses(Request $request){
        $request->validate([
            'nama'      => 'required',
            'email'     => 'required|unique:users,email',
            'jabatan'   => 'required',
            'password'  => 'required|confirmed|min:8',
        ],[
            'nama.required'     =>  'Nama Tidak Boleh Kosong',
            'email.required'    =>  'Email Tidak Boleh Kosong',
            'email.unique'    =>  'Email Sudah Ada',
            'jabatan.required'  =>  'Wajib Pilih Salah Satu',
            'password.required' =>  'Password Tidak Boleh Kosong',
            'password.confirmed' =>  'Password Konfirmasi Tidak Sama',
            'password.min' =>  'Password Minimal 8 Karakter',
        ]);

        $user = new User;
        $user->nama        = $request->nama;
        $user->email        = $request->email;
        $user->jabatan     = $request->jabatan;
        $user->password    = Hash::make($request->password);
        $user->is_tugas    = false;
        $user->save();

        return redirect()->route('welcome')->with('success','Data Berhasil Ditambahkan');
    }
}
