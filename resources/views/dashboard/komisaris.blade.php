@extends('layouts.app')

@push('styles')
<style>
    .status-wrapper {
        border-radius: 20px;
        overflow: hidden;
    }

    .status-header-box {
        padding: 16px 24px 10px;
        border-bottom: 1px solid rgba(55,65,81,0.9);
        background: linear-gradient(135deg, rgba(15,23,42,0.98), rgba(30,64,175,0.75));
    }

    .status-title {
        font-size: 0.78rem;
        letter-spacing: .18em;
        text-transform: uppercase;
        color: #9ca3af;
    }

    .status-date {
        font-size: 1rem;
        font-weight: 600;
        color: #e5e7eb;
    }

    .status-sub {
        font-size: .8rem;
        color: #cbd5f5;
    }

    /* TABEL DARK OVERRIDE BOOTSTRAP */
    .table-status {
        margin-bottom: 0;
        color: #e5e7eb;
        border-collapse: collapse;
        background-color: transparent !important;
        --bs-table-bg: transparent;
        --bs-table-striped-bg: transparent;
        --bs-table-hover-bg: transparent;
    }

    .table-status thead th {
        background-color: #020617 !important;
        border-top: 1px solid rgba(55,65,81,0.9);
        border-bottom: 1px solid rgba(55,65,81,0.9);
        border-right: 1px solid rgba(31,41,55,0.9);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: #9ca3af;
        white-space: nowrap;
    }

    .table-status thead th:first-child {
        border-left: 1px solid rgba(31,41,55,0.9);
    }

    .table-status tbody tr td {
        background-color: #020617 !important;
        border-bottom: 1px solid rgba(31,41,55,0.9);
        border-right: 1px solid rgba(31,41,55,0.9);
        color: #e5e7eb !important;
    }

    .table-status tbody tr:nth-child(even) td {
        background-color: #02081f !important;
    }

    .table-status tbody tr td:first-child {
        border-left: 1px solid rgba(31,41,55,0.9);
    }

    .table-status tbody tr:hover td {
        background-color: rgba(30,64,175,0.45) !important;
    }

    /* BADGE STATUS */
    .badge-status {
        border-radius: 999px;
        padding: 4px 14px;
        font-size: 0.75rem;
        font-weight: 500;
        border: none;
        white-space: nowrap;
    }

    .badge-status-green {
        background: linear-gradient(135deg, #22c55e, #16a34a);
        color: #ecfdf5;
    }

    .badge-status-red {
        background: linear-gradient(135deg, #f97373, #dc2626);
        color: #fef2f2;
    }

    .btn-pill-light {
        border-radius: 999px;
        padding: 4px 18px;
        font-size: 0.8rem;
        font-weight: 500;
        border: none;
        background: linear-gradient(135deg, #34d399, #22c55e);
        color: #f9fafb;
        box-shadow: 0 10px 22px rgba(16,185,129,0.45);
        text-decoration: none !important;
        display: inline-block;
        transition: all .18s ease;
    }

    .btn-pill-light:hover {
        transform: translateY(-1px) scale(1.01);
        box-shadow: 0 16px 32px rgba(16,185,129,0.6);
        color: #ecfeff;
    }
</style>
@endpush

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="fw-semibold mb-1">Dashboard Komisaris</h3>
            <div class="text-secondary small">
                Rekap status laporan harian dari seluruh divisi.
            </div>
        </div>
        <form class="d-flex align-items-center gap-2" method="GET">
            <span class="small text-secondary">Tanggal:</span>
            <input type="date" name="tanggal" value="{{ $tanggal }}"
                   class="form-control form-control-sm"
                   style="width: auto;">
            <button class="btn btn-outline-soft btn-sm" type="submit">Tampilkan</button>
        </form>
    </div>

    {{-- KARTU KECIL ATAS --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="stat-card p-3 h-100">
                <div class="stat-label mb-1">Total Divisi</div>
                <div class="value">{{ $divisions->count() }}</div>
                <div class="small text-gray-400">Divisi terdaftar dalam sistem</div>
            </div>
        </div>
        <div class="col-md-4">
            @php
                $sudah = $divisions->filter(fn($d) => $d->dailyReports->isNotEmpty())->count();
            @endphp
            <div class="stat-card p-3 h-100">
                <div class="stat-label mb-1">Sudah Lapor Hari Ini</div>
                <div class="value text-success">{{ $sudah }}</div>
                <div class="small text-gray-400">Divisi yang sudah mengirim laporan</div>
            </div>
        </div>
        <div class="col-md-4">
            @php
                $belum = $divisions->count() - $sudah;
            @endphp
            <div class="stat-card p-3 h-100">
                <div class="stat-label mb-1">Belum Lapor Hari Ini</div>
                <div class="value text-danger">{{ $belum }}</div>
                <div class="small text-gray-400">Divisi yang belum mengirim laporan</div>
            </div>
        </div>
    </div>

    {{-- STATUS + TABEL --}}
    <div class="card card-glass status-wrapper">
        <div class="status-header-box">
            <div class="status-title">Status Laporan</div>
            <div class="status-date">
                {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
            </div>
            <div class="status-sub">
                Klik "<strong>Lihat Laporan</strong>" untuk melihat detail isi laporan.
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-status align-middle">
                    <thead>
                    <tr>
                        <th style="width:5%; text-align:center;">#</th>
                        <th style="text-align:center;">Divisi</th>
                        <th style="text-align:center;">Status</th>
                        <th style="text-align:center;">Pengirim</th>
                        <th style="width:18%; text-align:center;">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($divisions as $index => $division)
                        @php
                            $hasReport = $division->dailyReports->isNotEmpty();
                            $pengirim = '-';
                            if ($hasReport) {
                                $usernames = $division->dailyReports
                                    ->map(fn($r) => $r->user->username ?? null)
                                    ->filter()
                                    ->unique()
                                    ->values()
                                    ->all();
                                if (count($usernames) > 0) {
                                    $pengirim = implode(', ', $usernames);
                                }
                            }
                        @endphp
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $division->name }}</td>
                            <td class="text-center">
                                @if($hasReport)
                                    <span class="badge-status badge-status-green">Sudah Lapor</span>
                                @else
                                    <span class="badge-status badge-status-red">Belum Lapor</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="small">{{ $pengirim }}</span>
                            </td>
                            <td class="text-center">
                                @if($hasReport)
                                    <a href="{{ route('laporan.show.komisaris', [$division->id, $tanggal]) }}"
                                       class="btn-pill-light">
                                        Lihat Laporan
                                    </a>
                                @else
                                    <span class="small text-secondary">Tidak ada laporan</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach

                    @if($divisions->count() === 0)
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-3">
                                Belum ada divisi terdaftar.
                            </td>
                        </tr>
                    @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
