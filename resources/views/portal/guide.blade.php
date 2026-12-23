<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petunjuk & About — Kecamatan Kemang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen flex-col bg-slate-950 text-slate-100 antialiased">
    <main class="mx-auto w-full max-w-2xl flex-1 px-4 py-10">
        <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 space-y-5">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-sky-400">Petunjuk & About</span>
                <h1 class="mt-1 text-2xl font-bold text-white">Absensi PKL Kecamatan Kemang</h1>
                <p class="mt-2 text-sm text-slate-300">
                    Aplikasi absensi untuk peserta PKL dari berbagai sekolah dengan akses lokasi GPS radius 20–30 meter, pemantauan kehadiran oleh admin, dan siap diakses di web maupun mobile (Android & iOS).
                </p>
            </div>

            <ul class="space-y-2 text-sm text-slate-300 list-disc pl-5">
                <li>Masuk menggunakan email pribadi dan sandi pribadi, atau klik daftar akun di bawah form login.</li>
                <li>Role PKL memiliki menu Dashboard dan Detail Absensi, serta Profil dan About.</li>
                <li>Role Admin memiliki menu Dashboard, Detail Absensi, Daftar Nama PKL, dan Daftar Absensi, serta Profil dan About.</li>
            </ul>

            <div class="flex flex-wrap gap-3 pt-2">
                <a href="{{ route('entry') }}" class="rounded-xl bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-sky-500">
                    Lanjut ke Login
                </a>
                <a href="{{ route('register') }}" class="rounded-xl border border-slate-700 bg-slate-800 px-5 py-2.5 text-sm font-semibold text-slate-200 hover:bg-slate-700">
                    Daftar Akun
                </a>
            </div>
        </div>
    </main>

    <footer class="border-t border-slate-800 bg-slate-900 py-4 text-center text-xs text-slate-400 sm:text-sm">
        <div class="mx-auto max-w-7xl px-4">
            <span class="font-semibold text-white">Kecamatan Kemang</span> — Aplikasi Absensi PKL Multi-Sekolah
        </div>
    </footer>
</body>
</html>