<?php

namespace App\Http\Controllers;

use App\Models\DailyReport;
use App\Models\Division;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        return $request->session()->get('role') === 'komisaris'
            ? redirect()->route('dashboard.komisaris')
            : redirect()->route('dashboard.divisi');
    }

    public function komisaris(Request $request)
    {
        $tanggal = $request->query('tanggal', Carbon::today()->toDateString());

        $divisions = Division::with(['dailyReports' => function ($q) use ($tanggal) {
            $q->where('tanggal', $tanggal)->with('user');
        }])->get();

        return view('dashboard.komisaris', compact('divisions', 'tanggal'));
    }

    public function divisi(Request $request)
    {
        $userId = $request->session()->get('user_id');
        $today = Carbon::today()->toDateString();
        $monthStart = Carbon::now()->startOfMonth()->toDateString();
        $monthEnd = Carbon::now()->endOfMonth()->toDateString();

        $totalLaporan = DailyReport::where('user_id', $userId)->count();

        $laporanBulanIni = DailyReport::where('user_id', $userId)
            ->whereBetween('tanggal', [$monthStart, $monthEnd])
            ->count();

        $laporanHariIni = DailyReport::where('user_id', $userId)
            ->where('tanggal', $today)
            ->first();

        return view('dashboard.divisi', compact(
            'totalLaporan',
            'laporanBulanIni',
            'laporanHariIni',
            'today'
        ));
    }
}
