<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — Kecamatan Kemang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen flex-col bg-slate-950 text-slate-100 antialiased">
    <main class="mx-auto w-full max-w-md flex-1 px-4 py-10">
        <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 space-y-5">
            <div>
                <h1 class="text-xl font-bold text-white">Daftar Akun</h1>
                <p class="text-xs text-slate-400">Input email, username, role, dan password.</p>
            </div>

            @if($errors->any())
                <div class="rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-xs text-rose-300">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('register.submit') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-white focus:border-sky-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1">Username</label>
                    <input type="text" name="username" value="{{ old('username') }}" required
                        class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-white focus:border-sky-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1">Role</label>
                    <select name="role" required
                        class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-white focus:border-sky-500 focus:outline-none">
                        <option value="siswa" @selected(old('role') === 'siswa')>PKL</option>
                        <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1">Password</label>
                    <input type="password" name="password" required
                        class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-white focus:border-sky-500 focus:outline-none">
                </div>

                <button type="submit" class="w-full rounded-xl bg-sky-600 py-2.5 text-sm font-semibold text-white hover:bg-sky-500">
                    Daftar
                </button>
            </form>

            <div class="border-t border-slate-800 pt-4 text-center text-sm text-slate-400">
                Sudah punya akun?
                <a href="{{ route('entry') }}" class="font-semibold text-sky-400 hover:underline">Login</a>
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