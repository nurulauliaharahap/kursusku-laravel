@extends('layouts.app')

@section('title', 'Akun Staf - KursusKu')

@section('content')
<div class="container py-4" style="max-width: 1050px;">

    {{-- NAVIGASI HALAMAN --}}
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('admin.users.index') }}"
           class="btn btn-success">
            Akun Staff
        </a>

        <a href="{{ route('participants.index') }}"
           class="btn btn-outline-success">
            Participants
        </a>
    </div>

    {{-- HEADER HALAMAN --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="text-success fw-bold small text-uppercase mb-2">
                Admin Only
            </div>

            <h1 class="h3 fw-bold mb-2">
                Akun Admin &amp; Operator
            </h1>

            <p class="text-muted mb-0">
                Kelola akun staf yang dapat mengakses sistem KursusKu.
            </p>
        </div>

        <a href="{{ route('admin.users.create') }}"
           class="btn btn-success px-4 py-2">
            <span class="fw-bold">+</span>
            Tambah Akun Staf
        </a>
    </div>

    {{-- NOTIFIKASI BERHASIL --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Tutup">
            </button>
        </div>
    @endif

    {{-- NOTIFIKASI ERROR --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Tutup">
            </button>
        </div>
    @endif

    {{-- INFORMASI AKSES --}}
    <div class="alert alert-info rounded-3 mb-4">
        <strong>Prinsip akses:</strong>
        Admin dapat membuat dan mengelola akun Admin atau Operator.
        Berikan akses Admin hanya kepada staf yang dipercaya.
    </div>

    {{-- RINGKASAN JUMLAH AKUN --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-muted small fw-semibold mb-2">
                        TOTAL AKUN STAF
                    </div>

                    <div class="fs-2 fw-bold text-dark">
                        {{ $staff->total() }}
                    </div>

                    <div class="text-muted small">
                        Akun Admin dan Operator
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-muted small fw-semibold mb-2">
                        AKUN DI HALAMAN INI
                    </div>

                    <div class="fs-2 fw-bold text-success">
                        {{ $staff->count() }}
                    </div>

                    <div class="text-muted small">
                        Data staf yang sedang ditampilkan
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TABEL AKUN STAF --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-0 px-4 pt-4">
            <h2 class="h5 fw-bold mb-1">
                Daftar Akun Staf
            </h2>

            <p class="text-muted small mb-0">
                Daftar pengguna dengan role Admin atau Operator.
            </p>
        </div>

        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-success">
                        <tr>
                            <th style="width: 60px;">No.</th>
                            <th>Nama Staf</th>
                            <th>Email</th>
                            <th style="width: 150px;">Role</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($staff as $user)
                            @php
                                $role = strtolower(trim($user->role ?? ''));
                            @endphp

                            <tr>
                                <td>
                                    {{ $staff->firstItem() + $loop->index }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $user->name }}
                                </td>

                                <td>
                                    {{ $user->email }}
                                </td>

                                <td>
                                    @if (in_array($role, ['admin', 'administrator']))
                                        <span class="badge text-bg-dark">
                                            Admin
                                        </span>
                                    @elseif ($role === 'operator')
                                        <span class="badge text-bg-success">
                                            Operator
                                        </span>
                                    @else
                                        <span class="badge text-bg-secondary">
                                            {{ ucfirst($role ?: 'Tidak diketahui') }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-5">
                                    Belum ada akun Admin atau Operator.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if ($staff->hasPages())
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">
                    <small class="text-muted">
                        Menampilkan {{ $staff->firstItem() }}–{{ $staff->lastItem() }}
                        dari {{ $staff->total() }} akun
                    </small>

                    {{ $staff->links() }}
                </div>
            @endif
        </div>
    </div>

</div>
@endsection