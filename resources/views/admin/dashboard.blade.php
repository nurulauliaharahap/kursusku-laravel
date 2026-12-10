@extends('layouts.app')

@section('title', 'Advanced Analytics Dashboard - KursusKu')

@section('content')

@php
    $role = strtolower(trim(auth()->user()->role ?? ''));

    $isAdmin = in_array($role, ['admin', 'administrator'], true);
    $isStaff = in_array($role, ['admin', 'administrator', 'operator'], true);

    $currentUser = $currentUser ?? auth()->user();
@endphp

<style>
    /* =====================================
       DASHBOARD COMPACT
    ===================================== */

    .admin-page {
        background: #f4f7f5;
        min-height: 100vh;
        padding: 12px;
        color: #20252b;
    }

    .admin-content {
        width: 100%;
        max-width: 1250px;
        margin: 0 auto;
    }

    .admin-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 12px;
    }

    .admin-heading h2 {
        font-size: 19px;
        font-weight: 700;
        margin: 0;
    }

    .admin-welcome {
        color: #777;
        font-size: 10px;
        line-height: 1.5;
        margin: 4px 0 0;
    }

    .admin-profile {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .admin-profile strong {
        display: block;
        font-size: 10px;
        text-transform: uppercase;
    }

    .admin-profile span {
        font-size: 10px;
    }

    .btn-logout {
        border: 1px solid #ddd;
        background: white;
        color: #dc2348;
        padding: 6px 10px;
        border-radius: 7px;
        font-size: 10px;
        cursor: pointer;
    }

    .btn-logout:hover {
        background: #fff0f3;
    }

    /* NAVIGASI */

    .dashboard-nav {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
        margin-bottom: 12px;
    }

    .dashboard-nav a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 7px 11px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 10px;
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

    /* JUDUL SECTION */

    .section-title {
        font-size: 14px;
        font-weight: 700;
        margin: 15px 0 7px;
        color: #26352c;
    }

    .section-subtitle {
        font-size: 10px;
        color: #999;
        margin-top: -3px;
        margin-bottom: 10px;
    }

    /* KPI */

    .admin-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 12px;
    }

    .stat-card {
        min-width: 0;
        background: white;
        border: 1px solid #e9eee9;
        border-radius: 9px;
        padding: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,.03);
        transition: .2s;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,.05);
    }

    .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-bottom: 7px;
    }

    .stat-title {
        color: #777;
        font-size: 10px;
        font-weight: bold;
    }

    .stat-icon {
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 7px;
        font-size: 13px;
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

    .icon-user {
        background: #eee7ff;
        color: #7650c9;
    }

    .icon-active {
        background: #fff2d9;
        color: #d28a17;
    }

    .icon-month {
        background: #dff4f4;
        color: #168b91;
    }

    .stat-number {
        font-size: 21px;
        font-weight: bold;
        color: #20252b;
        margin-bottom: 2px;
        overflow-wrap: anywhere;
    }

    .stat-description {
        color: #999;
        font-size: 10px;
        margin: 0;
    }

    .revenue-kpi {
        color: #198754;
        font-size: 19px;
        line-height: 1.5;
    }

    /* PANEL */

    .dashboard-panel {
        min-width: 0;
        background: white;
        border: 1px solid #e9eee9;
        border-radius: 9px;
        padding: 13px;
        box-shadow: 0 2px 8px rgba(0,0,0,.03);
    }

    .panel-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 10px;
    }

    .panel-heading h5 {
        font-size: 13px;
        font-weight: bold;
        margin: 0 0 3px;
    }

    .panel-heading p {
        font-size: 10px;
        color: #999;
        margin: 0;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 12px;
    }

    /* GRAFIK */

    .chart-container {
        position: relative;
        width: 100%;
        height: 210px;
    }

    .chart-container.large {
        height: 235px;
    }

    .chart-note {
        color: #999;
        font-size: 9px;
        line-height: 1.5;
        margin-top: 7px;
    }

    /* MENU CEPAT */

    .quick-menu {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 9px 0;
        border-bottom: 1px solid #eee;
        text-decoration: none;
        color: #333;
    }

    .quick-menu:last-child {
        border-bottom: none;
    }

    .quick-icon {
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        background: #eaf7ef;
        border-radius: 7px;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #198754;
        font-size: 12px;
    }

    .quick-menu strong {
        display: block;
        font-size: 11px;
        margin-bottom: 2px;
    }

    .quick-menu small {
        color: #999;
        font-size: 9px;
        line-height: 1.5;
    }

    .quick-menu:hover {
        color: #198754;
    }

    /* INFORMASI */

    .analytics-info {
        background: #eaf7ef;
        border-left: 3px solid #198754;
        padding: 9px;
        border-radius: 6px;
        margin-top: 9px;
    }

    .analytics-info strong {
        font-size: 11px;
    }

    .analytics-info p {
        font-size: 10px;
        color: #777;
        margin: 4px 0 0;
        line-height: 1.6;
    }

    /* TABEL AKTIVITAS */

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .activity-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 10px;
        min-width: 580px;
    }

    .activity-table th {
        text-align: left;
        background: #f5f8f6;
        color: #526158;
        padding: 8px;
        font-weight: 700;
        white-space: nowrap;
    }

    .activity-table td {
        padding: 8px;
        border-bottom: 1px solid #edf0ed;
        vertical-align: middle;
    }

    .activity-table tbody tr:hover {
        background: #f9fcfa;
    }

    .activity-badge {
        display: inline-block;
        padding: 4px 7px;
        border-radius: 20px;
        background: #eaf7ef;
        color: #198754;
        font-size: 9px;
        font-weight: 700;
    }

    .empty-data {
        text-align: center;
        color: #999;
        padding: 20px !important;
    }

    /* PROFIL */

    .account-card {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 0;
    }

    .account-avatar {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eaf7ef;
        color: #198754;
        border-radius: 50%;
        font-size: 19px;
        font-weight: 700;
    }

    .account-name {
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .account-role {
        color: #198754;
        font-size: 9px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .account-details {
        margin-top: 8px;
        border-top: 1px solid #eee;
    }

    .account-detail {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 7px 0;
        border-bottom: 1px solid #eee;
        font-size: 10px;
    }

    .account-detail span:first-child {
        color: #999;
    }

    .account-detail span:last-child {
        font-weight: 600;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .profile-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 10px;
        padding: 7px 10px;
        background: #198754;
        color: white;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 600;
        text-decoration: none;
    }

    .profile-link:hover {
        background: #146c43;
        color: white;
    }

    .admin-footer {
        margin-top: 12px;
        text-align: center;
        color: #999;
        font-size: 10px;
    }

    /* RESPONSIVE */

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
            padding: 9px;
        }

        .admin-heading h2 {
            font-size: 17px;
        }

        .admin-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .dashboard-grid {
            grid-template-columns: 1fr;
        }

        .admin-profile {
            width: 100%;
            justify-content: space-between;
        }

        .dashboard-nav a {
            flex: 1 1 100%;
        }

        .chart-container {
            height: 190px;
        }

        .chart-container.large {
            height: 210px;
        }
    }
