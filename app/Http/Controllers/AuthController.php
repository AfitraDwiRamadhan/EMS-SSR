<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\MedicalTeam;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Mengakomodasi jika di form HTML Anda menggunakan atribut name="username" ATAU name="name"
        $inputField = $request->has('username') ? 'username' : 'name';

        $request->validate([
            $inputField => 'required',
            'password' => 'required'
        ]);

        // Cek ke database berdasarkan input yang dikirim dari form
        $user = MedicalTeam::where('name', $request->$inputField)->first();

        // Verifikasi password menggunakan Hash::check
        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);
            
            // Redirect menggunakan nama route yang ada di web.php
            return redirect()->route('management.dashboard')->with('success', 'Login berhasil!');
        }

        return back()->withErrors([
            $inputField => 'Nama atau password salah.',
        ])->onlyInput($inputField);
    }

    public function logout(Request $request)
    {
        Auth::logout();
    
        $request->session()->invalidate();
    
        $request->session()->regenerateToken();
    
        return redirect('/');
    }
}
