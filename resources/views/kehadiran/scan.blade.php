<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-extrabold text-slate-900">Absensi QR Code</h1>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Scanner & Manual Input --}}
        <div class="lg:col-span-7 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                    <div>
                        <h2 class="text-lg font-extrabold text-slate-900">Pemindai QR Code Siswa</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Arahkan kamera ke QR Kartu Pelajar atau ketik NIS siswa.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" id="btn-start-cam"
                                class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition">
                            Aktifkan Kamera
                        </button>
                        <button type="button" id="btn-stop-cam"
                                class="hidden px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition">
                            Matikan Kamera
                        </button>
                    </div>
                </div>

                {{-- Viewport Kamera --}}
                <div class="relative rounded-2xl overflow-hidden bg-slate-900 border border-slate-800 min-h-[280px] flex items-center justify-center">
                    <div id="qr-reader" class="w-full"></div>
                    <div id="qr-placeholder" class="text-center p-8 text-slate-400">
                        <svg class="w-14 h-14 mx-auto mb-3 text-slate-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7V5a2 2 0 012-2h2M17 3h2a2 2 0 012 2v2M21 17v2a2 2 0 01-2 2h-2M7 21H5a2 2 0 01-2-2v-2M7 12h10" />
                        </svg>
                        <p class="text-sm font-semibold text-slate-300">Kamera belum aktif</p>
                        <p class="text-xs text-slate-500 mt-1">Klik "Aktifkan Kamera" atau gunakan input NIS di bawah ini.</p>
                    </div>
                </div>

                {{-- Input NIS Manual / Barcode Gun --}}
                <form id="manual-scan-form" class="mt-5 flex flex-col sm:flex-row gap-3">
                    <input type="text" id="manual-nis-input" autocomplete="off" autofocus
                           placeholder="Ketik atau scan NIS siswa lalu tekan Enter..."
                           class="flex-1 rounded-xl border-slate-300 px-4 py-3 text-sm font-mono focus:border-blue-500 focus:ring-blue-500">
                    <button type="submit"
                            class="px-6 py-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold transition shrink-0">
                        Catat Hadir
                    </button>
                </form>

                {{-- Status Result Box --}}
                <div id="scan-result" class="hidden mt-5 p-4 rounded-2xl border"></div>
            </div>
        </div>

        {{-- Live Stats & Feed --}}
        <div class="lg:col-span-5 space-y-6">
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Hadir Hari Ini</p>
                    <p class="mt-2 text-3xl font-extrabold text-emerald-600 tabular-nums">
                        <span id="live-hadir-count">{{ $totalHadir }}</span>
                        <span class="text-sm font-semibold text-slate-400">/ {{ $totalSiswa }}</span>
                    </p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Batas Masuk</p>
                    <p class="mt-2 text-2xl font-extrabold text-slate-900 tabular-nums">
                        {{ substr($pengaturan->jam_masuk_batas ?? '07:30:00', 0, 5) }} <span class="text-xs font-bold text-slate-400">WIB</span>
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Absensi Masuk Terbaru</h3>
                        <p class="text-xs text-slate-500">Update langsung saat QR dipindai</p>
                    </div>
                    <a href="{{ route('kehadiran.rekap') }}" class="text-xs font-bold text-blue-600 hover:underline">Rekap &rarr;</a>
                </div>

                <div id="live-feed" class="divide-y divide-slate-100 max-h-[420px] overflow-y-auto">
                    @forelse($riwayatHariIni as $item)
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-slate-900 truncate">{{ $item->siswa->nama_siswa ?? '-' }}</p>
                                <p class="text-xs text-slate-500">
                                    {{ $item->siswa->kelas->nama_kelas ?? '-' }} &bull; NIS {{ $item->siswa->nis ?? '-' }}
                                </p>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-bold">
                                    {{ $item->status }}
                                </span>
                                <p class="text-[11px] font-mono text-slate-400 mt-0.5">
                                    {{ $item->jam_masuk ? substr($item->jam_masuk, 0, 5) . ' WIB' : '-' }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <p id="empty-feed-msg" class="py-8 text-center text-sm text-slate-400">Belum ada siswa yang scan hari ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const scanUrl = @json(route('kehadiran.scan-store'));
            const resultBox = document.getElementById('scan-result');
            const manualForm = document.getElementById('manual-scan-form');
            const manualInput = document.getElementById('manual-nis-input');
            const liveFeed = document.getElementById('live-feed');
            const liveCountEl = document.getElementById('live-hadir-count');
            const startBtn = document.getElementById('btn-start-cam');
            const stopBtn = document.getElementById('btn-stop-cam');
            const placeholder = document.getElementById('qr-placeholder');

            let html5Qr = null;
            let lastCode = null;
            let lastTime = 0;

            function playBeep(ok = true) {
                try {
                    const ctx = new (window.AudioContext || window.webkitAudioContext)();
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.frequency.value = ok ? 880 : 320;
                    gain.gain.setValueAtTime(0.12, ctx.currentTime);
                    osc.start();
                    osc.stop(ctx.currentTime + (ok ? 0.14 : 0.25));
                } catch (e) {}
            }

            function showFeedback(type, message, siswa = null) {
                const styles = {
                    success: 'bg-emerald-50 border-emerald-200 text-emerald-900',
                    late: 'bg-amber-50 border-amber-200 text-amber-900',
                    info: 'bg-sky-50 border-sky-200 text-sky-900',
                    error: 'bg-rose-50 border-rose-200 text-rose-900',
                };
                resultBox.className = 'mt-5 p-4 rounded-2xl border ' + (styles[type] || styles.info);

                let detail = '';
                if (siswa) {
                    detail = `
                        <div class="mt-2 pt-2 border-t border-black/10 flex items-center justify-between text-xs">
                            <span><strong>${siswa.nama_siswa}</strong> (${siswa.kelas}) &bull; NIS ${siswa.nis}</span>
                            <span class="font-mono font-bold">${siswa.jam_masuk} WIB</span>
                        </div>
                    `;
                }

                resultBox.innerHTML = `<p class="text-sm font-bold">${message}</p>${detail}`;
                resultBox.classList.remove('hidden');
            }

            async function submitNis(nis) {
                const trimmed = (nis || '').trim();
                if (!trimmed) return;

                try {
                    const res = await fetch(scanUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({ nis: trimmed })
                    });

                    const data = await res.json();

                    if (res.ok && data.success) {
                        playBeep(true);
                        showFeedback(data.terlambat ? 'late' : 'success', data.message, data.siswa);

                        const currentCount = parseInt(liveCountEl.textContent || '0', 10);
                        liveCountEl.textContent = currentCount + 1;

                        document.getElementById('empty-feed-msg')?.remove();
                        const row = document.createElement('div');
                        row.className = 'py-3 flex items-center justify-between gap-3 bg-emerald-50/40 px-2 rounded-xl';
                        row.innerHTML = `
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-slate-900 truncate">${data.siswa.nama_siswa}</p>
                                <p class="text-xs text-slate-500">${data.siswa.kelas} &bull; NIS ${data.siswa.nis}</p>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-bold">${data.siswa.status}</span>
                                <p class="text-[11px] font-mono text-slate-400 mt-0.5">${data.siswa.jam_masuk} WIB</p>
                            </div>
                        `;
                        liveFeed.prepend(row);
                    } else if (data.already_scanned) {
                        playBeep(false);
                        showFeedback('info', data.message, data.siswa);
                    } else {
                        playBeep(false);
                        showFeedback('error', data.message || 'Gagal mencatat kehadiran.');
                    }
                } catch (err) {
                    playBeep(false);
                    showFeedback('error', 'Terjadi kesalahan koneksi saat menghubungi server.');
                }
            }

            manualForm.addEventListener('submit', function (e) {
                e.preventDefault();
                submitNis(manualInput.value);
                manualInput.value = '';
                manualInput.focus();
            });

            startBtn.addEventListener('click', async function () {
                if (!window.Html5Qrcode) {
                    showFeedback('error', 'Library kamera QR tidak tersedia.');
                    return;
                }

                try {
                    placeholder.classList.add('hidden');
                    html5Qr = new window.Html5Qrcode('qr-reader');
                    await html5Qr.start(
                        { facingMode: 'environment' },
                        { fps: 10, qrbox: { width: 220, height: 220 } },
                        (decodedText) => {
                            const now = Date.now();
                            if (decodedText === lastCode && (now - lastTime) < 3000) return;
                            lastCode = decodedText;
                            lastTime = now;
                            submitNis(decodedText);
                        }
                    );
                    startBtn.classList.add('hidden');
                    stopBtn.classList.remove('hidden');
                } catch (err) {
                    placeholder.classList.remove('hidden');
                    showFeedback('error', 'Kamera tidak dapat diakses. Pastikan izin kamera aktif atau gunakan input NIS manual.');
                }
            });

            stopBtn.addEventListener('click', async function () {
                if (html5Qr) {
                    await html5Qr.stop();
                    await html5Qr.clear();
                    html5Qr = null;
                }
                placeholder.classList.remove('hidden');
                stopBtn.classList.add('hidden');
                startBtn.classList.remove('hidden');
            });
        });
    </script>
    @endpush
</x-app-layout>
