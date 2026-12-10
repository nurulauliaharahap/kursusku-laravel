<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class ActivityLogController extends Controller
{
    /**
     * Memeriksa hak akses Admin.
     */
    private function authorizeAdmin(): void
    {
        $user = auth()->user();

        $role = strtolower(trim($user->role ?? ''));

        abort_unless(
            $user && in_array(
                $role,
                ['admin', 'administrator'],
                true
            ),
            403,
            'Hanya Admin yang boleh melihat Audit Log.'
        );
    }

    /**
     * Menampilkan daftar aktivitas.
     */
    public function index(Request $request): View
    {
        $this->authorizeAdmin();

        // Mengambil kata pencarian
        $search = trim($request->input('search', ''));

        // Mengambil filter aktivitas
        $action = $request->input('action', '');

        // Mengambil filter modul
        $module = $request->input('module', '');

        // Membuat query Audit Log
        $query = ActivityLog::with('user');

        // Pencarian data
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('user_name', 'like', "%{$search}%")
                    ->orWhere('role', 'like', "%{$search}%")
                    ->orWhere('action', 'like', "%{$search}%")
                    ->orWhere('module', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('record_id', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%");
            });
        }

        // Filter CREATE, UPDATE, DELETE
        if (in_array($action, ['CREATE', 'UPDATE', 'DELETE'], true)) {
            $query->where('action', $action);
        } else {
            $action = '';
        }

        // Filter modul
        if (in_array(
            $module,
            ['Course', 'Participant', 'Enrollment'],
            true
        )) {
            $query->where('module', $module);
        } else {
            $module = '';
        }

        // Mengambil data terbaru
        $activityLogs = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Menghitung statistik aktivitas
        $totalLogs = ActivityLog::count();

        $totalCreate = ActivityLog::where(
            'action',
            'CREATE'
        )->count();

        $totalUpdate = ActivityLog::where(
            'action',
            'UPDATE'
        )->count();

        $totalDelete = ActivityLog::where(
            'action',
            'DELETE'
        )->count();

        return view('activity-logs.index', compact(
            'activityLogs',
            'search',
            'action',
            'module',
            'totalLogs',
            'totalCreate',
            'totalUpdate',
            'totalDelete'
        ));
    }
}