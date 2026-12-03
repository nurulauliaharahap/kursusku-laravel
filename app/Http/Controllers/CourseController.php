<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CourseController extends Controller
{
    // Memeriksa hak akses Admin dan Operator
    private function authorizeStaff(): void
    {
        $user = auth()->user();
        $role = strtolower(trim($user->role ?? ''));

        abort_unless(
            $user && in_array($role, ['admin', 'administrator', 'operator']),
            403,
            'Anda tidak memiliki hak akses untuk mengelola kursus.'
        );
    }

    // Memeriksa hak akses khusus Admin
    private function authorizeAdmin(): void
    {
        $user = auth()->user();
        $role = strtolower(trim($user->role ?? ''));

        abort_unless(
            $user && in_array($role, ['admin', 'administrator']),
            403,
            'Hanya Admin yang boleh melakukan tindakan ini.'
        );
    }

    // Menampilkan daftar Course
    public function index(Request $request): View
    {
        $this->authorizeStaff();

        $query = Course::query();

        $search = trim($request->input('q', ''));

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', '%' . $search . '%')
                    ->orWhere('name', 'like', '%' . $search . '%');
            });
        }

        $status = $request->input('status', '');

        if (in_array($status, ['open', 'closed', 'draft'])) {
            $query->where('status', $status);
        }

        $courses = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('courses.index', compact(
            'courses',
            'search',
            'status'
        ));
    }

    // Halaman tambah Course: Admin saja
    public function create(): View
    {
        $this->authorizeAdmin();

        return view('courses.create');
    }

    // Menyimpan Course: Admin saja
    public function store(StoreCourseRequest $request): RedirectResponse
    {
        $this->authorizeAdmin();

        Course::create($request->validated());

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil ditambahkan.');
    }

    // Menampilkan detail Course
    public function show(Course $course): View
    {
        $this->authorizeStaff();

        return view('courses.show', compact('course'));
    }

    // Halaman edit Course: Admin dan Operator
    public function edit(Course $course): View
    {
        $this->authorizeStaff();

        return view('courses.edit', compact('course'));
    }

    // Memperbarui Course: Admin dan Operator
    public function update(
        UpdateCourseRequest $request,
        Course $course
    ): RedirectResponse {
        $this->authorizeStaff();

        $course->update($request->validated());

        return to_route('courses.show', $course)
            ->with('success', 'Kursus berhasil diperbarui.');
    }

    // Menghapus Course: Admin saja
    public function destroy(Course $course): RedirectResponse
    {
        $this->authorizeAdmin();

        $course->delete();

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil dihapus.');
    }
}