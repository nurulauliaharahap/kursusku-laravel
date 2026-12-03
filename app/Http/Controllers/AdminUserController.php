<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class AdminUserController extends Controller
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
                ['admin', 'administrator']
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
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:admin,operator'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        /*
         * Membuat username otomatis dari bagian email sebelum @.
         * Contoh: aulia@gmail.com menjadi aulia.
         * Jika sudah digunakan, username diberi angka tambahan.
         */
        $emailPrefix = Str::before($validated['email'], '@');
        $usernameBase = Str::slug($emailPrefix, '');
        $usernameBase = $usernameBase !== '' ? $usernameBase : 'staf';

        $username = $usernameBase;
        $counter = 1;

        while (User::where('username', $username)->exists()) {
            $username = $usernameBase . $counter;
            $counter++;
        }

        /*
         * Mengisi kolom satu per satu agar tidak bergantung
         * pada pengaturan $fillable di model User.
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