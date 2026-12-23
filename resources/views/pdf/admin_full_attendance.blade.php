<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Absensi Lengkap</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        h2 { margin: 0 0 4px 0; }
        p { margin: 0 0 12px 0; color: #475569; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        th { background: #f1f5f9; }
        .in-time { color: #0284c7; font-weight: bold; }
        .out-time { color: #e11d48; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Daftar Absensi Lengkap — Kecamatan Kemang</h2>
    <p>Dicetak pada: {{ $printedAt }}</p>
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Asal Sekolah</th>
                <th>Waktu (Datang / Pulang)</th>
                <th>Tanggal</th>
                <th>Keterangan</th>
                <th>Lokasi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $r)
                <tr>
                    <td>{{ $r->student?->name ?? '-' }}</td>
                    <td>{{ $r->student?->school_name ?? '-' }}</td>
                    <td>
                        <span class="in-time">{{ $r->check_in_at?->format('H:i') ?? '-' }}</span>
                        /
                        <span class="out-time">{{ $r->check_out_at?->format('H:i') ?? '-' }}</span>
                    </td>
                    <td>{{ $r->date->format('d M Y') }}</td>
                    <td>{{ $r->notes ?? '-' }}</td>
                    <td>{{ $r->placement?->location?->name ?? 'Kecamatan Kemang' }}</td>
                    <td>{{ strtoupper($r->status) }}</td>
                </tr>
            @empty
                <tr><td colspan="7">Tidak ada data rekap.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>     