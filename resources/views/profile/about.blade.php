<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Aplikasi — Kecamatan Kemang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#070b14] text-slate-100 antialiased">
    <x-navbar />

    <div class="mx-auto max-w-6xl px-4 pb-12 pt-7 sm:px-6">
        <div class="max-w-4xl">
            <h1 class="text-2xl font-bold tracking-tight text-white">Tentang Aplikasi</h1>
            <p class="mt-1 text-sm text-slate-400">
                Sistem pencatatan kehadiran peserta Praktik Kerja Lapangan (PKL) di lingkungan Kecamatan Kemang.
            </p>

            <section class="mt-6 rounded-2xl border border-slate-800/90 bg-[#0d1424] p-6">
                <h2 class="text-base font-semibold text-white">AbsenPKL — Kecamatan Kemang</h2>
                <p class="mt-2.5 text-sm leading-relaxed text-slate-400">
                    Aplikasi ini dirancang untuk mempermudah peserta PKL dari berbagai sekolah mencatat kehadiran harian secara terstruktur, memantau informasi penempatan dan pembimbing, serta mengunduh rekap absensi dalam format PDF.
                </p>

                <div class="mt-6 grid grid-cols-1 gap-5 border-t border-slate-800/90 pt-5 sm:grid-cols-3">
                    <div>
                        <div class="text-xs text-slate-400">Instansi</div>
                        <div class="mt-1 text-sm font-semibold text-white">Kecamatan Kemang</div>
                    </div>
                    <div>
                        <div class="text-xs text-slate-400">Verifikasi Lokasi</div>
                        <div class="mt-1 text-sm font-semibold text-white">Geofencing GPS (25–30 m)</div>
                    </div>
                    <div>
                        <div class="text-xs text-slate-400">Format Rekap</div>
                        <div class="mt-1 text-sm font-semibold text-white">Harian, Bulanan & PDF</div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</body>
</html>