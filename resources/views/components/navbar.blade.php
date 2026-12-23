@php
    $isAdminMode = session('active_role') === 'admin'
        || request()->routeIs('admin.*')
        || (bool) session('admin_verified');

    $homeRoute = $isAdminMode && \Illuminate\Support\Facades\Route::has('admin.dashboard')
        ? route('admin.dashboard')
        : route('pkl.dashboard');

    $profileUrl = $isAdminMode && \Illuminate\Support\Facades\Route::has('admin.profile')
        ? route('admin.profile')
        : route('profile.index');

    $profileActive = $isAdminMode
        ? request()->routeIs('admin.profile')
        : request()->routeIs('profile.*');
@endphp

<div class="mx-auto max-w-6xl px-4 pt-6 sm:px-6">
    {{-- Top Bar --}}
    <header class="flex items-center justify-between gap-4">
        <a href="{{ $homeRoute }}" class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl border border-indigo-500/40 bg-indigo-500/15 text-indigo-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
            </div>
            <div>
                <div class="text-sm font-bold tracking-tight text-white">
                    Absen<span class="text-sky-400">PKL</span>
                </div>
                <div class="text-xs text-slate-400">
                    {{ $isAdminMode ? 'Kecamatan Kemang · Admin' : 'Kecamatan Kemang' }}
                </div>
            </div>
        </a>

        <a
            href="{{ route('guide') }}"
            class="inline-flex items-center gap-2 rounded-xl border border-slate-800 bg-[#0f1626] px-4 py-2 text-xs font-medium text-slate-200 transition hover:border-slate-700 hover:bg-slate-800/80"
        >
            <span class="flex h-4 w-4 items-center justify-center rounded-full border border-slate-500 text-[10px]">?</span>
            Panduan aplikasi
        </a>
    </header>

    {{-- Navigation Tabs --}}
    <nav class="mt-6 inline-flex flex-wrap items-center gap-1 rounded-2xl border border-slate-800/90 bg-[#0e1525] p-1" aria-label="Navigasi Utama">
        @if ($isAdminMode)
            <a
                href="{{ route('admin.dashboard') }}"
                class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs transition {{ request()->routeIs('admin.dashboard') ? 'bg-slate-800 font-semibold text-white' : 'font-medium text-slate-400 hover:text-slate-200' }}"
            >
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                </svg>
                <span>Dashboard</span>
            </a>

            <a
                href="{{ route('admin.participants') }}"
                class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs transition {{ request()->routeIs('admin.participants') ? 'bg-slate-800 font-semibold text-white' : 'font-medium text-slate-400 hover:text-slate-200' }}"
            >
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                </svg>
                <span>Daftar Nama PKL</span>
            </a>

            <a
                href="{{ route('admin.full_attendance') }}"
                class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs transition {{ request()->routeIs('admin.full_attendance') ? 'bg-slate-800 font-semibold text-white' : 'font-medium text-slate-400 hover:text-slate-200' }}"
            >
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                </svg>
                <span>Daftar Absensi</span>
            </a>

            <a
                href="{{ route('admin.detail_attendance') }}"
                class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs transition {{ request()->routeIs('admin.detail_attendance') ? 'bg-slate-800 font-semibold text-white' : 'font-medium text-slate-400 hover:text-slate-200' }}"
            >
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                </svg>
                <span>Detail Absensi</span>
            </a>
        @else
            <a
                href="{{ route('pkl.dashboard') }}"
                class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs transition {{ request()->routeIs('pkl.dashboard') ? 'bg-slate-800 font-semibold text-white' : 'font-medium text-slate-400 hover:text-slate-200' }}"
            >
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                </svg>
                <span>Dashboard</span>
            </a>

            <a
                href="{{ route('pkl.detail') }}"
                class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs transition {{ request()->routeIs('pkl.detail') ? 'bg-slate-800 font-semibold text-white' : 'font-medium text-slate-400 hover:text-slate-200' }}"
            >
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                </svg>
                <span>Detail Absensi</span>
            </a>
        @endif

        <a
            href="{{ $profileUrl }}"
            class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs transition {{ $profileActive ? 'bg-slate-800 font-semibold text-white' : 'font-medium text-slate-400 hover:text-slate-200' }}"
        >
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
            </svg>
            <span>Profil</span>
        </a>
    </nav>
</div>