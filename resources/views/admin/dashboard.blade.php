@extends('layouts.app')

@section('title', 'Dashboard KursusKu')

@section('content')

@php
    $role = strtolower(trim(auth()->user()->role ?? ''));
    $isAdmin = in_array($role, ['admin', 'administrator'], true);
    $isStaff = in_array($role, ['admin', 'administrator', 'operator'], true);
@endphp

<style>
    .admin-page {
        background: #f4f6f8;
        min-height: 100vh;
        padding: 24px;
        color: #20252b;
    }

    .admin-content {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
    }

    .admin-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 20px;
    }

    .admin-heading h2 {
        font-size: 25px;
        font-weight: 700;
        margin: 0;
    }

    .admin-welcome {
        color: #777;
        font-size: 13px;
        line-height: 1.6;
        margin: 7px 0 0;
    }

    .admin-profile {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .admin-profile strong {
        display: block;
        font-size: 12px;
        text-transform: uppercase;
    }

    .admin-profile span {
        font-size: 13px;
    }

    .btn-logout {
        border: 1px solid #ddd;
        background: white;
        color: #dc2348;
        padding: 8px 14px;
        border-radius: 7px;
        font-size: 13px;
    }

    .btn-logout:hover {
        background: #fff0f3;
    }

    .dashboard-nav {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 22px;
    }

    .dashboard-nav a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: .2s;
    }

    .btn-nav-staff {
        background: #198754;
        color: white;
    }

    .btn-nav-staff:hover {
        background: #146c43;
        color: white;
    }

    .btn-nav-participants {
        background: white;
        color: #198754;
        border: 1px solid #198754;
    }

    .btn-nav-participants:hover {
        background: #eaf7ef;
        color: #146c43;
    }

    .admin-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }

    .stat-card {
        min-width: 0;
        background: white;
        border: 1px solid #eee;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, .03);
    }

    .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }

    .stat-title {
        color: #777;
        font-size: 12px;
        font-weight: bold;
    }

    .stat-icon {
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 10px;
        font-size: 17px;
    }

    .icon-course {
        background: #e4efff;
        color: #3478db;
    }

    .icon-participant {
        background: #d9f7e9;
        color: #159b70;
    }

    .icon-enrollment {
        background: #ffe3e8;
        color: #dc2348;
    }

    .stat-number {
        font-size: 30px;
        font-weight: bold;
        color: #20252b;
        margin-bottom: 5px;
    }

    .stat-description {
        color: #999;
        font-size: 12px;
        margin: 0;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr);
        gap: 18px;
    }

    .dashboard-panel {
        min-width: 0;
        background: white;
        border: 1px solid #eee;
        border-radius: 12px;
        padding: 20px;
    }

    .panel-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 18px;
    }

    .panel-heading h5 {
        font-size: 16px;
        font-weight: bold;
        margin: 0 0 5px;
    }

    .panel-heading p {
        font-size: 12px;
        color: #999;
        margin: 0;
    }

    .btn-manage {
        display: inline-block;
        background: #198754;
        color: white;
        padding: 9px 13px;
        text-decoration: none;
        border-radius: 7px;
        font-size: 12px;
        white-space: nowrap;
    }

    .btn-manage:hover {
        background: #146c43;
        color: white;
    }

    .quick-menu {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 0;
        border-bottom: 1px solid #eee;
        text-decoration: none;
        color: #333;
    }

    .quick-menu:last-child {
        border-bottom: none;
    }

    .quick-icon {
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        background: #eaf7ef;
        border-radius: 9px;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #198754;
    }

    .quick-menu strong {
        display: block;
        font-size: 13px;
        margin-bottom: 4px;
    }

    .quick-menu small {
        color: #999;
        font-size: 11px;
        line-height: 1.5;
    }

    .quick-menu:hover {
        color: #198754;
    }

    .admin-footer {
        margin-top: 22px;
        text-align: center;
        color: #999;
        font-size: 12px;
    }

    @media (max-width: 900px) {
        .admin-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .dashboard-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 576px) {
        .admin-page {
            padding: 14px;
        }

        .admin-heading h2 {
            font-size: 21px;
        }

        .admin-stats {
            grid-template-columns: 1fr;
        }

        .stat-card,
        .dashboard-panel {
            padding: 17px;
        }

        .admin-profile {
            width: 100%;
            justify-content: space-between;
        }

        .dashboard-nav a {
            flex: 1 1 100%;
        }
    }
</style>

