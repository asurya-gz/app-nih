<?php

namespace App\Http\Controllers;

use App\Support\Activity;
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
            'is_active' => true,
            'password' => $request->password
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            Activity::record('auth.login');
            return redirect('panel/dashboard')->with('success', 'Login Berhasil!');
        } else {
            Activity::record('auth.login', null, 'failed');
            return redirect()->back()->with('error', "Email atau Password Salah!");
        }
    }

    public function logout(Request $request)
    {
        Activity::record('auth.logout');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect(url(''));
    }

}