</style>

<div class="admin-page">
<div class="admin-content">

    {{-- HEADER --}}

    <div class="admin-heading">
        <div>
            <h2>Advanced Analytics Dashboard</h2>
            <p class="admin-welcome">
                Selamat datang, {{ $currentUser->name }}.
                Pantau perkembangan sistem KursusKu melalui data analitik.
            </p>
        </div>

        <div class="admin-profile">
            <div>
                <strong>{{ ucfirst($role) }}</strong>
                <span class="text-muted">{{ $currentUser->name }}</span>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Logout
                </button>
            </form>
        </div>
    </div>

    {{-- NAVIGASI --}}

    <div class="dashboard-nav">
        @if ($isAdmin)
            <a href="{{ route('admin.users.index') }}" class="btn-nav-staff">
                <i class="fa-solid fa-user-gear"></i>
                Akun Staf
            </a>
        @endif

        @if ($isStaff)
            <a href="{{ route('participants.index') }}" class="btn-nav-participants">
                <i class="fa-solid fa-users"></i>
                Daftar Peserta
            </a>
        @endif
    </div>

    {{-- RINGKASAN SISTEM --}}

    <h4 class="section-title">Ringkasan Sistem</h4>
    <p class="section-subtitle">Statistik utama berdasarkan database KursusKu.</p>

    <div class="admin-stats">

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-title">TOTAL KURSUS</span>
                <div class="stat-icon icon-course">
                    <i class="fa-solid fa-book"></i>
                </div>
            </div>
            <div class="stat-number">{{ number_format($totalCourses ?? 0) }}</div>
            <p class="stat-description">Seluruh kursus yang tersedia</p>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-title">TOTAL PESERTA</span>
                <div class="stat-icon icon-participant">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>
            <div class="stat-number">{{ number_format($totalParticipants ?? 0) }}</div>
            <p class="stat-description">Seluruh peserta terdaftar</p>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-title">TOTAL ENROLLMENT</span>
                <div class="stat-icon icon-enrollment">
                    <i class="fa-solid fa-file-circle-check"></i>
                </div>
            </div>
            <div class="stat-number">{{ number_format($totalEnrollments ?? 0) }}</div>
            <p class="stat-description">Seluruh pendaftaran kursus</p>
        </div>

    </div>

    {{-- KPI TAMBAHAN --}}

    <h4 class="section-title">KPI Tambahan</h4>
    <p class="section-subtitle">Indikator tambahan untuk memantau kinerja sistem.</p>

    <div class="admin-stats">

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-title">TOTAL PENGGUNA</span>
                <div class="stat-icon icon-user">
                    <i class="fa-solid fa-user-group"></i>
                </div>
            </div>
            <div class="stat-number">{{ number_format($totalUsersKpi ?? 0) }}</div>
            <p class="stat-description">Seluruh akun pengguna sistem</p>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-title">KURSUS AKTIF</span>
                <div class="stat-icon icon-active">
                    <i class="fa-solid fa-book-open"></i>
                </div>
            </div>
            <div class="stat-number">{{ number_format($activeCourses ?? 0) }}</div>
            <p class="stat-description">Kursus dengan status Open</p>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-title">ENROLLMENT BULAN INI</span>
                <div class="stat-icon icon-month">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
            </div>
            <div class="stat-number">{{ number_format($enrollmentsThisMonth ?? 0) }}</div>
            <p class="stat-description">Pendaftaran sejak awal bulan</p>
        </div>

    </div>

    {{-- ESTIMASI PENDAPATAN --}}

    <div class="dashboard-panel" style="margin-bottom:12px;">
        <div class="stat-top">
            <div>
                <span class="stat-title">TOTAL ESTIMASI PENDAPATAN</span>
                <div class="stat-number revenue-kpi">
                    Rp {{ number_format($totalEstimatedRevenue ?? 0, 0, ',', '.') }}
                </div>
                <p class="stat-description">
                    Estimasi berdasarkan biaya kursus dikalikan jumlah enrollment.
                </p>
            </div>

            <div class="stat-icon icon-participant">
                <i class="fa-solid fa-wallet"></i>
            </div>
        </div>
    </div>

    {{-- ANALYTICS --}}

    <h4 class="section-title">Analisis Data KursusKu</h4>
    <p class="section-subtitle">
        Visualisasi data kursus, pendaftaran, okupansi, dan pendapatan.
    </p>

    <div class="dashboard-grid">

        <div class="dashboard-panel">
            <div class="panel-heading">
                <div>
                    <h5><i class="fa-solid fa-chart-column text-success"></i> Enrollment per Course</h5>
                    <p>Jumlah pendaftaran pada setiap kursus.</p>
                </div>
            </div>
            <div class="chart-container">
                <canvas id="courseEnrollmentChart"></canvas>
            </div>
            <p class="chart-note">Jumlah peserta yang mendaftar pada setiap kursus.</p>
        </div>

        <div class="dashboard-panel">
            <div class="panel-heading">
                <div>
                    <h5><i class="fa-solid fa-chart-line text-success"></i> Trend Enrollment</h5>
                    <p>Perkembangan pendaftaran enam bulan terakhir.</p>
                </div>
            </div>
            <div class="chart-container">
                <canvas id="enrollmentTrendChart"></canvas>
            </div>
            <p class="chart-note">Perubahan jumlah pendaftaran dari bulan ke bulan.</p>
        </div>

        <div class="dashboard-panel">
            <div class="panel-heading">
                <div>
                    <h5><i class="fa-solid fa-chart-pie text-success"></i> Statistik Status Kursus</h5>
                    <p>Perbandingan kursus berdasarkan status.</p>
                </div>
            </div>
            <div class="chart-container">
                <canvas id="courseStatusChart"></canvas>
            </div>
            <p class="chart-note">Jumlah kursus Open, Draft, dan Closed.</p>
        </div>

        <div class="dashboard-panel">
            <div class="panel-heading">
                <div>
                    <h5><i class="fa-solid fa-users-viewfinder text-success"></i> Okupansi Kursus</h5>
                    <p>Perbandingan kuota terisi dan sisa kuota.</p>
                </div>
            </div>
            <div class="chart-container large">
                <canvas id="occupancyChart"></canvas>
            </div>
            <p class="chart-note">Hijau menunjukkan kuota terisi, abu-abu menunjukkan sisa kuota.</p>
        </div>

        <div class="dashboard-panel">
            <div class="panel-heading">
                <div>
                    <h5><i class="fa-solid fa-money-bill-trend-up text-success"></i> Estimasi Pendapatan per Kursus</h5>
                    <p>Perkiraan pendapatan berdasarkan jumlah enrollment.</p>
                </div>
            </div>
            <div class="chart-container large">
                <canvas id="revenueChart"></canvas>
            </div>
            <p class="chart-note">Biaya kursus dikalikan jumlah pendaftaran.</p>
        </div>

        <div class="dashboard-panel">
            <div class="panel-heading">
                <div>
                    <h5><i class="fa-solid fa-trophy text-success"></i> Top 5 Kursus</h5>
                    <p>Lima kursus dengan pendaftaran terbanyak.</p>
                </div>
            </div>
            <div class="chart-container large">
                <canvas id="topCoursesChart"></canvas>
            </div>
            <p class="chart-note">Kursus dengan jumlah enrollment terbanyak.</p>
        </div>

    </div>

    {{-- AKTIVITAS ADMIN --}}

    <h4 class="section-title">Aktivitas Admin dan Operator Terbaru</h4>
    <p class="section-subtitle">Riwayat aktivitas yang tersimpan di tabel Activity Logs.</p>

    <div class="dashboard-panel" style="margin-bottom:12px;">

        <div class="panel-heading">
            <div>
                <h5><i class="fa-solid fa-clock-rotate-left text-success"></i> Recent Activity Logs</h5>
                <p>Delapan aktivitas terakhir dalam sistem KursusKu.</p>
            </div>

            @if ($isAdmin)
                <a href="{{ route('admin.activity-logs.index') }}"
                   class="btn-nav-participants"
                   style="padding:7px 10px;border-radius:7px;text-decoration:none;font-size:10px;">
                    Lihat Semua
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            @endif
        </div>

        <div class="table-responsive">
            <table class="activity-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pengguna</th>
                        <th>Role</th>
                        <th>Aktivitas</th>
                        <th>Modul</th>
                        <th>Keterangan</th>
                        <th>Waktu</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse (($recentActivityLogs ?? collect()) as $index => $log)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <strong>
                                    {{ $log->user_name ?? optional($log->user)->name ?? 'Pengguna tidak tersedia' }}
                                </strong>
                            </td>
                            <td>{{ ucfirst($log->role ?? '-') }}</td>
                            <td><span class="activity-badge">{{ $log->action ?? '-' }}</span></td>
                            <td>{{ $log->module ?? '-' }}</td>
                            <td>{{ $log->description ?? '-' }}</td>
                            <td>
                                {{ optional($log->created_at)->format('d/m/Y H:i') ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-data">
                                <i class="fa-solid fa-clock"></i>
                                Belum ada aktivitas yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- INFORMASI DAN PROFIL --}}

    <div class="dashboard-grid">

        <div class="dashboard-panel">
            <div class="panel-heading">
                <div>
                    <h5><i class="fa-solid fa-circle-info text-success"></i> Informasi Analytics</h5>
                    <p>Penjelasan data dashboard.</p>
                </div>
            </div>

            <div class="analytics-info">
                <strong>Informasi Dashboard</strong>
                <p>
                    Seluruh KPI dan grafik mengambil data dari database KursusKu.
                    Perubahan data akan diperbarui ketika dashboard dibuka kembali.
                </p>
            </div>

            <div class="analytics-info">
                <strong>Informasi Estimasi Pendapatan</strong>
                <p>
                    Estimasi merupakan biaya kursus dikalikan jumlah enrollment,
                    bukan bukti pembayaran yang sudah diterima.
                </p>
            </div>

            <div class="analytics-info">
                <strong>Informasi Okupansi</strong>
                <p>
                    Okupansi menunjukkan jumlah pendaftaran dibandingkan kuota kursus.
                </p>
            </div>
        </div>

        <div class="dashboard-panel">
            <div class="panel-heading">
                <div>
                    <h5><i class="fa-solid fa-user-circle text-success"></i> Profil Akun Saya</h5>
                    <p>Informasi akun yang sedang digunakan.</p>
                </div>
            </div>

            <div class="account-card">
                <div class="account-avatar">
                    {{ strtoupper(substr($currentUser->name ?? 'U', 0, 1)) }}
                </div>

                <div>
                    <div class="account-name">{{ $currentUser->name ?? '-' }}</div>
                    <div class="account-role">{{ ucfirst($currentUser->role ?? 'Pengguna') }}</div>
                </div>
            </div>

            <div class="account-details">

                <div class="account-detail">
                    <span>Nama Lengkap</span>
                    <span>{{ $currentUser->name ?? '-' }}</span>
                </div>

                <div class="account-detail">
                    <span>Username</span>
                    <span>{{ $currentUser->username ?? '-' }}</span>
                </div>

                <div class="account-detail">
                    <span>Email</span>
                    <span>{{ $currentUser->email ?? '-' }}</span>
                </div>

                <div class="account-detail">
                    <span>Nomor Telepon</span>
                    <span>{{ $currentUser->phone ?? '-' }}</span>
                </div>

                <div class="account-detail">
                    <span>Jabatan</span>
                    <span>{{ $currentUser->position ?? ucfirst($currentUser->role ?? '-') }}</span>
                </div>

                <div class="account-detail">
                    <span>Status Akun</span>
                    <span>{{ ucfirst($currentUser->status ?? '-') }}</span>
                </div>

                <div class="account-detail">
                    <span>Login Terakhir</span>
                    <span>
                        {{ $currentUser->last_login_at
                            ? \Carbon\Carbon::parse($currentUser->last_login_at)->format('d/m/Y H:i')
                            : 'Belum tersedia' }}
                    </span>
                </div>

            </div>

            @if ($isAdmin)
                <a href="{{ route('profile') }}" class="profile-link">
                    <i class="fa-solid fa-user-pen"></i>
                    Edit Profil Akun
                </a>
            @endif
        </div>

    </div>

    {{-- MENU ADMINISTRASI --}}

    <h4 class="section-title">Menu Administrasi</h4>
    <p class="section-subtitle">Akses cepat untuk pengelolaan sistem KursusKu.</p>

    <div class="dashboard-panel">

        <a href="{{ route('courses.index') }}" class="quick-menu">
            <div class="quick-icon"><i class="fa-solid fa-book"></i></div>
            <div>
                <strong>Kelola Kursus</strong>
                <small>Melihat dan mengelola data kursus.</small>
            </div>
        </a>

        @if ($isAdmin)

            <a href="{{ route('enrollments.index') }}" class="quick-menu">
                <div class="quick-icon"><i class="fa-solid fa-file-circle-check"></i></div>
                <div>
                    <strong>Laporan Enrollment</strong>
                    <small>Melihat data pendaftaran peserta.</small>
                </div>
            </a>

            <a href="{{ route('admin.users.index') }}" class="quick-menu">
                <div class="quick-icon"><i class="fa-solid fa-user-gear"></i></div>
                <div>
                    <strong>Manajemen Akun Staf</strong>
                    <small>Mengelola akun Admin dan Operator.</small>
                </div>
            </a>

            <a href="{{ route('admin.activity-logs.index') }}" class="quick-menu">
                <div class="quick-icon"><i class="fa-solid fa-clock-rotate-left"></i></div>
                <div>
                    <strong>Audit Log Aktivitas</strong>
                    <small>Melihat riwayat aktivitas pengguna.</small>
                </div>
            </a>

            <a href="{{ route('profile') }}" class="quick-menu">
                <div class="quick-icon"><i class="fa-solid fa-user-pen"></i></div>
                <div>
                    <strong>Edit Profil</strong>
                    <small>Mengelola informasi akun administrator.</small>
                </div>
            </a>

        @endif

        <a href="{{ route('home') }}" class="quick-menu">
            <div class="quick-icon"><i class="fa-solid fa-house"></i></div>
            <div>
                <strong>Situs Publik</strong>
                <small>Kembali ke halaman utama KursusKu.</small>
            </div>
        </a>

    </div>

    {{-- FOOTER --}}

    <div class="admin-footer">
        © {{ date('Y') }} KursusKu. All Rights Reserved.
    </div>

