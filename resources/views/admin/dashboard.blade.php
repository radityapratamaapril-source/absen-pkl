<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — Kecamatan Kemang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#070b14] text-slate-100 antialiased">
    @php
        $hadirCount = (int) ($summary['hadir'] ?? 0);
        $izinCount = (int) ($summary['izin'] ?? 0);
        $sakitCount = (int) ($summary['sakit'] ?? 0);
        $alphaCount = (int) ($summary['alpha'] ?? 0);
        $belumAbsenCount = (int) ($summary['belum_absen'] ?? 0);
        $totalPesertaAktif = $activePlacements?->count() ?? ($hadirCount + $izinCount + $sakitCount + $alphaCount + $belumAbsenCount);
    @endphp

    <x-navbar />

    <div class="mx-auto max-w-6xl px-4 pb-12 pt-7 sm:px-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <div class="text-xs font-medium text-slate-400">
                    {{ now()->locale('id')->translatedFormat('l, d F Y') }} · WIB ·
                    <span>Sinkron otomatis tiap 5 detik (Terakhir: <strong id="last-sync-time" class="text-slate-200">{{ now()->format('H:i:s') }}</strong>)</span>
                </div>
                <h1 id="dashboard-date-heading" class="mt-1 text-2xl font-bold tracking-tight text-white">
                    Pemantauan Kehadiran (<span id="active-date-label">{{ $today }}</span>)
                </h1>
                <p class="mt-1 text-sm text-slate-400">
                    Total peserta PKL aktif: <span id="total-active-count" class="font-semibold text-slate-200">{{ $totalPesertaAktif }}</span>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a
                    href="{{ route('admin.participants') }}"
                    class="rounded-xl border border-slate-700/80 bg-slate-800/70 px-3.5 py-2 text-xs font-semibold text-slate-200 transition hover:bg-slate-800"
                >
                    Kelola Peserta PKL
                </a>
                <a
                    href="{{ route('admin.full_attendance') }}"
                    class="rounded-xl bg-blue-600 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-blue-500"
                >
                    Lihat Daftar Absensi
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="mt-5 rounded-xl border border-emerald-500/40 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
                {{ session('success') }}
            </div>
        @endif

        <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
            <div class="rounded-2xl border border-emerald-500/25 bg-[#0d1424] p-5">
                <div class="text-xs font-medium text-emerald-400">Hadir</div>
                <div id="count-hadir" class="mt-2 text-2xl font-bold text-white">{{ $hadirCount }}</div>
            </div>

            <div class="rounded-2xl border border-amber-500/25 bg-[#0d1424] p-5">
                <div class="text-xs font-medium text-amber-400">Izin</div>
                <div id="count-izin" class="mt-2 text-2xl font-bold text-white">{{ $izinCount }}</div>
            </div>

            <div class="rounded-2xl border border-sky-500/25 bg-[#0d1424] p-5">
                <div class="text-xs font-medium text-sky-400">Sakit</div>
                <div id="count-sakit" class="mt-2 text-2xl font-bold text-white">{{ $sakitCount }}</div>
            </div>

            <div class="rounded-2xl border border-rose-500/25 bg-[#0d1424] p-5">
                <div class="text-xs font-medium text-rose-400">Alpha</div>
                <div id="count-alpha" class="mt-2 text-2xl font-bold text-white">{{ $alphaCount }}</div>
            </div>

            <div class="rounded-2xl border border-slate-700/80 bg-[#0d1424] p-5">
                <div class="text-xs font-medium text-slate-300">Belum Absen</div>
                <div id="count-belum-absen" class="mt-2 text-2xl font-bold text-white">{{ $belumAbsenCount }}</div>
            </div>
        </div>

        <div id="empty-placement-notice" class="mt-6 rounded-2xl border border-slate-800 bg-[#0d1424] p-6 text-sm text-slate-400 {{ $totalPesertaAktif > 0 ? 'hidden' : '' }}">
            Belum ada peserta PKL aktif yang tercatat hari ini. Tambahkan atau impor data peserta di menu
            <a href="{{ route('admin.participants') }}" class="font-semibold text-blue-400 underline hover:text-blue-300">
                Daftar Nama PKL
            </a>.
        </div>
    </div>

    <script>
        (() => {
            const endpoint = @json(route('admin.live_summary'));
            let currentDate = @json($today);

            async function refreshAttendanceSummary() {
                try {
                    const response = await fetch(endpoint, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                        cache: 'no-store',
                    });

                    if (!response.ok) return;

                    const payload = await response.json();
                    if (payload.date && payload.date !== currentDate) {
                        window.location.reload();
                        return;
                    }

                    const s = payload.summary || {};
                    document.getElementById('count-hadir').textContent = s.hadir ?? 0;
                    document.getElementById('count-izin').textContent = s.izin ?? 0;
                    document.getElementById('count-sakit').textContent = s.sakit ?? 0;
                    document.getElementById('count-alpha').textContent = s.alpha ?? 0;
                    document.getElementById('count-belum-absen').textContent = s.belum_absen ?? 0;
                    document.getElementById('total-active-count').textContent = payload.total_active ?? 0;

                    if (payload.synced_at) {
                        document.getElementById('last-sync-time').textContent = payload.synced_at;
                    }

                    const notice = document.getElementById('empty-placement-notice');
                    if (notice) {
                        if ((payload.total_active ?? 0) > 0) {
                            notice.classList.add('hidden');
                        } else {
                            notice.classList.remove('hidden');
                        }
                    }
                } catch (_) {
                    // Abaikan error jaringan sementara; akan dicoba lagi pada interval berikutnya
                }
            }

            setInterval(refreshAttendanceSummary, 5000);
            document.addEventListener('visibilitychange', () => {
                if (!document.hidden) {
                    refreshAttendanceSummary();
                }
            });
        })();
    </script>
</body>
</html>