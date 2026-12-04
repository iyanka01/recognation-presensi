<script src="https://cdn.jsdelivr.net/npm/@vladmandic/face-api/dist/face-api.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
// ===== CONSTANTS =====
const CSRF_TOKEN      = '{{ csrf_token() }}';
const ABSEN_URL       = @js(route('guru.absen-manual'));
const FACE_SCAN_URL   = @js(route('guru.face-scan'));
const MODEL_URL       = 'https://cdn.jsdelivr.net/npm/@vladmandic/face-api/model';
const THRESHOLD       = 0.52;
const CURRENT_GURU_ID = '{{ auth()->guard("guru")->user()->id }}';
const CURRENT_GURU    = @json(auth()->guard('guru')->user()->nama_lengkap);
const HAS_FACE        = {{ auth()->guard('guru')->user()->face_descriptor ? 'true' : 'false' }};
const HAS_MASUK       = {{ ($presensiHariIni && $presensiHariIni->jam_masuk) ? 'true' : 'false' }};
const IS_LOCKED       = {{ (isset($lockedPresensi) && $lockedPresensi) ? 'true' : 'false' }};
const LOCKED_DATE     = @json(isset($lockedPresensi) && $lockedPresensi ? \Carbon\Carbon::parse($lockedPresensi->tanggal)->locale('id')->isoFormat('dddd, D MMMM Y') : '');
const GURU_DESCRIPTOR = @js(json_decode(auth()->guard('guru')->user()->face_descriptor ?: 'null'));

// Koordinat Sekolah dari Pengaturan Lembaga
const SCHOOL_LAT      = {{ $pengaturan && $pengaturan->latitude ? $pengaturan->latitude : 'null' }};
const SCHOOL_LNG      = {{ $pengaturan && $pengaturan->longitude ? $pengaturan->longitude : 'null' }};
const SCHOOL_RADIUS   = {{ $pengaturan && $pengaturan->radius_meter ? $pengaturan->radius_meter : 150 }};
const SCHOOL_HAS_GEO  = {{ ($pengaturan && $pengaturan->latitude && $pengaturan->longitude) ? 'true' : 'false' }};
</script>
<script defer src="{{ asset('assets/guru/presensi/lokasi.js') }}"></script>
<script defer src="{{ asset('assets/guru/presensi/kamera.js') }}"></script>
<script defer src="{{ asset('assets/guru/presensi/pengiriman.js') }}"></script>
<script defer src="{{ asset('assets/guru/presensi/dialog.js') }}"></script>
<script defer src="{{ asset('assets/guru/jam.js') }}"></script>
