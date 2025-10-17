<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('Login');
    }

    // Proses login
    public function login(Request $request)
    {
        // Validasi input tidak kosong
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        // Daftar user dummy
        $users = [
            ['username' => 'admin', 'password' => '12345'],
            ['username' => 'nadine', 'password' => 'abcde']
        ];

        $inputUser = $request->input('username');
        $inputPass = $request->input('password');

        // Cek apakah user ada
        foreach ($users as $user) {
            if ($user['username'] === $inputUser && $user['password'] === $inputPass) {
                // Jika cocok, arahkan ke dashboard
                return view('Dashboard', ['username' => $inputUser]);
            }
        }

        // Jika tidak cocok
        return back()->with('error', 'Username atau password salah!');
    }
}
