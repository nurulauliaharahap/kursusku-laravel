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


/*
|--------------------------------------------------------------------------
| PEMERIKSAAN ROLE
|--------------------------------------------------------------------------
*/

$isAdmin = function () {
    $role = strtolower(trim(auth()->user()->role ?? ''));

    return in_array($role, ['admin', 'administrator'], true);
};

$isStaff = function () {
    $role = strtolower(trim(auth()->user()->role ?? ''));

    return in_array(
        $role,
        ['admin', 'administrator', 'operator'],
        true
    );
};


/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});


/*
|--------------------------------------------------------------------------
| BERANDA
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])
    ->name('home');


/*
|--------------------------------------------------------------------------
| PENDAFTARAN PESERTA PUBLIK
|--------------------------------------------------------------------------
*/

Route::get('/daftar', function () {
    return view('daftar');
})->name('daftar');

Route::post('/daftar', [ParticipantController::class, 'store'])
    ->name('daftar.proses');


/*
|--------------------------------------------------------------------------
| HALAMAN PENDAFTARAN BERHASIL
|--------------------------------------------------------------------------
*/

Route::get('/daftar-berhasil', function () {
    $pendaftaran = session('pendaftaran');

    // Jika halaman dibuka tanpa data pendaftaran, kembali ke form.
    if (!$pendaftaran) {
        return redirect()->route('daftar');
    }

    return view('daftar-berhasil', compact('pendaftaran'));
})->name('daftar.berhasil');


/*
|--------------------------------------------------------------------------
| LUPA PASSWORD
|--------------------------------------------------------------------------
*/

Route::get('/lupa-password', function () {
    return view('auth.forgot-password');
})->name('password.request');


/*
|--------------------------------------------------------------------------
| KETERSEDIAAN KURSUS
|--------------------------------------------------------------------------
*/

Route::get('/courses/{course}/availability', function (int $course) {
    $availability = [
        1 => [
            'course' => 'Web Dasar',
            'remaining' => 12,
        ],
        2 => [
            'course' => 'PHP Dasar',
            'remaining' => 8,
        ],
        3 => [
            'course' => 'Laravel Dasar',
            'remaining' => 4,
        ],
    ];

    abort_unless(isset($availability[$course]), 404);

    return response()->json($availability[$course]);
})->name('courses.availability');


/*
|--------------------------------------------------------------------------
| ROUTE YANG MEMERLUKAN LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () use ($isAdmin, $isStaff) {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD ADMIN DAN OPERATOR
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/dashboard', function () use ($isStaff) {
        abort_unless(
            $isStaff(),
            403,
            'Hanya Admin dan Operator yang boleh mengakses dashboard.'
        );

        return app()->call([
            app(AdminController::class),
            'dashboard',
        ]);
    })->name('admin.dashboard');


    /*
    |--------------------------------------------------------------------------
    | DAFTAR PESERTA
    | Admin dan Operator
    |--------------------------------------------------------------------------
    */

    Route::get('/participants', function () use ($isStaff) {
        abort_unless(
            $isStaff(),
            403,
            'Hanya Admin dan Operator yang boleh mengakses daftar peserta.'
        );

        return app()->call([
            app(ParticipantController::class),
            'index',
        ]);
    })->name('participants.index');


    // Detail peserta
    Route::get('/participants/{participant}', function ($participant) use ($isStaff) {
        abort_unless(
            $isStaff(),
            403,
            'Hanya Admin dan Operator yang boleh melihat detail peserta.'
        );

        return app()->call(
            [app(ParticipantController::class), 'show'],
            ['id' => $participant]
        );
    })->whereNumber('participant')
      ->name('participants.show');


    // Form edit peserta
    Route::get('/participants/{participant}/edit', function ($participant) use ($isStaff) {
        abort_unless(
            $isStaff(),
            403,
            'Hanya Admin dan Operator yang boleh mengedit peserta.'
        );

        return app()->call(
            [app(ParticipantController::class), 'edit'],
            ['id' => $participant]
        );
    })->whereNumber('participant')
      ->name('participants.edit');


    // Proses update peserta
    Route::put('/participants/{participant}', function ($participant) use ($isStaff) {
        abort_unless(
            $isStaff(),
            403,
            'Hanya Admin dan Operator yang boleh mengedit peserta.'
        );

        return app()->call(
            [app(ParticipantController::class), 'update'],
            ['id' => $participant]
        );
    })->whereNumber('participant')
      ->name('participants.update');


    // Hapus peserta — Admin saja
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
    })->whereNumber('participant')
      ->name('participants.destroy');


    /*
    |--------------------------------------------------------------------------
    | AKUN STAF
    | Admin saja
    |--------------------------------------------------------------------------
    */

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


    /*
    |--------------------------------------------------------------------------
    | KURSUS
    |--------------------------------------------------------------------------
    */

    Route::get('/courses', [CourseController::class, 'index'])
        ->name('courses.index');

    Route::get('/courses/create', [CourseController::class, 'create'])
        ->name('courses.create');

    Route::post('/courses', [CourseController::class, 'store'])
        ->name('courses.store');

    Route::get('/courses/{course}', [CourseController::class, 'show'])
        ->name('courses.show');

    Route::get('/courses/{course}/edit', [CourseController::class, 'edit'])
        ->name('courses.edit');

    Route::put('/courses/{course}', [CourseController::class, 'update'])
        ->name('courses.update');

    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])
        ->name('courses.destroy');


    /*
    |--------------------------------------------------------------------------
    | ENROLLMENT
    | Admin saja
    |--------------------------------------------------------------------------
    */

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


    /*
    |--------------------------------------------------------------------------
    | PROFIL
    | Admin saja
    |--------------------------------------------------------------------------
    */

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


    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});