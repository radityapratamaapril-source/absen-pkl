<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Absensi ({{ $bulan }} {{ $tahun }})</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #050b18;
            color: #f1f5f9;
        }
        .container {
            max-width: 1160px;
            margin: 0 auto;
            padding: 20px;
        }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 16px;
            background: #0b1326;
            border: 1px solid #1e293b;
            border-radius: 12px;
            margin-bottom: 14px;
        }
        .brand-title { font-weight: 700; font-size: 15px; color: #f8fafc; }
        .brand-sub { font-size: 12px; color: #94a3b8; }
        .guide-btn {
            padding: 7px 14px;
            border-radius: 8px;
            border: 1px solid #263349;
            background: #0f172a;
            color: #e2e8f0;
            font-size: 12px;
            text-decoration: none;
        }
        .nav-tabs {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            padding: 8px;
            background: #0b1326;
            border: 1px solid #1e293b;
            border-radius: 12px;
            margin-bottom: 22px;
        }
        .nav-tab {
            padding: 7px 14px;
            border-radius: 8px;
            color: #94a3b8;
            font-size: 13px;
            text-decoration: none;
        }
        .nav-tab.active {
            background: #1e293b;
            color: #ffffff;
            font-weight: 600;
        }
        .date-meta {
            font-size: 12px;
            color: #94a3b8;
            margin-bottom: 6px;
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }
        .page-title {
            margin: 0;
            font-size: 26px;
            font-weight: 700;
            color: #ffffff;
        }
        .page-subtitle {
            margin: 6px 0 0;
            font-size: 13px;
            color: #94a3b8;
        }
        .header-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
        }
        .btn-ghost {
            background: #0b1326;
            color: #e2e8f0;
            border-color: #263349;
        }
        .btn-print {
            background: #111c36;
            color: #f8fafc;
            border-color: #334155;
        }
        .btn-pdf {
            background: #e11d48;
            color: #ffffff;
        }
        .card {
            background: #0b1326;
            border: 1px solid #1e293b;
            border-radius: 14px;
            padding: 18px;
            margin-bottom: 18px;
        }
        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)) auto;
            gap: 14px;
            align-items: end;
        }
        label {
            display: block;
            font-size: 12px;
            color: #cbd5e1;
            margin-bottom: 6px;
        }
        select {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #263349;
            background: #070d1b;
            color: #f8fafc;
            font-size: 13px;
        }
        .btn-filter {
            background: #2563eb;
            color: #ffffff;
            padding: 10px 22px;
            border-radius: 8px;
            border: none;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }
        .card-title {
            margin: 0 0 14px;
            font-size: 16px;
            font-weight: 700;
            color: #f8fafc;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        th {
            text-align: left;
            color: #94a3b8;
            font-size: 11px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            padding: 12px 14px;
            border-bottom: 1px solid #1e293b;
        }
        td {
            padding: 14px;
            border-bottom: 1px solid #131d31;
            color: #e2e8f0;
        }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            background: #1e293b;
            color: #f8fafc;
            font-size: 12px;
            font-weight: 600;
        }

        @media print {
            body {
                background: #ffffff !important;
                color: #000000 !important;
            }
            .no-print,
            .topbar,
            .nav-tabs,
            .header-actions,
            .filter-card {
                display: none !important;
            }
            .container {
                max-width: 100%;
                padding: 0;
            }
            .card {
                background: #ffffff !important;
                border: 1px solid #cbd5e1 !important;
                color: #000000 !important;
                padding: 12px;
            }
            .page-title,
            .card-title,
            td,
            th {
                color: #000000 !important;
            }
            .page-subtitle,
            .date-meta {
                color: #475569 !important;
            }
            .badge {
                background: #e2e8f0 !important;
                color: #0f172a !important;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="topbar">
            <div>
                <div class="brand-title">AbsenPKL</div>
                <div class="brand-sub">Kecamatan Kemang · Admin</div>
            </div>
            <a href="#" class="guide-btn">? Panduan aplikasi</a>
        </div>

        <div class="nav-tabs">
            <a href="{{ route('dashboard') }}" class="nav-tab">Dashboard</a>
            <a href="#" class="nav-tab">Daftar Nama PKL</a>
            <a href="{{ route('absensi.index') }}" class="nav-tab active">Daftar Absensi</a>
            <a href="#" class="nav-tab">Detail Absensi</a>
            <a href="#" class="nav-tab">Profil</a>
        </div>

        <div class="date-meta">Rabu, 23 Desember 2026 · WIB</div>

        <div class="page-header">
            <div>
                <h1 class="page-title">Daftar Absensi ({{ $bulan }} {{ $tahun }})</h1>
                <p class="page-subtitle">Rekap absensi tersimpan per hari, bulan, dan tahun untuk seluruh peserta PKL.</p>
            </div>

            <div class="header-actions no-print">
                <a href="{{ route('dashboard') }}" class="btn btn-ghost">Kembali ke Dashboard</a>
                <button type="button" onclick="window.print()" class="btn btn-print">Print</button>
                <a
                    href="{{ route('absensi.export.pdf', ['mode' => $mode, 'bulan' => $bulan, 'tahun' => $tahun]) }}"
                    target="_blank"
                    class="btn btn-pdf"
                >
                    Ekspor PDF
                </a>
            </div>
        </div>

        <div class="card filter-card no-print">
            <form method="GET" action="{{ route('absensi.index') }}" class="filter-grid">
                <div>
                    <label for="mode">Mode Rekap</label>
                    <select id="mode" name="mode">
                        @foreach (['Bulanan', 'Tahunan'] as $m)
                            <option value="{{ $m }}" {{ $mode === $m ? 'selected' : '' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="bulan">Bulan</label>
                    <select id="bulan" name="bulan">
                        @foreach (['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $b)
                            <option value="{{ $b }}" {{ $bulan === $b ? 'selected' : '' }}>{{ $b }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="tahun">Tahun</label>
                    <select id="tahun" name="tahun">
                        @foreach (['2025', '2026', '2027'] as $t)
                            <option value="{{ $t }}" {{ (string) $tahun === $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <button type="submit" class="btn-filter">Terapkan Filter</button>
                </div>
            </form>
        </div>

        <div class="card">
            <h2 class="card-title">Data Absensi ({{ $records->count() }})</h2>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nama Peserta</th>
                            <th>Lokasi PKL</th>
                            <th>Masuk</th>
                            <th>Pulang</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($records as $item)
                            <tr>
                                <td>{{ $item->tanggal }}</td>
                                <td style="font-weight: 700;">{{ $item->nama }}</td>
                                <td>{{ $item->lokasi }}</td>
                                <td>{{ $item->masuk }}</td>
                                <td>{{ $item->pulang }}</td>
                                <td><span class="badge">{{ $item->status }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; color: #94a3b8;">
                                    Tidak ada data absensi untuk periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>