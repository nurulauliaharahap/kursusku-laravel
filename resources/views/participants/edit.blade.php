@extends('layouts.app')

@section('title', 'Edit Peserta - KursusKu')

@section('content')
<div class="container py-4">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h1 class="h3 mb-4">Edit Data Peserta</h1>

            <form
                action="{{ route('participants.update', $participant->id) }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Peserta</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control"
                        value="{{ old('name', $participant->name) }}"
                        required
                    >
                    @error('name')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email', $participant->email) }}"
                        required
                    >
                    @error('email')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">Nomor Telepon</label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        class="form-control"
                        value="{{ old('phone', $participant->phone) }}"
                    >
                    @error('phone')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Saat Ini</label>
                    <div>
                        <img
                            src="{{ $participant->photo_url }}"
                            alt="Foto peserta"
                            style="width:90px;height:90px;object-fit:cover;border-radius:50%;"
                        >
                    </div>
                </div>

                <div class="mb-4">
                    <label for="photo" class="form-label">Ganti Foto (opsional)</label>
                    <input
                        type="file"
                        id="photo"
                        name="photo"
                        class="form-control"
                        accept="image/jpeg,image/png,image/webp"
                    >
                    <small class="text-muted">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
                    @error('photo')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success">
                    Simpan Perubahan
                </button>

                <a href="{{ route('participants.index') }}" class="btn btn-outline-secondary">
                    Batal
                </a>
            </form>
        </div>
    </div>
</div>
@endsection