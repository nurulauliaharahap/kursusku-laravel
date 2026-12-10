@extends('layouts.app')

@section('title', 'Kelola Kursus')

@section('content')

@php
    $role = strtolower(trim(auth()->user()->role ?? ''));
    $isAdmin = in_array($role, ['admin', 'administrator'], true);
@endphp

<style>
    .course-page {
        background: #f3f8f5;
        padding: 25px;
        border-radius: 18px;
        min-height: 100vh;
        color: #263b32;
    }

    .course-page * {
        box-sizing: border-box;
    }

    /* HEADER */
    .course-header {
        position: relative;
        overflow: hidden;
        background: linear-gradient(120deg, #075c3d, #07845c, #20a675);
        color: white;
        padding: 35px;
        border-radius: 18px;
        margin-bottom: 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        box-shadow: 0 8px 22px rgba(8, 127, 91, .15);
    }

    .course-header::after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        border-radius: 50%;
        background: rgba(255,255,255,.08);
        right: 70px;
        top: -125px;
    }

    .header-content {
        position: relative;
        z-index: 1;
    }

    .header-label {
        display: inline-block;
        padding: 6px 12px;
        background: rgba(255,255,255,.15);
        border-radius: 30px;
        font-size: 12px;
        margin-bottom: 13px;
        letter-spacing: .5px;
    }

    .course-header h1 {
        font-size: 30px;
        font-weight: 750;
        margin: 0 0 10px;
        color: white;
    }

    .course-header p {
        margin: 0;
        font-size: 14px;
        color: #e0f5e9;
        line-height: 1.7;
    }

    .btn-add {
        position: relative;
        z-index: 1;
        background: white;
        color: #087f5b;
        padding: 13px 20px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 700;
        font-size: 14px;
        transition: .25s;
        box-shadow: 0 4px 12px rgba(0,0,0,.08);
    }

    .btn-add:hover {
        background: #e5f5ed;
        color: #065f46;
        transform: translateY(-2px);
    }

    /* NOTIFIKASI */
    .success-message {
        background: #e2f8e9;
        color: #166534;
        padding: 15px 18px;
        border-radius: 11px;
        margin-bottom: 22px;
        border-left: 5px solid #16a34a;
        font-size: 14px;
    }

    .error-message {
        background: #fee2e2;
        color: #991b1b;
        padding: 15px 18px;
        border-radius: 11px;
        margin-bottom: 22px;
        border-left: 5px solid #dc2626;
        font-size: 14px;
    }

    /* RINGKASAN */
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 25px;
    }

    .summary-card {
        background: white;
        padding: 22px;
        border-radius: 15px;
        box-shadow: 0 4px 16px rgba(20, 70, 40, .045);
        border: 1px solid #eaf1ec;
        display: flex;
        align-items: center;
        gap: 16px;
        transition: .25s;
    }

    .summary-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(20, 70, 40, .08);
    }

    .summary-icon {
        width: 52px;
        height: 52px;
        flex-shrink: 0;
        border-radius: 13px;
        display: grid;
        place-items: center;
        font-size: 25px;
        background: #e4f5eb;
    }

    .summary-card small {
        display: block;
        color: #718078;
        font-size: 12px;
        margin-bottom: 6px;
    }

    .summary-card h2 {
        color: #087f5b;
        font-size: 27px;
        font-weight: 750;
        margin: 0;
    }

    .summary-card p {
        color: #87938c;
        font-size: 11px;
        margin: 4px 0 0;
    }

    /* KARTU TABEL */
    .table-card {
        background: white;
        border-radius: 17px;
        padding: 25px;
        box-shadow: 0 5px 20px rgba(20, 70, 40, .045);
        border: 1px solid #eaf1ec;
    }

    .table-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }

    .table-heading h3 {
        color: #14532d;
        font-size: 21px;
        font-weight: 750;
        margin: 0 0 5px;
    }

    .table-heading p {
        color: #849087;
        font-size: 12px;
        margin: 0;
    }

    .data-label {
        background: #e5f5eb;
        color: #087f5b;
        padding: 8px 13px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
    }

    /* FILTER */
    .filter-box {
        background: #f5faf6;
        border: 1px solid #e1eee5;
        border-radius: 13px;
        padding: 16px;
        margin-bottom: 20px;
    }

    .filter-title {
        color: #42634f;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .filter-form {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .filter-form input,
    .filter-form select {
        min-height: 45px;
        padding: 11px 14px;
        border: 1px solid #d6e2d9;
        border-radius: 9px;
        font-size: 13px;
        background: white;
        color: #374151;
        outline: none;
        transition: .2s;
    }

    .filter-form input {
        flex: 1;
        min-width: 200px;
    }

    .filter-form select {
        min-width: 155px;
        cursor: pointer;
    }

    .filter-form input:focus,
    .filter-form select:focus {
        border-color: #20a675;
        box-shadow: 0 0 0 3px rgba(32,166,117,.10);
    }

    .btn-search {
        min-height: 45px;
        background: #087f5b;
        color: white;
        padding: 11px 21px;
        border: none;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .btn-search:hover {
        background: #065f46;
    }

    .btn-reset {
        min-height: 45px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #e8edf0;
        color: #475569;
        padding: 11px 17px;
        border-radius: 9px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        transition: .2s;
    }

    .btn-reset:hover {
        background: #dce4e8;
        color: #334155;
    }

    /* INFORMASI DATA */
    .result-info {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
        color: #78877e;
        font-size: 12px;
        margin: 18px 0 13px;
    }

    /* TABEL */
    .table-responsive {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e8efe9;
        border-radius: 12px;
    }

    .course-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        min-width: 1120px;
    }

    .course-table th {
        background: #e7f5eb;
        color: #166534;
        padding: 16px 14px;
        text-align: left;
        font-size: 12px;
        font-weight: 750;
        white-space: nowrap;
        border-bottom: 1px solid #d8eadd;
    }

    .course-table td {
        padding: 13px 14px;
        border-bottom: 1px solid #edf2ee;
        color: #44534a;
        font-size: 13px;
        vertical-align: middle;
    }

    .course-table tbody tr:nth-child(even) {
        background: #fbfdfb;
    }

    .course-table tbody tr {
        transition: .2s;
    }

    .course-table tbody tr:hover {
        background: #f0faf3;
    }

    .course-table tbody tr:last-child td {
        border-bottom: none;
    }

    .number-cell {
        color: #89958d;
        font-weight: 600;
    }

    /* FOTO / ICON KURSUS */
    .course-image {
        width: 55px;
        height: 55px;
        object-fit: cover;
        display: block;
        border-radius: 12px;
        border: 2px solid #dcefe2;
        background: #e7f5eb;
    }

    .course-image-placeholder {
        width: 55px;
        height: 55px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: linear-gradient(135deg, #087f5b, #20a675);
        color: white;
        font-size: 23px;
        font-weight: 800;
        border: 2px solid #dcefe2;
    }

    .course-code {
        display: inline-block;
        background: #eef7f0;
        color: #166534;
        padding: 6px 9px;
        border-radius: 6px;
        font-weight: 750;
        font-size: 11px;
        white-space: nowrap;
    }

    .course-name {
        color: #263b32;
        font-weight: 700;
    }

    .course-fee {
        color: #087f5b;
        font-weight: 700;
        white-space: nowrap;
    }

    /* STATUS */
    .status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 750;
        white-space: nowrap;
    }

    .status::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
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

    /* TOMBOL AKSI */
    .action-buttons {
        display: flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }

    .btn-detail,
    .btn-edit,
    .btn-delete {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: white;
        padding: 8px 12px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 11px;
        font-weight: 750;
        border: none;
        cursor: pointer;
        transition: .2s;
    }

    .btn-detail {
        background: #15803d;
    }

    .btn-detail:hover {
        background: #14532d;
        color: white;
    }

    .btn-edit {
        background: #2563eb;
    }

    .btn-edit:hover {
        background: #1d4ed8;
        color: white;
    }

    .btn-delete {
        background: #dc2626;
    }

    .btn-delete:hover {
        background: #b91c1c;
    }

    .action-form {
        display: inline-flex;
        margin: 0;
    }

    /* DATA KOSONG */
    .empty-message {
        text-align: center;
        padding: 45px 20px !important;
        color: #78877e !important;
        line-height: 1.8;
    }

    .empty-icon {
        display: block;
        font-size: 35px;
        margin-bottom: 10px;
    }

    /* TOTAL DATA */
    .total-info {
        background: #edf8f0;
        color: #166534;
        padding: 15px 18px;
        border-radius: 10px;
        margin-top: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        font-size: 13px;
        font-weight: 700;
    }

    /* PAGINATION */
    .pagination-wrapper {
        margin-top: 22px;
        overflow-x: auto;
    }

    .pagination-wrapper nav {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .pagination-wrapper nav svg {
        width: 16px !important;
        height: 16px !important;
        max-width: 16px !important;
        max-height: 16px !important;
    }

    .pagination-wrapper nav a,
    .pagination-wrapper nav span {
        font-size: 12px;
    }

    .pagination-wrapper nav a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 36px;
        padding: 7px 12px;
        border: 1px solid #d1e5d7;
        border-radius: 7px;
        color: #087f5b;
        text-decoration: none;
        background: white;
    }

    .pagination-wrapper nav a:hover {
        background: #e8f5ed;
        color: #065f46;
    }

    .pagination-wrapper nav span[aria-current="page"] span {
        background: #087f5b;
        color: white;
        border-color: #087f5b;
        border-radius: 7px;
    }

    /* FOOTER */
    .course-footer {
        text-align: center;
        color: #94a39a;
        font-size: 11px;
        margin-top: 25px;
        padding: 10px;
    }

    /* RESPONSIVE */
    @media (max-width: 900px) {
        .summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .course-page {
            padding: 13px;
        }

        .course-header {
            padding: 24px 20px;
        }

        .course-header h1 {
            font-size: 24px;
        }

        .summary-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .table-card {
            padding: 16px;
        }

        .filter-form {
            flex-direction: column;
            align-items: stretch;
        }

        .filter-form input,
        .filter-form select {
            width: 100%;
            min-width: 100%;
        }

        .btn-search,
        .btn-reset {
            width: 100%;
        }

        .table-heading h3 {
            font-size: 19px;
        }
    }
</style>

<div class="course-page">

    {{-- HEADER --}}
    <div class="course-header">
        <div class="header-content">
            <span class="header-label">SISTEM INFORMASI KURSUS</span>

            <h1>Kelola KursusKu</h1>

            <p>
                Kelola dan pantau seluruh informasi kursus
                dengan mudah, cepat, dan terorganisir.
            </p>
        </div>

        @if($isAdmin)
            <a href="{{ route('courses.create') }}" class="btn-add">
                + Tambah Kursus
            </a>
        @endif
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="success-message">
            ✓ &nbsp; {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="error-message">
            {{ session('error') }}
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="summary-grid">

        <div class="summary-card">
            <div class="summary-icon">📚</div>
            <div>
                <small>Total Kursus Terdaftar</small>
                <h2>{{ $courses->total() }}</h2>
                <p>Seluruh data kursus</p>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon">📖</div>
            <div>
                <small>Data Halaman Ini</small>
                <h2>{{ $courses->count() }}</h2>
                <p>Kursus yang sedang ditampilkan</p>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon">👤</div>
            <div>
                <small>Hak Akses</small>
                <h2 style="font-size:21px;">
                    {{ $isAdmin ? 'Administrator' : 'Operator' }}
                </h2>
                <p>Pengelolaan informasi kursus</p>
            </div>
        </div>

    </div>

    {{-- TABEL KURSUS --}}
    <div class="table-card">

        <div class="table-heading">
            <div>
                <h3>Daftar Kursus</h3>
                <p>Informasi seluruh kursus yang tersedia di KursusKu.</p>
            </div>

            <span class="data-label">
                {{ $courses->total() }} Total Data
            </span>
        </div>

        {{-- PENCARIAN DAN FILTER --}}
        <div class="filter-box">

            <div class="filter-title">
                🔎 &nbsp; PENCARIAN DAN FILTER DATA
            </div>

            <form action="{{ route('courses.index') }}"
                  method="GET"
                  class="filter-form">

                <input
                    type="text"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari kode atau nama kursus..."
                >

                <select name="status">
                    <option value="">Semua Status</option>

                    <option value="open"
                        {{ $status == 'open' ? 'selected' : '' }}>
                        Open
                    </option>

                    <option value="closed"
                        {{ $status == 'closed' ? 'selected' : '' }}>
                        Closed
                    </option>

                    <option value="draft"
                        {{ $status == 'draft' ? 'selected' : '' }}>
                        Draft
                    </option>
                </select>

                <button type="submit" class="btn-search">
                    Cari Data
                </button>

                <a href="{{ route('courses.index') }}" class="btn-reset">
                    Reset
                </a>

            </form>
        </div>

        {{-- INFORMASI HASIL --}}
        <div class="result-info">
            <span>
                Menampilkan {{ $courses->count() }} data pada halaman ini
                dari total {{ $courses->total() }} kursus.
            </span>

            <span>Data KursusKu</span>
        </div>

        {{-- TABEL --}}
        <div class="table-responsive">

            <table class="course-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Icon</th>
                        <th>Kode</th>
                        <th>Nama Kursus</th>
                        <th>Biaya</th>
                        <th>Kuota</th>
                        <th>Tanggal Mulai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($courses as $course)

                        <tr>

                            <td class="number-cell">
                                {{ $courses->firstItem() + $loop->index }}
                            </td>

                            {{-- FOTO / ICON KURSUS --}}
                            <td>
                                @if($course->cover_image)
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::url($course->cover_image) }}"
                                        alt="Icon {{ $course->name }}"
                                        class="course-image"
                                        loading="lazy"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                    >

                                    <div class="course-image-placeholder"
                                         style="display:none;">
                                        {{ strtoupper(substr($course->name ?? 'K', 0, 1)) }}
                                    </div>
                                @else
                                    <div class="course-image-placeholder">
                                        {{ strtoupper(substr($course->name ?? 'K', 0, 1)) }}
                                    </div>
                                @endif
                            </td>

                            <td>
                                <span class="course-code">
                                    {{ $course->code }}
                                </span>
                            </td>

                            <td>
                                <span class="course-name">
                                    {{ $course->name }}
                                </span>
                            </td>

                            <td>
                                <span class="course-fee">
                                    Rp {{ number_format($course->fee, 0, ',', '.') }}
                                </span>
                            </td>

                            <td>
                                {{ $course->quota }} peserta
                            </td>

                            <td>
                                {{ $course->start_date
                                    ? \Carbon\Carbon::parse($course->start_date)->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td>
                                <span class="status status-{{ $course->status }}">
                                    {{ ucfirst($course->status) }}
                                </span>
                            </td>

                            <td>
                                <div class="action-buttons">

                                    {{-- DETAIL: ADMIN DAN OPERATOR --}}
                                    <a href="{{ route('courses.show', $course->id) }}"
                                       class="btn-detail">
                                        Detail
                                    </a>

                                    {{-- EDIT: ADMIN DAN OPERATOR --}}
                                    <a href="{{ route('courses.edit', $course->id) }}"
                                       class="btn-edit">
                                        Edit
                                    </a>

                                    {{-- HAPUS: ADMIN SAJA --}}
                                    @if($isAdmin)

                                        <form action="{{ route('courses.destroy', $course) }}"
                                              method="POST"
                                              class="action-form"
                                              onsubmit="return confirm('Apakah kamu yakin ingin menghapus kursus ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn-delete">
                                                Hapus
                                            </button>

                                        </form>

                                    @endif

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="empty-message">
                                <span class="empty-icon">📂</span>

                                <strong>Data Kursus Tidak Ditemukan</strong>

                                <br>

                                Silakan periksa kembali kata kunci
                                atau pilihan status yang digunakan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- TOTAL DATA --}}
        <div class="total-info">
            <span>📊 Total Seluruh Kursus</span>
            <span>{{ $courses->total() }} Data Kursus</span>
        </div>

        {{-- PAGINATION --}}
        <div class="pagination-wrapper">
            {{ $courses->links() }}
        </div>

    </div>

    {{-- FOOTER --}}
    <div class="course-footer">
        © {{ date('Y') }} KursusKu. Sistem Informasi Pengelolaan Kursus.
    </div>

</div>

@endsection