<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Absensi — Admin Kecamatan Kemang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#070b14] text-slate-100 antialiased">
    @php
        $months = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];
        $currentYear = (int) now()->year;
        $years = range(max(2024, $currentYear - 2), $currentYear + 1);
    @endphp

    <x-navbar />

    <div class="mx-auto max-w-6xl px-4 pb-12 pt-7 sm:px-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <div class="text-xs font-medium text-slate-400">
                    {{ now()->locale('id')->translatedFormat('l, d F Y') }} · WIB
                </div>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-white">
                    Daftar Absensi ({{ $mode === 'year' ? 'Tahun ' . $year : ($months[$month] ?? $month) . ' ' . $year }})
                </h1>
                <p class="mt-1 text-sm text-slate-400">
                    Rekap absensi tersimpan per hari, bulan, dan tahun untuk seluruh peserta PKL.
                </p>
            </div>

            <a
                href="{{ route('admin.dashboard') }}"
                class="rounded-xl border border-slate-700/80 bg-slate-800/70 px-3.5 py-2 text-xs font-semibold text-slate-200 transition hover:bg-slate-800"
            >
                Kembali ke Dashboard
            </a>
        </div>

        {{-- Filter Periode Bulanan / Tahunan --}}
        <section class="mt-6 rounded-2xl border border-slate-800/90 bg-[#0d1424] p-5">
            <form method="GET" action="{{ route('admin.full_attendance') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-4 items-end">
                <div>
                    <label for="mode" class="block text-xs font-medium text-slate-300">Mode Rekap</label>
                    <select
                        id="mode"
                        name="mode"
                        class="mt-1.5 w-full rounded-xl border border-slate-800 bg-[#070b14] px-3 py-2 text-sm text-white focus:border-blue-500 focus:outline-none"
                    >
                        <option value="month" @selected($mode === 'month')>Bulanan</option>
                        <option value="year" @selected($mode === 'year')>Tahunan</option>
                    </select>
                </div>

                <div>
                    <label for="month" class="block text-xs font-medium text-slate-300">Bulan</label>
                    <select
                        id="month"
                        name="month"
                        class="mt-1.5 w-full rounded-xl border border-slate-800 bg-[#070b14] px-3 py-2 text-sm text-white focus:border-blue-500 focus:outline-none"
                    >
                        @foreach ($months as $mNum => $mName)
                            <option value="{{ $mNum }}" @selected((int) $month === $mNum)>{{ $mName }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="year" class="block text-xs font-medium text-slate-300">Tahun</label>
                    <select
                        id="year"
                        name="year"
                        class="mt-1.5 w-full rounded-xl border border-slate-800 bg-[#070b14] px-3 py-2 text-sm text-white focus:border-blue-500 focus:outline-none"
                    >
                        @foreach ($years as $yVal)
                            <option value="{{ $yVal }}" @selected((int) $year === (int) $yVal)>{{ $yVal }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-2">
                    <button
                        type="submit"
                        class="w-full rounded-xl bg-blue-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-blue-500"
                    >
                        Terapkan Filter
                    </button>
                </div>
            </form>
        </section>

        {{-- Tabel Data Absensi --}}
        <section class="mt-6 rounded-2xl border border-slate-800/90 bg-[#0d1424] p-6">
            <h2 class="text-base font-semibold text-white">Data Absensi ({{ $records->count() }})</h2>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-800 text-xs uppercase text-slate-400">
                            <th class="px-3 py-2.5">Tanggal</th>
                            <th class="px-3 py-2.5">Nama Peserta</th>
                            <th class="px-3 py-2.5">Lokasi PKL</th>
                            <th class="px-3 py-2.5">Masuk</th>
                            <th class="px-3 py-2.5">Pulang</th>
                            <th class="px-3 py-2.5">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/70">
                        @forelse ($records as $record)
                            <tr>
                                <td class="px-3 py-3 text-slate-300">
                                    {{ optional($record->date)->format('d M Y') ?? $record->date }}
                                </td>
                                <td class="px-3 py-3 font-medium text-white">
                                    {{ $record->student?->name ?? '-' }}
                                </td>
                                <td class="px-3 py-3 text-slate-300">
                                    {{ $record->placement?->location?->name ?? '-' }}
                                </td>
                                <td class="px-3 py-3 text-xs text-slate-300">
                                    {{ $record->check_in_at ?? $record->clock_in ?? '-' }}
                                </td>
                                <td class="px-3 py-3 text-xs text-slate-300">
                                    {{ $record->check_out_at ?? $record->clock_out ?? '-' }}
                                </td>
                                <td class="px-3 py-3">
                                    <span class="rounded-full border border-slate-700 bg-slate-800/80 px-2.5 py-1 text-xs font-medium text-slate-200">
                                        {{ str_replace('_', ' ', ucfirst($record->status ?? 'hadir')) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-3 py-6 text-center text-sm text-slate-400">
                                    Belum ada data absensi pada periode yang dipilih.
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