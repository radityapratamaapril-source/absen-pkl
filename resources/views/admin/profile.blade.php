<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Admin — Kecamatan Kemang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#070b14] text-slate-100 antialiased">
    @php
        $adminId = session('admin_user_id');
        $adminAccount = $admin
            ?? $user
            ?? ($adminId ? \App\Models\User::where('id', $adminId)->where('role', \App\Models\User::ROLE_ADMIN)->first() : null)
            ?? (auth()->check() && auth()->user()->role === \App\Models\User::ROLE_ADMIN ? auth()->user() : null);

        $displayName = $adminAccount?->name ?? 'Admin Kecamatan Kemang';
        $displayEmail = $adminAccount?->email ?? '-';

        $photoUrl = $adminPhoto
            ?? (session('admin_photo_data') ?: null)
            ?? (session('admin_photo') ? asset('storage/' . ltrim(session('admin_photo'), '/')) : null);

        $photoAction = \Illuminate\Support\Facades\Route::has('admin.profile.photo')
            ? route('admin.profile.photo')
            : (\Illuminate\Support\Facades\Route::has('profile.photo') ? route('profile.photo') : null);

        $logoutAction = \Illuminate\Support\Facades\Route::has('admin.logout')
            ? route('admin.logout')
            : (\Illuminate\Support\Facades\Route::has('logout') ? route('logout') : url('/admin/logout'));
    @endphp

    <x-navbar />

    <div class="mx-auto max-w-4xl px-4 pb-12 pt-7 sm:px-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <div class="inline-flex items-center gap-2 text-xs font-medium text-indigo-400">
                    <span class="rounded-md border border-indigo-500/30 bg-indigo-500/10 px-2 py-0.5 text-[11px] font-semibold uppercase tracking-wide text-indigo-300">
                        Akun Administrator
                    </span>
                    <span>Kecamatan Kemang</span>
                </div>
                <h1 class="mt-1.5 text-2xl font-bold tracking-tight text-white">
                    Profil Admin
                </h1>
            </div>

            <a
                href="{{ route('admin.dashboard') }}"
                class="rounded-xl border border-slate-700/80 bg-slate-800/70 px-3.5 py-2 text-xs font-semibold text-slate-200 transition hover:bg-slate-800"
            >
                Kembali ke Dashboard
            </a>
        </div>

        @if (session('success'))
            <div class="mt-5 rounded-xl border border-emerald-500/40 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-5 rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Kartu Identitas & Avatar Default Admin --}}
        <section class="mt-6 rounded-2xl border border-indigo-500/25 bg-[#0d1424] p-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-4">
                    <div class="relative h-16 w-16 shrink-0 overflow-hidden rounded-2xl border border-indigo-400/40 bg-indigo-950/70 shadow-inner">
                        @if ($photoUrl)
                            <img
                                id="admin-avatar-preview"
                                src="{{ $photoUrl }}"
                                alt="Avatar {{ $displayName }}"
                                class="h-full w-full object-cover"
                            >
                        @else
                            {{-- Avatar Default Khusus Admin (SVG Badge) --}}
                            <svg
                                id="admin-default-avatar"
                                viewBox="0 0 64 64"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-full w-full"
                                aria-label="Avatar Default Admin"
                            >
                                <defs>
                                    <linearGradient id="adminBgGrad" x1="0" y1="0" x2="64" y2="64" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#1e1b4b" />
                                        <stop offset="100%" stop-color="#0f172a" />
                                    </linearGradient>
                                    <linearGradient id="adminShieldGrad" x1="18" y1="12" x2="46" y2="52" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#6366f1" />
                                        <stop offset="100%" stop-color="#2563eb" />
                                    </linearGradient>
                                </defs>
                                <rect width="64" height="64" rx="16" fill="url(#adminBgGrad)" />
                                <path
                                    d="M32 12L46 18V30.5C46 40.4 39.9 48.9 32 52C24.1 48.9 18 40.4 18 30.5V18L32 12Z"
                                    fill="url(#adminShieldGrad)"
                                    fill-opacity="0.22"
                                    stroke="#818cf8"
                                    stroke-width="2"
                                />
                                <path
                                    d="M32 23.5C34.7614 23.5 37 25.7386 37 28.5C37 31.2614 34.7614 33.5 32 33.5C29.2386 33.5 27 31.2614 27 28.5C27 25.7386 29.2386 23.5 32 23.5Z"
                                    fill="#e0e7ff"
                                />
                                <path
                                    d="M23.5 41.5C24.8 37.9 28.1 36 32 36C35.9 36 39.2 37.9 40.5 41.5"
                                    stroke="#e0e7ff"
                                    stroke-width="2.4"
                                    stroke-linecap="round"
                                />
                            </svg>
                        @endif
                    </div>

                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-lg font-semibold text-white">{{ $displayName }}</h2>
                            <span class="rounded-full border border-indigo-400/35 bg-indigo-500/15 px-2.5 py-0.5 text-[11px] font-semibold text-indigo-300">
                                Admin
                            </span>
                        </div>
                        <p class="mt-0.5 text-sm text-slate-400">{{ $displayEmail }}</p>
                        <p class="mt-1 text-xs text-slate-500">
                            Hak akses: Pemantauan Kehadiran, Daftar Peserta PKL &amp; Rekap Absensi
                        </p>
                    </div>
                </div>

                @if ($photoAction)
                    <form method="POST" action="{{ $photoAction }}" enctype="multipart/form-data" class="flex items-center gap-2">
                        @csrf
                        <label
                            for="admin_photo_input"
                            class="cursor-pointer rounded-xl border border-slate-700/80 bg-slate-800/80 px-3.5 py-2 text-xs font-semibold text-slate-200 transition hover:bg-slate-800"
                        >
                            Pilih foto
                        </label>
                        <input
                            id="admin_photo_input"
                            type="file"
                            name="photo"
                            accept="image/png,image/jpeg,image/webp"
                            class="hidden"
                            onchange="this.form.submit()"
                        >
                    </form>
                @endif
            </div>

            {{-- Tautan Navigasi Admin & Logout --}}
            <div class="mt-6 divide-y divide-slate-800/80 border-t border-slate-800/80 pt-2 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-between py-3 text-slate-200 transition hover:text-indigo-300">
                    <span>Ringkasan Kehadiran Harian</span>
                    <span class="text-xs text-slate-500">Dashboard →</span>
                </a>

                <a href="{{ route('admin.participants') }}" class="flex items-center justify-between py-3 text-slate-200 transition hover:text-indigo-300">
                    <span>Kelola &amp; Impor Peserta PKL</span>
                    <span class="text-xs text-slate-500">Daftar PKL →</span>
                </a>

                <a href="{{ route('admin.full_attendance') }}" class="flex items-center justify-between py-3 text-slate-200 transition hover:text-indigo-300">
                    <span>Rekap Absensi Bulanan &amp; Tahunan</span>
                    <span class="text-xs text-slate-500">Daftar Absensi →</span>
                </a>

                @if (\Illuminate\Support\Facades\Route::has('about'))
                    <a href="{{ route('about') }}" class="flex items-center justify-between py-3 text-slate-200 transition hover:text-indigo-300">
                        <span>Tentang aplikasi (About)</span>
                        <span class="text-xs text-slate-500">Buka →</span>
                    </a>
                @endif

                @if (\Illuminate\Support\Facades\Route::has('faq'))
                    <a href="{{ route('faq') }}" class="flex items-center justify-between py-3 text-slate-200 transition hover:text-indigo-300">
                        <span>Pertanyaan umum (FAQ)</span>
                        <span class="text-xs text-slate-500">Buka →</span>
                    </a>
                @endif

                <form method="POST" action="{{ $logoutAction }}" class="py-3">
                    @csrf
                    <button
                        type="submit"
                        class="flex w-full items-center justify-between text-left font-medium text-rose-300 transition hover:text-rose-200"
                    >
                        <span>Keluar dari akun</span>
                        <span class="text-xs text-rose-400">Logout →</span>
                    </button>
                </form>
            </div>
        </section>

        {{-- Masukan & Catatan Pengelola --}}
        @if (\Illuminate\Support\Facades\Route::has('profile.feedback'))
            <section class="mt-6 rounded-2xl border border-slate-800/90 bg-[#0d1424] p-6">
                <h2 class="text-base font-semibold text-white">Rating dan saran</h2>
                <p class="mt-1 text-xs text-slate-400">
                    Kirim rating atau catatan pengembangan sistem Absensi PKL Kecamatan Kemang.
                </p>

                <form method="POST" action="{{ route('profile.feedback') }}" class="mt-4 space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-medium text-slate-300">Rating aplikasi</label>
                        <div class="mt-2 flex items-center gap-2" id="rating-stars">
                            @for ($i = 1; $i <= 5; $i++)
                                <button
                                    type="button"
                                    data-rating="{{ $i }}"
                                    class="rating-btn flex h-9 w-9 items-center justify-center rounded-xl border border-amber-500/30 bg-amber-500/10 text-sm font-semibold text-amber-300 transition hover:bg-amber-500/20"
                                >
                                    {{ $i }}★
                                </button>
                            @endfor
                        </div>
                        <input type="hidden" name="rating" id="rating-value" value="{{ old('rating', 5) }}">
                    </div>

                    <div>
                        <label for="message" class="block text-xs font-medium text-slate-300">Saran untuk pengembang</label>
                        <textarea
                            id="message"
                            name="message"
                            rows="3"
                            placeholder="Tulis saran atau kendala teknis..."
                            class="mt-1.5 w-full rounded-xl border border-slate-800 bg-[#070b14] px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-indigo-500 focus:outline-none"
                        >{{ old('message') }}</textarea>
                    </div>

                    <button
                        type="submit"
                        class="rounded-xl bg-indigo-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-indigo-500"
                    >
                        Simpan masukan
                    </button>
                </form>
            </section>
        @endif
    </div>

    <script>
        (() => {
            const buttons = document.querySelectorAll('.rating-btn');
            const input = document.getElementById('rating-value');
            if (!buttons.length || !input) return;

            function paintRating(val) {
                buttons.forEach((btn) => {
                    const active = Number(btn.dataset.rating) <= Number(val);
                    btn.classList.toggle('bg-amber-500/25', active);
                    btn.classList.toggle('border-amber-400', active);
                    btn.classList.toggle('text-amber-200', active);
                });
            }

            paintRating(input.value || 5);

            buttons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    input.value = btn.dataset.rating;
                    paintRating(input.value);
                });
            });
        })();
    </script>
</body>
</html>