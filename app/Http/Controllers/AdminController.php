<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use Illuminate\Contracts\View\View;

class AdminController extends Controller
{
    /**
     * Menampilkan dashboard Admin dan Operator.
     */
    public function dashboard(): View
    {
        // ======================================
        // MEMERIKSA HAK AKSES ADMIN DAN OPERATOR
        // ======================================

        $user = auth()->user();

        abort_unless(
            $user && in_array(
                strtolower(trim($user->role ?? '')),
                ['admin', 'administrator', 'operator']
            ),
            403,
            'Anda tidak memiliki hak akses ke dashboard.'
        );

        // ======================================
        // STATISTIK PENGGUNA
        // ======================================

        $totalUsers = User::count();

        $activeUsers = User::whereRaw(
            "LOWER(TRIM(status)) IN (?, ?)",
            ['aktif', 'active']
        )->count();

        $inactiveUsers = $totalUsers - $activeUsers;

        $totalAdmins = User::whereRaw(
            "LOWER(TRIM(role)) IN (?, ?)",
            ['admin', 'administrator']
        )->count();

        $totalOperators = User::whereRaw(
            "LOWER(TRIM(role)) = ?",
            ['operator']
        )->count();

        // ======================================
        // STATISTIK KURSUS
        // ======================================

        $totalCourses = Course::count();

        // ======================================
        // STATISTIK PESERTA
        // ======================================

        $totalParticipants = Participant::count();

        // ======================================
        // STATISTIK PENDAFTARAN KURSUS
        // ======================================

        $totalEnrollments = Enrollment::count();

        // ======================================
        // LIMA PENGGUNA TERBARU
        // ======================================

        $recentUsers = User::latest()
            ->take(5)
            ->get();

        // ======================================
        // LIMA AKTIVITAS LOGIN TERBARU
        // ======================================

        $recentLogins = User::whereNotNull('last_login_at')
            ->orderByDesc('last_login_at')
            ->take(5)
            ->get();

        // ======================================
        // MENAMPILKAN DASHBOARD
        // ======================================

        return view('admin.dashboard', compact(
            'totalUsers',
            'activeUsers',
            'inactiveUsers',
            'totalAdmins',
            'totalOperators',
            'totalCourses',
            'totalParticipants',
            'totalEnrollments',
            'recentUsers',
            'recentLogins'
        ));
    }
}