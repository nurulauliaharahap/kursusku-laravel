@extends('layouts.app')

@section('title', 'Audit Log Aktivitas')

@section('content')

<style>
    .audit-page {
        background: #f4f8f5;
        padding: 25px;
        border-radius: 16px;
    }

    .audit-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .audit-header h2 {
        color: #14532d;
        font-weight: 700;
        margin: 0;
    }

    .audit-header p {
        color: #64748b;
        margin: 5px 0 0;
    }

    .audit-cards {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        margin-bottom: 25px;
    }

    .audit-card {
        background: white;
        padding: 20px;
        border-radius: 13px;
        box-shadow: 0 3px 12px rgba(0,0,0,.04);
    }

    .audit-card span {
        color: #64748b;
        font-size: 13px;
    }

    .audit-card h3 {
        color: #14532d;
        font-size: 27px;
        margin: 8px 0 0;
        font-weight: 700;
    }

    .audit-panel {
        background: white;
        padding: 20px;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(0,0,0,.04);
    }

    .audit-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 20px;
    }

    .audit-filters input,
    .audit-filters select {
        padding: 10px 12px;
        border: 1px solid #dce5df;
        border-radius: 8px;
        min-width: 160px;
        flex: 1;
    }

    .audit-btn {
        background: #166534;
        color: white;
        border: none;
        padding: 10px 18px;
        border-radius: 8px;
        cursor: pointer;
        text-decoration: none;
    }

    .audit-btn:hover {
        background: #14532d;
        color: white;
    }

    .audit-reset {
        background: #e5e7eb;
        color: #374151;
        padding: 10px 18px;
        border-radius: 8px;
        text-decoration: none;
    }

    .audit-table-wrapper {
        overflow-x: auto;
    }

    .audit-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .audit-table th {
        background: #14532d;
        color: white;
        padding: 13px;
        text-align: left;
        font-size: 13px;
    }

    .audit-table td {
        padding: 13px;
        border-bottom: 1px solid #edf0ed;
        font-size: 13px;
        color: #334155;
    }

    .audit-table tr:hover {
        background: #f8faf9;
    }

    .action-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .badge-create {
        background: #dcfce7;
        color: #166534;
    }

    .badge-update {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .badge-delete {
        background: #fee2e2;
        color: #b91c1c;
    }

    .audit-empty {
        text-align: center;
        padding: 35px !important;
        color: #94a3b8 !important;
    }

    @media(max-width: 768px) {
        .audit-cards {
            grid-template-columns: repeat(2, 1fr);
        }

        .audit-page {
            padding: 15px;
        }
    }
</style>

<div class="audit-page">

    {{-- HEADER --}}
    <div class="audit-header">
        <div>
            <h2>Audit Log Aktivitas</h2>
            <p>Riwayat aktivitas Admin dan Operator pada sistem KursusKu.</p>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="audit-cards">

        <div class="audit-card">
            <span>Total Aktivitas</span>
            <h3>{{ $totalLogs }}</h3>
        </div>

        <div class="audit-card">
            <span>Data Ditambahkan</span>
            <h3>{{ $totalCreate }}</h3>
        </div>

        <div class="audit-card">
            <span>Data Diperbarui</span>
            <h3>{{ $totalUpdate }}</h3>
        </div>

        <div class="audit-card">
            <span>Data Dihapus</span>
            <h3>{{ $totalDelete }}</h3>
        </div>

    </div>

    {{-- TABEL DAN FILTER --}}
    <div class="audit-panel">

        <h4 style="color:#14532d; font-weight:700; margin-bottom:18px;">
            Riwayat Aktivitas Pengguna
        </h4>

        <form method="GET"
              action="{{ route('admin.activity-logs.index') }}"
              class="audit-filters">

            <input
                type="text"
                name="search"
                placeholder="Cari aktivitas..."
                value="{{ $search }}"
            >

            <select name="action">
                <option value="">Semua Aktivitas</option>
                <option value="CREATE" {{ $action === 'CREATE' ? 'selected' : '' }}>
                    CREATE
                </option>
                <option value="UPDATE" {{ $action === 'UPDATE' ? 'selected' : '' }}>
                    UPDATE
                </option>
                <option value="DELETE" {{ $action === 'DELETE' ? 'selected' : '' }}>
                    DELETE
                </option>
            </select>

            <select name="module">
                <option value="">Semua Modul</option>
                <option value="Course" {{ $module === 'Course' ? 'selected' : '' }}>
                    Kursus
                </option>
                <option value="Participant" {{ $module === 'Participant' ? 'selected' : '' }}>
                    Peserta
                </option>
                <option value="Enrollment" {{ $module === 'Enrollment' ? 'selected' : '' }}>
                    Enrollment
                </option>
            </select>

            <button type="submit" class="audit-btn">
                Cari
            </button>

            <a href="{{ route('admin.activity-logs.index') }}"
               class="audit-reset">
                Reset
            </a>

        </form>

        {{-- TABEL AUDIT LOG --}}
        <div class="audit-table-wrapper">

            <table class="audit-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Pengguna</th>
                        <th>Role</th>
                        <th>Aktivitas</th>
                        <th>Modul</th>
                        <th>Deskripsi</th>
                        <th>IP Address</th>
                        <th>Waktu</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($activityLogs as $log)

                        <tr>
                            <td>
                                {{ $activityLogs->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <strong>{{ $log->user_name ?? 'System' }}</strong>
                            </td>

                            <td>
                                {{ ucfirst($log->role ?? '-') }}
                            </td>

                            <td>
                                @php
                                    $badgeClass = match($log->action) {
                                        'CREATE' => 'badge-create',
                                        'UPDATE' => 'badge-update',
                                        'DELETE' => 'badge-delete',
                                        default => '',
                                    };
                                @endphp

                                <span class="action-badge {{ $badgeClass }}">
                                    {{ $log->action }}
                                </span>
                            </td>

                            <td>
                                {{ $log->module }}
                            </td>

                            <td>
                                {{ $log->description ?? '-' }}
                                @if($log->record_id)
                                    <br>
                                    <small>ID: {{ $log->record_id }}</small>
                                @endif
                            </td>

                            <td>
                                {{ $log->ip_address ?? '-' }}
                            </td>

                            <td>
                                {{ $log->created_at?->format('d-m-Y H:i:s') ?? '-' }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="audit-empty">
                                Belum ada aktivitas yang tercatat.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div style="margin-top:20px;">
            {{ $activityLogs->links() }}
        </div>

    </div>

</div>

@endsection