<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Participant;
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

        return view('participants.index', compact('participants', 'search'));
    }

    /**
     * Menampilkan detail peserta.
     */
    public function show($id): View
    {
        $participant = Participant::with('courses', 'enrollments')
            ->findOrFail($id);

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
     * Data peserta tetap disimpan meskipun kursus belum ditemukan.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama'   => ['required', 'string', 'max:100'],
            'email'  => ['required', 'email', 'max:255'],
            'phone'  => ['required', 'string', 'max:20'],
            'photo'  => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'kursus' => ['required', 'in:WEB-01,PHP-01,LAR-01'],
        ]);

        // Nama kursus yang ditampilkan jika kursus belum ada di database.
        $namaKursus = [
            'WEB-01' => 'Web Dasar',
            'PHP-01' => 'PHP Dasar',
            'LAR-01' => 'Laravel Dasar',
        ];

        $kodeKursus = $validated['kursus'];

        // Cari kursus di database berdasarkan kode yang dipilih.
        $course = Course::where('code', $kodeKursus)->first();

        // Gunakan nama dari database jika ditemukan.
        // Jika tidak, gunakan nama kursus dari daftar di atas.
        $kursusTerpilih = $course
            ? $course->name
            : ($namaKursus[$kodeKursus] ?? $kodeKursus);

        $photoPath = null;

        // Simpan foto jika peserta mengunggah foto.
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store(
                'participants',
                'public'
            );
        }

        try {
            // Simpan peserta dan hubungan kursus dalam transaksi.
            $participant = DB::transaction(function () use (
                $validated,
                $photoPath,
                $course
            ) {
                $participant = Participant::create([
                    'name'  => $validated['nama'],
                    'email' => $validated['email'],
                    'phone' => $validated['phone'],
                    'photo' => $photoPath,
                ]);

                // Hubungkan kursus hanya jika ditemukan di database.
                if ($course) {
                    $participant->courses()->attach($course->id, [
                        'status' => 'pending',
                    ]);
                }

                return $participant;
            });
        } catch (\Throwable $exception) {
            // Hapus foto jika proses penyimpanan gagal.
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            throw $exception;
        }

        // Arahkan peserta ke halaman Pendaftaran Berhasil.
        return redirect()
            ->route('daftar.berhasil')
            ->with('pendaftaran', [
                'nama'   => $participant->name,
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
            'name'  => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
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

        // Hapus foto lama setelah foto baru berhasil disimpan.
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

        DB::transaction(function () use ($participant) {
            $participant->courses()->detach();
            $participant->delete();
        });

        if ($photo) {
            Storage::disk('public')->delete($photo);
        }

        return redirect()
            ->route('participants.index')
            ->with('success', 'Data peserta berhasil dihapus.');
    }
}