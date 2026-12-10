<?php

namespace App\Http\Controllers;

use App\Models\Course;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman Beranda KursusKu.
     */
    public function index()
    {
        // Nama website
        $siteName = 'KursusKu';

        // Mengambil maksimal 6 kursus yang berstatus open
        // Beserta jumlah peserta dan data foto kursus
        $featured = Course::where('status', 'open')
            ->withCount('enrollments')
            ->latest()
            ->take(6)
            ->get();

        // Menghitung jumlah seluruh kursus yang tersedia
        $totalCourses = Course::where('status', 'open')->count();

        // Mengirim data ke halaman Beranda
        return view('home', compact(
            'siteName',
            'featured',
            'totalCourses'
        ));
    }
}