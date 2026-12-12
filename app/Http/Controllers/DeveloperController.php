<?php

namespace App\Http\Controllers;

use App\Models\Kehadiran;
use App\Models\Pengaturan;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

class DeveloperController extends Controller
{
    public function index()
    {
        $pengaturan = $this->ensureSetting();
        $themes = Pengaturan::themes();

        $systemInfo = [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'app_env' => config('app.env'),
            'app_debug' => config('app.debug'),
            'timezone' => config('app.timezone'),
            'db_connection' => config('database.default'),
            'db_database' => config('database.connections.' . config('database.default') . '.database'),
            'server_os' => PHP_OS_FAMILY,
            'storage_link' => file_exists(public_path('storage')),
            'vite_build' => file_exists(public_path('build/manifest.json')),
        ];

        $tableCounts = [];
        foreach (['users', 'kelas', 'siswas', 'kehadirans', 'pengaturan', 'migrations'] as $table) {
            try {
                $tableCounts[$table] = DB::table($table)->count();
            } catch (\Throwable $e) {
                $tableCounts[$table] = '-';
            }
        }

        $logLines = $this->readRecentLogs(80);
        $logSize = File::exists(storage_path('logs/laravel.log'))
            ? round(File::size(storage_path('logs/laravel.log')) / 1024, 1) . ' KB'
            : '0 KB';

        return view('developer.index', compact(
            'pengaturan',
            'themes',
            'systemInfo',
            'tableCounts',
            'logLines',
            'logSize'
        ));
    }

    /**
     * Halaman khusus Studio Tema & Warna.
     */
    public function themesPage()
    {
        $pengaturan = $this->ensureSetting();
        $themes = Pengaturan::themes();

        return view('developer.tema', compact('pengaturan', 'themes'));
    }

    public function updateConfig(Request $request)
    {
        $validThemes = array_merge(array_keys(Pengaturan::themes()), ['custom']);

        $request->validate([
            'tema_warna' => ['required', Rule::in($validThemes)],
            'mode_tampilan' => ['nullable', Rule::in(['light', 'dark'])],
            'warna_kustom' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'catatan_pengembang' => 'nullable|string|max:2000',
        ]);

        $pengaturan = $this->ensureSetting();

        $pengaturan->update([
            'tema_warna' => $request->input('tema_warna'),
            'mode_tampilan' => $request->input('mode_tampilan', $pengaturan->mode_tampilan ?? 'light'),
            'warna_kustom' => $request->input('warna_kustom', $pengaturan->warna_kustom ?: '#ec4899'),
            'mode_pengembang' => $request->boolean('mode_pengembang'),
            'tampilkan_jam_realtime' => $request->boolean('tampilkan_jam_realtime'),
            'catatan_pengembang' => $request->input('catatan_pengembang'),
        ]);

        return back()->with('success', 'Konfigurasi tema warna & opsi pengembang berhasil disimpan!');
    }

    public function switchTheme(Request $request)
    {
        $validThemes = array_merge(array_keys(Pengaturan::themes()), ['custom']);

        $request->validate([
            'tema_warna' => ['required', Rule::in($validThemes)],
            'warna_kustom' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        $pengaturan = $this->ensureSetting();

        $payload = ['tema_warna' => $request->input('tema_warna')];
        if ($request->filled('warna_kustom')) {
            $payload['warna_kustom'] = $request->input('warna_kustom');
        }

        $pengaturan->update($payload);
        $themeName = $pengaturan->fresh()->activeTheme()['name'];

        return back()->with('success', "Tema tampilan berhasil diubah ke {$themeName}!");
    }

    /**
     * Toggle atau atur mode tampilan gelap / terang.
     */
    public function toggleMode(Request $request)
    {
        $request->validate([
            'mode_tampilan' => ['nullable', Rule::in(['light', 'dark'])],
        ]);

        $pengaturan = $this->ensureSetting();
        $nextMode = $request->input('mode_tampilan')
            ?: (($pengaturan->mode_tampilan ?? 'light') === 'dark' ? 'light' : 'dark');

        $pengaturan->update(['mode_tampilan' => $nextMode]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'mode_tampilan' => $nextMode,
                'message' => $nextMode === 'dark' ? 'Mode Gelap diaktifkan.' : 'Mode Terang diaktifkan.',
            ]);
        }

        return back()->with('success', $nextMode === 'dark' ? 'Mode Gelap diaktifkan!' : 'Mode Terang diaktifkan!');
    }

