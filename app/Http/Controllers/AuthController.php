<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    private $fixedEmail = "admin@gmail.com";
    private $fixedPassword = "adminsmk4bogor";

    public function showLogin()
    {
        if (session('is_admin')) {
            return redirect('/dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if ($request->email === $this->fixedEmail && $request->password === $this->fixedPassword) {
            session(['is_admin' => true]);
            return redirect('/dashboard')->with('success', 'Login berhasil!');
        }

        return back()->with('error', 'Email atau password salah!');
    }

    public function logout()
{
    session()->flush(); // hapus semua session
    return redirect('/login')->with('success', 'Logout berhasil!');
}

}
