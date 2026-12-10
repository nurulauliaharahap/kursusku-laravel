@extends('layouts.app')

@section('title', 'Tambah Kursus - KursusKu')

@section('content')

<style>
    .course-form-wrapper {
        max-width: 850px;
        margin: 20px auto;
        padding: 0 15px;
    }

    .course-form-header {
        background: linear-gradient(135deg, #14532d, #22a05a);
        color: white;
        padding: 22px 28px;
        border-radius: 16px 16px 0 0;
    }

    .course-form-header h1 {
        color: white;
        margin: 0 0 7px;
        font-size: 25px;
    }

    .course-form-header p {
        margin: 0;
        color: #dcfce7;
        font-size: 14px;
    }

    .course-form-card {
        background: white;
        padding: 25px 28px;
        border-radius: 0 0 16px 16px;
        box-shadow: 0 5px 20px rgba(0, 80, 40, 0.08);
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px 18px;
    }

    .form-group {
        margin-bottom: 0;
        min-width: 0;
    }

    .form-group.full-width {
        grid-column: 1 / -1;
    }

    .form-group label {
        display: block;
        font-weight: bold;
        color: #166534;
        margin-bottom: 6px;
        font-size: 14px;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #bbf7d0;
        border-radius: 8px;
        background: #fafffb;
        box-sizing: border-box;
        font-size: 14px;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 65px;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        outline: none;
        border-color: #16a34a;
        box-shadow: 0 0 0 3px #dcfce7;
    }

    .form-error {
        color: #dc2626;
        font-size: 12px;
        margin-top: 4px;
        display: block;
    }

    .error-box {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fca5a5;
        padding: 12px 16px;
        border-radius: 9px;
        margin-bottom: 16px;
        font-size: 13px;
    }

    .error-box ul {
        margin: 5px 0 0;
        padding-left: 20px;
    }

    .cover-preview-wrapper,
    .video-preview-wrapper {
        margin-top: 12px;
    }

    .cover-preview {
        display: none;
        width: 100%;
        max-width: 320px;
        height: 180px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #bbf7d0;
    }

    .video-preview {
        display: none;
        width: 100%;
        max-width: 480px;
        border-radius: 10px;
        border: 1px solid #bbf7d0;
        background: #000;
    }

    .upload-info {
        color: #6b7280;
        font-size: 12px;
        margin-top: 6px;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid #e5e7eb;
    }

    .btn-save,
    .btn-back {
        display: inline-block;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: bold;
        font-size: 14px;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-save {
        background: #15803d;
        color: white;
        border: none;
    }

    .btn-save:hover {
        background: #14532d;
    }

    .btn-back {
        background: #e5e7eb;
        color: #374151;
    }

    .btn-back:hover {
        background: #d1d5db;
    }

    @media (max-width: 600px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full-width {
            grid-column: auto;
        }

        .course-form-card {
            padding: 18px;
        }

        .course-form-header {
            padding: 20px;
        }
    }
</style>

<div class="course-form-wrapper">

    <div class="course-form-header">
        <h1>Tambah Kursus Baru</h1>
        <p>Lengkapi informasi kursus yang ingin ditambahkan ke KursusKu.</p>
    </div>

    <div class="course-form-card">

        <form action="{{ route('courses.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            {{-- PESAN VALIDASI --}}
            @if ($errors->any())
                <div class="error-box">
                    <strong>Data belum berhasil disimpan!</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="form-grid">

                {{-- KODE KURSUS --}}
                <div class="form-group">
                    <label for="code">Kode Kursus *</label>

                    <input type="text"
                           id="code"
                           name="code"
                           value="{{ old('code') }}"
                           placeholder="Contoh: WEB-101"
                           maxlength="20">

                    @error('code')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- NAMA KURSUS --}}
                <div class="form-group">
                    <label for="name">Nama Kursus *</label>

                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name') }}"
                           placeholder="Contoh: Web Dasar"
                           maxlength="120">

                    @error('name')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- DESKRIPSI --}}
                <div class="form-group full-width">
                    <label for="description">Deskripsi Kursus</label>

                    <textarea id="description"
                              name="description"
                              rows="3"
                              placeholder="Tuliskan deskripsi kursus...">{{ old('description') }}</textarea>

                    @error('description')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- FOTO SAMPUL --}}
                <div class="form-group full-width">
                    <label for="cover_image">Foto Sampul Kursus</label>

                    <input type="file"
                           id="cover_image"
                           name="cover_image"
                           accept="image/jpeg,image/png,image/webp">

                    <p class="upload-info">
                        Format JPG, JPEG, PNG, atau WEBP.
                        Ukuran maksimal 2 MB.
                    </p>

                    <div class="cover-preview-wrapper">
                        <img id="coverPreview"
                             class="cover-preview"
                             alt="Pratinjau foto sampul kursus">
                    </div>

                    @error('cover_image')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- VIDEO KURSUS --}}
                <div class="form-group full-width">
                    <label for="video_path">Video Materi Kursus</label>

                    <input type="file"
                           id="video_path"
                           name="video_path"
                           accept="video/mp4,video/quicktime,video/webm">

                    <p class="upload-info">
                        Format video MP4, MOV, atau WEBM.
                        Ukuran maksimal 50 MB.
                    </p>

                    <div class="video-preview-wrapper">
                        <video id="videoPreview"
                               class="video-preview"
                               controls
                               preload="metadata">
                            Browser kamu tidak mendukung pemutaran video.
                        </video>
                    </div>

                    @error('video_path')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- BIAYA KURSUS --}}
                <div class="form-group">
                    <label for="fee">Biaya Kursus (Rp) *</label>

                    <input type="number"
                           id="fee"
                           name="fee"
                           value="{{ old('fee', 0) }}"
                           min="0"
                           placeholder="300000">

                    @error('fee')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- KUOTA PESERTA --}}
                <div class="form-group">
                    <label for="quota">Kuota Peserta *</label>

                    <input type="number"
                           id="quota"
                           name="quota"
                           value="{{ old('quota', 20) }}"
                           min="1"
                           max="500">

                    @error('quota')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- TANGGAL MULAI --}}
                <div class="form-group">
                    <label for="start_date">Tanggal Mulai *</label>

                    <input type="date"
                           id="start_date"
                           name="start_date"
                           value="{{ old('start_date') }}">

                    @error('start_date')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- STATUS KURSUS --}}
                <div class="form-group">
                    <label for="status">Status Kursus *</label>

                    <select id="status" name="status">

                        <option value="draft"
                            {{ old('status', 'draft') == 'draft' ? 'selected' : '' }}>
                            Draft
                        </option>

                        <option value="open"
                            {{ old('status') == 'open' ? 'selected' : '' }}>
                            Open
                        </option>

                        <option value="closed"
                            {{ old('status') == 'closed' ? 'selected' : '' }}>
                            Closed
                        </option>

                    </select>

                    @error('status')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            {{-- TOMBOL AKSI --}}
            <div class="form-actions">

                <button type="submit" class="btn-save">
                    ✓ Simpan Kursus
                </button>

                <a href="{{ route('courses.index') }}" class="btn-back">
                    ← Kembali
                </a>

            </div>

        </form>

    </div>
