@extends('layouts.app')

@push('styles')
<style>
    .history-card {
        border-radius: 20px;
        overflow: hidden;
    }

    .table-history {
        margin-bottom: 0;
        color: #e5e7eb;
    }

    .table-history thead tr th {
        background: rgba(15,23,42,0.98);
        border-color: rgba(55,65,81,0.9);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: #9ca3af;
    }

    .table-history tbody tr {
        background: rgba(15,23,42,0.96);
        border-color: rgba(55,65,81,0.85);
    }

    .table-history tbody tr:nth-child(even) {
        background: rgba(15,23,42,0.9);
    }

    .table-history tbody tr:hover {
        background: rgba(31,41,55,0.98);
    }

    .btn-pill {
        border-radius: 999px;
        padding: 4px 18px;
        font-size: 0.8rem;
        font-weight: 500;
        border: none;
        color: #f9fafb;
        box-shadow: 0 10px 20px rgba(15,23,42,0.6);
        transition: all .18s ease;
        text-decoration: none !important; /* hilangin underline */
        display: inline-block;
    }

    .btn-pill:hover {
        transform: translateY(-1px) scale(1.01);
        box-shadow: 0 16px 32px rgba(15,23,42,0.8);
        color: #ecfeff;
    }

    .btn-pill-green {
        background: linear-gradient(135deg, #22c55e, #16a34a);
    }

    .btn-pill-blue {
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    }

    .btn-pill-red {
        background: linear-gradient(135deg, #f97373, #dc2626);
    }
</style>
@endpush

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="fw-semibold mb-1">History Laporan Harian</h3>
            <div class="text-secondary small">Semua laporan yang pernah Anda kirim.</div>
        </div>
        <a href="{{ route('dashboard.divisi') }}" class="btn btn-outline-soft btn-sm">
            Kembali ke Dashboard
        </a>
    </div>

    <div class="card card-glass history-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-history align-middle">
                    <thead>
                    <tr>
                        <th style="width:5%">#</th>
                        <th>Tanggal</th>
                        <th>Divisi</th>
                        <th>Ringkasan</th>
                        <th style="width:26%; text-align:center;">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($reports as $index => $report)
                        <tr>
                            <td>{{ $reports->firstItem() + $index }}</td>
                            <td>{{ \Carbon\Carbon::parse($report->tanggal)->translatedFormat('d F Y') }}</td>
                            <td>{{ $report->division->name ?? '-' }}</td>
                            <td class="small">
                                {{ \Illuminate\Support\Str::limit($report->ringkasan_kegiatan, 60) }}
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-2">
                                    {{-- DETAIL (hijau) --}}
                                    <a href="{{ route('laporan.show.divisi', $report->id) }}"
                                       class="btn-pill btn-pill-green">
                                        Detail
                                    </a>

                                    {{-- EDIT (biru) --}}
                                    <a href="{{ route('laporan.edit', $report->id) }}"
                                       class="btn-pill btn-pill-blue">
                                        Edit
                                    </a>

                                    {{-- HAPUS (merah) --}}
                                    <form action="{{ route('laporan.destroy', $report->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus laporan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn-pill btn-pill-red">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach

                    @if($reports->count() === 0)
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-3">
                                Belum ada laporan.
                            </td>
                        </tr>
                    @endif
                    </tbody>
                </table>
            </div>
        </div>

        @if($reports->hasPages())
            <div class="card-footer border-0 pb-2">
                {{ $reports->links() }}
            </div>
        @endif
    </div>
@endsection
