<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Pengaturan extends Model
{
    use HasFactory;

    protected $table = 'pengaturan';

    protected $fillable = [
        'nama_sekolah',
        'npsn',
        'alamat_sekolah',
        'telepon',
        'email',
        'kepala_sekolah',
        'nip_kepala_sekolah',
        'logo',
        'jam_masuk_batas',
        'tema_warna',
        'mode_tampilan',
        'warna_kustom',
        'mode_pengembang',
        'tampilkan_jam_realtime',
        'catatan_pengembang',
    ];

    protected $casts = [
        'mode_pengembang' => 'boolean',
        'tampilkan_jam_realtime' => 'boolean',
    ];

    /**
     * Daftar palet tema tampilan yang tersedia.
     */
    public static function themes(): array
    {
        return [
            'sakura_pink' => [
                'name' => 'Sakura Rose Pink',
                'desc' => 'Pink sakura lembut dengan gradasi rose-magenta mewah',
                'swatch' => ['#ec4899', '#f43f5e', '#d946ef'],
                'vars' => [
                    '--t-bg-from' => '#fff5f8',
                    '--t-bg-via' => '#fdf2f8',
                    '--t-bg-to' => '#ffffff',
                    '--t-dark-bg-from' => '#140812',
                    '--t-dark-bg-via' => '#1d0b1a',
                    '--t-dark-bg-to' => '#0e050d',
                    '--t-dark-card' => '#21101f',
                    '--t-dark-card-alt' => '#2b1628',
                    '--t-sidebar-from' => '#2b0d24',
                    '--t-sidebar-via' => '#20081b',
                    '--t-sidebar-to' => '#140511',
                    '--t-sidebar-border' => 'rgba(244, 114, 182, 0.24)',
                    '--t-primary-from' => '#ec4899',
                    '--t-primary-via' => '#f43f5e',
                    '--t-primary-to' => '#c026d3',
                    '--t-accent' => '#db2777',
                    '--t-accent-dark' => '#be185d',
                    '--t-soft-bg' => '#fdf2f8',
                    '--t-soft-border' => '#fbcfe8',
                    '--t-ring-track' => '#fce7f3',
                ],
            ],
            'rose_gold' => [
                'name' => 'Rose Gold Luxury',
                'desc' => 'Perpaduan pink keemasan lembut bergaya elegan',
                'swatch' => ['#f43f5e', '#fb7185', '#f59e0b'],
                'vars' => [
                    '--t-bg-from' => '#fff6f7',
                    '--t-bg-via' => '#fff8f1',
                    '--t-bg-to' => '#ffffff',
                    '--t-dark-bg-from' => '#170a0e',
                    '--t-dark-bg-via' => '#1f1014',
                    '--t-dark-bg-to' => '#100709',
                    '--t-dark-card' => '#241318',
                    '--t-dark-card-alt' => '#2f1a20',
                    '--t-sidebar-from' => '#33121b',
                    '--t-sidebar-via' => '#260d14',
                    '--t-sidebar-to' => '#18070c',
                    '--t-sidebar-border' => 'rgba(251, 113, 133, 0.25)',
                    '--t-primary-from' => '#e11d48',
                    '--t-primary-via' => '#fb7185',
                    '--t-primary-to' => '#d97706',
                    '--t-accent' => '#e11d48',
                    '--t-accent-dark' => '#be123c',
                    '--t-soft-bg' => '#fff1f2',
                    '--t-soft-border' => '#fecdd3',
                    '--t-ring-track' => '#ffe4e6',
                ],
            ],
            'cotton_candy' => [
                'name' => 'Cotton Candy Pastel',
                'desc' => 'Pink pastel manis berpadu aksen biru langit lembut',
                'swatch' => ['#f472b6', '#ec4899', '#38bdf8'],
                'vars' => [
                    '--t-bg-from' => '#fdf2f8',
                    '--t-bg-via' => '#f0f9ff',
                    '--t-bg-to' => '#ffffff',
                    '--t-dark-bg-from' => '#120b1b',
                    '--t-dark-bg-via' => '#151226',
                    '--t-dark-bg-to' => '#0b0813',
                    '--t-dark-card' => '#1c152b',
                    '--t-dark-card-alt' => '#251c38',
                    '--t-sidebar-from' => '#2a1235',
                    '--t-sidebar-via' => '#1e1030',
                    '--t-sidebar-to' => '#140a22',
                    '--t-sidebar-border' => 'rgba(244, 114, 182, 0.24)',
                    '--t-primary-from' => '#f472b6',
                    '--t-primary-via' => '#ec4899',
                    '--t-primary-to' => '#0ea5e9',
                    '--t-accent' => '#db2777',
                    '--t-accent-dark' => '#be185d',
                    '--t-soft-bg' => '#fdf2f8',
                    '--t-soft-border' => '#fbcfe8',
                    '--t-ring-track' => '#fce7f3',
                ],
            ],
            'berry_neon' => [
                'name' => 'Berry Magenta',
                'desc' => 'Pink berry bold dengan sentuhan magenta modern',
                'swatch' => ['#d946ef', '#ec4899', '#be185d'],
                'vars' => [
                    '--t-bg-from' => '#fdf4ff',
                    '--t-bg-via' => '#fdf2f8',
                    '--t-bg-to' => '#ffffff',
                    '--t-dark-bg-from' => '#16071b',
                    '--t-dark-bg-via' => '#1f0a24',
                    '--t-dark-bg-to' => '#0f0412',
                    '--t-dark-card' => '#25102b',
                    '--t-dark-card-alt' => '#311638',
                    '--t-sidebar-from' => '#310b36',
                    '--t-sidebar-via' => '#240728',
                    '--t-sidebar-to' => '#17041a',
                    '--t-sidebar-border' => 'rgba(232, 121, 249, 0.25)',
                    '--t-primary-from' => '#d946ef',
                    '--t-primary-via' => '#ec4899',
                    '--t-primary-to' => '#be185d',
                    '--t-accent' => '#c026d3',
                    '--t-accent-dark' => '#a21caf',
                    '--t-soft-bg' => '#fae8ff',
                    '--t-soft-border' => '#f5d0fe',
                    '--t-ring-track' => '#fae8ff',
                ],
            ],
            'lavender_orchid' => [
                'name' => 'Orchid Velvet',
                'desc' => 'Perpaduan pink anggrek & ungu pastel yang elegan',
                'swatch' => ['#ec4899', '#a855f7', '#6366f1'],
                'vars' => [
                    '--t-bg-from' => '#faf5ff',
                    '--t-bg-via' => '#fdf2f8',
                    '--t-bg-to' => '#ffffff',
                    '--t-dark-bg-from' => '#11081c',
                    '--t-dark-bg-via' => '#190d28',
                    '--t-dark-bg-to' => '#0b0513',
                    '--t-dark-card' => '#1e122e',
                    '--t-dark-card-alt' => '#28193d',
                    '--t-sidebar-from' => '#250e36',
                    '--t-sidebar-via' => '#1c0929',
                    '--t-sidebar-to' => '#12051b',
                    '--t-sidebar-border' => 'rgba(192, 132, 252, 0.24)',
                    '--t-primary-from' => '#ec4899',
                    '--t-primary-via' => '#a855f7',
                    '--t-primary-to' => '#6366f1',
                    '--t-accent' => '#9333ea',
                    '--t-accent-dark' => '#7e22ce',
                    '--t-soft-bg' => '#faf5ff',
                    '--t-soft-border' => '#e9d5ff',
                    '--t-ring-track' => '#f3e8ff',
                ],
            ],
            'coral_peach' => [
                'name' => 'Coral Blush',
                'desc' => 'Sentuhan coral pink hangat yang ceria & modern',
                'swatch' => ['#fb7185', '#f43f5e', '#fb923c'],
                'vars' => [
                    '--t-bg-from' => '#fff7f5',
                    '--t-bg-via' => '#fff1f2',
                    '--t-bg-to' => '#ffffff',
                    '--t-dark-bg-from' => '#170a0d',
                    '--t-dark-bg-via' => '#210e12',
                    '--t-dark-bg-to' => '#0f0608',
                    '--t-dark-card' => '#261217',
                    '--t-dark-card-alt' => '#33191f',
                    '--t-sidebar-from' => '#2f1018',
                    '--t-sidebar-via' => '#230b11',
                    '--t-sidebar-to' => '#17060a',
                    '--t-sidebar-border' => 'rgba(251, 113, 133, 0.24)',
                    '--t-primary-from' => '#fb7185',
                    '--t-primary-via' => '#f43f5e',
                    '--t-primary-to' => '#f97316',
                    '--t-accent' => '#e11d48',
                    '--t-accent-dark' => '#be123c',
                    '--t-soft-bg' => '#fff1f2',
                    '--t-soft-border' => '#fecdd3',
                    '--t-ring-track' => '#ffe4e6',
                ],
            ],
            'ocean_sapphire' => [
                'name' => 'Ocean Sapphire',
                'desc' => 'Biru safir profesional dengan nuansa akademik bersih',
                'swatch' => ['#2563eb', '#4f46e5', '#0ea5e9'],
                'vars' => [
                    '--t-bg-from' => '#f0f7ff',
                    '--t-bg-via' => '#eef2ff',
                    '--t-bg-to' => '#ffffff',
                    '--t-dark-bg-from' => '#080e1c',
                    '--t-dark-bg-via' => '#0d152a',
                    '--t-dark-bg-to' => '#050914',
                    '--t-dark-card' => '#111c33',
                    '--t-dark-card-alt' => '#182644',
                    '--t-sidebar-from' => '#0f172a',
                    '--t-sidebar-via' => '#172554',
                    '--t-sidebar-to' => '#0b1120',
                    '--t-sidebar-border' => 'rgba(96, 165, 250, 0.24)',
                    '--t-primary-from' => '#2563eb',
                    '--t-primary-via' => '#4f46e5',
                    '--t-primary-to' => '#0284c7',
                    '--t-accent' => '#2563eb',
                    '--t-accent-dark' => '#1d4ed8',
                    '--t-soft-bg' => '#eff6ff',
                    '--t-soft-border' => '#bfdbfe',
                    '--t-ring-track' => '#dbeafe',
                ],
            ],
            'emerald_mint' => [
                'name' => 'Emerald Mint',
                'desc' => 'Hijau mint segar yang tenang dan seimbang',
                'swatch' => ['#10b981', '#0d9488', '#06b6d4'],
                'vars' => [
                    '--t-bg-from' => '#f0fdf7',
                    '--t-bg-via' => '#ecfdf5',
                    '--t-bg-to' => '#ffffff',
                    '--t-dark-bg-from' => '#051510',
                    '--t-dark-bg-via' => '#081f18',
                    '--t-dark-bg-to' => '#030e0a',
                    '--t-dark-card' => '#0c261e',
                    '--t-dark-card-alt' => '#113328',
                    '--t-sidebar-from' => '#062c22',
                    '--t-sidebar-via' => '#042019',
                    '--t-sidebar-to' => '#02140f',
                    '--t-sidebar-border' => 'rgba(52, 211, 153, 0.24)',
                    '--t-primary-from' => '#10b981',
                    '--t-primary-via' => '#0d9488',
                    '--t-primary-to' => '#0891b2',
                    '--t-accent' => '#059669',
                    '--t-accent-dark' => '#047857',
                    '--t-soft-bg' => '#ecfdf5',
                    '--t-soft-border' => '#a7f3d0',
                    '--t-ring-track' => '#d1fae5',
                ],
            ],
        ];
    }

    /**
     * Hasilkan palet CSS dari warna hex kustom.
     */
    public static function buildCustomTheme(string $hex): array
    {
        $clean = preg_match('/^#[0-9A-Fa-f]{6}$/', $hex) ? strtolower($hex) : '#ec4899';
        $light = static::adjustHex($clean, 38);
        $dark = static::adjustHex($clean, -35);
        $softBg = static::mixHex($clean, '#ffffff', 0.90);
        $softBorder = static::mixHex($clean, '#ffffff', 0.72);
        $bgFrom = static::mixHex($clean, '#ffffff', 0.95);
        $darkBg = static::mixHex($clean, '#09090b', 0.88);
        $darkCard = static::mixHex($clean, '#111116', 0.84);
        $darkCardAlt = static::mixHex($clean, '#18181f', 0.78);
        $sidebarFrom = static::mixHex($clean, '#09090b', 0.78);
        $sidebarTo = static::mixHex($clean, '#050507', 0.88);

        return [
            'name' => 'Warna Kustom (' . strtoupper($clean) . ')',
            'desc' => 'Palet warna personal pilihan Anda sendiri',
            'swatch' => [$light, $clean, $dark],
            'vars' => [
                '--t-bg-from' => $bgFrom,
                '--t-bg-via' => '#ffffff',
                '--t-bg-to' => '#ffffff',
                '--t-dark-bg-from' => $darkBg,
                '--t-dark-bg-via' => $darkCard,
                '--t-dark-bg-to' => '#08080c',
                '--t-dark-card' => $darkCard,
                '--t-dark-card-alt' => $darkCardAlt,
                '--t-sidebar-from' => $sidebarFrom,
                '--t-sidebar-via' => $sidebarTo,
                '--t-sidebar-to' => '#07070a',
                '--t-sidebar-border' => 'rgba(255, 255, 255, 0.14)',
                '--t-primary-from' => $light,
                '--t-primary-via' => $clean,
                '--t-primary-to' => $dark,
                '--t-accent' => $clean,
                '--t-accent-dark' => $dark,
                '--t-soft-bg' => $softBg,
                '--t-soft-border' => $softBorder,
                '--t-ring-track' => $softBg,
            ],
        ];
    }

    public function activeTheme(): array
    {
        $key = $this->tema_warna ?? 'sakura_pink';
        if ($key === 'custom' && !empty($this->warna_kustom)) {
            return static::buildCustomTheme($this->warna_kustom);
        }

        $themes = static::themes();

        return $themes[$key] ?? $themes['sakura_pink'];
    }

    public function isDark(): bool
    {
        return ($this->mode_tampilan ?? 'light') === 'dark';
    }

    /**
     * Ambil pengaturan sekolah aktif dengan fallback default yang aman.
     */
    public static function current(): self
    {
        try {
            if (Schema::hasTable('pengaturan')) {
                $setting = static::first();
                if ($setting) {
                    return $setting;
                }
            }
        } catch (\Throwable $e) {
            // Fallback bila database belum siap
        }

        return new static([
            'nama_sekolah' => 'SMKN 1 Tilatang Kamang',
            'alamat_sekolah' => 'Tilatang Kamang, Kab. Agam, Sumatera Barat',
            'jam_masuk_batas' => '07:30:00',
            'tema_warna' => 'sakura_pink',
            'mode_tampilan' => 'light',
            'warna_kustom' => '#ec4899',
            'mode_pengembang' => true,
            'tampilkan_jam_realtime' => true,
        ]);
    }

    private static function adjustHex(string $hex, int $steps): string
    {
        $hex = ltrim($hex, '#');
        $r = max(0, min(255, hexdec(substr($hex, 0, 2)) + $steps));
        $g = max(0, min(255, hexdec(substr($hex, 2, 2)) + $steps));
        $b = max(0, min(255, hexdec(substr($hex, 4, 2)) + $steps));

        return sprintf('#%02x%02x%02x', $r, $g, $b);
    }

    private static function mixHex(string $hex1, string $hex2, float $weight): string
    {
        $h1 = ltrim($hex1, '#');
        $h2 = ltrim($hex2, '#');

        $r = (int) round(hexdec(substr($h1, 0, 2)) * (1 - $weight) + hexdec(substr($h2, 0, 2)) * $weight);
        $g = (int) round(hexdec(substr($h1, 2, 2)) * (1 - $weight) + hexdec(substr($h2, 2, 2)) * $weight);
        $b = (int) round(hexdec(substr($h1, 4, 2)) * (1 - $weight) + hexdec(substr($h2, 4, 2)) * $weight);

        return sprintf('#%02x%02x%02x', max(0, min(255, $r)), max(0, min(255, $g)), max(0, min(255, $b)));
    }
}
