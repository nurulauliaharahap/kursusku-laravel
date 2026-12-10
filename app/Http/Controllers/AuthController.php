<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // ==========================================
    // MENENTUKAN HALAMAN BERDASARKAN ROLE
    // ==========================================

    private function getRedirectRoute(): string
    {
        $role = strtolower(trim(Auth::user()->role ?? ''));

        // Jika Admin
        if (in_array($role, ['admin', 'administrator'], true)) {
            return 'admin.dashboard';
        }

        // Jika Operator
        if ($role === 'operator') {
            return 'operator.dashboard';
        }

        abort(403, 'Role akun Anda tidak memiliki hak akses.');
    }


    // ==========================================
    // MENAMPILKAN HALAMAN LOGIN
    // ==========================================

    public function showLogin()
    {
        // Jika pengguna sudah login
        if (Auth::check()) {
            return redirect()->route($this->getRedirectRoute());
        }

        return view('auth.login');
    }


    // ==========================================
    // MEMPROSES LOGIN
    // ==========================================

    public function login(Request $request)
    {
        // Validasi input login
        $credentials = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        // Memeriksa apakah input berupa email atau username
        $field = filter_var(
            $credentials['login'],
            FILTER_VALIDATE_EMAIL
        ) ? 'email' : 'username';

        // Mengingat akun jika Remember Me dicentang
        $remember = $request->boolean('remember');

        // Memeriksa username/email dan password
        if (Auth::attempt([
            $field => $credentials['login'],
            'password' => $credentials['password'],
        ], $remember)) {

            // Mengambil role pengguna
            $role = strtolower(trim(Auth::user()->role ?? ''));

            // Memeriksa hak akses
            if (!in_array(
                $role,
                ['admin', 'administrator', 'operator'],
                true
            )) {

                Auth::logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()
                    ->withErrors([
                        'login' => 'Akun Anda tidak memiliki hak akses.',
                    ])
                    ->onlyInput('login');
            }

            // Memperbarui session setelah login
            $request->session()->regenerate();

            // Mengarahkan pengguna sesuai role
            return redirect()
                ->route($this->getRedirectRoute())
                ->with(
                    'success',
                    'Berhasil login! Selamat datang di KursusKu.'
                );
        }

        // Jika username/email atau password salah
        return back()
            ->withErrors([
                'login' => 'Username/email atau password salah.',
            ])
            ->onlyInput('login');
    }


    // ==========================================
    // LOGOUT
    // ==========================================

    public function logout(Request $request)
    {
        // Mengeluarkan pengguna
        Auth::logout();

        // Menghapus session
        $request->session()->invalidate();

        // Membuat token baru
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with(
                'success',
                'Anda berhasil keluar dari akun KursusKu.'
            );
    }
}