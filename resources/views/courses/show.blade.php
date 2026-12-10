@extends('layouts.app')

@section('title', 'Detail Kursus - KursusKu')

@section('content')

<style>
    .detail-wrapper {
        max-width: 900px;
        margin: 25px auto;
        padding: 0 15px;
    }

    .detail-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0, 80, 40, 0.08);
    }

    .detail-header {
        background: linear-gradient(135deg, #14532d, #22a05a);
        color: white;
        padding: 22px 28px;
    }

    .detail-header h1 {
        color: white;
        margin: 0 0 6px;
        font-size: 25px;
    }

    .detail-header p {
        margin: 0;
        color: #dcfce7;
        font-size: 14px;
    }

    .detail-body {
        padding: 25px 28px;
    }

    .cover-section,
    .video-section {
        margin-bottom: 25px;
    }

    .cover-section h3,
    .video-section h3 {
        color: #166534;
        font-size: 16px;
        margin-bottom: 12px;
    }

    .course-cover {
        width: 100%;
        max-height: 350px;
        object-fit: cover;
        border-radius: 12px;
        border: 1px solid #dcfce7;
        display: block;
    }

    .no-cover,
    .no-video {
        width: 100%;
        min-height: 190px;
        background: linear-gradient(135deg, #f0fdf4, #dcfce7);
        border: 1px dashed #86efac;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        color: #166534;
        text-align: center;
        padding: 20px;
        box-sizing: border-box;
    }

    .no-cover-icon,
    .no-video-icon {
        font-size: 42px;
        margin-bottom: 8px;
    }

    .course-video {
        width: 100%;
        max-height: 450px;
        border-radius: 12px;
        background: #000;
        display: block;
        border: 1px solid #dcfce7;
    }

    .detail-section-title {
        color: #166534;
        font-size: 18px;
        margin: 0 0 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #dcfce7;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .detail-item {
        background: #f0fdf4;
        border: 1px solid #dcfce7;
        border-radius: 10px;
        padding: 14px 16px;
        min-width: 0;
    }

    .detail-item strong {
        display: block;
        color: #166534;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .detail-item span {
        color: #374151;
        font-size: 15px;
        overflow-wrap: anywhere;
    }

    .detail-item.full-width {
        grid-column: 1 / -1;
    }

    .description-text {
        line-height: 1.7;
        white-space: pre-line;
    }

    .status-badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        text-transform: capitalize;
    }

    .status-open {
        background: #dcfce7;
        color: #166534;
    }

    .status-draft {
        background: #fef3c7;
        color: #92400e;
    }

    .status-closed {
        background: #fee2e2;
        color: #991b1b;
    }

    .detail-actions {
        margin-top: 24px;
        padding-top: 18px;
        border-top: 1px solid #e5e7eb;
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-back,
    .btn-edit {
        display: inline-block;
        padding: 10px 18px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        font-weight: bold;
        text-align: center;
    }

    .btn-back {
        background: #e5e7eb;
        color: #374151;
    }

    .btn-back:hover {
        background: #d1d5db;
        color: #374151;
    }

    .btn-edit {
        background: #15803d;
        color: white;
    }

    .btn-edit:hover {
        background: #14532d;
        color: white;
    }

    @media (max-width: 600px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }

        .detail-item.full-width {
            grid-column: auto;
        }

        .detail-body {
            padding: 18px;
        }

        .detail-header {
            padding: 20px;
        }

        .detail-header h1 {
            font-size: 21px;
        }

        .course-cover {
            max-height: 220px;
        }

        .course-video {
            max-height: 250px;
        }

        .detail-actions {
            flex-direction: column;
        }

        .btn-back,
        .btn-edit {
            width: 100%;
            box-sizing: border-box;
        }
    }
</style>

<div class="detail-wrapper">

    <div class="detail-card">

        {{-- HEADER --}}
        <div class="detail-header">
            <h1>Detail Kursus</h1>
            <p>Informasi lengkap mengenai kursus {{ $course->name }}.</p>
        </div>

        <div class="detail-body">

            {{-- FOTO SAMPUL --}}
            <div class="cover-section">

                <h3>Foto Sampul Kursus</h3>

                @if ($course->cover_image)
                    <img
                        src="{{ \Illuminate\Support\Facades\Storage::url($course->cover_image) }}"
                        alt="Foto sampul {{ $course->name }}"
                        class="course-cover">
                @else
                    <div class="no-cover">
                        <div class="no-cover-icon">📚</div>
                        <strong>Belum Ada Foto Sampul</strong>
                        <span style="font-size:13px; margin-top:5px;">
                            Silakan tambahkan foto melalui halaman Edit Kursus.
                        </span>
                    </div>
                @endif

            </div>

            {{-- VIDEO MATERI KURSUS --}}
            <div class="video-section">

                <h3>Video Materi Kursus</h3>

                @if ($course->video_path)
                    <video
                        class="course-video"
                        controls
                        preload="metadata">
                        <source
                            src="{{ \Illuminate\Support\Facades\Storage::url($course->video_path) }}"
                            type="video/mp4">

                        Browser kamu tidak mendukung pemutaran video.
                    </video>
                @else
                    <div class="no-video">
                        <div class="no-video-icon">🎬</div>
                        <strong>Belum Ada Video Materi</strong>
                        <span style="font-size:13px; margin-top:5px;">
                            Silakan tambahkan video melalui halaman Edit Kursus.
                        </span>
                    </div>
                @endif

            </div>

            {{-- INFORMASI KURSUS --}}
            <h3 class="detail-section-title">
                Informasi Kursus
            </h3>

            <div class="detail-grid">

                {{-- KODE --}}
                <div class="detail-item">
                    <strong>Kode Kursus</strong>
                    <span>{{ $course->code }}</span>
                </div>

                {{-- NAMA --}}
                <div class="detail-item">
                    <strong>Nama Kursus</strong>
                    <span>{{ $course->name }}</span>
                </div>

                {{-- BIAYA --}}
                <div class="detail-item">
                    <strong>Biaya Kursus</strong>
                    <span>
                        Rp {{ number_format($course->fee, 0, ',', '.') }}
                    </span>
                </div>

                {{-- KUOTA --}}
                <div class="detail-item">
                    <strong>Kuota Peserta</strong>
                    <span>{{ $course->quota }} orang</span>
                </div>

                {{-- TANGGAL --}}
                <div class="detail-item">
                    <strong>Tanggal Mulai</strong>
                    <span>
                        {{ $course->start_date
                            ? $course->start_date->format('d-m-Y')
                            : '-' }}
                    </span>
                </div>

                {{-- STATUS --}}
                <div class="detail-item">
                    <strong>Status Kursus</strong>

                    @php
                        $statusClass = match($course->status) {
                            'open' => 'status-open',
                            'closed' => 'status-closed',
                            default => 'status-draft',
                        };
                    @endphp

                    <span class="status-badge {{ $statusClass }}">
                        {{ $course->status }}
                    </span>
                </div>

                {{-- DESKRIPSI --}}
                <div class="detail-item full-width">
                    <strong>Deskripsi Kursus</strong>

                    <span class="description-text">
                        {{ $course->description ?: 'Belum ada deskripsi kursus.' }}
                    </span>
                </div>

            </div>

            {{-- TOMBOL AKSI --}}
            <div class="detail-actions">

                <a href="{{ route('courses.edit', $course->id) }}"
                   class="btn-edit">
                    ✎ Edit Kursus
                </a>

                <a href="{{ route('courses.index') }}"
                   class="btn-back">
                    ← Kembali ke Daftar Kursus
                </a>

            </div>

        </div>
    </div>
</div>

@endsection