<?php

namespace App\Http\Controllers;

use App\Models\DailyReport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DailyReportController extends Controller
{
    /**
     * Form buat isi laporan hari ini (divisi).
     */
    public function createToday(Request $request)
    {
        $userId = $request->session()->get('user_id');
        $today  = Carbon::today()->toDateString();

        // Cek kalau user sudah pernah isi di tanggal ini
        $existing = DailyReport::where('user_id', $userId)
            ->where('tanggal', $today)
            ->first();

        if ($existing) {
            return redirect()
                ->route('laporan.history')
                ->with('info', 'Anda sudah mengisi laporan untuk hari ini.');
        }

        return view('laporan.create_today', compact('today'));
    }

    /**
     * Simpan laporan baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal'               => 'required|date',
            'ringkasan_kegiatan'    => 'required|string',
            'kendala_catatan'       => 'nullable|string',
            'rencana_tindak_lanjut' => 'nullable|string',
            'kesimpulan'            => 'nullable|string',
            // nama input file di form: "file_berkas"
            'file_berkas'           => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx|max:5120',
        ]);

        $userId     = $request->session()->get('user_id');
        $divisionId = $request->session()->get('division_id');

        $data = [
            'user_id'               => $userId,
            'division_id'           => $divisionId,
            'tanggal'               => $request->tanggal,
            'ringkasan_kegiatan'    => $request->ringkasan_kegiatan,
            'kendala_catatan'       => $request->kendala_catatan,
            'rencana_tindak_lanjut' => $request->rencana_tindak_lanjut,
            'kesimpulan'            => $request->kesimpulan,
        ];

        // upload file kalau ada
        if ($request->hasFile('file_berkas')) {
            $file     = $request->file('file_berkas');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path     = $file->storeAs('laporan', $filename, 'public');

            $data['file_path']          = $path;
            $data['file_original_name'] = $file->getClientOriginalName();
            $data['file_type']          = $file->getClientMimeType();
            $data['file_size']          = $file->getSize();
        }

        DailyReport::create($data);

        return redirect()
            ->route('dashboard.divisi')
            ->with('success', 'Laporan harian berhasil disimpan.');
    }

    /**
     * History laporan milik user (divisi).
     */
    public function history(Request $request)
    {
        $userId = $request->session()->get('user_id');

        $reports = DailyReport::with('division')
            ->where('user_id', $userId)
            ->orderBy('tanggal', 'desc')
            ->paginate(10);

        return view('laporan.history', compact('reports'));
    }

    /**
     * Detail satu laporan untuk divisi (hanya laporan milik user itu).
     */
    public function showForDivisi(Request $request, $id)
    {
        $userId = $request->session()->get('user_id');

        $report = DailyReport::with('user', 'division')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->firstOrFail();

        return view('laporan.show_divisi', compact('report'));
    }

    /**
     * Detail semua laporan per divisi di tanggal tertentu (untuk komisaris).
     */
    public function showForKomisaris($divisionId, $tanggal)
    {
        $reports = DailyReport::with('user', 'division')
            ->where('division_id', $divisionId)
            ->where('tanggal', $tanggal)
            ->get();

        if ($reports->isEmpty()) {
            abort(404);
        }

        $division   = $reports->first()->division;
        $tanggalObj = Carbon::parse($tanggal);

        return view('laporan.show_komisaris', compact('reports', 'division', 'tanggalObj'));
    }

    /**
     * Form edit laporan (divisi hanya bisa edit laporan sendiri).
     */
    public function edit(Request $request, $id)
    {
        $userId = $request->session()->get('user_id');

        $report = DailyReport::with('division')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->firstOrFail();

        return view('laporan.edit', compact('report'));
    }

    /**
     * Update laporan.
     */
    public function update(Request $request, $id)
    {
        $userId = $request->session()->get('user_id');

        $report = DailyReport::where('id', $id)
            ->where('user_id', $userId)
            ->firstOrFail();

        $validated = $request->validate([
            'ringkasan_kegiatan'    => 'required|string',
            'kendala_catatan'       => 'nullable|string',
            'rencana_tindak_lanjut' => 'nullable|string',
            'kesimpulan'            => 'nullable|string',
            // sama: pakai name="file_berkas" di form edit
            'file_berkas'           => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx|max:5120',
        ]);

        $report->ringkasan_kegiatan    = $validated['ringkasan_kegiatan'];
        $report->kendala_catatan       = $validated['kendala_catatan'] ?? null;
        $report->rencana_tindak_lanjut = $validated['rencana_tindak_lanjut'] ?? null;
        $report->kesimpulan            = $validated['kesimpulan'] ?? null;

        // kalau upload file baru
        if ($request->hasFile('file_berkas')) {
            // hapus file lama kalau ada
            if ($report->file_path) {
                Storage::disk('public')->delete($report->file_path);
            }

            $file     = $request->file('file_berkas');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path     = $file->storeAs('laporan', $filename, 'public');

            $report->file_path          = $path;
            $report->file_original_name = $file->getClientOriginalName();
            $report->file_type          = $file->getClientMimeType();
            $report->file_size          = $file->getSize();
        }

        $report->save();

        return redirect()
            ->route('laporan.history')
            ->with('success', 'Laporan berhasil diperbarui.');
    }

    /**
     * Hapus laporan.
     */
    public function destroy(Request $request, $id)
    {
        $userId = $request->session()->get('user_id');

        $report = DailyReport::where('id', $id)
            ->where('user_id', $userId)
            ->firstOrFail();

        // hapus file di storage kalau ada
        if ($report->file_path) {
            Storage::disk('public')->delete($report->file_path);
        }

        $report->delete();

        return redirect()
            ->route('laporan.history')
            ->with('success', 'Laporan berhasil dihapus.');
    }
}
