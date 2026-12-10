<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Departemen;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\PengaturanJam;
use App\Models\PengaturanLembaga;
use App\Models\Presensi;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class SiswaAndGuruRegressionTest extends TestCase
{
    public function test_daily_reports_count_unconfigured_sunday_as_alpa(): void
    {
        $laporan = app(\App\Services\Laporan\LaporanService::class);
        $sunday = '2026-08-16';
        $this->travelTo(\Carbon\Carbon::parse('2026-08-17'));
        $filters = ['dari' => $sunday, 'sampai' => $sunday, 'id' => $this->siswa->id];

        $report = $laporan->getRekapLaporan($filters)['laporan'][0];
        $this->assertSame('Alpa', $report['daily'][$sunday]['status']);
        $this->assertSame(1, $report['alpa']);
        $this->assertSame('Alpa', $laporan->getPrintSiswaDetail($filters)['presensi']->first()->status);
        $this->assertEquals(1, $laporan->exportExcel($filters)['spreadsheet']->getActiveSheet()->getCell('K5')->getValue());

        \App\Models\HariLibur::create([
            'tipe' => 'hari',
            'hari' => 'Minggu',
            'keterangan' => 'Libur mingguan',
        ]);

        $report = $laporan->getRekapLaporan($filters)['laporan'][0];
        $this->assertSame('Libur', $report['daily'][$sunday]['status']);
        $this->assertSame(0, $report['alpa']);
        $this->assertSame(0, $laporan->getPrintSiswaDetail($filters)['rekap']['alpa']);
        $this->assertEquals(0, $laporan->exportExcel($filters)['spreadsheet']->getActiveSheet()->getCell('K5')->getValue());
    }

    use RefreshDatabase;

    private Siswa $siswa;
    private Guru $guru;
    private Kelas $kelas;

    protected function setUp(): void
    {
        parent::setUp();

        $this->kelas = Kelas::create([
            'tingkat' => '10',
            'nama_rombel' => 'X MIPA 1',
        ]);

        $this->siswa = Siswa::create([
            'id' => (string) Str::uuid(),
            'nis' => '888801',
            'nisn' => '00888801',
            'nama_lengkap' => 'Siti Nurhaliza',
            'jenis_kelamin' => 'P',
            'agama' => 'Islam',
            'tempat_lahir' => 'Surabaya',
            'tanggal_lahir' => '2009-08-15',
            'kelas_id' => $this->kelas->id,
            'password' => Hash::make('siswa12345'),
            'status' => 'Aktif',
        ]);

        $this->guru = Guru::create([
            'id' => (string) Str::uuid(),
            'nip' => '199001012015011002',
            'nama_lengkap' => 'Fajar Nugraha, S.Pd',
            'jenis_kelamin' => 'L',
            'agama' => 'Islam',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '1990-01-01',
            'jabatan' => 'Guru',
            'status' => 'Aktif',
            'username' => 'fajar_guru',
            'password' => Hash::make('guru12345'),
            'face_descriptor' => json_encode(array_fill(0, 128, 0.1)),
        ]);

        PengaturanLembaga::create([
            'nama_yayasan' => 'Yayasan Mayantara',
            'nama_lembaga' => 'SMK Mayantara',
            'nama_kepala'  => 'Drs. H. Mulyadi',
            'latitude' => -6.200000,
            'longitude' => 106.816666,
            'radius_meter' => 500,
        ]);
    }

    // ==================== SISWA PORTAL REGRESSION ====================

    public function test_siswa_can_login_and_view_dashboard(): void
    {
        $login = route('login', ['role' => 'siswa']);
        $this->get(route('siswa.login'))->assertRedirect($login);
        $this->get($login)->assertOk()->assertSeeText('Wali Murid/Santri')
            ->assertSee("role: 'siswa'", false);

        // 1. Wrong password rejected
        $this->post('/siswa/login', [
            'username' => '888801',
            'password' => 'wrongpass',
        ])->assertSessionHasErrors('password');
        $this->assertGuest('siswa');

        // 2. Correct password success
        $this->post(route('login.post'), [
            'role' => 'siswa',
            'username' => '888801',
            'password' => 'siswa12345',
        ])->assertRedirect(route('siswa.dashboard'));
        $this->assertAuthenticated('siswa');

        // 3. View dashboard
        $this->get('/siswa/dashboard')->assertOk()->assertSee('Siti Nurhaliza')->assertSee('class="portal-profil"', false);
        $this->post(route('siswa.logout'))->assertRedirect($login)->assertSessionHas('success');
        $this->assertGuest('siswa');
    }

    public function test_siswa_can_open_schedule_and_choose_a_day(): void
    {
        $this->travelTo(\Carbon\Carbon::create(2026, 12, 6, 12));
        $this->actingAs($this->siswa, 'siswa');

        $this->get(route('siswa.jadwal'))
            ->assertOk()
            ->assertViewHas('hariDipilih', 'Minggu');

        $this->get(route('siswa.jadwal', ['hari' => 'Senin']))
            ->assertOk()
            ->assertViewHas('hariDipilih', 'Senin')
            ->assertSee('Tidak ada jadwal pelajaran');

        $this->get(route('siswa.jadwal', ['hari' => ['Senin']]))
            ->assertOk()
            ->assertViewHas('hariDipilih', 'Minggu');
    }

    public function test_siswa_can_view_presensi_history_and_print(): void
    {
        $this->travelTo(Carbon::parse('2026-12-09'));
        $this->actingAs($this->siswa, 'siswa');

        $this->get('/siswa/presensi')->assertOk()->assertSeeText('Ringkasan Harian');
        $tanggal = today()->toDateString();
        $periode = ['tab' => 'mapel', 'dari' => $tanggal, 'sampai' => $tanggal];
        $this->get(route('siswa.presensi', $periode))->assertOk()
            ->assertSeeText('Belum ada catatan pada periode ini.');

        $mapel = \App\Models\MataPelajaran::create(['kode_mapel' => 'MAT', 'nama_mapel' => 'Matematika']);
        $jadwal = \App\Models\JadwalPelajaran::create([
            'kelas_id' => $this->kelas->id, 'mata_pelajaran_id' => $mapel->id, 'guru_id' => $this->guru->id,
            'hari' => 'Senin', 'jam_mulai' => '08:00', 'jam_selesai' => '09:00',
        ]);
        \App\Models\PresensiMapel::create([
            'jadwal_id' => $jadwal->id, 'siswa_id' => $this->siswa->id, 'tanggal' => $tanggal, 'status' => 'Hadir',
        ]);
        $this->get(route('siswa.presensi', $periode))->assertOk()
            ->assertSeeText('Ringkasan per Pelajaran')->assertSeeText('1 pertemuan')
            ->assertSeeText('Matematika')->assertSeeText('08:00–09:00 WIB')
            ->assertDontSeeText('Belum ada catatan pada periode ini.');
        $mapelLain = \App\Models\MataPelajaran::create(['kode_mapel' => 'BIO', 'nama_mapel' => 'Biologi']);
        $jadwalLain = $jadwal->replicate()->fill(['mata_pelajaran_id' => $mapelLain->id, 'jam_mulai' => '09:00', 'jam_selesai' => '10:00']);
        $jadwalLain->save();
        foreach ([[$jadwalLain->id, $tanggal], [$jadwal->id, '2026-12-08']] as [$jadwalId, $tanggalAbsen]) {
            \App\Models\PresensiMapel::create([
                'jadwal_id' => $jadwalId, 'siswa_id' => $this->siswa->id, 'tanggal' => $tanggalAbsen, 'status' => 'Izin',
            ]);
        }

        $this->get(route('siswa.presensi.cetak', $periode))->assertOk()
            ->assertSeeText('Semua mata pelajaran')->assertSeeText('Biologi')
            ->assertViewHas('dataMapel', fn ($data) => $data->count() === 2);
        $cetak = $this->get(route('siswa.presensi.cetak', $periode + ['mapel_id' => $mapel->id]));
        $cetak->assertOk()->assertSeeText('Ganjil')->assertSeeText('Desember 2026')
            ->assertSeeText('Matematika')->assertDontSeeText('Biologi')->assertDontSeeText('Widodo, S.kom')
            ->assertViewHas('dataMapel', fn ($data) => $data->count() === 1);
        $this->assertSame(1, substr_count($cetak->getContent(), $this->siswa->nama_lengkap));
        $bulanan = ['tab' => 'mapel', 'bulan' => '2026-12', 'mapel_id' => $mapel->id];
        $this->get(route('siswa.presensi', $bulanan))->assertOk()
            ->assertViewHas('dari', '2026-12-01')->assertViewHas('sampai', '2026-12-31')
            ->assertViewHas('riwayatMapel', fn ($data) => $data->count() === 2
                && $data->every(fn ($catatan) => $catatan->jadwal->mata_pelajaran_id === $mapel->id));
        $this->get(route('siswa.presensi.cetak', $bulanan))->assertOk()
            ->assertViewHas('dataMapel', fn ($data) => $data->count() === 2);

        PengaturanLembaga::firstOrFail()->update(['tempat' => 'Kota Pusat']);
        $departemen = Departemen::create([
            'kode_departemen' => 'SMA', 'nama_departemen' => 'SMA Cabang', 'tingkatan' => 'SMA',
            'nama_kop' => 'Sekolah pada Kop Cabang', 'alamat' => 'Jalan Cabang 12',
            'tempat_tanda_tangan' => 'Bandung Barat', 'kepala_sekolah_id' => $this->guru->id,
        ]);
        $this->kelas->update(['departemen_id' => $departemen->id]);

        $this->get('/siswa/presensi/cetak')->assertOk()
            ->assertSeeText('Sekolah pada Kop Cabang')->assertSeeText('Jalan Cabang 12')
            ->assertSeeText('Bandung Barat,')->assertSeeText('Mengetahui, Kepala Sekolah')
            ->assertSeeText($this->guru->nama_lengkap)->assertSeeText($this->guru->nip)
            ->assertDontSeeText('Kota Pusat')->assertDontSeeText('Bandar Lampung');
        $this->get('/siswa/kartu-nama')->assertOk()->assertSee('Siti Nurhaliza');
    }

    public function test_rekap_harian_siswa_membatasi_rincian_tanpa_mengurangi_ringkasan(): void
    {
        $this->travelTo(Carbon::parse('2026-12-10'));
        $this->actingAs($this->siswa, 'siswa');
        $periode = ['tab' => 'harian', 'dari' => '2026-12-01', 'sampai' => '2026-12-10'];

        $this->get(route('siswa.presensi', $periode))->assertOk()
            ->assertSeeText('1–7 dari 10 catatan')->assertSeeText('Lebih lama')->assertSeeText('10 hari')
            ->assertDontSeeText('Selasa, 1 Desember 2026');
        $this->get(route('siswa.presensi', $periode + ['page' => 2]))->assertOk()
            ->assertSeeText('8–10 dari 10 catatan')->assertSeeText('Lebih baru')->assertSeeText('10 hari')
            ->assertSeeText('Selasa, 1 Desember 2026');
        $this->get(route('siswa.presensi', ['bulan' => '2026-12']))->assertOk()
            ->assertViewHas('sampai', '2026-12-31')
            ->assertSeeText('1–7 dari 10 catatan');
    }

    public function test_siswa_can_apply_izin_with_validation(): void
    {
        $this->actingAs($this->siswa, 'siswa');

        $this->get('/siswa/izin')->assertOk();

        // 1. Invalid date range > 30 days
        $this->post('/siswa/izin', [
            'status' => 'Izin',
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => '2026-03-01',
            'keterangan' => 'Keperluan keluarga lama',
        ])->assertRedirect()->assertSessionHas('error');

        // 2. Valid izin
        $this->post('/siswa/izin', [
            'status' => 'Izin',
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_selesai' => now()->addDays(2)->toDateString(),
            'keterangan' => 'Acara keluarga di luar kota',
        ])->assertRedirect(route('siswa.izin'))->assertSessionHas('success');

        $this->assertDatabaseHas('presensi', [
            'user_type' => 'siswa',
            'user_id' => $this->siswa->id,
            'status' => 'Izin',
        ]);
    }

    public function test_admin_decisions_are_visible_in_student_and_teacher_izin_portals(): void
    {
        $tanggal = '2026-12-04';
        $this->travelTo(Carbon::parse($tanggal.' 12:00'));
        $payload = ['tanggal_mulai' => $tanggal, 'tanggal_selesai' => $tanggal, 'status' => 'Sakit'];

        $this->actingAs($this->siswa, 'siswa')->post(route('siswa.izin.store'), $payload + ['keterangan' => 'Izin uji siswa'])
            ->assertRedirect(route('siswa.izin'));
        $this->actingAs($this->guru, 'guru')->post(route('guru.izin.store'), $payload + ['keterangan' => 'Izin uji pegawai'])
            ->assertRedirect(route('guru.izin.index'));

        $izinSiswa = Presensi::where('user_type', 'siswa')->where('user_id', $this->siswa->id)->firstOrFail();
        $izinGuru = Presensi::where('user_type', 'guru')->where('user_id', $this->guru->id)->firstOrFail();
        $admin = AdminUser::create([
            'nama_lengkap' => 'Admin Izin', 'username' => 'admin_izin', 'password' => Hash::make('test-password'), 'role' => 'pusat',
        ]);
        $this->actingAs($admin, 'web');
        $this->get(route('izin.index', ['tipe' => 'siswa', 'tanggal' => $tanggal]))
            ->assertOk()->assertSeeText('Izin uji siswa')->assertDontSeeText('Izin uji pegawai');
        $this->get(route('izin.index', ['tipe' => 'pegawai', 'tanggal' => $tanggal]))
            ->assertOk()->assertSeeText('Izin uji pegawai')->assertDontSeeText('Izin uji siswa');

        $this->post(route('izin.approve', ['id' => $izinSiswa->id, 'tipe' => 'siswa']))
            ->assertRedirect(route('izin.index', ['tipe' => 'siswa', 'tanggal' => $tanggal]));
        $this->post(route('izin.reject', ['id' => $izinGuru->id, 'tipe' => 'pegawai']), ['catatan_approval' => 'Bukti diperlukan'])
            ->assertRedirect(route('izin.index', ['tipe' => 'pegawai', 'tanggal' => $tanggal]));

        $this->actingAs($this->siswa, 'siswa')->get(route('siswa.izin'))
            ->assertOk()->assertSeeText('Disetujui')->assertSeeText('Izin uji siswa');
        $this->actingAs($this->guru, 'guru')->get(route('guru.izin.index', ['persetujuan' => 'rejected']))
            ->assertOk()->assertSeeText('Izin uji pegawai')->assertSeeText('Ditolak')->assertSeeText('Bukti diperlukan');
    }

    public function test_siswa_can_update_password_and_photo(): void
    {
        $this->actingAs($this->siswa, 'siswa');

        // 1. Wrong current password rejected
        $this->put('/siswa/password', [
            'current_password' => 'wrongpass',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertSessionHasErrors('current_password');

        // 2. Correct current password updates password
        $this->put('/siswa/password', [
            'current_password' => 'siswa12345',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertRedirect(route('siswa.dashboard'))->assertSessionHas('success');

        $this->siswa->refresh();
        $this->assertTrue(Hash::check('newpassword123', $this->siswa->password));

        // 3. Update photo
        $fakePhoto = UploadedFile::fake()->image('profil.jpg', 200, 200);
        $this->post('/siswa/foto', [
            'foto_siswa' => $fakePhoto,
        ])->assertRedirect()->assertSessionHas('success');

        $this->siswa->refresh();
        $this->assertNotNull($this->siswa->foto_siswa);
    }

    public function test_siswa_izin_preserves_attendance_and_only_counts_approved_izin(): void
    {
        $this->travelTo(Carbon::parse('2026-08-20 12:00'));
        $this->actingAs($this->siswa, 'siswa');
        $today = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();
        $owner = ['user_type' => 'siswa', 'user_id' => $this->siswa->id];
        $hadir = Presensi::create($owner + ['tanggal' => $today, 'status' => 'Hadir', 'jam_masuk' => '07:00:00']);
        $payload = [
            'status' => 'Izin',
            'tanggal_mulai' => $yesterday,
            'tanggal_selesai' => $today,
            'keterangan' => 'Acara keluarga',
        ];

        $this->from(route('siswa.izin'))->post(route('siswa.izin.store'), $payload)
            ->assertRedirect(route('siswa.izin'))->assertSessionHasErrors('tanggal_mulai');
        $this->assertSame('Hadir', $hadir->fresh()->status);
        $this->assertDatabaseMissing('presensi', $owner + ['tanggal' => $yesterday]);

        $payload['tanggal_selesai'] = $yesterday;
        $this->post(route('siswa.izin.store'), $payload)->assertRedirect(route('siswa.izin'));
        $izin = Presensi::where($owner)->whereDate('tanggal', $yesterday)->firstOrFail();
        $this->assertSame('pending', $izin->status_approval);
        $this->get(route('siswa.dashboard'))->assertViewHas('stat', fn ($stat) => $stat['izin'] === 0);

        $izin->update(['status_approval' => 'rejected']);
        $this->get(route('siswa.izin'))->assertSee('Ditolak');
        $this->get(route('siswa.presensi', ['dari' => $yesterday, 'sampai' => $yesterday]))
            ->assertViewHas('riwayatHarian', fn ($rows) => $rows->first()?->status === 'Alpa');

        $izin->update(['status_approval' => 'approved']);
        $this->get(route('siswa.dashboard'))->assertViewHas('stat', fn ($stat) => $stat['izin'] === 1);
    }

    public function test_siswa_presensi_filters_reject_invalid_or_reversed_dates(): void
    {
        $this->actingAs($this->siswa, 'siswa');
        $this->get(route('siswa.presensi', ['dari' => '2026-02-30']))
            ->assertRedirect(route('siswa.presensi'))->assertSessionHasErrors('dari');
        $this->get(route('siswa.presensi'))->assertOk()->assertSee('Tanggal mulai tidak valid.');
        $this->get(route('siswa.presensi.cetak', ['dari' => '2026-03-01', 'sampai' => '2026-02-28']))
            ->assertRedirect(route('siswa.presensi'))->assertSessionHasErrors('sampai');
    }

    // ==================== GURU PORTAL REGRESSION ====================

    public function test_guru_can_view_dashboard_and_common_pages(): void
    {
        $this->actingAs($this->guru, 'guru');

        $this->get('/dashboard')->assertOk()->assertSee('Fajar Nugraha')->assertSeeText('NRY/NIP')->assertSeeText('Daftar Wajah')->assertSee(route('guru.face-scan'))->assertSee('class="portal-profil"', false);
        $this->get('/monitoring-kbm')->assertOk();
        $this->get('/rekap-mapel')->assertOk();
        $this->get('/guru/jadwal')->assertOk();
        $this->get('/guru/informasi')->assertOk();
    }

    public function test_guru_can_apply_izin_and_filter(): void
    {
        $this->actingAs($this->guru, 'guru');

        $this->get('/guru/izin')->assertOk();

        $this->post('/guru/izin', [
            'status' => 'Sakit',
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_selesai' => now()->toDateString(),
            'keterangan' => 'Demam tinggi dan istirahat dokter',
        ])->assertRedirect(route('guru.izin.index'))->assertSessionHas('success');

        $this->get(route('guru.izin.index', ['status' => 'Sakit', 'persetujuan' => 'pending']))
            ->assertOk()->assertViewHas('riwayat', fn ($riwayat) => $riwayat->count() === 1);
        $this->get(route('guru.izin.index', ['status' => 'Sakit', 'persetujuan' => 'approved']))
            ->assertOk()->assertViewHas('riwayat', fn ($riwayat) => $riwayat->isEmpty());

        $this->assertDatabaseHas('presensi', [
            'user_type' => 'guru',
            'user_id' => $this->guru->id,
            'status' => 'Sakit',
        ]);
    }

    public function test_guru_can_update_password(): void
    {
        $this->actingAs($this->guru, 'guru');

        // 1. Wrong current password rejected
        $this->put('/guru/password', [
            'current_password' => 'wrongpass',
            'password' => 'newpassword999',
            'password_confirmation' => 'newpassword999',
        ])->assertSessionHasErrors('current_password');

        // 2. Correct current password
        $this->put('/guru/password', [
            'current_password' => 'guru12345',
            'password' => 'newpassword999',
            'password_confirmation' => 'newpassword999',
        ])->assertRedirect(route('guru.akun'))->assertSessionHas('success');

        $this->guru->refresh();
        $this->assertTrue(Hash::check('newpassword999', $this->guru->password));
    }

    public function test_guru_can_view_account_and_update_birthdate_and_photo(): void
    {
        Storage::fake('public');
        $this->actingAs($this->guru, 'guru');

        // 1. View akun page
        $this->get(route('guru.akun'))
            ->assertOk()
            ->assertSee('Pengaturan Profil', false)
            ->assertSeeText('NRY/NIP')
            ->assertSee('Ganti foto')
            ->assertSee('Ubah Kata Sandi');

        // 2. Update profil & tanggal lahir
        $this->put(route('guru.akun.profil'), [
            'tanggal_lahir' => '1992-05-20',
            'tempat_lahir'  => 'Surabaya',
            'no_hp'         => '081234567899',
        ])->assertRedirect(route('guru.akun'))->assertSessionHas('success');

        $this->guru->refresh();
        $this->assertEquals('1992-05-20', Carbon::parse($this->guru->tanggal_lahir)->format('Y-m-d'));
        $this->assertEquals('Surabaya', $this->guru->tempat_lahir);
        $this->assertEquals('081234567899', $this->guru->no_hp);

        // 3. Update foto profil guru
        $fakePhoto = \Illuminate\Http\UploadedFile::fake()->image('guru_avatar.jpg', 200, 200);
        $this->post(route('guru.akun.foto'), [
            'foto_guru' => $fakePhoto,
        ])->assertRedirect(route('guru.akun'))->assertSessionHas('success');

        $this->guru->refresh();
        $this->assertNotNull($this->guru->foto_guru);
        Storage::disk('public')->assertExists($this->guru->foto_guru);
    }

    public function test_guru_can_view_own_daily_attendance_history(): void
    {
        $today = Carbon::parse('2026-12-07 15:00:00');
        $this->travelTo($today);
        \App\Models\Presensi::create([
            'user_type' => 'guru', 'user_id' => $this->guru->id, 'tanggal' => $today->toDateString(),
            'jam_masuk' => '06:15:00', 'jam_pulang' => '13:42:00', 'status' => 'Hadir',
            'alasan_pulang_awal' => 'Urusan keluarga',
        ]);
        $this->actingAs($this->guru, 'guru')->get(route('guru.presensi.index'))
            ->assertOk()->assertSeeText('Riwayat 7 Hari Terakhir')
            ->assertSeeText('06:15')->assertSeeText('13:42')->assertSeeText('Urusan keluarga');

        $this->get(route('guru.rekap-kehadiran.index', [
            'periode' => 'mingguan', 'tanggal' => $today->toDateString(), 'id' => $this->siswa->id,
        ]))->assertOk()->assertSeeText('Rekap Kehadiran')->assertViewHas('rekap', fn ($rekap) => $rekap['hadir'] === 1);

        foreach ([['Dispensasi', 'approved'], ['Dinas Luar', 'approved'], ['Dinas Luar', 'pending']] as $offset => [$status, $approval]) {
            \App\Models\Presensi::create([
                'user_type' => 'guru', 'user_id' => $this->guru->id,
                'tanggal' => $today->copy()->subDays($offset + 1)->toDateString(),
                'status' => $status, 'status_approval' => $approval,
            ]);
        }

        $this->get(route('guru.rekap-kehadiran.index', ['periode' => 'bulanan']))
            ->assertOk()->assertSeeText('Dispensasi')->assertSeeText('Dinas Luar')
            ->assertViewHas('rekap', fn ($rekap) => $rekap['dispensasi'] === 1 && $rekap['dinas_luar'] === 1);
    }

    public function test_catatan_izin_guru_tanpa_jam_masuk_tidak_bisa_absen_pulang(): void
    {
        $this->travelTo(Carbon::parse('2026-12-06 14:05'));
        PengaturanJam::create(['tipe' => 'guru', 'hari' => 'Minggu', 'jam_mulai' => '06:00', 'jam_terlambat' => '08:00', 'jam_pulang' => '14:00']);
        $catatan = Presensi::create(['user_type' => 'guru', 'user_id' => $this->guru->id,
            'tanggal' => '2026-12-06', 'status' => 'Izin', 'status_approval' => 'approved']);
        $gps = ['latitude' => -6.2, 'longitude' => 106.816666];

        $this->actingAs($this->guru, 'guru')->postJson('/absen-manual', $gps + ['tipe' => 'pulang'])
            ->assertOk()->assertJson(['success' => false])->assertSee('belum absen masuk');
        $this->postJson(route('guru.face-process'), $gps + ['guru_id' => $this->guru->id])
            ->assertOk()->assertJson(['success' => false])->assertSee('belum memiliki jam masuk');
        $this->assertNull($catatan->fresh()->jam_pulang);
    }

    public function test_libur_departemen_memblokir_masuk_dan_tetap_mengizinkan_pulang(): void
    {
        $this->travelTo(Carbon::parse('2026-12-06 07:00'));
        $depA = Departemen::create(['kode_departemen' => 'SMA', 'nama_departemen' => 'SMA', 'tingkatan' => 'SMA']);
        $depB = Departemen::create(['kode_departemen' => 'SMP', 'nama_departemen' => 'SMP', 'tingkatan' => 'SMP']);
        $this->guru->update(['departemen_id' => $depA->id]);
        $this->guru->departemens()->attach($depB->id);
        PengaturanJam::create(['tipe' => 'guru', 'hari' => 'Minggu', 'jam_mulai' => '06:00', 'jam_terlambat' => '08:00', 'jam_pulang' => '14:00']);

        $this->actingAs($this->guru, 'guru');
        $gps = ['latitude' => -6.2, 'longitude' => 106.816666];
        $libur = \App\Models\HariLibur::create(['tipe' => 'hari', 'hari' => 'Minggu', 'keterangan' => 'Libur Rutin', 'departemen_id' => $depA->id]);
        $this->postJson('/absen-manual', $gps + ['tipe' => 'masuk'])->assertOk()->assertJson(['success' => false])->assertSee('Libur Rutin');

        $libur->update(['departemen_id' => $depB->id]);
        $this->postJson('/absen-manual', $gps + ['tipe' => 'masuk'])->assertOk()->assertJson(['success' => true]);
        $this->assertDatabaseHas('presensi', ['user_id' => $this->guru->id, 'departemen_absen_id' => $depA->id]);

        $libur->update(['departemen_id' => $depA->id]);
        $this->travelTo(Carbon::parse('2026-12-06 14:05'));
        $this->postJson('/absen-manual', $gps + ['tipe' => 'pulang'])->assertOk()->assertJson(['success' => true]);
        $this->assertDatabaseHas('presensi', ['user_id' => $this->guru->id, 'jam_pulang' => '14:05:00']);
    }

    public function test_guru_manual_checkin_validates_schedule_and_geofence(): void
    {
        $this->travelTo(Carbon::parse('2026-12-07 07:00:00'));
        $this->actingAs($this->guru, 'guru');

        $hariIni = Carbon::now()->locale('id')->dayName;

        // 1. Tanpa jadwal jam absensi -> ditolak
        $responseNoSchedule = $this->postJson('/absen-manual', [
            'tipe' => 'masuk',
            'latitude' => -6.200000,
            'longitude' => 106.816666,
        ]);
        $responseNoSchedule->assertOk();
        $this->assertFalse($responseNoSchedule->json('success'));

        // 2. Buat jadwal jam absensi
        PengaturanJam::create([
            'hari' => $hariIni,
            'tipe' => 'guru',
            'jam_mulai' => '05:00',
            'jam_terlambat' => '07:30',
            'jam_pulang' => '23:59',
        ]);

        // 3. Check-in di luar radius sekolah (misal koordinat di Bandung saat sekolah di Jakarta)
        $responseOutside = $this->postJson('/absen-manual', [
            'tipe' => 'masuk',
            'latitude' => -6.914744,
            'longitude' => 107.609810,
        ]);
        $responseOutside->assertOk();
        $this->assertFalse($responseOutside->json('success'));

        // 4. Check-in di dalam radius sekolah -> Sukses
        $responseSuccess = $this->postJson('/absen-manual', [
            'tipe' => 'masuk',
            'latitude' => -6.200000,
            'longitude' => 106.816666,
        ]);
        $responseSuccess->assertOk();
        $this->assertTrue($responseSuccess->json('success'));

        $this->assertDatabaseHas('presensi', [
            'user_type' => 'guru',
            'user_id' => $this->guru->id,
            'tanggal' => Carbon::today()->toDateString(),
        ]);
    }
}
