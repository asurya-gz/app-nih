<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        if(!empty(Auth::check()))
        {
            return redirect('panel/dashboard');
        }
        return view('auth.login');
    }
    
    public function auth_login(Request $request)
    {
        // Validasi email dan password
        $request->validate([
            'email' => 'required|email',  // Email harus valid
            'password' => 'required'
        ],[
            'email.required' => 'Email Tidak Boleh Kosong!',
            'email.email'=>'Format Email Salah!',
            'password.required' => 'Password Tidak Boleh Kosong!'
        ]);

        $credentials = [
            'email' => trim($request->email),
            'password' => $request->password
        ];

        if (Auth::attempt($credentials)) {
            return redirect('panel/dashboard')->with('success', 'Login Berhasil!');
        } else {
            return redirect()->back()->with('error', "Email atau Password Salah!");
        }
    }

    public function logout()
    {
        Auth::logout();

        return redirect(url(''));
    }

}
