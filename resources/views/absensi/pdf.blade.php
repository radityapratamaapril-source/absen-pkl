<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Absensi - {{ $bulan }} {{ $tahun }}</title>
    <style>
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            margin: 28px;
            color: #0f172a;
            background: #ffffff;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        h1 { margin: 0; font-size: 20px; }
        .meta { font-size: 12px; color: #475569; margin-top: 4px; }
        .actions { margin-bottom: 16px; display: flex; gap: 8px; }
        .btn {
            padding: 8px 14px;
            border-radius: 6px;
            border: 1px solid #0f172a;
            background: #0f172a;
            color: #ffffff;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-secondary {
            background: #ffffff;
            color: #0f172a;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
            text-align: left;
        }
        th {
            background: #f1f5f9;
            font-weight: 700;
        }
        @media print {
            .no-print { display: none !important; }
            body { margin: 12px; }
        }
    </style>
</head>
<body>
    <div class="actions no-print">
        <button type="button" onclick="window.print()" class="btn">Print / Simpan PDF</button>
        <a href="{{ route('absensi.index', ['mode' => $mode, 'bulan' => $bulan, 'tahun' => $tahun]) }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="header">
        <div>
            <h1>Rekap Data Absensi ({{ $bulan }} {{ $tahun }})</h1>
            <div class="meta">Mode Rekap: {{ $mode }} · Kecamatan Kemang</div>
        </div>
        <div class="meta">Total Data: {{ $records->count() }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 42px;">No</th>
                <th>Tanggal</th>
                <th>Nama Peserta</th>
                <th>Lokasi PKL</th>
                <th>Masuk</th>
                <th>Pulang</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($records as $idx => $item)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ $item->tanggal }}</td>
                    <td><strong>{{ $item->nama }}</strong></td>
                    <td>{{ $item->lokasi }}</td>
                    <td>{{ $item->masuk }}</td>
                    <td>{{ $item->pulang }}</td>
                    <td>{{ $item->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada data absensi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if (!empty($autoPrint))
        <script>
            window.addEventListener('load', function () {
                setTimeout(function () {
                    window.print();
                }, 200);
            });
        </script>
    @endif
</body>
</html>