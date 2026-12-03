@extends('layouts.app')

@section('title', 'Daftar Peserta - KursusKu')

@push('styles')
<style>
    .participant-page {
        padding: 10px 0 30px;
    }

    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 24px;
    }

    .eyebrow {
        color: #198754;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .page-heading h1 {
        color: #163c2b;
        font-size: clamp(26px, 4vw, 36px);
        font-weight: 800;
        margin: 0 0 8px;
    }

    .page-heading p {
        color: #647568;
        margin: 0;
    }

    .btn-primary-green {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 18px;
        background: #087f68;
        color: #fff;
        border: 1px solid #087f68;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 700;
        white-space: nowrap;
    }

    .btn-primary-green:hover {
        background: #066653;
        color: #fff;
    }

    .participant-card {
        background: #fff;
        border: 1px solid #e3ece5;
        border-radius: 16px;
        box-shadow: 0 8px 25px rgba(25, 70, 45, 0.06);
        overflow: hidden;
    }

    .search-area {
        padding: 20px;
        border-bottom: 1px solid #e9f0eb;
    }

    .search-label {
        display: block;
        color: #345342;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .search-form {
        display: flex;
        gap: 10px;
    }

    .search-input {
        flex: 1;
        min-width: 0;
        padding: 12px 14px;
        border: 1px solid #d4e1d8;
        border-radius: 10px;
        outline: none;
    }

    .search-input:focus {
        border-color: #198754;
        box-shadow: 0 0 0 3px rgba(25, 135, 84, 0.12);
    }

    .btn-search,
    .btn-reset {
        padding: 11px 18px;
        border-radius: 10px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-search {
        color: #fff;
        background: #087f68;
        border: 1px solid #087f68;
    }

    .btn-reset {
        color: #53675a;
        background: #fff;
        border: 1px solid #cbd8cf;
    }

    .table-wrap {
        overflow-x: auto;
    }

    .participant-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .participant-table th {
        padding: 15px 16px;
        text-align: left;
        color: #fff;
        background: #126b53;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .5px;
        white-space: nowrap;
    }

    .participant-table td {
        padding: 13px 16px;
        border-bottom: 1px solid #edf2ee;
        color: #344b3d;
        vertical-align: middle;
    }

    .participant-table tbody tr:hover {
        background: #f7fbf8;
    }

    .participant-photo {
        width: 48px;
        height: 48px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid #e3eee6;
        background: #e8f3eb;
    }

    .participant-name {
        color: #1c3929;
        font-weight: 700;
    }

    .participant-email {
        color: #65776b;
        font-size: 13px;
    }

    .enrollment-count {
        display: inline-flex;
        min-width: 30px;
        height: 30px;
        padding: 0 8px;
        align-items: center;
        justify-content: center;
        border-radius: 20px;
        color: #126b53;
        background: #e5f4eb;
        font-weight: 800;
    }

    .action-buttons {
        display: flex;
        gap: 6px;
        align-items: center;
        white-space: nowrap;
    }

    .btn-action {
        display: inline-block;
        padding: 7px 10px;
        border-radius: 8px;
        border: 1px solid #cbd8cf;
        background: #fff;
        color: #42594a;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-action:hover {
        background: #edf7f0;
        color: #126b53;
    }

    .btn-delete {
        color: #b42332;
        border-color: #efc3c7;
    }

    .btn-delete:hover {
        color: #fff;
        background: #c92a3a;
        border-color: #c92a3a;
    }

    .delete-form {
        display: inline;
        margin: 0;
    }

    .empty-row {
        padding: 35px !important;
        text-align: center;
        color: #758579 !important;
    }

    .pagination-area {
        padding: 18px 20px;
    }

    .success-message {
        padding: 13px 16px;
        margin-bottom: 18px;
        border: 1px solid #b8dfc6;
        border-radius: 10px;
        background: #e8f7ed;
        color: #17643d;
    }

    @media (max-width: 700px) {
        .page-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .search-form {
            flex-wrap: wrap;
        }

        .search-input {
            flex-basis: 100%;
        }

        .btn-search,
        .btn-reset {
            flex: 1;
            text-align: center;
        }
    }
</style>
@endpush

@section('content')
<div class="participant-page">

    <div class="page-heading">
        <div>
            <div class="eyebrow">Master Data</div>
            <h1>Daftar Peserta</h1>
            <p>Kelola data peserta, foto, dan jumlah kursus yang diikuti.</p>
        </div>

        <a href="{{ route('daftar') }}" class="btn-primary-green">
            + Tambah Peserta
        </a>
    </div>

    @if (session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <div class="participant-card">
        <div class="search-area">
            <label for="search" class="search-label">Pencarian Peserta</label>

            <form action="{{ route('participants.index') }}" method="GET" class="search-form">
                <input
                    type="text"
                    id="search"
                    name="search"
                    class="search-input"
                    value="{{ $search ?? request('search') }}"
                    placeholder="Cari nama, email, atau nomor telepon"
                >

                <button type="submit" class="btn-search">Cari</button>

                <a href="{{ route('participants.index') }}" class="btn-reset">
                    Reset
                </a>
            </form>
        </div>

        <div class="table-wrap">
            <table class="participant-table">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nama Peserta</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Enrollment</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($participants as $participant)
                        <tr>
                            <td>
                                <img
                                    class="participant-photo"
                                    src="{{ $participant->photo_url }}"
                                    alt="Foto {{ $participant->name }}"
                                >
                            </td>

                            <td>
                                <div class="participant-name">
                                    {{ $participant->name }}
                                </div>
                            </td>

                            <td>
                                <div class="participant-email">
                                    {{ $participant->email }}
                                </div>
                            </td>

                            <td>{{ $participant->phone ?: '-' }}</td>

                            <td>
                                <span class="enrollment-count">
                                    {{ $participant->enrollments_count }}
                                </span>
                            </td>

                            <td>
                                <div class="action-buttons">
                                    <a
                                        href="{{ route('participants.show', $participant->id) }}"
                                        class="btn-action"
                                    >
                                        Detail
                                    </a>

                                    <a
                                        href="{{ route('participants.edit', $participant->id) }}"
                                        class="btn-action"
                                    >
                                        Edit
                                    </a>

                                    @if (in_array(strtolower(auth()->user()->role ?? ''), ['admin', 'administrator']))
                                        <form
                                            action="{{ route('participants.destroy', $participant->id) }}"
                                            method="POST"
                                            class="delete-form"
                                            onsubmit="return confirm('Yakin ingin menghapus peserta ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn-action btn-delete">
                                                Delete
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-row">
                                Tidak ada peserta yang cocok dengan pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-area">
            {{ $participants->links() }}
        </div>
    </div>
</div>
@endsection