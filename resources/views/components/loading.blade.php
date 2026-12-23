<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memuat Aplikasi — Kecamatan Kemang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen flex-col bg-slate-950 text-slate-100 antialiased">
    <main class="flex flex-1 flex-col items-center justify-center px-4 text-center">
        <div class="mb-4 h-14 w-14 animate-spin rounded-full border-4 border-slate-800 border-t-sky-500"></div>
        <span class="rounded-full border border-sky-500/30 bg-sky-500/10 px-3 py-1 text-xs font-semibold text-sky-400">
            KECAMATAN KEMANG
        </span>
        <h1 class="mt-3 text-2xl font-bold text-white">Aplikasi Absensi PKL</h1>
        <p class="mt-1 text-sm text-slate-400">Menyiapkan portal peserta PKL & monitoring admin...</p>
    </main>

    <footer class="border-t border-slate-800 bg-slate-900 py-4 text-center text-xs text-slate-400 sm:text-sm">
        <div class="mx-auto max-w-7xl px-4">
            <span class="font-semibold text-white">Kecamatan Kemang</span> — Aplikasi Absensi PKL Multi-Sekolah
        </div>
    </footer>

    <script>
        setTimeout(() => {
            window.location.href = "{{ route('guide') }}";
        }, 1800);
    </script>
</body>
</html>