<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil — Kecamatan Kemang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#070b14] text-slate-100 antialiased">
    @php
        $currentUser = $user ?? \App\Models\User::find(session('active_user_id')) ?? \App\Models\User::first();
        $displayName = $currentUser?->name ?: 'Raka Pratama';
        $displayEmail = $currentUser?->email ?: 'peserta@contoh.id';
        $roleLabel = session('active_role') === 'admin' || ($currentUser?->role === 'admin')
            ? 'Admin'
            : 'Peserta PKL';

        $rawAvatar = $currentUser?->avatar_path
            ?? $currentUser?->photo_path
            ?? $currentUser?->photo
            ?? $currentUser?->avatar
            ?? null;

        $avatarUrl = null;
        if (!empty($rawAvatar)) {
            $normalized = str_replace('\\', '/', $rawAvatar);
            if (\Illuminate\Support\Str::startsWith($normalized, ['http://', 'https://', '/'])) {
                $avatarUrl = $normalized;
            } else {
                $cleanPath = \Illuminate\Support\Str::startsWith($normalized, 'storage/')
                    ? \Illuminate\Support\Str::after($normalized, 'storage/')
                    : (\Illuminate\Support\Str::startsWith($normalized, 'public/')
                        ? \Illuminate\Support\Str::after($normalized, 'public/')
                        : $normalized);

                $avatarUrl = asset('storage/' . ltrim($cleanPath, '/')) . '?t=' . now()->timestamp;
            }
        }
    @endphp

    <x-navbar />

    <div class="mx-auto max-w-6xl px-4 pb-12 pt-7 sm:px-6">
        <div class="max-w-4xl">
            <h1 class="text-2xl font-bold tracking-tight text-white">Profil</h1>

            @if (session('success'))
                <div class="mt-4 rounded-xl border border-emerald-500/40 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-4 rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Kartu Identitas & Menu --}}
            <section class="mt-6 rounded-2xl border border-slate-800/90 bg-[#0d1424] p-6">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-slate-700/80 bg-[#142038] text-slate-300">
                            @if ($avatarUrl)
                                <img
                                    src="{{ $avatarUrl }}"
                                    alt="Foto Profil"
                                    class="h-full w-full object-cover"
                                >
                            @else
                                <svg class="h-6 w-6 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                </svg>
                            @endif
                        </div>

                        <div>
                            <div class="text-base font-bold text-white">{{ $displayName }}</div>
                            <div class="mt-0.5 text-xs text-slate-400">{{ $displayEmail }} · {{ $roleLabel }}</div>
                        </div>
                    </div>

                    <form id="photo-upload-form" method="POST" action="{{ route('profile.photo') }}" enctype="multipart/form-data">
                        @csrf
                        <input
                            type="file"
                            id="photo-input"
                            name="photo"
                            accept="image/*"
                            class="hidden"
                            onchange="document.getElementById('photo-upload-form').submit();"
                        >
                        <button
                            type="button"
                            onclick="document.getElementById('photo-input').click();"
                            class="rounded-xl border border-slate-700/90 bg-[#11192c] px-4 py-2 text-xs font-semibold text-slate-100 transition hover:border-slate-600 hover:bg-slate-800"
                        >
                            Pilih foto
                        </button>
                    </form>
                </div>

                <hr class="my-5 border-slate-800/90">

                <div class="space-y-1">
                    <a
                        href="{{ route('about') }}"
                        class="flex items-center gap-3 rounded-xl px-2 py-2.5 text-sm text-slate-200 transition hover:bg-slate-800/50"
                    >
                        <span class="flex h-5 w-5 items-center justify-center rounded-full border border-slate-500 text-xs text-slate-300">i</span>
                        <span>Tentang aplikasi (About)</span>
                    </a>

                    <a
                        href="{{ route('faq') }}"
                        class="flex items-center gap-3 rounded-xl px-2 py-2.5 text-sm text-slate-200 transition hover:bg-slate-800/50"
                    >
                        <span class="flex h-5 w-5 items-center justify-center rounded-full border border-slate-500 text-xs text-slate-300">?</span>
                        <span>Pertanyaan umum (FAQ)</span>
                    </a>

                    <a
                        href="{{ route('entry') }}"
                        class="flex w-full items-center gap-3 rounded-xl px-2 py-2.5 text-left text-sm text-slate-200 transition hover:bg-slate-800/50"
                    >
                        <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                        </svg>
                        <span>Keluar</span>
                    </a>
                </div>
            </section>

            {{-- Kartu Rating dan Saran --}}
            <section class="mt-6 rounded-2xl border border-slate-800/90 bg-[#0d1424] p-6">
                <h2 class="text-base font-bold text-white">Rating dan saran</h2>
                <p class="mt-1 text-xs text-slate-400">
                    Beri nilai dan masukan untuk pengembang. Di mode demo, masukan tidak dikirim.
                </p>

                <form method="POST" action="{{ route('profile.feedback') }}" class="mt-5 space-y-5">
                    @csrf
                    <input type="hidden" name="rating" id="rating-value" value="{{ old('rating', 5) }}">

                    <div>
                        <label class="block text-xs font-semibold text-slate-200">Rating aplikasi</label>
                        <div class="mt-2.5 flex items-center gap-2" id="star-rating-group">
                            @for ($i = 1; $i <= 5; $i++)
                                <button
                                    type="button"
                                    data-rating="{{ $i }}"
                                    onclick="setStarRating({{ $i }})"
                                    class="star-btn flex h-10 w-10 items-center justify-center rounded-xl border border-slate-800 bg-[#11192c] text-slate-400 transition hover:border-slate-600 hover:text-amber-400"
                                    aria-label="Beri rating {{ $i }}"
                                >
                                    ★
                                </button>
                            @endfor
                        </div>
                    </div>

                    <div>
                        <label for="feedback-suggestion" class="block text-xs font-semibold text-slate-200">
                            Saran untuk pengembang
                        </label>
                        <textarea
                            id="feedback-suggestion"
                            name="suggestion"
                            rows="3"
                            required
                            placeholder="Tulis saran Anda..."
                            class="mt-2.5 w-full rounded-xl border border-slate-800 bg-[#0a101d] px-3.5 py-2.5 text-sm text-slate-100 placeholder-slate-500 focus:border-blue-500 focus:outline-none"
                        >{{ old('suggestion') }}</textarea>
                    </div>

                    <div>
                        <button
                            type="submit"
                            class="rounded-xl bg-blue-600 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-blue-500"
                        >
                            Simpan masukan
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </div>

    <script>
        function setStarRating(value) {
            document.getElementById('rating-value').value = value;
            const buttons = document.querySelectorAll('#star-rating-group .star-btn');
            buttons.forEach((btn) => {
                const starVal = Number(btn.getAttribute('data-rating'));
                if (starVal <= value) {
                    btn.classList.add('border-amber-400/60', 'bg-amber-500/15', 'text-amber-400');
                    btn.classList.remove('border-slate-800', 'bg-[#11192c]', 'text-slate-400');
                } else {
                    btn.classList.remove('border-amber-400/60', 'bg-amber-500/15', 'text-amber-400');
                    btn.classList.add('border-slate-800', 'bg-[#11192c]', 'text-slate-400');
                }
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            const initialRating = Number(document.getElementById('rating-value').value || 5);
            setStarRating(initialRating);
        });
    </script>
</body>
</html>