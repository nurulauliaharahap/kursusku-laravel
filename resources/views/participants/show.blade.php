@extends('layouts.app')

@section('title', 'Detail Peserta - KursusKu')

@section('content')
<div class="container py-4">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h1 class="h3 mb-4">Detail Peserta</h1>

            <div class="d-flex align-items-center gap-3 mb-4">
                <img
                    src="{{ $participant->photo_url }}"
                    alt="Foto {{ $participant->name }}"
                    style="width:90px;height:90px;object-fit:cover;border-radius:50%;"
                >

                <div>
                    <h2 class="h5 mb-1">{{ $participant->name }}</h2>
                    <div class="text-muted">{{ $participant->email }}</div>
                </div>
            </div>

            <p><strong>Telepon:</strong> {{ $participant->phone ?: '-' }}</p>
            <p><strong>Jumlah Enrollment:</strong> {{ $participant->enrollments->count() }}</p>

            <p><strong>Kursus yang diikuti:</strong></p>
            @forelse ($participant->courses as $course)
                <span class="badge bg-success mb-2">{{ $course->name ?? $course->title ?? 'Kursus' }}</span>
            @empty
                <p class="text-muted">Belum mengikuti kursus.</p>
            @endforelse

            <div class="mt-4 d-flex gap-2">
                <a href="{{ route('participants.edit', $participant->id) }}" class="btn btn-success">
                    Edit Peserta
                </a>

                <a href="{{ route('participants.index') }}" class="btn btn-outline-secondary">
                    Kembali
                </a>
            </div>
        </div>
    </div>
</div>
@endsection