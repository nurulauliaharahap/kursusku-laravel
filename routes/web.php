<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\ActivityLogController;


// ==========================================
// PEMERIKSAAN ROLE
// ==========================================

$isAdmin = function () {
    $role = strtolower(trim(auth()->user()->role ?? ''));

    return in_array($role, ['admin', 'administrator'], true);
};

$isOperator = function () {
    $role = strtolower(trim(auth()->user()->role ?? ''));

    return $role === 'operator';
};


// ==========================================
// LOGIN
// ==========================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

});


// ==========================================
// BERANDA
// ==========================================

Route::get('/', [HomeController::class, 'index'])
    ->name('home');


// ==========================================
// PENDAFTARAN PUBLIK
// ==========================================

Route::get('/daftar', function () {
    return view('daftar');
})->name('daftar');

Route::post('/daftar', [ParticipantController::class, 'store'])
    ->name('daftar.proses');

Route::get('/daftar-berhasil', function () {

    $pendaftaran = session('pendaftaran');

    if (!$pendaftaran) {
        return redirect()->route('daftar');
    }

    return view('daftar-berhasil', compact('pendaftaran'));

})->name('daftar.berhasil');


// ==========================================
// LUPA PASSWORD
// ==========================================

Route::get('/lupa-password', function () {
    return view('auth.forgot-password');
})->name('password.request');


// ==========================================
// KETERSEDIAAN KURSUS
// ==========================================

Route::get('/courses/{course}/availability', function (int $course) {

    $availability = [
        1 => ['course' => 'Web Dasar', 'remaining' => 12],
        2 => ['course' => 'PHP Dasar', 'remaining' => 8],
        3 => ['course' => 'Laravel Dasar', 'remaining' => 4],
    ];

    abort_unless(isset($availability[$course]), 404);

    return response()->json($availability[$course]);

})->name('courses.availability');


// ==========================================
// ROUTE KHUSUS PENGGUNA LOGIN
// ==========================================

