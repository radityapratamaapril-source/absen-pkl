<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AbsensiController extends Controller
{
    private function getFilteredData(Request $request): array
    {
        $mode  = $request->input('mode', 'Bulanan');
        $bulan = $request->input('bulan', 'Desember');
        $tahun = $request->input('tahun', '2026');

        $bulanMap = [
            'Januari'   => '01',
            'Februari'  => '02',
            'Maret'     => '03',
            'April'     => '04',
            'Mei'       => '05',
            'Juni'      => '06',
            'Juli'      => '07',
            'Agustus'   => '08',
            'September' => '09',
            'Oktober'   => '10',
            'November'  => '11',
            'Desember'  => '12',
        ];

        $monthNum = $bulanMap[$bulan] ?? '12';
        $records = collect();

        if (Schema::hasTable('absensis')) {
            $query = DB::table('absensis');

            if (Schema::hasColumn('absensis', 'tanggal')) {
                if ($mode === 'Tahunan') {
                    $query->whereYear('tanggal', $tahun);
                } else {
                    $query->whereYear('tanggal', $tahun)
                          ->whereMonth('tanggal', $monthNum);
                }
                $query->orderBy('tanggal', 'asc');
            }

            $records = $query->get()->map(function ($row) {
                return (object) [
                    'tanggal' => $row->tanggal ?? '-',
                    'nama'    => $row->nama_peserta ?? $row->nama ?? '-',
                    'lokasi'  => $row->lokasi_pkl ?? $row->lokasi ?? '-',
                    'masuk'   => $row->jam_masuk ?? $row->masuk ?? '-',
                    'pulang'  => $row->jam_pulang ?? $row->pulang ?? '-',
                    'status'  => $row->status ?? 'Hadir',
                ];
            });
        }

        // Fallback data contoh jika tabel kosong / belum termigrasi
        if ($records->isEmpty()) {
            $records = collect([
                (object) [
                    'tanggal' => '23 Dec 2026',
                    'nama'    => 'adit',
                    'lokasi'  => '-',
                    'masuk'   => '2026-12-23 03:38:59',
                    'pulang'  => '2026-12-23 04:19:50',
                    'status'  => 'Hadir',
                ],
            ]);
        }

        return compact('records', 'mode', 'bulan', 'tahun');
    }

    public function index(Request $request)
    {
        $data = $this->getFilteredData($request);

        return view('absensi.index', $data);
    }

    public function exportPdf(Request $request)
    {
        $data = $this->getFilteredData($request);
        $data['autoPrint'] = true;

        return view('absensi.pdf', $data);
    }
}