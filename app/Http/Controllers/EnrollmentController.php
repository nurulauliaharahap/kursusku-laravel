<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class EnrollmentController extends Controller
{
    // Menampilkan form enrollment
    public function create()
    {
        $participants = Participant::orderBy('name')->get();

        $courses = Course::where('status', 'open')
            ->orderBy('name')
            ->get();

        return view('enrollments.create', compact(
            'participants',
            'courses'
        ));
    }

    // Menyimpan data enrollment
    public function store(Request $request)
    {
        // Validasi data pendaftaran
        $data = $request->validate([

            'participant_id' => [
                'nullable',
                'required_without:participant_name',
                'exists:participants,id',
            ],

            'participant_name' => [
                'nullable',
                'required_without:participant_id',
                'string',
                'max:255',
            ],

            'participant_email' => [
                'nullable',
                'required_with:participant_name',
                'email',
                'max:255',
            ],

            'course_id' => [
                'required',
                'exists:courses,id',
            ],

            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],

        ], [

            'participant_id.required_without' =>
                'Silakan pilih peserta atau tambahkan peserta baru.',

            'participant_id.exists' =>
                'Data peserta tidak ditemukan.',

            'participant_name.required_without' =>
                'Nama peserta wajib diisi.',

            'participant_name.max' =>
                'Nama peserta maksimal 255 karakter.',

            'participant_email.required_with' =>
                'Email peserta wajib diisi.',

            'participant_email.email' =>
                'Format email tidak valid.',

            'course_id.required' =>
                'Silakan pilih kursus terlebih dahulu.',

            'course_id.exists' =>
                'Data kursus tidak ditemukan.',

            'photo.image' =>
                'File yang diunggah harus berupa gambar.',

            'photo.mimes' =>
                'Foto harus berformat JPG, JPEG, atau PNG.',

            'photo.max' =>
                'Ukuran foto maksimal 2 MB.',

        ]);

        $photoPath = null;
        $oldPhoto = null;

        // Menyiapkan data untuk Audit Log
        $newParticipant = false;
        $participant = null;
        $enrollment = null;
        $course = null;

        try {

            DB::transaction(function () use (
                $data,
                $request,
                &$photoPath,
                &$oldPhoto,
                &$newParticipant,
                &$participant,
                &$enrollment,
                &$course
            ) {

                // Mengambil data kursus
                $course = Course::findOrFail($data['course_id']);

                // Memilih peserta lama
                if (!empty($data['participant_id'])) {

                    $participant = Participant::findOrFail(
                        $data['participant_id']
                    );

                } else {

                    // Memeriksa email peserta
                    $participant = Participant::where(
                        'email',
                        $data['participant_email']
                    )->first();

                    // Membuat peserta baru jika belum tersedia
                    if (!$participant) {

                        $participant = Participant::create([
                            'name' => $data['participant_name'],
                            'email' => $data['participant_email'],
                        ]);

                        $newParticipant = true;
                    }
                }

                // Memeriksa pendaftaran ganda
                $alreadyRegistered = Enrollment::where(
                    'participant_id',
                    $participant->id
                )
                    ->where('course_id', $data['course_id'])
                    ->exists();

                if ($alreadyRegistered) {

                    throw ValidationException::withMessages([
                        'course_id' =>
                            'Peserta ini sudah terdaftar pada kursus tersebut.',
                    ]);
                }

                // Upload foto peserta jika tersedia
                if ($request->hasFile('photo')) {

                    $photoPath = $request->file('photo')
                        ->store('participants', 'public');

                    $oldPhoto = $participant->photo;

                    $participant->photo = $photoPath;

                    $participant->save();
                }

                // Menyimpan Enrollment
                $enrollment = Enrollment::create([
                    'participant_id' => $participant->id,
                    'course_id' => $data['course_id'],
                    'status' => 'registered',
                ]);

            });

            // =====================================
            // AUDIT LOG: CREATE PARTICIPANT
            // =====================================

            if ($newParticipant) {

                ActivityLogger::log(
                    'CREATE',
                    'Participant',
                    $participant->id,
                    'Menambahkan Participant ' .
                    $participant->name .
                    ' melalui form Enrollment.'
                );
            }

            // =====================================
            // AUDIT LOG: CREATE ENROLLMENT
            // =====================================

            ActivityLogger::log(
                'CREATE',
                'Enrollment',
                $enrollment->id,
                'Mendaftarkan Participant ' .
                $participant->name .
                ' ke Course ' .
                $course->name .
                '. Status: registered.'
            );

            // Menghapus foto lama setelah transaksi berhasil
            if ($oldPhoto && $photoPath) {

                Storage::disk('public')->delete($oldPhoto);
            }

            return redirect()
                ->route('enrollments.index')
                ->with(
                    'success',
                    'Enrollment berhasil ditambahkan!'
                );

        } catch (Throwable $e) {

            // Menghapus foto baru jika transaksi gagal
            if ($photoPath) {

                Storage::disk('public')->delete($photoPath);
            }

            // Mengembalikan error validasi
            if ($e instanceof ValidationException) {

                throw $e;
            }

            report($e);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Terjadi kesalahan saat menyimpan enrollment. Silakan coba kembali.'
                );
        }
    }

    // Menampilkan laporan enrollment
    public function index()
    {
        $enrollments = Enrollment::with([
            'participant',
            'course'
        ])
            ->latest()
            ->get();

        return view('enrollments.index', compact(
            'enrollments'
        ));
    }
}