Route::middleware('auth')->group(function () use ($isAdmin, $isOperator) {


    // ======================================
    // DASHBOARD ADMIN
    // ADMIN SAJA
    // ======================================

    Route::get('/admin/dashboard', function () use ($isAdmin) {

        abort_unless(
            $isAdmin(),
            403,
            'Hanya Admin yang boleh mengakses halaman ini.'
        );

        return app()->call([
            app(AdminController::class),
            'dashboard',
        ]);

    })->name('admin.dashboard');


    // ======================================
    // AUDIT LOG AKTIVITAS
    // ADMIN SAJA
    // ======================================

    Route::get('/admin/activity-logs', function () use ($isAdmin) {

        abort_unless(
            $isAdmin(),
            403,
            'Hanya Admin yang boleh mengakses Audit Log.'
        );

        return app()->call([
            app(ActivityLogController::class),
            'index',
        ]);

    })->name('admin.activity-logs.index');


    // ======================================
    // DASHBOARD OPERATOR
    // OPERATOR SAJA
    // ======================================

    Route::get('/operator/dashboard', function () use ($isOperator) {

        abort_unless(
            $isOperator(),
            403,
            'Hanya Operator yang boleh mengakses halaman ini.'
        );

        return view('operator.dashboard');

    })->name('operator.dashboard');


    // ======================================
    // DATA PESERTA
    // ADMIN SAJA
    // ======================================

    Route::get('/participants', function () use ($isAdmin) {

        abort_unless(
            $isAdmin(),
            403,
            'Hanya Admin yang boleh mengakses peserta.'
        );

        return app()->call([
            app(ParticipantController::class),
            'index',
        ]);

    })->name('participants.index');


    Route::get('/participants/{participant}', function ($participant) use ($isAdmin) {

        abort_unless(
            $isAdmin(),
            403,
            'Hanya Admin yang boleh melihat peserta.'
        );

        return app()->call(
            [app(ParticipantController::class), 'show'],
            ['id' => $participant]
        );

    })->whereNumber('participant')->name('participants.show');


    Route::get('/participants/{participant}/edit', function ($participant) use ($isAdmin) {

        abort_unless(
            $isAdmin(),
            403,
            'Hanya Admin yang boleh mengedit peserta.'
        );

        return app()->call(
            [app(ParticipantController::class), 'edit'],
            ['id' => $participant]
        );

    })->whereNumber('participant')->name('participants.edit');


    Route::put('/participants/{participant}', function ($participant) use ($isAdmin) {

        abort_unless(
            $isAdmin(),
            403,
            'Hanya Admin yang boleh mengedit peserta.'
        );

        return app()->call(
            [app(ParticipantController::class), 'update'],
            ['id' => $participant]
        );

    })->whereNumber('participant')->name('participants.update');


    Route::delete('/participants/{participant}', function ($participant) use ($isAdmin) {

        abort_unless(
            $isAdmin(),
            403,
            'Hanya Admin yang boleh menghapus peserta.'
        );

        return app()->call(
            [app(ParticipantController::class), 'destroy'],
            ['id' => $participant]
        );

    })->whereNumber('participant')->name('participants.destroy');


    // ======================================
    // MANAJEMEN AKUN STAF
    // ADMIN SAJA
    // ======================================

    Route::get('/admin/users', function () use ($isAdmin) {

        abort_unless(
            $isAdmin(),
            403,
            'Hanya Admin yang boleh mengakses akun staf.'
        );

        return app()->call([
            app(StaffController::class),
            'index',
        ]);

    })->name('admin.users.index');


    Route::get('/admin/users/create', function () use ($isAdmin) {

        abort_unless(
            $isAdmin(),
            403,
            'Hanya Admin yang boleh menambah akun staf.'
        );

        return app()->call([
            app(StaffController::class),
            'create',
        ]);

    })->name('admin.users.create');


    Route::post('/admin/users', function () use ($isAdmin) {

        abort_unless(
            $isAdmin(),
            403,
            'Hanya Admin yang boleh menambah akun staf.'
        );

        return app()->call([
            app(StaffController::class),
            'store',
        ]);

    })->name('admin.users.store');


    // ======================================
    // MANAJEMEN KURSUS
    // ADMIN DAN OPERATOR
    // ======================================

    Route::get('/courses', [CourseController::class, 'index'])
        ->name('courses.index');


    // Form tambah kursus - ADMIN SAJA

    Route::get('/courses/create', [CourseController::class, 'create'])
        ->name('courses.create');


    // Menyimpan kursus - ADMIN SAJA

    Route::post('/courses', [CourseController::class, 'store'])
        ->name('courses.store');


    // Form edit kursus - ADMIN DAN OPERATOR

    Route::get('/courses/{course}/edit', [CourseController::class, 'edit'])
        ->name('courses.edit');


    // Memperbarui kursus - ADMIN DAN OPERATOR

    Route::put('/courses/{course}', [CourseController::class, 'update'])
        ->name('courses.update');


    // Detail kursus - ADMIN DAN OPERATOR

    Route::get('/courses/{course}', [CourseController::class, 'show'])
        ->name('courses.show');


    // Menghapus kursus - ADMIN SAJA

    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])
        ->name('courses.destroy');


    // ======================================
    // ENROLLMENT
    // ADMIN SAJA
    // ======================================

    Route::get('/enrollments', function () use ($isAdmin) {

        abort_unless(
            $isAdmin(),
            403,
            'Hanya Admin yang boleh mengakses enrollment.'
        );

        return app()->call([
            app(EnrollmentController::class),
            'index',
        ]);

    })->name('enrollments.index');


    Route::get('/enrollments/create', function () use ($isAdmin) {

        abort_unless(
            $isAdmin(),
            403,
            'Hanya Admin yang boleh mengakses enrollment.'
        );

        return app()->call([
            app(EnrollmentController::class),
            'create',
        ]);

    })->name('enrollments.create');


    Route::post('/enrollments', function () use ($isAdmin) {

        abort_unless(
            $isAdmin(),
            403,
            'Hanya Admin yang boleh mengakses enrollment.'
        );

        return app()->call([
            app(EnrollmentController::class),
            'store',
        ]);

    })->name('enrollments.store');


    // ======================================
    // PROFIL
    // ADMIN SAJA
    // ======================================

    Route::get('/profile', function () use ($isAdmin) {

        abort_unless(
            $isAdmin(),
            403,
            'Hanya Admin yang boleh mengakses profil.'
        );

        return app()->call([
            app(ProfileController::class),
            'index',
        ]);

    })->name('profile');


    Route::put('/profile', function () use ($isAdmin) {

        abort_unless(
            $isAdmin(),
            403,
            'Hanya Admin yang boleh mengakses profil.'
        );

        return app()->call([
            app(ProfileController::class),
            'update',
        ]);

    })->name('profile.update');


    Route::put('/profile/password', function () use ($isAdmin) {

        abort_unless(
            $isAdmin(),
            403,
            'Hanya Admin yang boleh mengakses profil.'
        );

        return app()->call([
            app(ProfileController::class),
            'updatePassword',
        ]);

    })->name('profile.password');


    // ======================================
    // LOGOUT
    // ======================================

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});