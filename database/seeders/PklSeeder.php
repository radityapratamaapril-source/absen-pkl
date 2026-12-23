<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\PklLocation;
use App\Models\PklPlacement;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PklSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin khusus pemantauan Kecamatan Kemang
        User::updateOrCreate(
            ['email' => 'admin@kemang.id'],
            [
                'name' => 'Admin Kecamatan Kemang',
                'password' => Hash::make('admin12345'),
                'role' => User::ROLE_ADMIN,
                'school_name' => 'Kecamatan Kemang',
                'is_active' => true,
            ]
        );

        // Lokasi PKL default (radius 20-30m)
        $location = PklLocation::firstOrCreate(
            ['name' => 'Kantor Kecamatan Kemang'],
            [
                'address' => 'Jl. Raya Kemang, Kecamatan Kemang, Kabupaten Bogor',
                'latitude' => -6.4846500,
                'longitude' => 106.7482500,
                'radius_meters' => 25,
                'is_active' => true,
            ]
        );

        // Contoh peserta PKL lintas sekolah + variasi status hari ini
        $participants = [
            [
                'name' => 'Nisa Rahmawati',
                'email' => 'nisa.pkl@kemang.id',
                'school_name' => 'SMK BORCES',
                'nis_nim' => '2024001',
                'status' => 'hadir',
                'in_time' => '07:50:00',
                'out_time' => '16:05:00',
            ],
            [
                'name' => 'Raka Pratama',
                'email' => 'raka.pkl@kemang.id',
                'school_name' => 'SMKN 1 Kemang',
                'nis_nim' => '2024002',
                'status' => 'izin',
                'in_time' => null,
                'out_time' => null,
            ],
            [
                'name' => 'Aulia Zahra',
                'email' => 'aulia.pkl@kemang.id',
                'school_name' => 'SMK Yatek Baru',
                'nis_nim' => '2024003',
                'status' => 'sakit',
                'in_time' => null,
                'out_time' => null,
            ],
        ];

        $today = now()->toDateString();

        foreach ($participants as $data) {
            $student = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('pkl12345'),
                    'role' => User::ROLE_SISWA,
                    'school_name' => $data['school_name'],
                    'nis_nim' => $data['nis_nim'],
                    'is_active' => true,
                ]
            );

            $placement = PklPlacement::firstOrCreate(
                [
                    'user_id' => $student->id,
                    'pkl_location_id' => $location->id,
                ],
                [
                    'pembimbing_name' => 'Pembimbing Lapangan Kemang',
                    'start_date' => now()->subMonth()->toDateString(),
                    'end_date' => now()->addMonths(2)->toDateString(),
                    'check_in_time' => '08:00:00',
                    'check_out_time' => '16:00:00',
                    'status' => 'active',
                ]
            );

            Attendance::updateOrCreate(
                [
                    'user_id' => $student->id,
                    'date' => $today,
                ],
                [
                    'pkl_placement_id' => $placement->id,
                    'check_in_at' => $data['in_time'] ? now()->setTimeFromTimeString($data['in_time']) : null,
                    'check_out_at' => $data['out_time'] ? now()->setTimeFromTimeString($data['out_time']) : null,
                    'check_in_lat' => $data['in_time'] ? $location->latitude : null,
                    'check_in_lng' => $data['in_time'] ? $location->longitude : null,
                    'check_out_lat' => $data['out_time'] ? $location->latitude : null,
                    'check_out_lng' => $data['out_time'] ? $location->longitude : null,
                    'check_in_distance_meters' => $data['in_time'] ? 12 : null,
                    'check_out_distance_meters' => $data['out_time'] ? 14 : null,
                    'status' => $data['status'],
                    'notes' => match ($data['status']) {
                        'izin' => 'Izin keperluan keluarga (tanpa absen pulang)',
                        'sakit' => 'Sakit / istirahat',
                        default => 'Hadir tepat waktu',
                    },
                ]
            );

            if (in_array($data['status'], ['izin', 'sakit'], true)) {
                LeaveRequest::firstOrCreate(
                    [
                        'user_id' => $student->id,
                        'type' => $data['status'],
                        'start_date' => $today,
                    ],
                    [
                        'end_date' => $today,
                        'reason' => $data['status'] === 'izin' ? 'Keperluan keluarga' : 'Demam / sakit',
                        'status' => 'approved',
                    ]
                );
            }
        }
    }
}