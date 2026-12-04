<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\PengaturanLembaga;
use App\Models\Presensi;
use App\Services\Presensi\PresensiScheduleService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PendaftaranWajahController extends Controller
{
    public function __construct(private PresensiScheduleService $scheduleService) {}

    // Halaman face scan untuk guru (absensi masuk/pulang via wajah)
    public function scan()
    {
        $guru = Auth::guard('guru')->user();
        $today = Carbon::today()->toDateString();
        $hariIni = Carbon::now()->locale('id')->dayName;

        // Presensi hari ini
        $presensiHariIni = Presensi::where('user_type', 'guru')
            ->where('user_id', $guru->id)
            ->whereDate('tanggal', $today)
            ->first();

        // Jam sekolah guru dari pengaturan admin
        $pengaturanJam = $this->scheduleService->getPengaturanJam($guru, 'guru', $hariIni);

        // Cek apakah guru terkunci karena tidak absen pulang hari sebelumnya
        $lockedPresensi = Presensi::where('user_type', 'guru')
            ->where('user_id', $guru->id)
            ->whereDate('tanggal', '<', $today)
            ->whereNotNull('jam_masuk')
            ->whereNull('jam_pulang')
            ->where('is_unlocked', false)
            ->orderBy('tanggal', 'desc')
            ->first();

        // Apakah guru sudah daftar wajah
        $hasFace = !empty($guru->face_descriptor);

        return view('face-recognition.scan', [
            'guru'            => $guru,
            'presensiHariIni' => $presensiHariIni,
            'lockedPresensi'  => $lockedPresensi,
            'pengaturanJam'   => $pengaturanJam,
            'pengaturan'      => PengaturanLembaga::first(),
            'hasFace'         => $hasFace,
        ]);
    }

    // API: ambil semua face descriptor guru yang sudah terdaftar
    public function getDescriptors()
    {
        $gurus = Guru::whereNotNull('face_descriptor')
            ->select('id', 'nama_lengkap', 'nip', 'face_descriptor')
            ->get()
            ->map(function ($g) {
                return [
                    'id'             => $g->id,
                    'nama_lengkap'   => $g->nama_lengkap,
                    'nip'            => $g->nip,
                    'face_descriptor'=> json_decode($g->face_descriptor),
                ];
            });

        return response()->json($gurus);
    }

    // API: simpan face descriptor guru (registrasi wajah mandiri dengan proteksi anti-duplikasi)
    public function saveFaceDescriptor(Request $request)
    {
        $request->validate(['descriptor' => 'required|array']);

        $guru = Auth::guard('guru')->user();
        $newDescriptor = $request->descriptor;

        // Validasi format descriptor (standar face-api.js adalah 128 elemen float)
        if (count($newDescriptor) !== 128) {
            return response()->json([
                'success' => false,
                'message' => 'Format data wajah tidak valid. Silakan coba pindai kembali.',
            ]);
        }

        // Cek apakah wajah ini sudah pernah terdaftar pada akun guru lain
        $otherGurus = Guru::where('id', '!=', $guru->id)
            ->whereNotNull('face_descriptor')
            ->select('id', 'nama_lengkap', 'nip', 'face_descriptor')
            ->get();

        $threshold = 0.36; // Ambang batas ketat kemiripan wajah (hanya tolak jika jarak < 0.36 yang menunjukkan orang yang benar-benar sama)
        $matchedGuru = null;
        $minDistance = 999.0;

        foreach ($otherGurus as $other) {
            $existingDescriptor = json_decode($other->face_descriptor, true);
            if (!is_array($existingDescriptor) || count($existingDescriptor) !== 128) {
                continue;
            }

            // Hitung Euclidean Distance: sqrt(sum((A_i - B_i)^2))
            $sum = 0.0;
            for ($i = 0; $i < 128; $i++) {
                $diff = (float)$newDescriptor[$i] - (float)$existingDescriptor[$i];
                $sum += $diff * $diff;
            }
            $distance = sqrt($sum);

            if ($distance < $threshold && $distance < $minDistance) {
                $minDistance = $distance;
                $matchedGuru = $other;
            }
        }

        // Jika wajah terdeteksi cocok dengan akun guru lain, tolak pendaftaran!
        if ($matchedGuru) {
            return response()->json([
                'success' => false,
                'message' => "Pendaftaran Ditolak: Wajah ini sudah terdaftar atas nama {$matchedGuru->nama_lengkap} (NRY/NIP: " . ($matchedGuru->nip ?: '-') . "). Satu wajah hanya boleh didaftarkan pada 1 akun guru!",
            ]);
        }

        // Simpan snapshot foto wajah jika dikirim
        if ($request->filled('image')) {
            try {
                $imageData = $request->input('image');
                // Hapus data:image/jpeg;base64, atau data:image/png;base64,
                if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
                    $imageData = substr($imageData, strpos($imageData, ',') + 1);
                    $type = strtolower($type[1]); // jpg, png, jpeg
                    $imageData = base64_decode($imageData);

                    if ($imageData !== false) {
                        // Hapus foto lama jika ada
                        if ($guru->foto_wajah && \Illuminate\Support\Facades\Storage::disk('public')->exists($guru->foto_wajah)) {
                            \Illuminate\Support\Facades\Storage::disk('public')->delete($guru->foto_wajah);
                        }

                        $fileName = 'foto_wajah/face_' . $guru->id . '_' . time() . '.' . ($type === 'png' ? 'png' : 'jpg');
                        \Illuminate\Support\Facades\Storage::disk('public')->put($fileName, $imageData);
                        $guru->foto_wajah = $fileName;
                    }
                }
            } catch (\Throwable $e) {
                \Log::warning("Gagal menyimpan foto wajah guru: " . $e->getMessage());
            }
        }

        // Simpan face descriptor
        $guru->face_descriptor = json_encode($newDescriptor);
        $guru->save();

        return response()->json([
            'success' => true,
            'message' => 'Wajah berhasil didaftarkan!',
            'foto_wajah' => $guru->foto_wajah ? asset('storage/' . $guru->foto_wajah) : null,
        ]);
    }
}
