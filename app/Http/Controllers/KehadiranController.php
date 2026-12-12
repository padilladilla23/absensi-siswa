<?php

namespace App\Http\Controllers;

use App\Models\Kehadiran;
use App\Models\Kelas;
use App\Models\Pengaturan;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KehadiranController extends Controller
{
    /**
     * Halaman input absensi harian per kelas.
     */
    public function index(Request $request)
    {
        $tanggal = $request->input('tanggal', Carbon::today()->toDateString());
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $kelasId = $request->input('kelas_id');

        $siswaQuery = Siswa::with('kelas')->orderBy('nama_siswa');
        if ($kelasId) {
            $siswaQuery->where('kelas_id', $kelasId);
        }
        $siswas = $siswaQuery->get();

        $kehadiranMap = Kehadiran::whereDate('tanggal', $tanggal)
            ->whereIn('siswa_id', $siswas->pluck('id'))
            ->get()
            ->keyBy('siswa_id');

        return view('kehadiran.index', compact(
            'tanggal',
            'kelasList',
            'kelasId',
            'siswas',
            'kehadiranMap'
        ));
    }

    /**
     * Simpan atau perbarui absensi massal dalam satu tanggal.
     */
    public function storeBatch(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'absensi' => 'required|array',
            'absensi.*.status' => 'required|in:Hadir,Sakit,Izin,Alpa',
            'absensi.*.jam_masuk' => 'nullable|string|max:10',
            'absensi.*.keterangan' => 'nullable|string|max:500',
        ]);

        $tanggal = $request->input('tanggal');
        $userId = Auth::id();
        $count = 0;

        foreach ($request->input('absensi') as $siswaId => $item) {
            if (!Siswa::whereKey($siswaId)->exists()) {
                continue;
            }

            $status = $item['status'];
            $jamMasuk = $status === 'Hadir'
                ? (!empty($item['jam_masuk']) ? $item['jam_masuk'] : now()->format('H:i:s'))
                : null;

            Kehadiran::updateOrCreate(
                [
                    'siswa_id' => $siswaId,
                    'tanggal' => $tanggal,
                ],
                [
                    'user_id' => $userId,
                    'status' => $status,
                    'jam_masuk' => $jamMasuk,
                    'keterangan' => $item['keterangan'] ?? null,
                ]
            );
            $count++;
        }

        return redirect()
            ->route('kehadiran.index', [
                'tanggal' => $tanggal,
                'kelas_id' => $request->input('kelas_id'),
            ])
            ->with('success', "Berhasil menyimpan absensi untuk {$count} siswa.");
    }

    /**
     * Halaman scanner QR Code & input cepat NIS.
     */
    public function scan()
    {
        $today = Carbon::today()->toDateString();
        $pengaturan = Pengaturan::current();

        $riwayatHariIni = Kehadiran::with(['siswa.kelas'])
            ->whereDate('tanggal', $today)
            ->latest('updated_at')
            ->take(15)
            ->get();

        $totalSiswa = Siswa::count();
        $totalHadir = Kehadiran::whereDate('tanggal', $today)
            ->where('status', 'Hadir')
            ->count();

        return view('kehadiran.scan', compact(
            'pengaturan',
            'riwayatHariIni',
            'totalSiswa',
            'totalHadir'
        ));
    }

    /**
     * Proses absensi dari scan QR Code atau NIS.
     */
    public function scanStore(Request $request)
    {
        $request->validate([
            'nis' => 'required|string|max:50',
        ]);

        $nis = trim($request->input('nis'));
        $siswa = Siswa::with('kelas')->where('nis', $nis)->first();

        if (!$siswa) {
            return response()->json([
                'success' => false,
                'message' => "Siswa dengan NIS \"{$nis}\" tidak ditemukan.",
            ], 404);
        }

        $today = Carbon::today()->toDateString();
        $existing = Kehadiran::where('siswa_id', $siswa->id)
            ->whereDate('tanggal', $today)
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'already_scanned' => true,
                'message' => "{$siswa->nama_siswa} sudah tercatat ({$existing->status}) hari ini.",
                'siswa' => $this->formatSiswaPayload($siswa, $existing),
            ]);
        }

        $pengaturan = Pengaturan::current();
        $jamBatas = $pengaturan->jam_masuk_batas ?: '07:30:00';
        $jamSekarang = now()->format('H:i:s');
        $terlambat = $jamSekarang > $jamBatas;

        $kehadiran = Kehadiran::create([
            'siswa_id' => $siswa->id,
            'user_id' => Auth::id(),
            'tanggal' => $today,
            'jam_masuk' => $jamSekarang,
            'status' => 'Hadir',
            'keterangan' => $terlambat ? 'Terlambat (Scan QR)' : 'Tepat waktu (Scan QR)',
        ]);

        return response()->json([
            'success' => true,
            'terlambat' => $terlambat,
            'message' => $terlambat
                ? "{$siswa->nama_siswa} tercatat Hadir (Terlambat)."
                : "{$siswa->nama_siswa} tercatat Hadir tepat waktu!",
            'siswa' => $this->formatSiswaPayload($siswa, $kehadiran),
        ]);
    }

    /**
     * Halaman rekapitulasi absensi lengkap dengan filter.
     */
    public function rekap(Request $request)
    {
        $filters = $this->resolveFilters($request);
        $kelasList = Kelas::orderBy('nama_kelas')->get();

        $kehadirans = $this->filteredKehadiranQuery($filters)
            ->latest('tanggal')
            ->latest('updated_at')
            ->paginate(15)
            ->withQueryString();

        $ringkasan = $this->buildStatusSummary($filters);
        $rekapSiswa = $this->buildStudentSummary($filters);

        return view('kehadiran.rekap', compact(
            'filters',
            'kelasList',
            'kehadirans',
            'ringkasan',
            'rekapSiswa'
        ));
    }

    /**
     * Perbarui satu baris kehadiran dari halaman rekap.
     */
    public function updateSingle(Request $request, Kehadiran $kehadiran)
    {
        $request->validate([
            'status' => 'required|in:Hadir,Sakit,Izin,Alpa',
            'jam_masuk' => 'nullable|string|max:10',
            'keterangan' => 'nullable|string|max:500',
        ]);

        $status = $request->input('status');
        $kehadiran->update([
            'status' => $status,
            'jam_masuk' => $status === 'Hadir' ? ($request->input('jam_masuk') ?: $kehadiran->jam_masuk ?: now()->format('H:i:s')) : null,
            'keterangan' => $request->input('keterangan'),
            'user_id' => Auth::id(),
        ]);

        return back()->with('success', 'Data kehadiran berhasil diperbarui.');
    }

    /**
     * Hapus satu catatan kehadiran.
     */
    public function destroy(Kehadiran $kehadiran)
    {
        $kehadiran->delete();

        return back()->with('success', 'Catatan kehadiran berhasil dihapus.');
    }

    /**
     * Ekspor rekap kehadiran ke file CSV (bisa dibuka langsung di Excel).
     */
    public function exportCsv(Request $request)
    {
        $filters = $this->resolveFilters($request);
        $rekapSiswa = $this->buildStudentSummary($filters);

        $filename = 'rekap-absensi-' . $filters['tanggal_mulai'] . '-sd-' . $filters['tanggal_selesai'] . '.csv';

        return response()->streamDownload(function () use ($rekapSiswa, $filters) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel mengenali karakter dengan benar
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['LAPORAN REKAPITULASI KEHADIRAN SISWA']);
            fputcsv($out, ['Periode', $filters['tanggal_mulai'] . ' s/d ' . $filters['tanggal_selesai']]);
            fputcsv($out, []);
            fputcsv($out, ['No', 'NIS', 'Nama Siswa', 'Kelas', 'Hadir', 'Sakit', 'Izin', 'Alpa', 'Total Tercatat', 'Persentase Hadir']);

            foreach ($rekapSiswa as $index => $row) {
                fputcsv($out, [
                    $index + 1,
                    $row['siswa']->nis,
                    $row['siswa']->nama_siswa,
                    $row['siswa']->kelas->nama_kelas ?? '-',
                    $row['Hadir'],
                    $row['Sakit'],
                    $row['Izin'],
                    $row['Alpa'],
                    $row['total'],
                    $row['persen'] . '%',
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Halaman laporan resmi siap cetak / simpan sebagai PDF.
     */
    public function laporan(Request $request)
    {
        $filters = $this->resolveFilters($request);
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $kelasTerpilih = $filters['kelas_id'] ? Kelas::find($filters['kelas_id']) : null;

        $ringkasan = $this->buildStatusSummary($filters);
        $rekapSiswa = $this->buildStudentSummary($filters);

        return view('kehadiran.laporan', compact(
            'filters',
            'kelasList',
            'kelasTerpilih',
            'ringkasan',
            'rekapSiswa'
        ));
    }

    private function resolveFilters(Request $request): array
    {
        return [
            'tanggal_mulai' => $request->input('tanggal_mulai', Carbon::now()->startOfMonth()->toDateString()),
            'tanggal_selesai' => $request->input('tanggal_selesai', Carbon::today()->toDateString()),
            'kelas_id' => $request->input('kelas_id'),
            'status' => $request->input('status'),
            'search' => $request->input('search'),
        ];
    }

    private function filteredKehadiranQuery(array $filters)
    {
        $query = Kehadiran::with(['siswa.kelas', 'user'])
            ->whereDate('tanggal', '>=', $filters['tanggal_mulai'])
            ->whereDate('tanggal', '<=', $filters['tanggal_selesai']);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['kelas_id']) || !empty($filters['search'])) {
            $query->whereHas('siswa', function ($q) use ($filters) {
                if (!empty($filters['kelas_id'])) {
                    $q->where('kelas_id', $filters['kelas_id']);
                }
                if (!empty($filters['search'])) {
                    $s = $filters['search'];
                    $q->where(function ($sub) use ($s) {
                        $sub->where('nis', 'like', "%{$s}%")
                            ->orWhere('nama_siswa', 'like', "%{$s}%");
                    });
                }
            });
        }

        return $query;
    }

    private function buildStatusSummary(array $filters): array
    {
        $counts = $this->filteredKehadiranQuery($filters)
            ->selectRaw("status, COUNT(*) as total")
            ->groupBy('status')
            ->pluck('total', 'status');

        $hadir = (int) ($counts['Hadir'] ?? 0);
        $sakit = (int) ($counts['Sakit'] ?? 0);
        $izin = (int) ($counts['Izin'] ?? 0);
        $alpa = (int) ($counts['Alpa'] ?? 0);

        return [
            'Hadir' => $hadir,
            'Sakit' => $sakit,
            'Izin' => $izin,
            'Alpa' => $alpa,
            'total' => $hadir + $sakit + $izin + $alpa,
        ];
    }

    private function buildStudentSummary(array $filters)
    {
        $siswaQuery = Siswa::with('kelas')->orderBy('nama_siswa');

        if (!empty($filters['kelas_id'])) {
            $siswaQuery->where('kelas_id', $filters['kelas_id']);
        }
        if (!empty($filters['search'])) {
            $s = $filters['search'];
            $siswaQuery->where(function ($q) use ($s) {
                $q->where('nis', 'like', "%{$s}%")
                  ->orWhere('nama_siswa', 'like', "%{$s}%");
            });
        }

        $siswas = $siswaQuery->get();

        $records = Kehadiran::whereIn('siswa_id', $siswas->pluck('id'))
            ->whereDate('tanggal', '>=', $filters['tanggal_mulai'])
            ->whereDate('tanggal', '<=', $filters['tanggal_selesai'])
            ->get()
            ->groupBy('siswa_id');

        return $siswas->map(function ($siswa) use ($records) {
            $items = $records->get($siswa->id, collect());
            $hadir = $items->where('status', 'Hadir')->count();
            $sakit = $items->where('status', 'Sakit')->count();
            $izin = $items->where('status', 'Izin')->count();
            $alpa = $items->where('status', 'Alpa')->count();
            $total = $hadir + $sakit + $izin + $alpa;
            $persen = $total > 0 ? round(($hadir / $total) * 100, 1) : 0;

            return [
                'siswa' => $siswa,
                'Hadir' => $hadir,
                'Sakit' => $sakit,
                'Izin' => $izin,
                'Alpa' => $alpa,
                'total' => $total,
                'persen' => $persen,
            ];
        });
    }

    private function formatSiswaPayload(Siswa $siswa, Kehadiran $kehadiran): array
    {
        return [
            'id' => $siswa->id,
            'nis' => $siswa->nis,
            'nama_siswa' => $siswa->nama_siswa,
            'kelas' => $siswa->kelas->nama_kelas ?? '-',
            'foto_url' => $siswa->foto ? asset('storage/' . $siswa->foto) : null,
            'status' => $kehadiran->status,
            'jam_masuk' => $kehadiran->jam_masuk ? substr($kehadiran->jam_masuk, 0, 5) : '-',
            'keterangan' => $kehadiran->keterangan,
        ];
    }
}
