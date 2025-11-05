<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Simulasi login pelanggan Amaniax Cafe
        if ($request->email === 'pelanggan@amaniaxcafe.com' && $request->password === '123456') {
            return redirect()->route('menu.index')->with('success', 'Selamat datang di Amaniax Cafe!');
        } else {
            return back()->with('error', 'Email atau password salah.');
        }
    }
}
