@extends('layouts.app')

@section('title', 'Edit Kursus - KursusKu')

@section('content')

<style>
    .edit-course-wrapper {
        max-width: 850px;
        margin: 25px auto;
        padding: 0 15px;
    }

    .edit-course-header {
        background: linear-gradient(135deg, #14532d, #22a05a);
        color: white;
        padding: 22px 28px;
        border-radius: 16px 16px 0 0;
    }

    .edit-course-header h1 {
        color: white;
        font-size: 24px;
        margin: 0 0 6px;
    }

    .edit-course-header p {
        color: #dcfce7;
        font-size: 14px;
        margin: 0;
    }

    .edit-course-card {
        background: white;
        padding: 25px 28px;
        border-radius: 0 0 16px 16px;
        box-shadow: 0 5px 20px rgba(0, 80, 40, 0.08);
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px 18px;
    }

    .form-group {
        min-width: 0;
    }

    .form-group.full-width {
        grid-column: 1 / -1;
    }

    .form-group label {
        display: block;
        color: #166534;
        font-size: 14px;
        font-weight: bold;
        margin-bottom: 6px;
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
        min-height: 80px;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        outline: none;
        border-color: #16a34a;
        box-shadow: 0 0 0 3px #dcfce7;
    }

    .current-cover,
    .current-video {
        margin-top: 12px;
    }

    .current-cover img,
    .new-cover-preview {
        width: 100%;
        max-width: 320px;
        height: 180px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #bbf7d0;
    }

    .new-cover-preview {
        display: none;
        margin-top: 12px;
    }

    .current-video video,
    .new-video-preview {
        width: 100%;
        max-width: 480px;
        border-radius: 10px;
        border: 1px solid #bbf7d0;
        background: #000;
    }

    .new-video-preview {
        display: none;
        margin-top: 12px;
    }

    .no-cover,
    .no-video {
        display: inline-block;
        padding: 12px 16px;
        background: #f0fdf4;
        color: #166534;
        border: 1px dashed #86efac;
        border-radius: 8px;
        font-size: 13px;
    }

    .upload-info {
        color: #6b7280;
        font-size: 12px;
        margin-top: 6px;
    }

    .form-error {
        display: block;
        color: #dc2626;
        font-size: 12px;
        margin-top: 5px;
    }

    .error-box {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fca5a5;
        padding: 12px 16px;
        border-radius: 9px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .error-box ul {
        margin: 5px 0 0;
        padding-left: 20px;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 22px;
        padding-top: 18px;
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

        .edit-course-card {
            padding: 18px;
        }

        .edit-course-header {
            padding: 20px;
        }
    }
</style>

<div class="edit-course-wrapper">

    {{-- HEADER --}}
    <div class="edit-course-header">
        <h1>Edit Data Kursus</h1>
        <p>
            Perbarui informasi, foto sampul, dan video kursus
            {{ $course->name }}.
        </p>
    </div>

    <div class="edit-course-card">

        {{-- PESAN VALIDASI --}}
        @if ($errors->any())
            <div class="error-box">
                <strong>Periksa kembali data yang diisi.</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('courses.update', $course->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="form-grid">

                {{-- KODE KURSUS --}}
                <div class="form-group">
                    <label for="code">Kode Kursus *</label>

                    <input type="text"
                           id="code"
                           name="code"
                           value="{{ old('code', $course->code) }}"
                           maxlength="20"
                           required>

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
                           value="{{ old('name', $course->name) }}"
                           maxlength="120"
                           required>

                    @error('name')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- BIAYA --}}
                <div class="form-group">
                    <label for="fee">Biaya Kursus (Rp) *</label>

                    <input type="number"
                           id="fee"
                           name="fee"
                           value="{{ old('fee', $course->fee) }}"
                           min="0"
                           required>

                    @error('fee')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- KUOTA --}}
                <div class="form-group">
                    <label for="quota">Kuota Peserta *</label>

                    <input type="number"
                           id="quota"
                           name="quota"
                           value="{{ old('quota', $course->quota) }}"
                           min="1"
                           max="500"
                           required>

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
                           value="{{ old('start_date', $course->start_date ? $course->start_date->format('Y-m-d') : '') }}"
                           required>

                    @error('start_date')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- STATUS --}}
                <div class="form-group">
                    <label for="status">Status Kursus *</label>

                    <select id="status" name="status" required>

                        <option value="draft"
                            {{ old('status', $course->status) == 'draft' ? 'selected' : '' }}>
                            Draft
                        </option>

                        <option value="open"
                            {{ old('status', $course->status) == 'open' ? 'selected' : '' }}>
                            Dibuka
                        </option>

                        <option value="closed"
                            {{ old('status', $course->status) == 'closed' ? 'selected' : '' }}>
                            Ditutup
                        </option>

                    </select>

                    @error('status')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- DESKRIPSI --}}
                <div class="form-group full-width">
                    <label for="description">Deskripsi Kursus</label>

                    <textarea id="description"
                              name="description"
                              rows="3"
                              maxlength="2000"
                              placeholder="Tuliskan deskripsi kursus...">{{ old('description', $course->description) }}</textarea>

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
                        Pilih foto baru jika ingin mengganti sampul.
                        Format JPG, JPEG, PNG, atau WEBP.
                        Ukuran maksimal 2 MB.
                    </p>

                    {{-- FOTO LAMA --}}
                    <div class="current-cover">

                        <p style="font-size:13px; color:#166534; font-weight:bold;">
                            Foto Sampul Saat Ini:
                        </p>

                        @if ($course->cover_image)
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($course->cover_image) }}"
                                 alt="Foto sampul {{ $course->name }}">
                        @else
                            <span class="no-cover">
                                Belum ada foto sampul.
                            </span>
                        @endif

                    </div>

                    {{-- PRATINJAU FOTO BARU --}}
                    <div>
                        <p id="previewLabel"
                           style="display:none; font-size:13px; color:#166534; font-weight:bold; margin-top:15px;">
                            Pratinjau Foto Baru:
                        </p>

                        <img id="coverPreview"
                             class="new-cover-preview"
                             alt="Pratinjau foto sampul baru">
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
                        Pilih video baru jika ingin mengganti video lama.
                        Format MP4, MOV, atau WEBM.
                        Ukuran maksimal 50 MB.
                        Kosongkan jika ingin mempertahankan video lama.
                    </p>

                    {{-- VIDEO LAMA --}}
                    <div class="current-video">

                        <p style="font-size:13px; color:#166534; font-weight:bold;">
                            Video Saat Ini:
                        </p>

                        @if ($course->video_path)
                            <video controls preload="metadata">
                                <source src="{{ \Illuminate\Support\Facades\Storage::url($course->video_path) }}">
                                Browser kamu tidak mendukung pemutaran video.
                            </video>
                        @else
                            <span class="no-video">
                                Belum ada video kursus.
                            </span>
                        @endif

                    </div>

                    {{-- PRATINJAU VIDEO BARU --}}
                    <div>
                        <p id="videoPreviewLabel"
                           style="display:none; font-size:13px; color:#166534; font-weight:bold; margin-top:15px;">
                            Pratinjau Video Baru:
                        </p>

                        <video id="videoPreview"
                               class="new-video-preview"
                               controls
                               preload="metadata">
                            Browser kamu tidak mendukung pemutaran video.
                        </video>
                    </div>

                    @error('video_path')
                        <span class="form-error">{{ $message }}</span>
                    @enderror

                </div>

            </div>

            {{-- TOMBOL AKSI --}}
            <div class="form-actions">

                <button type="submit" class="btn-save">
                    ✓ Simpan Perubahan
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

        // ==================================
        // PRATINJAU FOTO SAMPUL
        // ==================================

        const imageInput = document.getElementById('cover_image');
        const imagePreview = document.getElementById('coverPreview');
        const previewLabel = document.getElementById('previewLabel');

        imageInput.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) {
                imagePreview.src = '';
                imagePreview.style.display = 'none';
                previewLabel.style.display = 'none';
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
                previewLabel.style.display = 'none';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran foto maksimal 2 MB.');

                this.value = '';
                imagePreview.src = '';
                imagePreview.style.display = 'none';
                previewLabel.style.display = 'none';
                return;
            }

            imagePreview.src = URL.createObjectURL(file);
            imagePreview.style.display = 'block';
            previewLabel.style.display = 'block';
        });

        // ==================================
        // PRATINJAU VIDEO KURSUS
        // ==================================

        const videoInput = document.getElementById('video_path');
        const videoPreview = document.getElementById('videoPreview');
        const videoPreviewLabel = document.getElementById('videoPreviewLabel');

        videoInput.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) {
                videoPreview.pause();
                videoPreview.removeAttribute('src');
                videoPreview.load();
                videoPreview.style.display = 'none';
                videoPreviewLabel.style.display = 'none';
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
                videoPreview.pause();
                videoPreview.removeAttribute('src');
                videoPreview.load();
                videoPreview.style.display = 'none';
                videoPreviewLabel.style.display = 'none';
                return;
            }

            if (file.size > 50 * 1024 * 1024) {
                alert('Ukuran video maksimal 50 MB.');

                this.value = '';
                videoPreview.pause();
                videoPreview.removeAttribute('src');
                videoPreview.load();
                videoPreview.style.display = 'none';
                videoPreviewLabel.style.display = 'none';
                return;
            }

            videoPreview.src = URL.createObjectURL(file);
            videoPreview.style.display = 'block';
            videoPreviewLabel.style.display = 'block';
            videoPreview.load();
        });

    });
</script>

@endsection