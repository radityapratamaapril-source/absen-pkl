<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard PKL — Kecamatan Kemang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#070b14] text-slate-100 antialiased">
    @php
        $location = $placement?->location;
        $pembimbing = $placement?->pembimbing;
        $radius = $location?->radius_meters ?? 30;
        $lat = $location?->latitude ?? -6.4846;
        $lng = $location?->longitude ?? 106.7427;

        $statusLabel = 'Belum absen';
        $statusBadgeClass = 'border-slate-700 bg-slate-800/80 text-slate-300';

        if ($todayAttendance) {
            if ($todayAttendance->status === 'izin') {
                $statusLabel = 'Izin';
                $statusBadgeClass = 'border-amber-500/40 bg-amber-500/15 text-amber-300';
            } elseif ($todayAttendance->status === 'sakit') {
                $statusLabel = 'Sakit';
                $statusBadgeClass = 'border-rose-500/40 bg-rose-500/15 text-rose-300';
            } elseif ($todayAttendance->status === 'terlambat') {
                $statusLabel = 'Terlambat';
                $statusBadgeClass = 'border-amber-500/40 bg-amber-500/15 text-amber-300';
            } elseif ($todayAttendance->check_out_at) {
                $statusLabel = 'Selesai';
                $statusBadgeClass = 'border-emerald-500/40 bg-emerald-500/15 text-emerald-300';
            } elseif ($todayAttendance->check_in_at) {
                $statusLabel = 'Sudah masuk';
                $statusBadgeClass = 'border-sky-500/40 bg-sky-500/15 text-sky-300';
            }
        }
    @endphp

    <x-navbar />

    <div class="mx-auto max-w-6xl px-4 pb-12 pt-7 sm:px-6">
        {{-- Greeting --}}
        <div>
            <div class="text-xs font-medium text-slate-400">
                {{ now()->locale('id')->translatedFormat('l, d F Y') }} · WIB
            </div>
            <h1 class="mt-1.5 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                Halo, {{ $student->name }}!
            </h1>
            <p class="mt-1 text-sm text-slate-400">
                Lihat penempatan dan catat kehadiran PKL Anda hari ini.
            </p>
        </div>

        {{-- Pengingat Absen & Flash Message --}}
        <div class="mt-5">
            <x-attendance-reminder />

            @if (session('success'))
                <div class="mb-4 rounded-xl border border-emerald-500/40 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        {{-- Informasi Penempatan --}}
        <section class="rounded-2xl border border-slate-800/90 bg-[#0d1424] p-6">
            <div class="flex items-center gap-2.5 text-base font-semibold text-white">
                <span class="text-slate-400">🏢</span>
                <span>Informasi penempatan</span>
            </div>

            <div class="mt-5 grid grid-cols-1 gap-6 sm:grid-cols-3">
                <div>
                    <div class="text-xs text-slate-400">Sekolah</div>
                    <div class="mt-1 text-sm font-semibold text-white">
                        {{ $student->school_name ?: 'SMK Negeri 1 Kemang' }}
                    </div>
                </div>
                <div>
                    <div class="text-xs text-slate-400">Lokasi PKL</div>
                    <div class="mt-1 text-sm font-semibold text-white">
                        {{ $location?->name ?: 'Kantor Kecamatan Kemang' }}
                    </div>
                </div>
                <div>
                    <div class="text-xs text-slate-400">Pembimbing</div>
                    <div class="mt-1 text-sm font-semibold text-white">
                        {{ $pembimbing?->name ?: 'Tim Pembimbing PKL' }}
                    </div>
                </div>
            </div>
        </section>

        {{-- Absensi Hari Ini --}}
        <section class="mt-5 rounded-2xl border border-slate-800/90 bg-[#0d1424] p-6">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-base font-semibold text-white">Absensi hari ini</h2>
                <span class="rounded-full border px-3 py-1 text-xs font-medium {{ $statusBadgeClass }}">
                    {{ $statusLabel }}
                </span>
            </div>

            <p class="mt-2.5 max-w-4xl text-sm leading-relaxed text-slate-400">
                Absen masuk dan pulang memerlukan izin akses GPS. Pastikan posisi Anda berada dalam radius {{ $radius }} m dari titik lokasi penempatan ({{ number_format((float) $lat, 4, '.', '') }}, {{ number_format((float) $lng, 4, '.', '') }}).
            </p>

            <div class="mt-5 flex flex-wrap items-center gap-3">
                @if (! $todayAttendance || ! $todayAttendance->check_in_at)
                    @if (! $isIzinToday)
                        <button
                            type="button"
                            onclick="startLocationAttendance('check_in')"
                            class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-500"
                        >
                            <span>📍</span>
                            <span>Absen masuk</span>
                        </button>
                    @endif
                @elseif (! $todayAttendance->check_out_at && ! $isIzinToday)
                    <button
                        type="button"
                        onclick="startLocationAttendance('check_out')"
                        class="inline-flex items-center gap-2 rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-rose-500"
                    >
                        <span>📍</span>
                        <span>Absen pulang</span>
                    </button>
                @endif

                @if (! $isIzinToday)
                    <button
                        type="button"
                        onclick="openLeaveModal()"
                        class="inline-flex items-center gap-2 rounded-xl border border-slate-700/80 bg-slate-800/60 px-4 py-2.5 text-sm font-medium text-slate-200 transition hover:bg-slate-800"
                    >
                        <span>Ajukan izin / sakit</span>
                    </button>
                @endif
            </div>

            <p id="inline-location-feedback" class="mt-3 hidden text-xs font-medium text-rose-400"></p>
        </section>

        {{-- Saran Langsung ke WhatsApp Developer --}}
        <section class="mt-5 rounded-2xl border border-slate-800/90 bg-[#0d1424] p-6">
            <h2 class="text-base font-bold text-white">Saran dan masukan</h2>
            <p class="mt-1 text-xs text-slate-400">
                Kirim saran atau kendala aplikasi langsung ke WhatsApp pengembang (6282298648028).
            </p>

            <form id="wa-feedback-form" onsubmit="sendFeedbackToWhatsApp(event)" class="mt-4 space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-200">Rating aplikasi</label>
                    <div class="mt-2 flex items-center gap-2" id="dashboard-star-group">
                        @for ($i = 1; $i <= 5; $i++)
                            <button
                                type="button"
                                data-rating="{{ $i }}"
                                onclick="setDashboardRating({{ $i }})"
                                class="dash-star-btn flex h-9 w-9 items-center justify-center rounded-xl border border-slate-800 bg-[#11192c] text-slate-400 transition hover:border-slate-600 hover:text-amber-400"
                                aria-label="Beri rating {{ $i }}"
                            >
                                ★
                            </button>
                        @endfor
                    </div>
                    <input type="hidden" id="dashboard-rating-value" value="5">
                </div>

                <div>
                    <label for="dashboard-feedback-text" class="block text-xs font-semibold text-slate-200">
                        Saran untuk pengembang
                    </label>
                    <textarea
                        id="dashboard-feedback-text"
                        rows="3"
                        required
                        placeholder="Tulis saran atau kendala Anda..."
                        class="mt-2 w-full rounded-xl border border-slate-800 bg-[#0a101d] px-3.5 py-2.5 text-sm text-slate-100 placeholder-slate-500 focus:border-blue-500 focus:outline-none"
                    ></textarea>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-emerald-500"
                    >
                        <span>Kirim Saran ke WhatsApp</span>
                    </button>
                    <span class="text-xs text-slate-400">Tujuan: +62 822-9864-8028</span>
                </div>
            </form>
        </section>
    </div>

    {{-- Form Tersembunyi Pengiriman GPS Otomatis --}}
    <form id="attendance-form" method="POST" action="{{ route('pkl.check_in') }}" class="hidden">
        @csrf
        <input type="hidden" name="location_granted" id="location_granted" value="0">
        <input type="hidden" name="latitude" id="gps-lat" value="">
        <input type="hidden" name="longitude" id="gps-lng" value="">
    </form>

    {{-- Modal Ajukan Izin / Sakit --}}
    <div id="leave-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 p-4">
        <div class="w-full max-w-md rounded-2xl border border-slate-800 bg-[#0d1424] p-6">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-semibold text-white">Ajukan Izin / Sakit</h3>
                <button type="button" onclick="closeLeaveModal()" class="text-sm text-slate-400 hover:text-white">✕</button>
            </div>

            <form method="POST" action="{{ route('pkl.leave.store') }}" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs text-slate-400">Alasan izin / sakit</label>
                    <textarea
                        name="reason"
                        rows="3"
                        required
                        placeholder="Tuliskan alasan izin atau sakit hari ini..."
                        class="mt-1 w-full rounded-xl border border-slate-800 bg-[#070b14] px-3 py-2 text-sm text-white"
                    ></textarea>
                </div>

                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeLeaveModal()" class="rounded-xl border border-slate-700 px-4 py-2 text-xs font-medium text-slate-300">
                        Batal
                    </button>
                    <button type="submit" class="rounded-xl bg-amber-500 px-4 py-2 text-xs font-semibold text-slate-950 hover:bg-amber-400">
                        Kirim Izin
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const checkInAction = @json(route('pkl.check_in'));
        const checkOutAction = @json(route('pkl.check_out'));
        const developerWhatsAppNumber = '6282298648028';
        const participantName = @json($student->name);
        const participantSchool = @json($student->school_name ?: 'SMK Negeri 1 Kemang');

        function setDashboardRating(value) {
            document.getElementById('dashboard-rating-value').value = value;
            const buttons = document.querySelectorAll('#dashboard-star-group .dash-star-btn');
            buttons.forEach((btn) => {
                const starVal = Number(btn.getAttribute('data-rating'));
                if (starVal <= value) {
                    btn.classList.add('border-amber-400/60', 'bg-amber-500/15', 'text-amber-400');
                    btn.classList.remove('border-slate-800', 'bg-[#11192c]', 'text-slate-400');
                } else {
                    btn.classList.remove('border-amber-400/60', 'bg-amber-500/15', 'text-amber-400');
                    btn.classList.add('border-slate-800', 'bg-[#11192c]', 'text-slate-400');
                }
            });
        }

        function sendFeedbackToWhatsApp(event) {
            event.preventDefault();
            const rating = document.getElementById('dashboard-rating-value').value || '5';
            const messageInput = document.getElementById('dashboard-feedback-text');
            const message = messageInput.value.trim();

            if (!message) {
                messageInput.focus();
                return;
            }

            const text = [
                'Halo Developer Absen PKL Kecamatan Kemang,',
                `Nama: ${participantName}`,
                `Sekolah: ${participantSchool}`,
                `Rating: ${rating}/5`,
                `Saran: ${message}`,
            ].join('\n');

            const waUrl = `https://wa.me/${developerWhatsAppNumber}?text=${encodeURIComponent(text)}`;
            window.open(waUrl, '_blank', 'noopener,noreferrer');
        }

        function showLocationMessage(message, isError = true) {
            const box = document.getElementById('inline-location-feedback');
            box.textContent = message;
            box.classList.remove('hidden', 'text-rose-400', 'text-emerald-400', 'text-sky-300');
            box.classList.add(isError ? 'text-rose-400' : 'text-emerald-400');
        }

        function startLocationAttendance(mode) {
            const form = document.getElementById('attendance-form');
            const grantedInput = document.getElementById('location_granted');
            const latInput = document.getElementById('gps-lat');
            const lngInput = document.getElementById('gps-lng');

            form.action = mode === 'check_out' ? checkOutAction : checkInAction;

            if (!navigator.geolocation) {
                showLocationMessage('Browser tidak mendukung akses lokasi GPS.', true);
                return;
            }

            showLocationMessage('Meminta akses lokasi GPS...', false);

            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    latInput.value = pos.coords.latitude.toFixed(6);
                    lngInput.value = pos.coords.longitude.toFixed(6);
                    grantedInput.value = '1';
                    form.submit();
                },
                (err) => {
                    grantedInput.value = '0';
                    if (err && err.code === 1) {
                        showLocationMessage('Akses lokasi ditolak. Izinkan lokasi di pengaturan browser, lalu coba lagi.', true);
                    } else {
                        showLocationMessage('Gagal mengambil lokasi GPS. Aktifkan GPS lalu coba lagi.', true);
                    }
                },
                { enableHighAccuracy: true, timeout: 12000, maximumAge: 0 }
            );
        }

        function openLeaveModal() {
            const modal = document.getElementById('leave-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeLeaveModal() {
            const modal = document.getElementById('leave-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.addEventListener('DOMContentLoaded', () => {
            setDashboardRating(Number(document.getElementById('dashboard-rating-value').value || 5));
        });
    </script>
</body>
</html>