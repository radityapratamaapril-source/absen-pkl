<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Absensi — Kecamatan Kemang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#070b14] text-slate-100 antialiased">
    <x-navbar />

    <div class="mx-auto max-w-6xl px-4 pb-12 pt-7 sm:px-6">
        {{-- Header Halaman & Tombol Ekspor PDF --}}
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-white">
                    Detail Absensi — {{ $student->name }}
                </h1>
                <p class="mt-1 text-sm text-slate-400">
                    Rekap kehadiran harian maupun bulanan peserta PKL.
                </p>
            </div>

            <a
                href="{{ route('pkl.detail.pdf', request()->query()) }}"
                class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-blue-500"
            >
                <span>Ekspor PDF</span>
            </a>
        </div>

        {{-- Pengingat Absen --}}
        <div class="mt-5">
            <x-attendance-reminder />
        </div>

        {{-- Filter Periode / Tanggal / Bulan --}}
        <section class="rounded-2xl border border-slate-800/90 bg-[#0d1424] p-4 sm:p-5">
            <form method="GET" action="{{ route('pkl.detail') }}" class="flex flex-wrap items-center gap-3">
                <select
                    name="period"
                    aria-label="Periode"
                    class="rounded-xl border border-slate-800 bg-[#070b14] px-3.5 py-2 text-xs font-medium text-slate-100 focus:border-blue-500 focus:outline-none"
                >
                    <option value="daily" {{ ($period ?? 'daily') === 'daily' ? 'selected' : '' }}>Per Hari</option>
                    <option value="monthly" {{ ($period ?? 'daily') === 'monthly' ? 'selected' : '' }}>Per Bulan</option>
                </select>

                <input
                    type="date"
                    name="date"
                    value="{{ $date ?? now()->toDateString() }}"
                    aria-label="Tanggal"
                    class="rounded-xl border border-slate-800 bg-[#070b14] px-3.5 py-2 text-xs font-medium text-slate-100 focus:border-blue-500 focus:outline-none"
                >

                <input
                    type="month"
                    name="month"
                    value="{{ $month ?? now()->format('Y-m') }}"
                    aria-label="Bulan"
                    class="rounded-xl border border-slate-800 bg-[#070b14] px-3.5 py-2 text-xs font-medium text-slate-100 focus:border-blue-500 focus:outline-none"
                >

                <button
                    type="submit"
                    class="rounded-xl border border-slate-700 bg-slate-800 px-4 py-2 text-xs font-semibold text-white transition hover:bg-slate-700"
                >
                    Terapkan
                </button>
            </form>
        </section>

        {{-- Tabel Data Absensi --}}
        <section class="mt-5 overflow-hidden rounded-2xl border border-slate-800/90 bg-[#0d1424]">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-800/90 text-xs font-semibold text-slate-300">
                            <th class="px-6 py-4">Nama</th>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Waktu</th>
                            <th class="px-6 py-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @forelse ($records as $record)
                            @php
                                $statusText = ucfirst($record->status ?? 'hadir');
                                $badgeClass = match ($record->status) {
                                    'hadir' => 'border-emerald-500/40 bg-emerald-500/15 text-emerald-300',
                                    'terlambat' => 'border-amber-500/40 bg-amber-500/15 text-amber-300',
                                    'izin' => 'border-sky-500/40 bg-sky-500/15 text-sky-300',
                                    'sakit' => 'border-rose-500/40 bg-rose-500/15 text-rose-300',
                                    default => 'border-slate-700 bg-slate-800/80 text-slate-300',
                                };

                                $checkInTime = $record->check_in_at
                                    ? \Illuminate\Support\Carbon::parse($record->check_in_at)->format('H:i')
                                    : '-';
                                $checkOutTime = $record->check_out_at
                                    ? \Illuminate\Support\Carbon::parse($record->check_out_at)->format('H:i')
                                    : '-';
                            @endphp
                            <tr class="text-xs text-slate-200 hover:bg-slate-800/30">
                                <td class="px-6 py-4 font-semibold text-white">{{ $student->name }}</td>
                                <td class="px-6 py-4 text-slate-300">
                                    {{ \Illuminate\Support\Carbon::parse($record->date)->locale('id')->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-6 py-4 text-slate-300">
                                    Masuk: {{ $checkInTime }} · Pulang: {{ $checkOutTime }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="rounded-full border px-3 py-1 text-xs font-medium {{ $badgeClass }}">
                                        {{ $statusText }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-xs text-slate-400">
                                    Belum ada data.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</body>
</html>