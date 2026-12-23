<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Khusus Admin — Kecamatan Kemang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen flex-col bg-slate-950 text-slate-100 antialiased">
    <main class="mx-auto w-full max-w-md flex-1 px-4 py-10">
        <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 space-y-5">
            <h1 class="text-xl font-bold text-white">Login Khusus Admin</h1>
            @if($errors->any())
                <div class="rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-xs text-rose-300">
                    {{ $errors->first() }}
                </div>
            @endif
            <form method="POST" action="{{ route('admin.reauth.submit') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs text-slate-300 mb-1">Email Admin</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs text-slate-300 mb-1">Sandi Admin</label>
                    <input type="password" name="password" required class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-white">
                </div>
                <button type="submit" class="w-full rounded-xl bg-sky-600 py-2.5 text-sm font-semibold text-white hover:bg-sky-500">
                    Masuk Admin
                </button>
            </form>
        </div>
    </main>
    <footer class="border-t border-slate-800 bg-slate-900 py-4 text-center text-xs text-slate-400 sm:text-sm">
        <div class="mx-auto max-w-7xl px-4">
            <span class="font-semibold text-white">Kecamatan Kemang</span> — Aplikasi Absensi PKL Multi-Sekolah
        </div>
    </footer>
</body>
</html>