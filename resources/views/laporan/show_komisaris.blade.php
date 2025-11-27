@extends('layouts.app')

@push('styles')
<style>
    .report-shell {
        background: radial-gradient(circle at top left, rgba(15,23,42,0.98), rgba(15,23,42,1));
        border-radius: 24px;
        border: 1px solid rgba(148,163,184,0.6);
        box-shadow: 0 24px 60px rgba(15,23,42,0.9);
    }

    .report-meta-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: .12em;
        color: #9ca3af;
    }

    .report-meta-value {
        font-size: 0.95rem;
        color: #e5e7eb;
    }

    .report-section-title {
        font-weight: 600;
        color: #e5e7eb;
        margin-bottom: 0.25rem;
    }

    .report-section-body {
        color: #d1d5db;
        font-size: 0.92rem;
    }

    .report-separator {
        border-color: rgba(55,65,81,0.9) !important;
        opacity: 1;
    }
</style>
@endpush

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="fw-semibold mb-1">Detail Laporan Divisi</h3>
            <div class="text-secondary small">
                {{ $division->name ?? '-' }} •
                {{ $tanggalObj->translatedFormat('d F Y') }}
            </div>
        </div>
        <a href="{{ route('dashboard.komisaris', ['tanggal' => $tanggalObj->toDateString()]) }}"
           class="btn btn-outline-soft btn-sm">
            Kembali ke Dashboard
        </a>
    </div>

    @foreach($reports as $idx => $report)
        <div class="report-shell p-4 p-md-5 mb-4">
            <div class="mb-4">
                <div class="report-meta-label mb-1">Laporan ke-{{ $idx + 1 }} • Diinput oleh</div>
                <div class="report-meta-value">
                    {{ $report->user->username }} — {{ $report->user->name }}
                </div>
            </div>

            <hr class="report-separator mb-4">

            <div class="mb-3">
                <div class="report-section-title">1. Ringkasan Kegiatan Hari Ini</div>
                <p class="report-section-body mb-0">
                    {{ $report->ringkasan_kegiatan }}
                </p>
            </div>

            <hr class="report-separator my-4">

            <div class="mb-3">
                <div class="report-section-title">2. Kendala &amp; Catatan</div>
                <p class="report-section-body mb-0">
                    {{ $report->kendala_catatan ?: '-' }}
                </p>
            </div>

            <hr class="report-separator my-4">

            <div class="mb-3">
                <div class="report-section-title">3. Rencana &amp; Tindak Lanjut</div>
                <p class="report-section-body mb-0">
                    {{ $report->rencana_tindak_lanjut ?: '-' }}
                </p>
            </div>

            <hr class="report-separator my-4">

            <div class="mb-3">
                <div class="report-section-title">4. Kesimpulan</div>
                <p class="report-section-body mb-0">
                    {{ $report->kesimpulan ?: '-' }}
                </p>
            </div>

            <hr class="report-separator my-4">

            <div class="mb-1">
                <div class="report-section-title">5. Berkas Pendukung</div>
                @if($report->file_path)
                    <p class="report-section-body small mb-2">
                        {{ $report->file_original_name }} ({{ $report->file_type }})
                    </p>
                    <a href="{{ asset('storage/' . $report->file_path) }}" target="_blank"
                       class="btn btn-outline-soft btn-sm">
                        Download / Lihat Berkas
                    </a>
                @else
                    <p class="report-section-body mb-0 text-secondary">
                        Tidak ada berkas yang di-upload.
                    </p>
                @endif
            </div>
        </div>
    @endforeach
@endsection