    public function clearCache(Request $request)
    {
        $action = $request->input('action', 'optimize');

        match ($action) {
            'view' => Artisan::call('view:clear'),
            'route' => Artisan::call('route:clear'),
            'config' => Artisan::call('config:clear'),
            'cache' => Artisan::call('cache:clear'),
            default => Artisan::call('optimize:clear'),
        };

        return redirect()->route('developer.index')
            ->with('success', 'Cache aplikasi berhasil dibersihkan (' . strtoupper($action) . ').');
    }

    public function seedDemoAttendance()
    {
        $siswas = Siswa::all();

        if ($siswas->isEmpty()) {
            return redirect()->route('developer.index')
                ->with('error', 'Tidak dapat membuat data absensi demo karena belum ada data siswa.');
        }

        $userId = Auth::id();
        $created = 0;

        for ($d = 6; $d >= 0; $d--) {
            $tanggal = Carbon::today()->subDays($d)->toDateString();

            foreach ($siswas as $siswa) {
                $exists = Kehadiran::where('siswa_id', $siswa->id)
                    ->whereDate('tanggal', $tanggal)
                    ->exists();

                if ($exists) {
                    continue;
                }

                $roll = random_int(1, 100);
                if ($roll <= 82) {
                    $status = 'Hadir';
                    $minute = str_pad((string) random_int(0, 35), 2, '0', STR_PAD_LEFT);
                    $jam = "07:{$minute}:00";
                    $ket = $minute > '30' ? 'Terlambat (Data Demo)' : 'Tepat waktu (Data Demo)';
                } elseif ($roll <= 89) {
                    $status = 'Sakit';
                    $jam = null;
                    $ket = 'Surat keterangan sakit (Data Demo)';
                } elseif ($roll <= 95) {
                    $status = 'Izin';
                    $jam = null;
                    $ket = 'Izin keperluan keluarga (Data Demo)';
                } else {
                    $status = 'Alpa';
                    $jam = null;
                    $ket = 'Tanpa keterangan (Data Demo)';
                }

                Kehadiran::create([
                    'siswa_id' => $siswa->id,
                    'user_id' => $userId,
                    'tanggal' => $tanggal,
                    'jam_masuk' => $jam,
                    'status' => $status,
                    'keterangan' => $ket,
                ]);
                $created++;
            }
        }

        return redirect()->route('developer.index')
            ->with('success', "Berhasil menambahkan {$created} data absensi demo untuk 7 hari terakhir.");
    }

    public function resetDemoAttendance()
    {
        $deleted = Kehadiran::query()->delete();

        return redirect()->route('developer.index')
            ->with('success', "Berhasil menghapus {$deleted} catatan riwayat kehadiran.");
    }

    public function clearLog()
    {
        $logPath = storage_path('logs/laravel.log');
        if (File::exists($logPath)) {
            File::put($logPath, '');
        }

        return redirect()->route('developer.index')
            ->with('success', 'File log aplikasi (laravel.log) berhasil dikosongkan.');
    }

    private function ensureSetting(): Pengaturan
    {
        return Pengaturan::firstOrCreate([], [
            'nama_sekolah' => 'SMKN 1 Tilatang Kamang',
            'tema_warna' => 'sakura_pink',
            'mode_tampilan' => 'light',
            'warna_kustom' => '#ec4899',
            'mode_pengembang' => true,
            'tampilkan_jam_realtime' => true,
        ]);
    }

    private function readRecentLogs(int $maxLines = 80): array
    {
        $logPath = storage_path('logs/laravel.log');
        if (!File::exists($logPath)) {
            return [];
        }

        $content = File::get($logPath);
        if (trim($content) === '') {
            return [];
        }

        $lines = preg_split("/\r\n|\n|\r/", trim($content));

        return array_slice($lines, -$maxLines);
    }
}