<div class="admin-page">
    <div class="admin-content">

        {{-- HEADER DASHBOARD --}}
        <div class="admin-heading">
            <div>
                <h2>Dashboard KursusKu</h2>

                <p class="admin-welcome">
                    Selamat datang,
                    {{ auth()->user()->name }}.
                    Kelola sistem KursusKu melalui dashboard ini.
                </p>
            </div>

            <div class="admin-profile">
                <div>
                    <strong>{{ ucfirst($role) }}</strong>
                    <span class="text-muted">
                        {{ auth()->user()->name }}
                    </span>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout">
                        Logout
                    </button>
                </form>
            </div>
        </div>

        {{-- TOMBOL NAVIGASI DASHBOARD --}}
        <div class="dashboard-nav">

            @if ($isAdmin)
                <a href="{{ route('admin.users.index') }}"
                   class="btn-nav-staff">
                    <i class="fa-solid fa-user-gear"></i>
                    Akun Staf
                </a>
            @endif

            @if ($isStaff)
                <a href="{{ route('participants.index') }}"
                   class="btn-nav-participants">
                    <i class="fa-solid fa-users"></i>
                    Daftar Peserta
                </a>
            @endif

        </div>

        {{-- STATISTIK DASHBOARD --}}
        <div class="admin-stats">

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-title">TOTAL KURSUS</span>
                    <div class="stat-icon icon-course">
                        <i class="fa-solid fa-book"></i>
                    </div>
                </div>

                <div class="stat-number">
                    {{ $totalCourses ?? 0 }}
                </div>

                <p class="stat-description">
                    Seluruh kursus yang tersedia
                </p>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-title">TOTAL PESERTA</span>
                    <div class="stat-icon icon-participant">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>

                <div class="stat-number">
                    {{ $totalParticipants ?? 0 }}
                </div>

                <p class="stat-description">
                    Seluruh peserta terdaftar
                </p>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-title">TOTAL PENDAFTARAN</span>
                    <div class="stat-icon icon-enrollment">
                        <i class="fa-solid fa-file-circle-check"></i>
                    </div>
                </div>

                <div class="stat-number">
                    {{ $totalEnrollments ?? 0 }}
                </div>

                <p class="stat-description">
                    Seluruh data pendaftaran kursus
                </p>
            </div>

        </div>

        {{-- BAGIAN DASHBOARD --}}
        <div class="dashboard-grid">

            {{-- PANEL INFORMASI --}}
            <div class="dashboard-panel">
                <div class="panel-heading">
                    <div>
                        <h5>Selamat Datang di KursusKu</h5>
                        <p>Sistem informasi pengelolaan kursus online.</p>
                    </div>

                    <a href="{{ route('home') }}" class="btn-manage">
                        Lihat Situs Publik
                    </a>
                </div>

                <div>
                    <h5 style="font-size:15px; font-weight:bold;">
                        Dashboard {{ ucfirst($role) }}
                    </h5>

                    <p style="font-size:13px; color:#777; line-height:1.8;">
                        Melalui dashboard ini, kamu dapat mengakses
                        fitur pengelolaan kursus dan peserta sesuai
                        dengan hak akses akun.
                    </p>

                    <div style="
                        background:#eaf7ef;
                        border-left:4px solid #198754;
                        padding:14px;
                        border-radius:7px;
                        margin-top:18px;
                    ">
                        <strong style="font-size:13px;">
                            Informasi
                        </strong>

                        <p style="font-size:12px; color:#777; margin:7px 0 0;">
                            Gunakan tombol navigasi di bagian atas
                            untuk membuka halaman Akun Staf atau
                            Daftar Peserta.
                        </p>
                    </div>
                </div>
            </div>

            {{-- PANEL MENU CEPAT --}}
            <div class="dashboard-panel">
                <div class="panel-heading">
                    <div>
                        <h5>Menu Administrasi</h5>
                        <p>Akses fitur pengelolaan sistem.</p>
                    </div>
                </div>

                <a href="{{ route('courses.index') }}" class="quick-menu">
                    <div class="quick-icon">
                        <i class="fa-solid fa-book"></i>
                    </div>
                    <div>
                        <strong>Kelola Kursus</strong>
                        <small>Tambah dan kelola data kursus</small>
                    </div>
                </a>

                @if ($isAdmin)
                    <a href="{{ route('enrollments.index') }}" class="quick-menu">
                        <div class="quick-icon">
                            <i class="fa-solid fa-file-circle-check"></i>
                        </div>
                        <div>
                            <strong>Laporan Enrollment</strong>
                            <small>Lihat data pendaftaran peserta</small>
                        </div>
                    </a>

                    <a href="{{ route('profile') }}" class="quick-menu">
                        <div class="quick-icon">
                            <i class="fa-solid fa-user-gear"></i>
                        </div>
                        <div>
                            <strong>Edit Profil</strong>
                            <small>Kelola informasi akun administrator</small>
                        </div>
                    </a>
                @endif

                <a href="{{ route('home') }}" class="quick-menu">
                    <div class="quick-icon">
                        <i class="fa-solid fa-house"></i>
                    </div>
                    <div>
                        <strong>Situs Publik</strong>
                        <small>Kembali ke halaman utama KursusKu</small>
                    </div>
                </a>
            </div>

        </div>

        {{-- FOOTER --}}
        <div class="admin-footer">
            © {{ date('Y') }} KursusKu. All Rights Reserved.
        </div>

    </div>
</div>

@endsection