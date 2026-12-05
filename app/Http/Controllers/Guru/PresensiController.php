<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;

use App\Models\Guru;
use App\Models\HariLibur;
use App\Models\PengaturanLembaga;
use App\Models\Presensi;
use App\Services\Presensi\GpsValidationService;
use App\Services\Presensi\PresensiScheduleService;
use App\Services\TelegramService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PresensiController extends Controller
{
    public function __construct(
        private PresensiScheduleService $scheduleService,
        private GpsValidationService $gpsService,
    ) {}

    public function index(Request $request)
    {
        $guru = $request->user('guru');
        $hariIni = Carbon::today();
        $awal = $hariIni->copy()->subDays(6);
        $riwayat = Presensi::where('user_type', 'guru')
            ->where('user_id', $guru->id)
            ->whereBetween('tanggal', [$awal->toDateString(), $hariIni->toDateString()])
            ->get()
            ->keyBy(fn (Presensi $presensi) => Carbon::parse($presensi->tanggal)->toDateString());
        $tanggalHariIni = $hariIni->toDateString();
        $presensiHariIni = $riwayat->get($tanggalHariIni);
        $durasiMenit = null;
        if ($presensiHariIni?->jam_masuk && $presensiHariIni->jam_pulang) {
            $masuk = $hariIni->copy()->setTimeFromTimeString($presensiHariIni->jam_masuk);
            $pulang = $hariIni->copy()->setTimeFromTimeString($presensiHariIni->jam_pulang);
            if ($pulang->gte($masuk)) {
                $durasiMenit = (int) $masuk->diffInMinutes($pulang);
            }
        }

        return view('guru.presensi.index', [
            'hariIni' => $hariIni,
            'presensiHariIni' => $presensiHariIni,
            'durasiMenit' => $durasiMenit,
            'jadwal' => $this->scheduleService->getPengaturanJam($guru, 'guru', $hariIni->copy()->locale('id')->dayName, $presensiHariIni),
            'tanggalLibur' => HariLibur::getHolidayMapInRange($awal, $hariIni, $guru->departemen_id),
            'riwayat' => $riwayat,
        ]);
    }

    // API: proses absensi setelah wajah dikenali
    public function processFaceScan(Request $request)
    {
        $request->validate([
            'guru_id'   => 'required|exists:guru,id',
            'latitude'  => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $authGuru = Auth::guard('guru')->user();
        if ($authGuru && (string)$request->guru_id !== (string)$authGuru->id) {
            return response()->json([
                'success' => false,
                'message' => 'Akses Ditolak: Anda hanya dapat memproses absensi wajah untuk akun Anda sendiri.',
            ], 403);
        }

        $guru = Guru::findOrFail($request->guru_id);
        $today = Carbon::today()->toDateString();
        $hariIni = Carbon::now()->locale('id')->dayName;
        $now = Carbon::now();
        $jam_sekarang = $now->format('H:i:s');

        $presensi = $this->presensiHariIni($guru, $today);
        $departemenId = PresensiScheduleService::departemenPresensi($guru, $presensi);
        if (!$presensi?->jam_masuk && ($hariLibur = $this->scheduleService->cekHariLibur($today, $departemenId))) {
            return response()->json([
                'success' => false,
                'message' => 'Hari ini adalah hari libur: ' . $hariLibur->keterangan,
            ]);
        }

        // Cek Geofencing GPS Radius (Tolak jika di luar radius)
        $geoCheck = $this->gpsService->validateRadius(
            $request->filled('latitude') ? (float) $request->latitude : null,
            $request->filled('longitude') ? (float) $request->longitude : null,
            \App\Models\Departemen::find($departemenId)
        );
        if (!$geoCheck['valid']) {
            return response()->json([
                'success' => false,
                'message' => $geoCheck['message'],
            ]);
        }

        // Ambil pengaturan jam guru
        $pengaturan = $this->scheduleService->getPengaturanJam($guru, 'guru', $hariIni, $presensi);
        if (!$pengaturan) {
            return response()->json([
                'success' => false,
                'message' => "Jadwal absensi untuk guru belum diatur oleh admin.",
            ]);
        }

        // Belum waktunya absen
        if ($jam_sekarang < $pengaturan->jam_mulai) {
            return response()->json([
                'success' => false,
                'message' => 'Belum waktunya absen. Absen dibuka jam ' . substr($pengaturan->jam_mulai, 0, 5),
            ]);
        }

        if ($presensi) {
            if (!$presensi->jam_masuk) {
                return response()->json([
                    'success' => false,
                    'message' => 'Catatan hari ini belum memiliki jam masuk. Hubungi administrator untuk memeriksa status presensi.',
                ]);
            }

            // Sudah absen pulang
            if ($presensi->jam_pulang) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah melakukan absen pulang hari ini.',
                ]);
            }

            // Belum waktunya pulang
            if ($jam_sekarang < $pengaturan->jam_pulang) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah absen masuk! Belum waktunya pulang (buka jam ' . substr($pengaturan->jam_pulang, 0, 5) . ').',
                ]);
            }

            // Proses absen pulang
            $presensi->jam_pulang = $jam_sekarang;
            if (\Illuminate\Support\Facades\Schema::hasColumn('presensi', 'latitude') && $request->filled('latitude')) {
                $presensi->latitude = $request->latitude;
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('presensi', 'longitude') && $request->filled('longitude')) {
                $presensi->longitude = $request->longitude;
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('presensi', 'distance_meter')) {
                $presensi->distance_meter = $geoCheck['distance'];
            }
            $tersimpan = Presensi::whereKey($presensi->id)->whereNotNull('jam_masuk')->whereNull('jam_pulang')
                ->update($presensi->getDirty());
            if (!$tersimpan) {
                return response()->json(['success' => false, 'message' => 'Absen pulang tidak dapat dicatat. Muat ulang status presensi.']);
            }

            // Kirim notifikasi Telegram ke Guru
            $telegramSent = $this->sendTelegramNotification($guru, 'pulang', $jam_sekarang, $presensi->status, 'Face Recognition (Wajah)');
            $this->sendWhatsAppNotification($guru, 'pulang', $jam_sekarang, $presensi->status, 'Face Recognition (Wajah)');

            return response()->json([
                'success'         => true,
                'type'            => 'pulang',
                'status'          => $presensi->status,
                'user_name'       => $guru->nama_lengkap,
                'telegram_sent'   => $telegramSent,
                'message'         => "Absensi PULANG berhasil! Hati-hati di jalan, {$guru->nama_lengkap}!" . ($telegramSent ? ' (Notifikasi Telegram terkirim)' : ''),
            ]);
        }

        // Proses absen masuk
        // Cek apakah ada presensi hari sebelumnya di mana guru absen masuk tapi TIDAK absen pulang dan belum di-unlock
        $lockedQuery = Presensi::where('user_type', 'guru')
            ->where('user_id', $guru->id)
            ->whereDate('tanggal', '<', $today)
            ->whereNotNull('jam_masuk')
            ->whereNull('jam_pulang');

        if (\Illuminate\Support\Facades\Schema::hasColumn('presensi', 'is_unlocked')) {
            $lockedQuery->where('is_unlocked', false);
        }

        $lockedPresensi = $lockedQuery->orderBy('tanggal', 'desc')->first();

        if ($lockedPresensi) {
            $tglLocked = Carbon::parse($lockedPresensi->tanggal)->locale('id')->isoFormat('dddd, D MMMM Y');
            return response()->json([
                'success' => false,
                'is_locked' => true,
                'message' => "🔒 Absensi Ditolak: Anda tidak melakukan absen pulang pada hari {$tglLocked}. Silakan hubungi Administrator untuk membuka kunci kehadiran Anda.",
            ]);
        }

        $status = $jam_sekarang > $pengaturan->jam_terlambat ? 'Terlambat' : 'Hadir';

        $insertData = [
            'user_type' => 'guru',
            'user_id'   => $guru->id,
            'tanggal'   => $today,
            'jam_masuk' => $jam_sekarang,
            'departemen_absen_id' => $departemenId,
            'status'    => $status,
        ];
        if (\Illuminate\Support\Facades\Schema::hasColumn('presensi', 'latitude')) {
            $insertData['latitude'] = $request->latitude;
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('presensi', 'longitude')) {
            $insertData['longitude'] = $request->longitude;
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('presensi', 'distance_meter')) {
            $insertData['distance_meter'] = $geoCheck['distance'];
        }

        Presensi::create($insertData);

        // Kirim notifikasi Telegram ke Guru
        $telegramSent = $this->sendTelegramNotification($guru, 'masuk', $jam_sekarang, $status, 'Face Recognition (Wajah)');
        $this->sendWhatsAppNotification($guru, 'masuk', $jam_sekarang, $status, 'Face Recognition (Wajah)');

        return response()->json([
            'success'         => true,
            'type'            => 'masuk',
            'status'          => $status,
            'user_name'       => $guru->nama_lengkap,
            'telegram_sent'   => $telegramSent,
            'message'         => "Absensi MASUK berhasil! Selamat datang, {$guru->nama_lengkap}!" . ($status === 'Terlambat' ? ' (Terlambat)' : '') . ($telegramSent ? ' (Notifikasi Telegram terkirim)' : ''),
        ]);
    }

    // Absensi manual masuk/pulang dari dashboard guru
    public function absenManual(Request $request)
    {
        try {
            $request->validate([
                'tipe'      => 'required|in:masuk,pulang',
                'latitude'  => 'nullable|numeric',
                'longitude' => 'nullable|numeric',
                'alasan_pulang_awal' => 'nullable|string|max:500',
            ]);

            $guru    = Auth::guard('guru')->user();
            if (!$guru) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sesi login telah berakhir. Silakan login kembali.',
                ], 401);
            }

            $today   = Carbon::today()->toDateString();
            $hariIni = Carbon::now()->locale('id')->dayName;
            $jam     = Carbon::now()->format('H:i:s');

            $presensi = $this->presensiHariIni($guru, $today);
            $departemenId = PresensiScheduleService::departemenPresensi($guru, $presensi);
            if (($request->tipe === 'masuk' || !$presensi?->jam_masuk)
                && ($hariLibur = $this->scheduleService->cekHariLibur($today, $departemenId))) {
                return response()->json([
                    'success' => false,
                    'message' => 'Hari ini adalah hari libur: ' . $hariLibur->keterangan,
                ]);
            }

            // Cek Geofencing GPS Radius (Tolak jika di luar radius)
            $geoCheck = $this->validateGeofence($request, $departemenId);
            if (!$geoCheck['valid']) {
                return response()->json([
                    'success' => false,
                    'message' => $geoCheck['error'],
                ]);
            }

            // Wajah harus sudah terdaftar
            if (empty($guru->face_descriptor)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Wajah Anda belum terdaftar di sistem. Silakan daftarkan wajah terlebih dahulu melalui menu Absen Wajah.',
                ]);
            }

            // Cek pengaturan jam (dengan fallback jika hari belum diatur)
            $pengaturan = $this->scheduleService->getPengaturanJam($guru, 'guru', $hariIni, $presensi);
            if (!$pengaturan) {
                return response()->json([
                    'success' => false,
                    'message' => "Jadwal absensi untuk guru belum diatur oleh admin.",
                ]);
            }

            if ($request->tipe === 'masuk') {
                // Cek apakah ada presensi hari sebelumnya di mana guru absen masuk tapi TIDAK absen pulang dan belum di-unlock
                $lockedQuery = Presensi::where('user_type', 'guru')
                    ->where('user_id', $guru->id)
                    ->whereDate('tanggal', '<', $today)
                    ->whereNotNull('jam_masuk')
                    ->whereNull('jam_pulang');

                if (\Illuminate\Support\Facades\Schema::hasColumn('presensi', 'is_unlocked')) {
                    $lockedQuery->where('is_unlocked', false);
                }

                $lockedPresensi = $lockedQuery->orderBy('tanggal', 'desc')->first();

                if ($lockedPresensi) {
                    $tglLocked = Carbon::parse($lockedPresensi->tanggal)->locale('id')->isoFormat('dddd, D MMMM Y');
                    return response()->json([
                        'success' => false,
                        'is_locked' => true,
                        'message' => "🔒 Absensi Ditolak: Anda tidak melakukan absen pulang pada hari {$tglLocked}. Silakan hubungi Administrator untuk membuka kunci kehadiran Anda.",
                    ]);
                }

                if ($presensi && $presensi->jam_masuk) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Anda sudah absen masuk hari ini pukul ' . substr($presensi->jam_masuk, 0, 5) . '.',
                    ]);
                }
                if ($jam < $pengaturan->jam_mulai) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Belum waktunya absen masuk. Absen dibuka jam ' . substr($pengaturan->jam_mulai, 0, 5) . '.',
                    ]);
                }
                $status = $jam > $pengaturan->jam_terlambat ? 'Terlambat' : 'Hadir';

                $dataPayload = [
                    'jam_masuk' => $jam,
                    'departemen_absen_id' => $departemenId,
                    'status'    => $status,
                ];
                if (\Illuminate\Support\Facades\Schema::hasColumn('presensi', 'latitude')) {
                    $dataPayload['latitude'] = $request->latitude;
                }
                if (\Illuminate\Support\Facades\Schema::hasColumn('presensi', 'longitude')) {
                    $dataPayload['longitude'] = $request->longitude;
                }
                if (\Illuminate\Support\Facades\Schema::hasColumn('presensi', 'distance_meter')) {
                    $dataPayload['distance_meter'] = $geoCheck['distance'];
                }

                if ($presensi) {
                    $presensi->update($dataPayload);
                } else {
                    $dataPayload['user_type'] = 'guru';
                    $dataPayload['user_id']   = $guru->id;
                    $dataPayload['tanggal']   = $today;
                    Presensi::create($dataPayload);
                }

                // Kirim notifikasi Telegram ke Guru
                $telegramSent = $this->sendTelegramNotification($guru, 'masuk', $jam, $status, 'Verifikasi Wajah (Dashboard)');
                $this->sendWhatsAppNotification($guru, 'masuk', $jam, $status, 'Verifikasi Wajah (Dashboard)');

                return response()->json([
                    'success'       => true,
                    'telegram_sent' => $telegramSent,
                    'message'       => 'Absensi masuk berhasil pukul ' . substr($jam, 0, 5) . '. Status: ' . $status . ($telegramSent ? ' (Notifikasi Telegram terkirim)' : ''),
                ]);
            }

            // Tipe pulang
            if (!$presensi?->jam_masuk) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda belum absen masuk hari ini.',
                ]);
            }
            if ($presensi->jam_pulang) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah absen pulang hari ini pukul ' . substr($presensi->jam_pulang, 0, 5) . '.',
                ]);
            }
            $pulangAwal = $jam < $pengaturan->jam_pulang;
            $alasan = $request->input('alasan_pulang_awal');
            if ($pulangAwal && blank($alasan)) {
                return response()->json([
                    'success' => false,
                    'perlu_alasan_pulang_awal' => true,
                    'message' => 'Sekarang pukul '.substr($jam, 0, 5).'. Jadwal pulang Anda pukul '.substr($pengaturan->jam_pulang, 0, 5).'.',
                ]);
            }

            $presensi->jam_pulang = $jam;
            $presensi->alasan_pulang_awal = $pulangAwal ? $alasan : null;
            if (\Illuminate\Support\Facades\Schema::hasColumn('presensi', 'latitude') && $request->filled('latitude')) {
                $presensi->latitude = $request->latitude;
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('presensi', 'longitude') && $request->filled('longitude')) {
                $presensi->longitude = $request->longitude;
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('presensi', 'distance_meter')) {
                $presensi->distance_meter = $geoCheck['distance'];
            }
            $tersimpan = Presensi::whereKey($presensi->id)->whereNotNull('jam_masuk')->whereNull('jam_pulang')
                ->update($presensi->getDirty());
            if (!$tersimpan) {
                return response()->json(['success' => false, 'message' => 'Anda sudah absen pulang hari ini.']);
            }

            // Kirim notifikasi Telegram ke Guru
            $telegramSent = $this->sendTelegramNotification($guru, 'pulang', $jam, $presensi->status, 'Verifikasi Wajah (Dashboard)');
            $this->sendWhatsAppNotification($guru, 'pulang', $jam, $presensi->status, 'Verifikasi Wajah (Dashboard)');

            return response()->json([
                'success'       => true,
                'telegram_sent' => $telegramSent,
                'message'       => 'Absensi pulang berhasil pukul ' . substr($jam, 0, 5) . '. Hati-hati di jalan! 🚪' . ($telegramSent ? ' (Notifikasi Telegram terkirim)' : ''),
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('absenManual error: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses absensi: ' . $e->getMessage(),
            ], 500);
        }
    }

    private function presensiHariIni(Guru $guru, string $tanggal): ?Presensi
    {
        return Presensi::where('user_type', 'guru')->where('user_id', $guru->id)
            ->whereDate('tanggal', $tanggal)->first();
    }

    protected function validateGeofence(Request $request, ?string $departemenId): array
    {
        $guru = Auth::guard('guru')->user();
        $departemen = \App\Models\Departemen::find($departemenId)
            ?? $guru?->jadwalPelajaran()->with('kelas.departemen')->first()?->kelas?->departemen;

        if ($departemen && $departemen->hasCustomLocation()) {
            $schoolLat = (float) $departemen->latitude;
            $schoolLng = (float) $departemen->longitude;
            $radius    = (float) ($departemen->radius_meter ?: 100);
        } else {
            $lembaga = PengaturanLembaga::first();
            if (!$lembaga || empty($lembaga->latitude) || empty($lembaga->longitude)) {
                // Sekolah belum mengatur titik koordinat GPS, izinkan (bypass)
                return [
                    'valid'    => true,
                    'distance' => null,
                    'error'    => null,
                ];
            }

            $schoolLat = (float) $lembaga->latitude;
            $schoolLng = (float) $lembaga->longitude;
            $radius    = (float) ($lembaga->radius_meter ?: 100);
        }

        $userLat = $request->input('latitude');
        $userLng = $request->input('longitude');

        if ($userLat === null || $userLng === null || $userLat === '' || $userLng === '') {
            return [
                'valid'    => false,
                'distance' => null,
                'error'    => 'Presensi DITOLAK: Koordinat GPS tidak terdeteksi. Silakan aktifkan izin lokasi (GPS) pada perangkat/browser Anda.',
            ];
        }

        $distance = $this->calculateDistance((float)$userLat, (float)$userLng, $schoolLat, $schoolLng);

        if ($distance > $radius) {
            $distRounded = round($distance);
            return [
                'valid'    => false,
                'distance' => $distRounded,
                'error'    => "Presensi DITOLAK: Anda berada di luar radius lokasi sekolah. Jarak Anda saat ini: {$distRounded} meter (Batas toleransi maksimal: {$radius} meter).",
            ];
        }

        return [
            'valid'    => true,
            'distance' => round($distance),
            'error'    => null,
        ];
    }

    /**
     * Hitung jarak dua koordinat GPS menggunakan Haversine Formula (dalam satuan meter)
     */
    protected function calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000; // meter

        $lat1Rad = deg2rad($lat1);
        $lon1Rad = deg2rad($lon1);
        $lat2Rad = deg2rad($lat2);
        $lon2Rad = deg2rad($lon2);

        $latDelta = $lat2Rad - $lat1Rad;
        $lonDelta = $lon2Rad - $lon1Rad;

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
            cos($lat1Rad) * cos($lat2Rad) * pow(sin($lonDelta / 2), 2)));

        return $angle * $earthRadius;
    }

    /**
     * Kirim notifikasi presensi ke Telegram Guru jika telegram_chat_id terdaftar
     */
    protected function sendTelegramNotification(Guru $guru, string $tipe, string $jam, string $status, string $metode = 'Face Recognition'): bool
    {
        if (empty($guru->telegram_chat_id)) {
            return false;
        }

        try {
            $telegram = new TelegramService();
            $lembaga = PengaturanLembaga::first();
            $namaSekolah = $lembaga && !empty($lembaga->nama_yayasan) ? $lembaga->nama_yayasan : ($lembaga->nama_lembaga ?? 'Sistem Presensi Sekolah');
            $jamFmt = substr($jam, 0, 5) . ' WIB';

            if ($tipe === 'pulang') {
                $msg = "📢 <b>Laporan Absensi Pulang Guru</b>\n";
                $msg .= "🏫 <b>{$namaSekolah}</b>\n\n";
                $msg .= "👤 <b>Nama:</b> {$guru->nama_lengkap}\n";
                if (!empty($guru->nip)) {
                    $msg .= "🆔 <b>NRY/NIP:</b> {$guru->nip}\n";
                }
                $msg .= "🕒 <b>Waktu Pulang:</b> {$jamFmt}\n";
                $msg .= "📊 <b>Status Kehadiran:</b> {$status}\n";
                $msg .= "📷 <b>Metode:</b> {$metode}\n\n";
                $msg .= "<i>Terima kasih atas dedikasi dan pengabdiannya hari ini. Selamat beristirahat dan hati-hati di perjalanan pulang! 🚗💨</i>";
            } else {
                if ($status === 'Terlambat') {
                    $msg = "⚠️ <b>Laporan Absensi Guru (Terlambat)</b>\n";
                } else {
                    $msg = "📢 <b>Laporan Absensi Masuk Guru</b>\n";
                }
                $msg .= "🏫 <b>{$namaSekolah}</b>\n\n";
                $msg .= "👤 <b>Nama:</b> {$guru->nama_lengkap}\n";
                if (!empty($guru->nip)) {
                    $msg .= "🆔 <b>NRY/NIP:</b> {$guru->nip}\n";
                }
                $msg .= "🕒 <b>Waktu Masuk:</b> {$jamFmt}\n";
                $msg .= "📊 <b>Status:</b> {$status}\n";
                $msg .= "📷 <b>Metode:</b> {$metode}\n\n";
                if ($status === 'Terlambat') {
                    $msg .= "<i>Presensi kehadiran berhasil tercatat (terlambat). Tetap semangat menjalankan tugas mengajar hari ini! 💪</i>";
                } else {
                    $msg .= "<i>Presensi kehadiran berhasil tercatat tepat waktu. Selamat bertugas dan sukses selalu! ✨</i>";
                }
            }

            return (bool) $telegram->sendMessage($guru->telegram_chat_id, $msg);
        } catch (\Throwable $e) {
            Log::error('Telegram notification error for guru ' . $guru->id . ': ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Kirim notifikasi WhatsApp ke nomor HP Guru
     */
    protected function sendWhatsAppNotification(Guru $guru, string $tipe, string $jam, string $status, string $metode = 'Face Recognition'): bool
    {
        if (empty($guru->no_hp)) {
            return false;
        }

        try {
            $wa = new \App\Services\WhatsAppService();
            $lembaga = PengaturanLembaga::first();
            $namaSekolah = $lembaga && !empty($lembaga->nama_yayasan) ? $lembaga->nama_yayasan : ($lembaga->nama_lembaga ?? 'Sistem Presensi Sekolah');
            $jamFmt = substr($jam, 0, 5) . ' WIB';

            if ($tipe === 'pulang') {
                $msg = "*📢 Laporan Presensi Pulang Guru*\n";
                $msg .= "*{$namaSekolah}*\n\n";
                $msg .= "Nama: *{$guru->nama_lengkap}*\n";
                if (!empty($guru->nip)) {
                    $msg .= "NRY/NIP: {$guru->nip}\n";
                }
                $msg .= "Waktu Pulang: {$jamFmt}\n";
                $msg .= "Status: {$status}\n";
                $msg .= "Metode: {$metode}\n\n";
                $msg .= "_Terima kasih atas dedikasi dan pengabdiannya hari ini. Selamat beristirahat dan hati-hati di perjalanan pulang! 🚗💨_";
            } else {
                if ($status === 'Terlambat') {
                    $msg = "⚠️ *Laporan Presensi Guru (Terlambat)*\n";
                } else {
                    $msg = "*📢 Laporan Presensi Masuk Guru*\n";
                }
                $msg .= "*{$namaSekolah}*\n\n";
                $msg .= "Nama: *{$guru->nama_lengkap}*\n";
                if (!empty($guru->nip)) {
                    $msg .= "NRY/NIP: {$guru->nip}\n";
                }
                $msg .= "Waktu Masuk: {$jamFmt}\n";
                $msg .= "Status: {$status}\n";
                $msg .= "Metode: {$metode}\n\n";
                if ($status === 'Terlambat') {
                    $msg .= "_Presensi kehadiran berhasil tercatat (terlambat). Tetap semangat menjalankan tugas mengajar hari ini! 💪_";
                } else {
                    $msg .= "_Presensi kehadiran berhasil tercatat tepat waktu. Selamat bertugas dan sukses selalu! ✨_";
                }
            }

            $res = $wa->sendMessage($guru->no_hp, $msg);
            return $res['success'] ?? false;
        } catch (\Throwable $e) {
            Log::error('WhatsApp notification error for guru ' . $guru->id . ': ' . $e->getMessage());
            return false;
        }
    }
}
