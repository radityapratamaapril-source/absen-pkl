<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Peserta PKL Aktif — Admin Kecamatan Kemang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#070b14] text-slate-100 antialiased">
    @php
        $items = $placements ?? collect();
        $attendanceMap = $attendancesByUser ?? collect();
    @endphp

    <x-navbar />

    <div class="mx-auto max-w-6xl px-4 pb-12 pt-7 sm:px-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <div class="text-xs font-medium text-slate-400">
                    {{ now()->locale('id')->translatedFormat('l, d F Y') }} · WIB
                </div>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-white">
                    Daftar Peserta PKL Aktif
                </h1>
                <p class="mt-1 text-sm text-slate-400">
                    Data peserta PKL di Kecamatan Kemang beserta periode mulai sampai selesai dan status hari ini.
                </p>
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

        {{-- Impor File Peserta PKL --}}
        <section class="mt-6 rounded-2xl border border-slate-800/90 bg-[#0d1424] p-6">
            <h2 class="text-base font-semibold text-white">Impor Daftar Peserta PKL</h2>
            <p class="mt-1 text-xs text-slate-400">
                Unggah file (.xlsx, .xls, .csv, .txt, .docx, .pdf, .doc) untuk menambahkan peserta PKL.
            </p>

            <form method="POST" action="{{ route('admin.participants.import') }}" enctype="multipart/form-data" class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-end">
                @csrf

                <div class="flex-1">
                    <label for="file" class="block text-xs font-medium text-slate-300">File Peserta</label>
                    <input
                        id="file"
                        type="file"
                        name="file"
                        required
                        class="mt-1.5 block w-full rounded-xl border border-slate-800 bg-[#070b14] px-3 py-2 text-xs text-slate-300 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-600 file:px-3 py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-blue-500"
                    >
                </div>

                <button
                    type="submit"
                    class="rounded-xl bg-blue-600 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-blue-500"
                >
                    Impor Peserta
                </button>
            </form>
        </section>

        {{-- Tabel Peserta: Siapa & Dari Kapan Sampai Kapan --}}
        <section class="mt-6 rounded-2xl border border-slate-800/90 bg-[#0d1424] p-6">
            <h2 class="text-base font-semibold text-white">Data Peserta Aktif ({{ $items->count() }})</h2>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-800 text-xs uppercase text-slate-400">
                            <th class="px-3 py-2.5">Nama</th>
                            <th class="px-3 py-2.5">Sekolah</th>
                            <th class="px-3 py-2.5">Dari Tanggal</th>
                            <th class="px-3 py-2.5">Sampai Tanggal</th>
                            <th class="px-3 py-2.5">Status Hari Ini</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/70">
                        @forelse ($items as $placement)
                            @php
                                $student = $placement->student;
                                $schoolName = $student?->school
                                    ?? $student?->school_name
                                    ?? $student?->institution
                                    ?? $placement->school_name
                                    ?? '-';

                                $startDate = $placement->start_date
                                    ? \Illuminate\Support\Carbon::parse($placement->start_date)->locale('id')->translatedFormat('d M Y')
                                    : '-';

                                $endDate = $placement->end_date
                                    ? \Illuminate\Support\Carbon::parse($placement->end_date)->locale('id')->translatedFormat('d M Y')
                                    : '-';

                                $todayAtt = $attendanceMap->get($placement->user_id);
                                $todayStatus = $todayAtt?->status ?? 'belum_absen';
                            @endphp
                            <tr>
                                <td class="px-3 py-3 font-medium text-white">
                                    {{ $student?->name ?? '-' }}
                                </td>
                                <td class="px-3 py-3 text-slate-300">
                                    {{ $schoolName }}
                                </td>
                                <td class="px-3 py-3 text-slate-200">
                                    {{ $startDate }}
                                </td>
                                <td class="px-3 py-3 text-slate-200">
                                    {{ $endDate }}
                                </td>
                                <td class="px-3 py-3">
                                    <span class="rounded-full border border-slate-700 bg-slate-800/80 px-2.5 py-1 text-xs font-medium text-slate-200">
                                        {{ str_replace('_', ' ', ucfirst($todayStatus)) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-3 py-6 text-center text-sm text-slate-400">
                                    Belum ada peserta PKL aktif.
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