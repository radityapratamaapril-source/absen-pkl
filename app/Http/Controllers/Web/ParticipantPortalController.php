<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\PklPlacement;
use App\Models\User;
use App\Support\PklEmailGenerator;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ParticipantPortalController extends Controller
{
    private function currentStudent(Request $request): User
    {
        $userId = $request->session()->get('active_user_id');

        if ($userId) {
            $found = User::find($userId);
            if ($found) {
                return $found;
            }
        }

        return User::where('role', User::ROLE_SISWA)->first()
            ?? User::firstOrFail();
    }

    private function todayAttendance(int $userId, string $today): ?Attendance
    {
        return Attendance::where('user_id', $userId)
            ->whereDate('date', $today)
            ->latest('id')
            ->first();
    }

    public function dashboard(Request $request): View
    {
        $request->session()->put('active_role', 'pkl');
        $student = $this->currentStudent($request);
        $today = now()->toDateString();

        $placement = PklPlacement::with(['location', 'pembimbing'])
            ->where('user_id', $student->id)
            ->latest('id')
            ->first();

        $todayAttendance = $this->todayAttendance($student->id, $today);
        $isIzinToday = ($todayAttendance?->status === 'izin');

        return view('pkl.dashboard', compact('student', 'placement', 'todayAttendance', 'isIzinToday'));
    }

    public function reminderStatus(Request $request): JsonResponse
    {
        $student = $this->currentStudent($request);
        $today = now()->toDateString();

        $placement = PklPlacement::with('location')
            ->where('user_id', $student->id)
            ->latest('id')
            ->first();

        $attendance = $this->todayAttendance($student->id, $today);

        $checkInTarget = $placement?->check_in_time ?? '08:00:00';
        $checkOutTarget = $placement?->check_out_time ?? '16:00:00';
        $nowTime = now()->format('H:i:s');

        $schedule = [
            'check_in_time' => $checkInTarget,
            'check_out_time' => $checkOutTarget,
            'location_name' => $placement?->location?->name ?? 'Kantor Kecamatan Kemang',
            'radius_meters' => $placement?->location?->radius_meters ?? 25,
        ];

        if ($attendance && in_array($attendance->status, ['izin', 'sakit'], true)) {
            return response()->json([
                'should_remind' => false,
                'type' => $attendance->status,
                'schedule' => $schedule,
                'message' => "Status hari ini tercatat {$attendance->status}.",
            ]);
        }

        if (! $attendance || ! $attendance->check_in_at) {
            return response()->json([
                'should_remind' => true,
                'type' => 'check_in',
                'title' => 'Pengingat Absen Masuk PKL',
                'schedule' => $schedule,
                'message' => "Kamu belum absen masuk hari ini (jadwal masuk {$checkInTarget}). Pastikan berada dalam radius {$schedule['radius_meters']}m dari {$schedule['location_name']}.",
            ]);
        }

        if (! $attendance->check_out_at && $nowTime >= $checkOutTarget) {
            return response()->json([
                'should_remind' => true,
                'type' => 'check_out',
                'title' => 'Pengingat Absen Pulang PKL',
                'schedule' => $schedule,
                'message' => "Jadwal pulang ({$checkOutTarget}) sudah tiba dan kamu belum absen pulang. Jangan lupa absen pulang sebelum meninggalkan lokasi.",
            ]);
        }

        return response()->json([
            'should_remind' => false,
            'type' => 'completed',
            'schedule' => $schedule,
            'message' => 'Absensi hari ini sudah tercatat.',
        ]);
    }

    public function checkIn(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'location_granted' => ['required', 'in:1,true,on'],
        ]);

        $student = $this->currentStudent($request);
        $today = now()->toDateString();

        $placement = PklPlacement::with('location')
            ->where('user_id', $student->id)
            ->latest('id')
            ->first();

        $location = $placement?->location;
        $distance = $location
            ? (int) round($location->distanceInMetersFrom((float) $data['latitude'], (float) $data['longitude']))
            : 0;

        $maxRadius = $location?->radius_meters ?? 30;
        if ($location && $distance > $maxRadius) {
            return back()->withErrors([
                'latitude' => "Lokasi Anda berjarak {$distance}m (batas radius {$maxRadius}m).",
            ]);
        }

        $now = now();
        $isLate = ($placement && $placement->check_in_time)
            ? ($now->format('H:i:s') > $placement->check_in_time)
            : false;

        $attendance = $this->todayAttendance($student->id, $today);

        if ($attendance) {
            $attendance->update([
                'pkl_placement_id' => $placement?->id ?? $attendance->pkl_placement_id,
                'check_in_at' => $attendance->check_in_at ?? $now,
                'check_in_lat' => (float) $data['latitude'],
                'check_in_lng' => (float) $data['longitude'],
                'check_in_distance_meters' => $distance,
                'status' => $isLate ? 'terlambat' : 'hadir',
                'notes' => 'Absen masuk terverifikasi GPS',
            ]);
        } else {
            Attendance::create([
                'user_id' => $student->id,
                'date' => $today,
                'pkl_placement_id' => $placement?->id,
                'check_in_at' => $now,
                'check_in_lat' => (float) $data['latitude'],
                'check_in_lng' => (float) $data['longitude'],
                'check_in_distance_meters' => $distance,
                'status' => $isLate ? 'terlambat' : 'hadir',
                'notes' => 'Absen masuk terverifikasi GPS',
            ]);
        }

        return back()->with('success', 'Akses lokasi diizinkan dan absen masuk berhasil terkirim.');
    }

    public function checkOut(Request $request): RedirectResponse
    {
        $student = $this->currentStudent($request);
        $today = now()->toDateString();

        $attendance = $this->todayAttendance($student->id, $today);

        if ($attendance && $attendance->status === 'izin') {
            return back()->with('success', 'Status hari ini Izin — tidak memerlukan absen pulang maupun akses lokasi kepulangan.');
        }

        $data = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'location_granted' => ['required', 'in:1,true,on'],
        ]);

        $placement = PklPlacement::with('location')
            ->where('user_id', $student->id)
            ->latest('id')
            ->first();

        $location = $placement?->location;
        $distance = $location
            ? (int) round($location->distanceInMetersFrom((float) $data['latitude'], (float) $data['longitude']))
            : 0;

        $maxRadius = $location?->radius_meters ?? 30;
        if ($location && $distance > $maxRadius) {
            return back()->withErrors([
                'latitude' => "Lokasi kepulangan berjarak {$distance}m (batas radius {$maxRadius}m).",
            ]);
        }

        if ($attendance) {
            $attendance->update([
                'pkl_placement_id' => $placement?->id ?? $attendance->pkl_placement_id,
                'check_out_at' => now(),
                'check_out_lat' => (float) $data['latitude'],
                'check_out_lng' => (float) $data['longitude'],
                'check_out_distance_meters' => $distance,
                'status' => $attendance->status ?: 'hadir',
            ]);
        } else {
            Attendance::create([
                'user_id' => $student->id,
                'date' => $today,
                'pkl_placement_id' => $placement?->id,
                'check_out_at' => now(),
                'check_out_lat' => (float) $data['latitude'],
                'check_out_lng' => (float) $data['longitude'],
                'check_out_distance_meters' => $distance,
                'status' => 'hadir',
            ]);
        }

        return back()->with('success', 'Absen pulang dan lokasi kepulangan berhasil terkirim.');
    }

    public function submitLeave(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ]);

        $student = $this->currentStudent($request);
        $today = now()->toDateString();

        $placement = PklPlacement::with(['location', 'pembimbing'])
            ->where('user_id', $student->id)
            ->latest('id')
            ->first();

        $attendance = $this->todayAttendance($student->id, $today);

        if ($attendance) {
            $attendance->update([
                'pkl_placement_id' => $placement?->id ?? $attendance->pkl_placement_id,
                'check_out_at' => null,
                'check_out_lat' => null,
                'check_out_lng' => null,
                'check_out_distance_meters' => null,
                'status' => 'izin',
                'notes' => $data['reason'],
            ]);
        } else {
            Attendance::create([
                'user_id' => $student->id,
                'date' => $today,
                'pkl_placement_id' => $placement?->id,
                'check_out_at' => null,
                'check_out_lat' => null,
                'check_out_lng' => null,
                'check_out_distance_meters' => null,
                'status' => 'izin',
                'notes' => $data['reason'],
            ]);
        }

        return back()->with('success', 'Pengajuan izin tersimpan. Tidak diperlukan absen pulang maupun akses lokasi kepulangan.');
    }

    public function detail(Request $request): View
    {
        $request->session()->put('active_role', 'pkl');
        $student = $this->currentStudent($request);

        $period = $request->input('period', 'daily');
        $date = $request->input('date', now()->toDateString());
        $month = $request->input('month', now()->format('Y-m'));

        $query = Attendance::where('user_id', $student->id)->latest('date');

        if ($period === 'monthly') {
            [$year, $monthNum] = explode('-', $month) + [now()->format('Y'), now()->format('m')];
            $query->whereYear('date', (int) $year)->whereMonth('date', (int) $monthNum);
        } else {
            $query->whereDate('date', $date);
        }

        $records = $query->get();

        return view('pkl.detail', compact('student', 'period', 'date', 'month', 'records'));
    }

    public function exportPdf(Request $request)
    {
        $student = $this->currentStudent($request);
        $records = Attendance::where('user_id', $student->id)->latest('date')->get();

        $pdf = Pdf::loadView('pdf.pkl_detail_attendance', [
            'student' => $student,
            'records' => $records,
            'printedAt' => now()->format('d M Y H:i'),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('detail-absensi-pkl.pdf');
    }

    private function createParticipant(string $name, string $school, string $rawEmail, ?int $locationId = null, ?string $startDate = null, ?string $endDate = null): void
    {
        if ($name === '' || $school === '') {
            return;
        }

        $email = ($rawEmail !== '' && filter_var($rawEmail, FILTER_VALIDATE_EMAIL) && ! User::where('email', $rawEmail)->exists())
            ? $rawEmail
            : PklEmailGenerator::generate($name, $school);

        $student = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make('pkl12345'),
            'role' => User::ROLE_SISWA,
            'school_name' => $school,
            'is_active' => true,
        ]);

        PklPlacement::create([
            'user_id' => $student->id,
            'pkl_location_id' => $locationId,
            'start_date' => $startDate ?? now()->toDateString(),
            'end_date' => $endDate ?? now()->addMonths(3)->toDateString(),
            'status' => 'active',
        ]);
    }
}