</div>

{{-- SCRIPT PRATINJAU FOTO DAN VIDEO --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        // PRATINJAU FOTO
        const imageInput = document.getElementById('cover_image');
        const imagePreview = document.getElementById('coverPreview');

        imageInput.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) {
                imagePreview.src = '';
                imagePreview.style.display = 'none';
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Format gambar harus JPG, JPEG, PNG, atau WEBP.');
                this.value = '';
                imagePreview.src = '';
                imagePreview.style.display = 'none';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran foto maksimal 2 MB.');
                this.value = '';
                imagePreview.src = '';
                imagePreview.style.display = 'none';
                return;
            }

            imagePreview.src = URL.createObjectURL(file);
            imagePreview.style.display = 'block';
        });

        // PRATINJAU VIDEO
        const videoInput = document.getElementById('video_path');
        const videoPreview = document.getElementById('videoPreview');

        videoInput.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) {
                videoPreview.pause();
                videoPreview.removeAttribute('src');
                videoPreview.load();
                videoPreview.style.display = 'none';
                return;
            }

            const allowedTypes = [
                'video/mp4',
                'video/quicktime',
                'video/webm'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Format video harus MP4, MOV, atau WEBM.');
                this.value = '';
                videoPreview.removeAttribute('src');
                videoPreview.load();
                videoPreview.style.display = 'none';
                return;
            }

            if (file.size > 50 * 1024 * 1024) {
                alert('Ukuran video maksimal 50 MB.');
                this.value = '';
                videoPreview.removeAttribute('src');
                videoPreview.load();
                videoPreview.style.display = 'none';
                return;
            }

            videoPreview.src = URL.createObjectURL(file);
            videoPreview.style.display = 'block';
            videoPreview.load();
        });

    });
</script>

@endsection