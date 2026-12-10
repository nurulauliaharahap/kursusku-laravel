<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    /**
     * Memeriksa hak akses Admin dan Operator.
     */
    private function authorizeStaff(): void
    {
        $user = auth()->user();

        $role = strtolower(trim($user?->role ?? ''));

        abort_unless(
            $user && in_array(
                $role,
                ['admin', 'administrator', 'operator'],
                true
            ),
            403,
            'Anda tidak memiliki hak akses untuk mengelola kursus.'
        );
    }

    /**
     * Memeriksa hak akses Admin saja.
     */
    private function authorizeAdmin(): void
    {
        $user = auth()->user();

        $role = strtolower(trim($user?->role ?? ''));

        abort_unless(
            $user && in_array(
                $role,
                ['admin', 'administrator'],
                true
            ),
            403,
            'Hanya Admin yang boleh melakukan tindakan ini.'
        );
    }

    /**
     * Menampilkan daftar kursus.
     * Admin dan Operator.
     */
    public function index(Request $request): View
    {
        $this->authorizeStaff();

        $query = Course::query();

        // Pencarian berdasarkan kode atau nama kursus.
        $search = trim($request->input('q', ''));

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', '%' . $search . '%')
                    ->orWhere('name', 'like', '%' . $search . '%');
            });
        }

        // Filter status kursus.
        $status = $request->input('status', '');

        if (in_array($status, ['open', 'closed', 'draft'], true)) {
            $query->where('status', $status);
        }

        // Pagination.
        $courses = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('courses.index', compact(
            'courses',
            'search',
            'status'
        ));
    }

    /**
     * Menampilkan form tambah kursus.
     * Admin saja.
     */
    public function create(): View
    {
        $this->authorizeAdmin();

        return view('courses.create');
    }

    /**
     * Menyimpan kursus baru.
     * Admin saja.
     */
    public function store(StoreCourseRequest $request): RedirectResponse
    {
        $this->authorizeAdmin();

        // Mengambil data yang sudah divalidasi.
        $data = $request->validated();

        // Upload foto sampul jika tersedia.
        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')
                ->store('courses', 'public');
        }

        // Upload video kursus jika tersedia.
        if ($request->hasFile('video_path')) {
            $data['video_path'] = $request->file('video_path')
                ->store('courses/videos', 'public');
        }

        // Menyimpan data kursus.
        $course = Course::create($data);

        // Mencatat aktivitas ke Audit Log.
        ActivityLogger::log(
            'CREATE',
            'Course',
            $course->id,
            'Menambahkan Course ' . $course->code . ' - ' . $course->name . '.'
        );

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail kursus.
     * Admin dan Operator.
     */
    public function show(Course $course): View
    {
        $this->authorizeStaff();

        return view('courses.show', compact('course'));
    }

    /**
     * Menampilkan form edit kursus.
     * Admin dan Operator.
     */
    public function edit(Course $course): View
    {
        $this->authorizeStaff();

        return view('courses.edit', compact('course'));
    }

    /**
     * Memperbarui data kursus.
     * Admin dan Operator.
     */
    public function update(
        UpdateCourseRequest $request,
        Course $course
    ): RedirectResponse {

        $this->authorizeStaff();

        // Mengambil data yang sudah divalidasi.
        $data = $request->validated();

        // Menyimpan lokasi foto dan video lama.
        $oldCoverImage = $course->cover_image;
        $oldVideoPath = $course->video_path;

        // Upload foto baru jika tersedia.
        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')
                ->store('courses', 'public');
        }

        // Upload video baru jika tersedia.
        if ($request->hasFile('video_path')) {
            $data['video_path'] = $request->file('video_path')
                ->store('courses/videos', 'public');
        }

        // Memperbarui data kursus.
        $course->update($data);

        // Menghapus foto lama jika sudah diganti.
        if (
            $request->hasFile('cover_image') &&
            $oldCoverImage &&
            $oldCoverImage !== $course->cover_image
        ) {
            Storage::disk('public')->delete($oldCoverImage);
        }

        // Menghapus video lama jika sudah diganti.
        if (
            $request->hasFile('video_path') &&
            $oldVideoPath &&
            $oldVideoPath !== $course->video_path
        ) {
            Storage::disk('public')->delete($oldVideoPath);
        }

        // Mencatat aktivitas ke Audit Log.
        ActivityLogger::log(
            'UPDATE',
            'Course',
            $course->id,
            'Memperbarui Course ' . $course->code . ' - ' . $course->name . '.'
        );

        return to_route('courses.show', $course)
            ->with('success', 'Kursus berhasil diperbarui.');
    }

    /**
     * Menghapus kursus.
     * Admin saja.
     */
    public function destroy(Course $course): RedirectResponse
    {
        $this->authorizeAdmin();

        // Menyimpan informasi sebelum kursus dihapus.
        $courseId = $course->id;
        $courseCode = $course->code;
        $courseName = $course->name;
        $coverImage = $course->cover_image;
        $videoPath = $course->video_path;

        // Menghapus data kursus.
        $course->delete();

        // Menghapus file foto sampul.
        if ($coverImage) {
            Storage::disk('public')->delete($coverImage);
        }

        // Menghapus file video.
        if ($videoPath) {
            Storage::disk('public')->delete($videoPath);
        }

        // Mencatat aktivitas ke Audit Log.
        ActivityLogger::log(
            'DELETE',
            'Course',
            $courseId,
            'Menghapus Course ' . $courseCode . ' - ' . $courseName . '.'
        );

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil dihapus.');
    }
}