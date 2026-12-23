<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Absensi — Admin Kecamatan Kemang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#070b14] text-slate-100 antialiased">
    <x-navbar />

    <div class="mx-auto max-w-6xl px-4 pb-12 pt-7 sm:px-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <div class="text-xs font-medium text-slate-400">
                    {{ now()->locale('id')->translatedFormat('l, d F Y') }} · WIB
                </div>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-white">
                    Detail Absensi &amp; Izin / Sakit Peserta PKL
                </h1>
                <p class="mt-1 text-sm text-slate-400">
                    Pantau rekap izin, sakit mingguan, alasan pengajuan, dan riwayat absensi peserta PKL.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if (\Illuminate\Support\Facades\Route::has('admin.export_detail_pdf'))
                    <a
                        href="{{ route('admin.export_detail_pdf') }}"
                        class="rounded-xl bg-blue-600 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-blue-500"
                    >
                        Unduh PDF
                    </a>
                @endif
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="rounded-xl border border-slate-700/80 bg-slate-800/70 px-3.5 py-2 text-xs font-semibold text-slate-200 transition hover:bg-slate-800"
                >
                    Kembali ke Dashboard
                </a>
            </div>
        </div>

        {{-- Ringkasan Metrik Per Peserta --}}
        <section class="mt-6 rounded-2xl border border-slate-800/90 bg-[#0d1424] p-6">
            <h2 class="text-base font-semibold text-white">Rekap Izin &amp; Sakit Peserta ({{ $metrics->count() }})</h2>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-800 text-xs uppercase text-slate-400">
                            <th class="px-3 py-2.5">Nama Peserta</th>
                            <th class="px-3 py-2.5">Jumlah Pengajuan Izin</th>
                            <th class="px-3 py-2.5">Total Hari Izin</th>
                            <th class="px-3 py-2.5">Sakit Minggu Ini</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/70">
                        @forelse ($metrics as $item)
                            @php
                                $izinColor = $item['izin_color'] ?? 'emerald';
                                $sakitColor = $item['sakit_color'] ?? 'sky';

                                $izinBadgeClass = match ($izinColor) {
                                    'red' => 'border-rose-500/40 bg-rose-500/15 text-rose-300',
                                    'yellow' => 'border-amber-500/40 bg-amber-500/15 text-amber-300',
                                    default => 'border-emerald-500/40 bg-emerald-500/15 text-emerald-300',
                                };

                                $sakitBadgeClass = match ($sakitColor) {
                                    'yellow' => 'border-amber-500/40 bg-amber-500/15 text-amber-300',
                                    default => 'border-sky-500/40 bg-sky-500/15 text-sky-300',
                                };
                            @endphp
                            <tr>
                                <td class="px-3 py-3 font-medium text-white">
                                    {{ $item['student']?->name ?? '-' }}
                                </td>
                                <td class="px-3 py-3 text-slate-300">
                                    {{ $item['izin_count'] ?? 0 }}x
                                </td>
                                <td class="px-3 py-3">
                                    <span class="rounded-full border px-2.5 py-1 text-xs font-medium {{ $izinBadgeClass }}">
                                        {{ $item['izin_days'] ?? 0 }} hari
                                    </span>
                                </td>
                                <td class="px-3 py-3">
                                    <span class="rounded-full border px-2.5 py-1 text-xs font-medium {{ $sakitBadgeClass }}">
                                        {{ $item['sakit_weekly_count'] ?? 0 }}x minggu ini
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-3 py-6 text-center text-sm text-slate-400">
                                    Belum ada data peserta PKL.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Daftar Alasan Izin / Sakit --}}
        <section class="mt-6 rounded-2xl border border-slate-800/90 bg-[#0d1424] p-6">
            <h2 class="text-base font-semibold text-white">Daftar Pengajuan Izin &amp; Sakit ({{ $reasons->count() }})</h2>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-800 text-xs uppercase text-slate-400">
                            <th class="px-3 py-2.5">Peserta</th>
                            <th class="px-3 py-2.5">Jenis</th>
                            <th class="px-3 py-2.5">Periode</th>
                            <th class="px-3 py-2.5">Alasan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/70">
                        @forelse ($reasons as $leave)
                            <tr>
                                <td class="px-3 py-3 font-medium text-white">
                                    {{ $leave->student?->name ?? '-' }}
                                </td>
                                <td class="px-3 py-3 text-slate-300">
                                    {{ ucfirst($leave->type ?? '-') }}
                                </td>
                                <td class="px-3 py-3 text-xs text-slate-400">
                                    {{ optional($leave->start_date)->format('d M Y') ?? $leave->start_date }}
                                    -
                                    {{ optional($leave->end_date)->format('d M Y') ?? $leave->end_date }}
                                </td>
                                <td class="px-3 py-3 text-slate-300">
                                    {{ $leave->reason ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-3 py-6 text-center text-sm text-slate-400">
                                    Belum ada pengajuan izin atau sakit.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Riwayat Absensi Terbaru --}}
        <section class="mt-6 rounded-2xl border border-slate-800/90 bg-[#0d1424] p-6">
            <h2 class="text-base font-semibold text-white">Riwayat Absensi ({{ $attendances->count() }})</h2>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-800 text-xs uppercase text-slate-400">
                            <th class="px-3 py-2.5">Tanggal</th>
                            <th class="px-3 py-2.5">Peserta</th>
                            <th class="px-3 py-2.5">Masuk</th>
                            <th class="px-3 py-2.5">Pulang</th>
                            <th class="px-3 py-2.5">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/70">
                        @forelse ($attendances as $att)
                            <tr>
                                <td class="px-3 py-3 text-slate-300">
                                    {{ optional($att->date)->format('d M Y') ?? $att->date }}
                                </td>
                                <td class="px-3 py-3 font-medium text-white">
                                    {{ $att->student?->name ?? '-' }}
                                </td>
                                <td class="px-3 py-3 text-xs text-slate-300">
                                    {{ $att->check_in_at ?? $att->clock_in ?? '-' }}
                                </td>
                                <td class="px-3 py-3 text-xs text-slate-300">
                                    {{ $att->check_out_at ?? $att->clock_out ?? '-' }}
                                </td>
                                <td class="px-3 py-3">
                                    <span class="rounded-full border border-slate-700 bg-slate-800/80 px-2.5 py-1 text-xs font-medium text-slate-200">
                                        {{ str_replace('_', ' ', ucfirst($att->status ?? 'hadir')) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-3 py-6 text-center text-sm text-slate-400">
                                    Belum ada catatan absensi.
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