</div>
</div>

{{-- CHART.JS --}}

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const courseLabels = @json($courseLabels ?? []);
    const courseData = @json($courseEnrollmentData ?? []);

    const trendLabels = @json($trendLabels ?? []);
    const trendData = @json($trendEnrollmentData ?? []);

    const statusLabels = @json($courseStatusLabels ?? []);
    const statusData = @json($courseStatusData ?? []);

    const occupancyLabels = @json($occupancyLabels ?? []);
    const occupancyFilled = @json($occupancyFilledData ?? []);
    const occupancyRemaining = @json($occupancyRemainingData ?? []);

    const revenueLabels = @json($revenueLabels ?? []);
    const revenueData = @json($revenueData ?? []);

    const topCourseLabels = @json($topCourseLabels ?? []);
    const topCourseData = @json($topCourseData ?? []);

    const rupiah = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    });

    Chart.defaults.font.family = 'Arial, sans-serif';
    Chart.defaults.font.size = 10;
    Chart.defaults.color = '#777';

    const commonOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    usePointStyle: true,
                    padding: 12,
                    boxWidth: 8
                }
            },
            tooltip: {
                backgroundColor: '#26352c',
                padding: 9,
                cornerRadius: 6
            }
        }
    };

    const axisOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    usePointStyle: true,
                    padding: 12,
                    boxWidth: 8
                }
            },
            tooltip: {
                backgroundColor: '#26352c',
                padding: 9,
                cornerRadius: 6
            }
        },
        scales: {
            x: {
                grid: { display: false },
                border: { display: false }
            },
            y: {
                beginAtZero: true,
                ticks: { precision: 0 },
                grid: { color: '#edf1ee' },
                border: { display: false }
            }
        }
    };

    // GRAFIK 1: ENROLLMENT PER COURSE

    const courseCanvas = document.getElementById('courseEnrollmentChart');

    if (courseCanvas) {
        new Chart(courseCanvas, {
            type: 'bar',
            data: {
                labels: courseLabels,
                datasets: [{
                    label: 'Jumlah Enrollment',
                    data: courseData,
                    backgroundColor: '#198754',
                    borderRadius: 6,
                    borderSkipped: false,
                    maxBarThickness: 35
                }]
            },
            options: axisOptions
        });
    }

    // GRAFIK 2: TREND ENROLLMENT

    const trendCanvas = document.getElementById('enrollmentTrendChart');

    if (trendCanvas) {
        new Chart(trendCanvas, {
            type: 'line',
            data: {
                labels: trendLabels,
                datasets: [{
                    label: 'Jumlah Enrollment',
                    data: trendData,
                    borderColor: '#198754',
                    backgroundColor: 'rgba(25,135,84,0.13)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#198754',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2
                }]
            },
            options: axisOptions
        });
    }

    // GRAFIK 3: STATUS KURSUS

    const statusCanvas = document.getElementById('courseStatusChart');

    if (statusCanvas) {
        new Chart(statusCanvas, {
            type: 'doughnut',
            data: {
                labels: statusLabels,
                datasets: [{
                    label: 'Jumlah Kursus',
                    data: statusData,
                    backgroundColor: ['#198754', '#ffc107', '#dc3545'],
                    borderColor: '#ffffff',
                    borderWidth: 3,
                    hoverOffset: 7
                }]
            },
            options: {
                ...commonOptions,
                cutout: '65%'
            }
        });
    }

    // GRAFIK 4: OKUPANSI KURSUS

    const occupancyCanvas = document.getElementById('occupancyChart');

    if (occupancyCanvas) {
        new Chart(occupancyCanvas, {
            type: 'bar',
            data: {
                labels: occupancyLabels,
                datasets: [
                    {
                        label: 'Kuota Terisi',
                        data: occupancyFilled,
                        backgroundColor: '#198754',
                        borderRadius: 4,
                        borderSkipped: false
                    },
                    {
                        label: 'Sisa Kuota',
                        data: occupancyRemaining,
                        backgroundColor: '#dce5df',
                        borderRadius: 4,
                        borderSkipped: false
                    }
                ]
            },
            options: {
                ...axisOptions,
                indexAxis: 'y',
                scales: {
                    x: {
                        stacked: true,
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        grid: { color: '#edf1ee' }
                    },
                    y: {
                        stacked: true,
                        grid: { display: false }
                    }
                }
            }
        });
    }

    // GRAFIK 5: ESTIMASI PENDAPATAN

    const revenueCanvas = document.getElementById('revenueChart');

    if (revenueCanvas) {
        new Chart(revenueCanvas, {
            type: 'bar',
            data: {
                labels: revenueLabels,
                datasets: [{
                    label: 'Estimasi Pendapatan',
                    data: revenueData,
                    backgroundColor: '#20a36a',
                    borderRadius: 6,
                    borderSkipped: false,
                    maxBarThickness: 32
                }]
            },
            options: {
                ...axisOptions,
                indexAxis: 'y',
                plugins: {
                    ...axisOptions.plugins,
                    tooltip: {
                        backgroundColor: '#26352c',
                        padding: 9,
                        callbacks: {
                            label: function(context) {
                                return ' ' + rupiah.format(context.raw || 0);
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return rupiah.format(value);
                            }
                        },
                        grid: { color: '#edf1ee' }
                    },
                    y: {
                        grid: { display: false }
                    }
                }
            }
        });
    }

    // GRAFIK 6: TOP 5 KURSUS

    const topCoursesCanvas = document.getElementById('topCoursesChart');

    if (topCoursesCanvas) {
        new Chart(topCoursesCanvas, {
            type: 'bar',
            data: {
                labels: topCourseLabels,
                datasets: [{
                    label: 'Jumlah Pendaftaran',
                    data: topCourseData,
                    backgroundColor: [
                        '#198754',
                        '#299c68',
                        '#48ad7d',
                        '#75bf99',
                        '#a5d7bb'
                    ],
                    borderRadius: 6,
                    borderSkipped: false
                }]
            },
            options: {
                ...axisOptions,
                indexAxis: 'y',
                plugins: {
                    ...axisOptions.plugins,
                    legend: { display: false }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        grid: { color: '#edf1ee' }
                    },
                    y: {
                        grid: { display: false }
                    }
                }
            }
        });
    }

});
</script>

@endsection