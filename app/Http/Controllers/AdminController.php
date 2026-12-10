<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use App\Models\ActivityLog;
use Illuminate\Contracts\View\View;

class AdminController extends Controller
{
    /**
     * Menampilkan Advanced Analytics Dashboard Admin dan Operator.
     */
    public function dashboard(): View
    {
        // ======================================
        // MEMERIKSA HAK AKSES
        // ======================================

        $user = auth()->user();

        abort_unless(
            $user && in_array(
                strtolower(trim($user->role ?? '')),
                ['admin', 'administrator', 'operator'],
                true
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
        // KPI UTAMA
        // ======================================

        $totalCourses = Course::count();
        $totalParticipants = Participant::count();
        $totalEnrollments = Enrollment::count();

        // ======================================
        // KPI TAMBAHAN
        // ======================================

        $totalUsersKpi = $totalUsers;

        $activeCourses = Course::whereRaw(
            "LOWER(TRIM(status)) = ?",
            ['open']
        )->count();

        $enrollmentsThisMonth = Enrollment::where(
            'created_at',
            '>=',
            now()->startOfMonth()
        )
        ->where('created_at', '<=', now())
        ->count();

        // ======================================
        // DATA ANALYTICS SELURUH KURSUS
        // ======================================

        $coursesAnalytics = Course::withCount('enrollments')
            ->orderByDesc('enrollments_count')
            ->get();

        // ======================================
        // GRAFIK 1: ENROLLMENT PER COURSE
        // ======================================

        $courseLabels = $coursesAnalytics
            ->pluck('name')
            ->values();

        $courseEnrollmentData = $coursesAnalytics
            ->pluck('enrollments_count')
            ->map(fn ($total) => (int) $total)
            ->values();

        // ======================================
        // GRAFIK 2: TREND ENROLLMENT 6 BULAN
        // ======================================

        $startDate = now()->copy()
            ->subMonths(5)
            ->startOfMonth();

        $monthlyEnrollments = Enrollment::where(
            'created_at',
            '>=',
            $startDate
        )
        ->where('created_at', '<=', now())
        ->get(['created_at'])
        ->groupBy(function ($enrollment) {
            return $enrollment->created_at->format('Y-m');
        });

        $trendLabels = [];
        $trendEnrollmentData = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->copy()->subMonths($i);

            $monthKey = $month->format('Y-m');

            $trendLabels[] = $month->translatedFormat('M Y');

            $trendEnrollmentData[] = isset($monthlyEnrollments[$monthKey])
                ? $monthlyEnrollments[$monthKey]->count()
                : 0;
        }

        // ======================================
        // GRAFIK 3: STATUS KURSUS
        // ======================================

        $courseStatusLabels = [
            'Open',
            'Draft',
            'Closed',
        ];

        $courseStatusData = [
            Course::whereRaw(
                "LOWER(TRIM(status)) = ?",
                ['open']
            )->count(),

            Course::whereRaw(
                "LOWER(TRIM(status)) = ?",
                ['draft']
            )->count(),

            Course::whereRaw(
                "LOWER(TRIM(status)) = ?",
                ['closed']
            )->count(),
        ];

        // ======================================
        // GRAFIK 4: OKUPANSI KURSUS
        // ======================================

        $occupancyLabels = [];
        $occupancyFilledData = [];
        $occupancyRemainingData = [];

        foreach ($coursesAnalytics as $course) {

            $quota = max((int) ($course->quota ?? 0), 0);

            $registered = (int) $course->enrollments_count;

            // Peserta terisi tidak melebihi kuota.
            $filled = min($registered, $quota);

            // Sisa kuota tidak boleh negatif.
            $remaining = max($quota - $registered, 0);

            $occupancyLabels[] = $course->name;
            $occupancyFilledData[] = $filled;
            $occupancyRemainingData[] = $remaining;
        }

        // ======================================
        // GRAFIK 5: ESTIMASI PENDAPATAN
        // ======================================

        $revenueLabels = [];
        $revenueData = [];

        foreach ($coursesAnalytics as $course) {

            $fee = (float) ($course->fee ?? 0);

            $registered = (int) $course->enrollments_count;

            // Estimasi pendapatan kotor.
            $estimatedRevenue = $fee * $registered;

            $revenueLabels[] = $course->name;
            $revenueData[] = $estimatedRevenue;
        }

        // Total estimasi pendapatan seluruh kursus.
        $totalEstimatedRevenue = array_sum($revenueData);

        // ======================================
        // TOP 5 KURSUS BERDASARKAN PENDAFTARAN
        // ======================================

        $topCourses = $coursesAnalytics
            ->take(5)
            ->values();

        $topCourseLabels = $topCourses
            ->pluck('name')
            ->values();

        $topCourseData = $topCourses
            ->pluck('enrollments_count')
            ->map(fn ($total) => (int) $total)
            ->values();

        // ======================================
        // DELAPAN AKTIVITAS TERBARU
        // ======================================

        $recentActivityLogs = ActivityLog::with('user')
            ->latest()
            ->take(8)
            ->get();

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
        // PROFIL AKUN YANG SEDANG LOGIN
        // ======================================

        $currentUser = $user;

        // ======================================
        // MENAMPILKAN DASHBOARD
        // ======================================

        return view('admin.dashboard', compact(

            // Statistik pengguna
            'totalUsers',
            'activeUsers',
            'inactiveUsers',
            'totalAdmins',
            'totalOperators',

            // KPI utama
            'totalCourses',
            'totalParticipants',
            'totalEnrollments',

            // KPI tambahan
            'totalUsersKpi',
            'activeCourses',
            'enrollmentsThisMonth',

            // Grafik enrollment
            'courseLabels',
            'courseEnrollmentData',

            // Grafik tren
            'trendLabels',
            'trendEnrollmentData',

            // Grafik status kursus
            'courseStatusLabels',
            'courseStatusData',

            // Grafik okupansi
            'occupancyLabels',
            'occupancyFilledData',
            'occupancyRemainingData',

            // Grafik pendapatan
            'revenueLabels',
            'revenueData',
            'totalEstimatedRevenue',

            // Top kursus
            'topCourses',
            'topCourseLabels',
            'topCourseData',

            // Aktivitas dan pengguna
            'recentActivityLogs',
            'recentUsers',
            'recentLogins',

            // Profil akun
            'currentUser'
        ));
    }
}