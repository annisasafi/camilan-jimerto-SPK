<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        $selectedRole = in_array($request->query('role'), ['admin', 'pemilik_umkm'], true)
            ? $request->query('role')
            : null;

        return view('auth.login', compact('selectedRole'));
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'nullable|in:admin,pemilik_umkm',
        ]);

        $credentials = [
            'email' => $validated['email'],
            'password' => $validated['password'],
        ];
        if (!empty($validated['role'])) {
            $credentials['role'] = $validated['role'];
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'))->with('success', 'Selamat datang, ' . Auth::user()->name . '!');
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan tidak sesuai.',
        ])->withInput($request->only('email', 'role'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('info', 'Anda telah berhasil keluar dari sistem.');
    }

    public function switchRole(Request $request, string $role)
    {
        abort_unless(in_array($role, ['admin', 'pemilik_umkm'], true), 404);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login', ['role' => $role])
            ->with('info', 'Silakan masuk dengan akun ' . ($role === 'admin' ? 'Admin' : 'Pemilik UMKM') . '.');
    }
}

