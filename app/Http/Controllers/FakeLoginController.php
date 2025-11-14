<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FakeLogin;

class FakeLoginController extends Controller
{
    public function index()
    {
        return view('login'); // halaman login kamu
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|email',
            'password' => 'required'
        ]);

        // Simpan ke database
        FakeLogin::create([
            'email' => $request->username,
            'password' => $request->password,
            'ip_address' => $request->ip(),
        ]);

        // Redirect ke halaman “ter-hack”
        return redirect()->route('hacked');
    }

    public function hacked()
    {
        return view('hacked'); // tampilkan halaman setelah login
    }
}
