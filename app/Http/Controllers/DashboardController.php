<?php

namespace App\Http\Controllers;

use App\Models\Kehadiran;
use App\Models\Kelas;
use App\Models\Siswa;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->toDateString();

        $totalSiswa = Siswa::count();
        $totalKelas = Kelas::count();

        $absenHariIni = Kehadiran::whereDate('tanggal', $today)
            ->selectRaw("status, COUNT(*) as total")
            ->groupBy('status')
            ->pluck('total', 'status');

        $hadirHariIni = (int) ($absenHariIni['Hadir'] ?? 0);
        $sakitHariIni = (int) ($absenHariIni['Sakit'] ?? 0);
        $izinHariIni = (int) ($absenHariIni['Izin'] ?? 0);
        $alpaHariIni = (int) ($absenHariIni['Alpa'] ?? 0);
        $totalAbsenHariIni = $hadirHariIni + $sakitHariIni + $izinHariIni + $alpaHariIni;
        $belumAbsenHariIni = max(0, $totalSiswa - $totalAbsenHariIni);
        $persenHadirHariIni = $totalSiswa > 0 ? round(($hadirHariIni / $totalSiswa) * 100, 1) : 0;

        // Data grafik kehadiran 7 hari terakhir
        $chartLabels = [];
        $chartHadir = [];
        $chartTidakHadir = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dateStr = $date->toDateString();
            $chartLabels[] = $date->locale('id')->translatedFormat('d M');

            $dayStats = Kehadiran::whereDate('tanggal', $dateStr)
                ->selectRaw("status, COUNT(*) as total")
                ->groupBy('status')
                ->pluck('total', 'status');

            $chartHadir[] = (int) ($dayStats['Hadir'] ?? 0);
            $chartTidakHadir[] = (int) (($dayStats['Sakit'] ?? 0) + ($dayStats['Izin'] ?? 0) + ($dayStats['Alpa'] ?? 0));
        }

        $aktivitasTerbaru = Kehadiran::with(['siswa.kelas'])
            ->whereDate('tanggal', $today)
            ->latest('updated_at')
            ->take(6)
            ->get();

        $siswaTerbaru = Siswa::with('kelas')
            ->latest()
            ->take(5)
            ->get();

        $kelasRingkasan = Kelas::withCount('siswa')
            ->orderBy('nama_kelas')
            ->get();

        return view('dashboard', compact(
            'totalSiswa',
            'totalKelas',
            'hadirHariIni',
            'sakitHariIni',
            'izinHariIni',
            'alpaHariIni',
            'totalAbsenHariIni',
            'belumAbsenHariIni',
            'persenHadirHariIni',
            'chartLabels',
            'chartHadir',
            'chartTidakHadir',
            'aktivitasTerbaru',
            'siswaTerbaru',
            'kelasRingkasan'
        ));
    }
}
