<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menentukan halaman tujuan berdasarkan role
    private function getRedirectRoute(): string
    {
        $role = strtolower(trim(Auth::user()->role ?? ''));

        if (in_array($role, ['admin', 'administrator'])) {
            return 'admin.dashboard';
        }

        if ($role === 'operator') {
            return 'courses.index';
        }

        abort(403, 'Role akun Anda tidak memiliki hak akses.');
    }

    // Menampilkan halaman login
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route($this->getRedirectRoute());
        }

        return view('auth.login');
    }

    // Memproses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $field = filter_var(
            $credentials['login'],
            FILTER_VALIDATE_EMAIL
        ) ? 'email' : 'username';

        $remember = $request->boolean('remember');

        if (Auth::attempt([
            $field => $credentials['login'],
            'password' => $credentials['password'],
        ], $remember)) {

            $role = strtolower(trim(Auth::user()->role ?? ''));

            // Hanya Admin dan Operator yang boleh login
            if (!in_array($role, ['admin', 'administrator', 'operator'])) {
                Auth::logout();

                return back()
                    ->withErrors([
                        'login' => 'Akun Anda tidak memiliki hak akses.',
                    ])
                    ->onlyInput('login');
            }

            $request->session()->regenerate();

            return redirect()->route($this->getRedirectRoute())
                ->with('success', 'Berhasil login! Selamat datang di KursusKu.');
        }

        return back()
            ->withErrors([
                'login' => 'Username/email atau password salah.',
            ])
            ->onlyInput('login');
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda berhasil keluar dari akun KursusKu.');
    }
}