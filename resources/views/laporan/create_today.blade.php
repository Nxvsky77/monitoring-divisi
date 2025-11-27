@extends('layouts.app')

@push('styles')
<style>
    .report-create-shell {
        background: radial-gradient(circle at top left, rgba(15,23,42,0.98), rgba(15,23,42,1));
        border-radius: 24px;
        border: 1px solid rgba(148,163,184,0.6);
        box-shadow: 0 24px 60px rgba(15,23,42,0.9);
    }

    .form-section-title {
        font-weight: 600;
        color: #e5e7eb;
        margin-bottom: .35rem;
    }

    .form-section-caption {
        font-size: .8rem;
        color: #9ca3af;
    }

    .form-control-dark {
        background: rgba(15,23,42,0.96);
        border-color: rgba(75,85,99,0.9);
        color: #e5e7eb;
        box-shadow: inset 0 0 0 1px rgba(15,23,42,0.9);
    }

    .form-control-dark:focus {
        background: rgba(15,23,42,0.98);
        color: #f9fafb;
        border-color: #38bdf8;
        box-shadow:
            0 0 0 1px rgba(56,189,248,0.5),
            0 0 0 4px rgba(56,189,248,0.18);
    }

    .form-control-dark::placeholder {
        color: #6b7280;
    }

    .label-soft {
        font-size: .8rem;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: #9ca3af;
    }
</style>
@endpush

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="fw-semibold mb-1">Buat Laporan Hari Ini</h3>
            <div class="text-secondary small">
                Mohon isi laporan dengan jelas dan ringkas. Satu laporan per hari.
            </div>
        </div>
        <a href="{{ route('dashboard.divisi') }}" class="btn btn-outline-soft btn-sm">
            Kembali ke Dashboard
        </a>
    </div>

    <div class="report-create-shell p-4 p-md-5">
        <form action="{{ route('laporan.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="row g-4">
            @csrf

            {{-- TANGGAL --}}
            <div class="col-12">
                <div class="label-soft mb-1">Tanggal</div>
                <input type="date"
                       name="tanggal"
                       value="{{ old('tanggal', $today) }}"
                       class="form-control form-control-dark @error('tanggal') is-invalid @enderror"
                       readonly>
                @error('tanggal')
                <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            {{-- 1. RINGKASAN --}}
            <div class="col-12">
                <div class="form-section-title">1. Ringkasan Kegiatan Hari Ini</div>
                <div class="form-section-caption mb-2">
                    Tuliskan highlight aktivitas utama yang dilakukan hari ini.
                </div>
                <textarea name="ringkasan_kegiatan" rows="4"
                          class="form-control form-control-dark @error('ringkasan_kegiatan') is-invalid @enderror"
                          placeholder="Contoh: Menyelesaikan konfigurasi server, monitoring sistem, follow up klien..."
                          required>{{ old('ringkasan_kegiatan') }}</textarea>
                @error('ringkasan_kegiatan')
                <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            {{-- 2. KENDALA --}}
            <div class="col-12">
                <div class="form-section-title">2. Kendala &amp; Catatan</div>
                <div class="form-section-caption mb-2">
                    Isi jika ada hambatan, issue, atau catatan penting.
                </div>
                <textarea name="kendala_catatan" rows="3"
                          class="form-control form-control-dark @error('kendala_catatan') is-invalid @enderror"
                          placeholder="Contoh: Gangguan jaringan di cabang A, menunggu persetujuan dokumen, dsb.">{{ old('kendala_catatan') }}</textarea>
                @error('kendala_catatan')
                <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            {{-- 3. RENCANA --}}
            <div class="col-12">
                <div class="form-section-title">3. Rencana &amp; Tindak Lanjut</div>
                <div class="form-section-caption mb-2">
                    Rencana lanjutan / next step setelah laporan hari ini.
                </div>
                <textarea name="rencana_tindak_lanjut" rows="3"
                          class="form-control form-control-dark @error('rencana_tindak_lanjut') is-invalid @enderror"
                          placeholder="Contoh: Menyelesaikan integrasi modul X, menjadwalkan meeting dengan klien, dll.">{{ old('rencana_tindak_lanjut') }}</textarea>
                @error('rencana_tindak_lanjut')
                <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            {{-- 4. KESIMPULAN --}}
            <div class="col-12">
                <div class="form-section-title">4. Kesimpulan</div>
                <div class="form-section-caption mb-2">
                    Ringkasan singkat kondisi akhir hari ini.
                </div>
                <textarea name="kesimpulan" rows="3"
                          class="form-control form-control-dark @error('kesimpulan') is-invalid @enderror"
                          placeholder="Contoh: Target hari ini tercapai / perlu tindak lanjut besok.">{{ old('kesimpulan') }}</textarea>
                @error('kesimpulan')
                <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            {{-- 5. FILE --}}
            <div class="col-12">
                <div class="form-section-title">5. Berkas Pendukung (opsional)</div>
                <div class="form-section-caption mb-2">
                    Upload foto, PDF, Word, atau Excel bila ada bukti pendukung.
                </div>
                <input type="file"
                       name="file_berkas"
                       class="form-control form-control-dark @error('file_berkas') is-invalid @enderror">
                <div class="form-text text-secondary">
                    Maksimal 5 MB. Format yang diperbolehkan: JPG, PNG, PDF, DOC, DOCX, XLS, XLSX.
                </div>
                @error('file_berkas')
                <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            {{-- ACTION BUTTONS --}}
            <div class="col-12 d-flex justify-content-end gap-2 mt-2">
                <a href="{{ route('dashboard.divisi') }}" class="btn btn-outline-soft">
                    Batal
                </a>
                <button type="submit" class="btn btn-gradient">
                    Kirim Laporan
                </button>
            </div>
        </form>
    </div>
@endsection
