<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class StaffController extends Controller
{
    /**
     * Memastikan hanya Admin yang dapat mengelola akun staf.
     */
    private function ensureAdmin(): void
    {
        $user = auth()->user();

        abort_unless(
            $user && in_array(
                strtolower(trim($user->role ?? '')),
                ['admin', 'administrator'],
                true
            ),
            403,
            'Hanya Admin yang boleh mengelola akun staf.'
        );
    }

    /**
     * Menampilkan daftar akun Admin dan Operator.
     */
    public function index(): View
    {
        $this->ensureAdmin();

        $staff = User::whereIn('role', [
                'admin',
                'administrator',
                'operator',
            ])
            ->orderBy('name')
            ->paginate(10);

        return view('admin.users.index', compact('staff'));
    }

    /**
     * Menampilkan formulir tambah akun staf.
     */
    public function create(): View
    {
        $this->ensureAdmin();

        return view('admin.users.create');
    }

    /**
     * Menyimpan akun Admin atau Operator baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:admin,operator'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama staf wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah digunakan.',
            'role.required' => 'Silakan pilih role staf.',
            'role.in' => 'Role harus Admin atau Operator.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        /*
         * Membuat username dari bagian email sebelum tanda @.
         * Contoh: aulia@gmail.com menjadi aulia.
         */
        $emailPrefix = Str::before($validated['email'], '@');
        $usernameBase = Str::slug($emailPrefix, '');

        if ($usernameBase === '') {
            $usernameBase = 'staf';
        }

        /*
         * Jika username sudah digunakan, tambahkan angka.
         * Contoh: aulia, aulia1, aulia2, dan seterusnya.
         */
        $username = $usernameBase;
        $counter = 1;

        while (User::where('username', $username)->exists()) {
            $username = $usernameBase . $counter;
            $counter++;
        }

        /*
         * Mengisi kolom satu per satu agar username ikut tersimpan.
         */
        $user = new User();
        $user->name = $validated['name'];
        $user->username = $username;
        $user->email = $validated['email'];
        $user->role = $validated['role'];
        $user->password = Hash::make($validated['password']);
        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun staf berhasil ditambahkan.');
    }
}