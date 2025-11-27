@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="fw-semibold mb-1">Dashboard Divisi</h3>
            <div class="text-secondary small">
                Ringkasan aktivitas laporan harian divisi Anda.
            </div>
        </div>
        <a href="{{ route('laporan.history') }}" class="btn btn-outline-soft btn-sm">
            History Laporan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success py-2 px-3 small rounded-pill">
            {{ session('success') }}
        </div>
    @endif
    @if(session('info'))
        <div class="alert alert-info py-2 px-3 small rounded-pill">
            {{ session('info') }}
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card p-3 h-100">
                <div class="stat-label mb-1">Total Laporan</div>
                <div class="value">{{ $totalLaporan }}</div>
                <div class="small text-gray-400">
                    Semua laporan yang pernah Anda kirim.
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card p-3 h-100">
                <div class="stat-label mb-1">Laporan Bulan Ini</div>
                <div class="value text-info">{{ $laporanBulanIni }}</div>
                <div class="small text-gray-400">
                    Rekap laporan pada bulan berjalan.
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card p-3 h-100">
                <div class="stat-label mb-1">Status Hari Ini</div>
            <div class="value" style="font-size:1.4rem;">
                    {{ \Carbon\Carbon::parse($today)->translatedFormat('d M Y') }}
                </div>
                <div class="mt-2">
                    @if($laporanHariIni)
                        <span class="badge bg-success">Anda sudah mengisi laporan hari ini</span>
                    @else
                        <span class="badge bg-danger">Belum ada laporan hari ini</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if(!$laporanHariIni)
        <a href="{{ route('laporan.create.today') }}" class="btn btn-gradient">
            + Buat Laporan Hari Ini
        </a>
    @else
        <a href="{{ route('laporan.history') }}" class="btn btn-outline-soft">
            Lihat Laporan Hari Ini / History
        </a>
    @endif
@endsection
