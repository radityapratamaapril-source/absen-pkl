<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Absensi PKL</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1e293b; }
        h2 { margin: 0 0 4px 0; }
        p { margin: 0 0 12px 0; color: #475569; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 7px 8px; text-align: left; }
        th { background: #f1f5f9; }
        .in-time { color: #0284c7; font-weight: bold; }
        .out-time { color: #e11d48; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Detail Absensi PKL — Kecamatan Kemang</h2>
    <p>Nama: {{ $student->name }} | Sekolah: {{ $student->school_name ?? '-' }} | Dicetak: {{ $printedAt }}</p>
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $r)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td>{{ $r->date->format('d M Y') }}</td>
                    <td>
                        <span class="in-time">{{ $r->check_in_at?->format('H:i') ?? '-' }}</span>
                        /
                        <span class="out-time">{{ $r->check_out_at?->format('H:i') ?? '-' }}</span>
                    </td>
                    <td>{{ strtoupper($r->status) }}</td>
                </tr>
            @empty
                <tr><td colspan="4">Belum ada data absensi.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>