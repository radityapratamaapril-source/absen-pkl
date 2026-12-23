<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Imports\PklParticipantsImport;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\PklLocation;
use App\Models\PklPlacement;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class AdminController extends Controller
{
    private function ensureAdminVerified(Request $request): ?RedirectResponse
    {
        if (! $request->session()->get('admin_verified')) {
            return redirect()->route('admin.reauth');
        }

        return null;
    }

    private function buildDailySummary(string $date): array
    {
        $activePlacements = PklPlacement::with(['student', 'location'])
            ->where('status', 'active')
            ->latest('id')
            ->get();

        $attendances = Attendance::whereDate('date', $date)
            ->get()
            ->keyBy('user_id');

        $summary = [
            'hadir' => 0,
            'izin' => 0,
            'sakit' => 0,
            'alpha' => 0,
            'belum_absen' => 0,
        ];

        foreach ($activePlacements as $placement) {
            $status = $attendances->get($placement->user_id)?->status ?? 'belum_absen';
            if ($status === 'terlambat') {
                $status = 'hadir';
            }
            $summary[$status] = ($summary[$status] ?? 0) + 1;
        }

        return [
            'summary' => $summary,
            'activePlacements' => $activePlacements,
            'total_active' => $activePlacements->count(),
            'last_attendance_at' => optional($attendances->sortByDesc('updated_at')->first()?->updated_at)?->format('H:i:s'),
        ];
    }

    public function showReAuth(Request $request): View
    {
        $request->session()->put('active_role', 'admin');

        return view('admin.reauth');
    }

    public function reAuth(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $admin = User::where('email', $data['email'])
            ->where('role', User::ROLE_ADMIN)
            ->where('is_active', true)
            ->first();

        if (! $admin || ! Hash::check($data['password'], $admin->password)) {
            return back()->withInput()->withErrors([
                'email' => 'Email atau sandi khusus Admin tidak valid.',
            ]);
        }

        $request->session()->put([
            'active_role' => 'admin',
            'admin_verified' => true,
            'admin_user_id' => $admin->id,
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Verifikasi Admin berhasil.');
    }

    public function dashboard(Request $request): View|RedirectResponse
    {
        if ($redirect = $this->ensureAdminVerified($request)) {
            return $redirect;
        }

        $request->session()->put('active_role', 'admin');
        $this->syncExpiredPlacements();

        $today = now()->toDateString();
        $data = $this->buildDailySummary($today);

        $summary = $data['summary'];
        $activePlacements = $data['activePlacements'];

        return view('admin.dashboard', compact('summary', 'activePlacements', 'today'));
    }

    public function liveSummary(Request $request): JsonResponse
    {
        if (! $request->session()->get('admin_verified')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $this->syncExpiredPlacements();

        $today = now()->toDateString();
        $data = $this->buildDailySummary($today);

        return response()->json([
            'date' => $today,
            'summary' => $data['summary'],
            'total_active' => $data['total_active'],
            'last_attendance_at' => $data['last_attendance_at'],
            'synced_at' => now()->format('H:i:s'),
        ]);
    }

    public function detailAttendance(Request $request): View|RedirectResponse
    {
        if ($redirect = $this->ensureAdminVerified($request)) {
            return $redirect;
        }

        $request->session()->put('active_role', 'admin');
        $weekStart = now()->startOfWeek()->toDateString();
        $weekEnd = now()->endOfWeek()->toDateString();

        $students = User::where('role', User::ROLE_SISWA)
            ->with(['leaveRequests', 'attendances'])
            ->get();

        $metrics = $students->map(function (User $student) use ($weekStart, $weekEnd) {
            $izinCount = $student->leaveRequests->where('type', 'izin')->count();
            $izinDays = $student->leaveRequests
                ->where('type', 'izin')
                ->sum(fn ($l) => $l->start_date->diffInDays($l->end_date) + 1);

            $sakitWeekly = $student->leaveRequests
                ->where('type', 'sakit')
                ->filter(fn ($l) => $l->start_date->toDateString() >= $weekStart && $l->start_date->toDateString() <= $weekEnd)
                ->count();

            $izinColor = $izinDays > 5 ? 'red' : ($izinCount > 3 ? 'yellow' : 'emerald');
            $sakitColor = ($sakitWeekly > 3 || $sakitWeekly > 4) ? 'yellow' : 'sky';

            return [
                'student' => $student,
                'izin_count' => $izinCount,
                'izin_days' => $izinDays,
                'izin_color' => $izinColor,
                'sakit_weekly_count' => $sakitWeekly,
                'sakit_color' => $sakitColor,
            ];
        });

        $reasons = LeaveRequest::with('student')->latest()->get();
        $attendances = Attendance::with('student')->latest('date')->get();

        return view('admin.detail_attendance', compact('metrics', 'reasons', 'attendances'));
    }

    public function participants(Request $request): View|RedirectResponse
    {
        if ($redirect = $this->ensureAdminVerified($request)) {
            return $redirect;
        }

        $request->session()->put('active_role', 'admin');
        $this->syncExpiredPlacements();

        $placements = PklPlacement::with(['student', 'location'])
            ->where('status', 'active')
            ->latest()
            ->get();

        $attendancesByUser = Attendance::whereDate('date', now()->toDateString())
            ->get()
            ->keyBy('user_id');

        $locations = PklLocation::where('is_active', true)->get();

        return view('admin.participants', compact('placements', 'attendancesByUser', 'locations'));
    }

    public function importParticipants(Request $request): RedirectResponse
    {
        if ($redirect = $this->ensureAdminVerified($request)) {
            return $redirect;
        }

        $data = $request->validate([
            'file' => ['required', 'file', 'mimes:doc,docx,pdf,xlsx,xls,csv,txt', 'max:10240'],
            'pkl_location_id' => ['nullable', 'exists:pkl_locations,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ]);

        $locationId = $data['pkl_location_id'] ?? PklLocation::value('id');
        if (! $locationId) {
            $locationId = PklLocation::create([
                'name' => 'Lokasi PKL Kecamatan Kemang',
                'address' => 'Kecamatan Kemang, Kabupaten Bogor',
                'latitude' => -6.4846500,
                'longitude' => 106.7482500,
                'radius_meters' => 25,
                'is_active' => true,
            ])->id;
        }

        $uploaded = $request->file('file');
        $ext = strtolower($uploaded->getClientOriginalExtension());
        $importer = new PklParticipantsImport((int) $locationId, $data['start_date'], $data['end_date']);

        if (in_array($ext, ['csv', 'xlsx', 'xls'], true)) {
            $beforeCount = PklPlacement::count();
            Excel::import($importer, $uploaded);
            $imported = PklPlacement::count() - $beforeCount;
        } else {
            $imported = $importer->importFromDocument($uploaded->getRealPath(), $ext);
        }

        return back()->with('success', "Impor file ({$ext}) selesai. Peserta PKL baru ditambahkan: {$imported}.");
    }

    public function fullAttendance(Request $request): View|RedirectResponse
    {
        if ($redirect = $this->ensureAdminVerified($request)) {
            return $redirect;
        }

        $request->session()->put('active_role', 'admin');
        $mode = $request->input('mode', 'month');
        $year = (int) $request->input('year', now()->year);
        $month = (int) $request->input('month', now()->month);

        $query = Attendance::with(['student', 'placement.location'])
            ->whereYear('date', $year);

        if ($mode === 'month') {
            $query->whereMonth('date', $month);
        }

        $records = $query->latest('date')->latest('id')->get();

        return view('admin.full_attendance', compact('records', 'mode', 'year', 'month'));
    }

    public function exportDetailPdf(Request $request)
    {
        if ($redirect = $this->ensureAdminVerified($request)) {
            return $redirect;
        }

        $attendances = Attendance::with('student')->latest('date')->get();

        $pdf = Pdf::loadView('pdf.admin_detail_attendance', [
            'attendances' => $attendances,
            'printedAt' => now()->format('d M Y H:i'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('detail-absensi-admin-kemang.pdf');
    }

    public function exportFullPdf(Request $request)
    {
        if ($redirect = $this->ensureAdminVerified($request)) {
            return $redirect;
        }

        $records = Attendance::with(['student', 'placement.location'])->latest('date')->get();

        $pdf = Pdf::loadView('pdf.admin_full_attendance', [
            'records' => $records,
            'printedAt' => now()->format('d M Y H:i'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('daftar-absensi-lengkap-kemang.pdf');
    }
    
    public function logout(Request $request): RedirectResponse
{
    $request->session()->forget([
        'active_role',
        'admin_verified',
        'admin_user_id',
        'admin_photo_data',
        'admin_photo',
    ]);

    if (auth()->check()) {
        auth()->logout();
    }

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('pkl.dashboard');
}

    public function profile(Request $request): View|RedirectResponse
    {
        if ($redirect = $this->ensureAdminVerified($request)) {
            return $redirect;
        }

        $request->session()->put('active_role', 'admin');

        $adminId = $request->session()->get('admin_user_id');
        $admin = null;

        if ($adminId) {
            $admin = User::where('id', $adminId)
                ->where('role', User::ROLE_ADMIN)
                ->first();
        }

        if (! $admin && auth()->check() && auth()->user()->role === User::ROLE_ADMIN) {
            $admin = auth()->user();
        }

        $adminPhoto = $request->session()->get('admin_photo_data');

        return view('admin.profile', compact('admin', 'adminPhoto'));
    }


    private function syncExpiredPlacements(): void
    {
        $today = now()->toDateString();

        DB::transaction(function () use ($today) {
            PklPlacement::where('status', 'active')
                ->whereDate('end_date', '<', $today)
                ->update(['status' => 'completed']);
        });
    }
}