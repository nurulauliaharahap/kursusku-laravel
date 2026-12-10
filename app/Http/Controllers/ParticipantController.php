<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Participant;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ParticipantController extends Controller
{
    /**
     * Menampilkan daftar peserta dan pencarian.
     */
    public function index(Request $request): View
    {
        $search = trim($request->input('search', ''));

        $participants = Participant::withCount('enrollments')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('participants.index', compact(
            'participants',
            'search'
        ));
    }

    /**
     * Menampilkan detail peserta.
     */
    public function show($id): View
    {
        $participant = Participant::with(
            'courses',
            'enrollments'
        )->findOrFail($id);

        return view('participants.show', compact('participant'));
    }

    /**
     * Menampilkan formulir edit peserta.
     */
    public function edit($id): View
    {
        $participant = Participant::findOrFail($id);

        return view('participants.edit', compact('participant'));
    }

    /**
     * Menyimpan pendaftaran peserta, foto, dan kursus.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],
            'kursus' => ['required', 'in:WEB-01,PHP-01,LAR-01'],
        ]);

        $namaKursus = [
            'WEB-01' => 'Web Dasar',
            'PHP-01' => 'PHP Dasar',
            'LAR-01' => 'Laravel Dasar',
        ];

        $kodeKursus = $validated['kursus'];

        $course = Course::where('code', $kodeKursus)->first();

        $kursusTerpilih = $course
            ? $course->name
            : ($namaKursus[$kodeKursus] ?? $kodeKursus);

        $photoPath = null;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store(
                'participants',
                'public'
            );
        }

        try {
            $participant = DB::transaction(function () use (
                $validated,
                $photoPath,
                $course
            ) {
                $participant = Participant::create([
                    'name' => $validated['nama'],
                    'email' => $validated['email'],
                    'phone' => $validated['phone'],
                    'photo' => $photoPath,
                ]);

                if ($course) {
                    $participant->courses()->attach($course->id, [
                        'status' => 'pending',
                    ]);
                }

                return $participant;
            });

            // AUDIT LOG: CREATE PARTICIPANT
            ActivityLogger::log(
                'CREATE',
                'Participant',
                $participant->id,
                'Menambahkan Participant ' . $participant->name .
                ' dengan email ' . $participant->email . '.'
            );

            // Catat enrollment jika kursus ditemukan
            if ($course) {
                ActivityLogger::log(
                    'CREATE',
                    'Enrollment',
                    $participant->id,
                    'Mendaftarkan Participant ' . $participant->name .
                    ' ke Course ' . $course->name . '.'
                );
            }

        } catch (\Throwable $exception) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('daftar.berhasil')
            ->with('pendaftaran', [
                'nama' => $participant->name,
                'kursus' => $kursusTerpilih,
            ]);
    }

    /**
     * Memperbarui data peserta.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        $participant = Participant::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],
        ]);

        $oldPhoto = $participant->photo;

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store(
                'participants',
                'public'
            );
        } else {
            unset($validated['photo']);
        }

        $participant->update($validated);

        // AUDIT LOG: UPDATE PARTICIPANT
        ActivityLogger::log(
            'UPDATE',
            'Participant',
            $participant->id,
            'Memperbarui data Participant ' .
            $participant->name .
            ' dengan email ' . $participant->email . '.'
        );

        // Hapus foto lama setelah foto baru berhasil disimpan
        if ($request->hasFile('photo') && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()
            ->route('participants.index')
            ->with('success', 'Data peserta berhasil diperbarui.');
    }

    /**
     * Menghapus peserta.
     */
    public function destroy($id): RedirectResponse
    {
        $participant = Participant::findOrFail($id);

        $photo = $participant->photo;
        $participantId = $participant->id;
        $participantName = $participant->name;
        $participantEmail = $participant->email;

        DB::transaction(function () use ($participant) {
            $participant->courses()->detach();
            $participant->delete();
        });

        // AUDIT LOG: DELETE PARTICIPANT
        ActivityLogger::log(
            'DELETE',
            'Participant',
            $participantId,
            'Menghapus Participant ' .
            $participantName .
            ' dengan email ' . $participantEmail . '.'
        );

        if ($photo) {
            Storage::disk('public')->delete($photo);
        }

        return redirect()
            ->route('participants.index')
            ->with('success', 'Data peserta berhasil dihapus.');
    }
}