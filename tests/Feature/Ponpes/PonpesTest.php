<?php

namespace Tests\Feature\Ponpes;

use App\Models\AdminUser;
use App\Models\Departemen;
use App\Models\Guru;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Ponpes\Admin;
use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PonpesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_replace_and_remove_login_photo(): void
    {
        $disk = \Illuminate\Support\Facades\Storage::fake('public');
        $admin = Admin::create(['username' => 'admin', 'password' => 'ponpes-aman-123']);
        $this->actingAs($admin, 'ponpes');
        $url = route('ponpes.pengaturan.login');
        $this->put($url, [])->assertSessionHasErrors('latar_login');

        $bytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a2ioAAAAASUVORK5CYII=');
        $upload = fn () => \Illuminate\Http\UploadedFile::fake()->createWithContent('pondok.png', $bytes);
        $path = fn () => DB::table('ponpes_pengaturan')->where('id', 1)->value('latar_login');

        $this->put($url, ['latar_login' => $upload()])->assertSessionHasNoErrors();
        $first = $path();
        $disk->assertExists($first);
        $this->assertStringStartsWith('assets/ponpes/login/', $first);
        $this->put($url, ['latar_login' => $upload()])->assertSessionHasNoErrors();
        $second = $path();
        $disk->assertMissing($first);
        $disk->assertExists($second);
        $this->get('/ponpes/pengaturan')->assertOk()->assertSee($second);
        $this->put($url, ['hapus_latar' => '1'])->assertSessionHasNoErrors();
        $this->assertNull($path());
        $disk->assertMissing($second);
    }

    public function test_panel_ponpes_from_login_to_printable_attendance(): void
    {
        $this->travelTo(now()->parse('2026-12-06 18:30'));
        $admin = Admin::create(['username' => 'admin_ponpes', 'password' => 'ponpes-aman-123']);
        $adminSekolah = AdminUser::create(['username' => 'sekolah', 'nama_lengkap' => 'Admin Sekolah', 'password' => bcrypt('rahasia-sekolah')]);
        $this->actingAs($adminSekolah, 'web')->get('/ponpes/dashboard')->assertRedirect('/ponpes/login');
        $this->get('/ponpes/login')->assertOk()->assertSee('Masuk Panel Ponpes');
        $this->post('/ponpes/login', ['username' => 'admin_ponpes', 'password' => 'ponpes-aman-123'])
            ->assertRedirect('/ponpes/dashboard');
        $this->assertAuthenticatedAs($admin, 'ponpes');

        $dep = Departemen::create(['kode_departemen' => 'SMP', 'nama_departemen' => 'SMP', 'tingkatan' => 'SMP', 'status' => 'Aktif']);
        $depLain = Departemen::create(['kode_departemen' => 'SMK', 'nama_departemen' => 'SMK', 'tingkatan' => 'SMK', 'status' => 'Aktif']);
        $kelas = Kelas::create(['tingkat' => '8', 'nama_rombel' => '8A', 'departemen_id' => $dep->id]);
        $kelasLain = Kelas::create(['tingkat' => '10', 'nama_rombel' => '10A', 'departemen_id' => $depLain->id]);
        $santri = $this->siswa($kelas, '101', 'Ahmad');
        $santriLain = $this->siswa($kelasLain, '102', 'Fatimah');
        $guru = $this->guru($dep, '101', 'Ustaz A');
        $guruLain = $this->guru($depLain, '102', 'Ustaz B');
        $guruJadwal = $this->guru($dep, '103', 'Ustaz C');
        $guruJadwal->update(['departemen_id' => null]);
        $guruTanpaDepartemen = $this->guru($dep, '104', 'Ustaz D');
        $guruTanpaDepartemen->update(['departemen_id' => null]);
        $mapelSekolah = MataPelajaran::create(['kode_mapel' => 'MAT', 'nama_mapel' => 'Matematika']);
        JadwalPelajaran::create([
            'kelas_id' => $kelas->id, 'mata_pelajaran_id' => $mapelSekolah->id,
            'guru_id' => $guruJadwal->id, 'hari' => 'Senin', 'jam_mulai' => '08:00', 'jam_selesai' => '09:00',
        ]);

        foreach (['dashboard', 'kelas', 'pengajar', 'mapel', 'jadwal', 'presensi', 'laporan', 'pengaturan', 'akun'] as $page) {
            $this->get("/ponpes/{$page}")->assertOk();
        }
        $this->post('/ponpes/kelas', ['nama' => 'Diniyah 1'])->assertRedirect('/ponpes/data-kelas');
        $pondokId = DB::table('ponpes_kelas')->value('id');
        $this->get('/ponpes/data-kelas')->assertOk()->assertSee('Tambah kelas')->assertSee('Diniyah 1')
            ->assertSee(route('ponpes.kelas.index', ['pondok' => $pondokId]));
        $this->get('/ponpes/data-kelas?cari=diniyah')->assertOk()->assertSee('Diniyah 1');
        $this->get('/ponpes/data-kelas?cari=tahfiz')->assertOk()
            ->assertSee('Tidak ada kelas yang cocok')->assertDontSeeText('Diniyah 1');
        $filter = route('ponpes.kelas.index', ['pondok' => $pondokId, 'departemen' => $dep->id, 'kelas' => $kelas->id]);
        $this->get($filter)->assertOk()->assertSee('Ahmad')->assertDontSee('Fatimah')
            ->assertDontSee('Nama kelas baru')->assertSee('Tambahkan yang dipilih');
        $bulk = "/ponpes/kelas/{$pondokId}/anggota/bulk";
        $this->from($filter)->post($bulk)->assertSessionHasErrors('siswa_ids');
        $this->from($filter)->post($bulk, ['siswa_ids' => [$santri->id, $santriLain->id]])
            ->assertRedirect($filter)->assertSessionHas('success', '2 siswa ditambahkan ke kelas Ponpes.');
        $this->from($filter)->post($bulk, ['siswa_ids' => [$santri->id, $santriLain->id]])
            ->assertRedirect($filter)->assertSessionHas('success', 'Semua siswa yang dipilih sudah terdaftar di kelas Ponpes.');
        $this->assertDatabaseCount('ponpes_anggota_kelas', 2);
        $this->get($filter)->assertOk()->assertSee('Ahmad')->assertSee('Fatimah');
        $this->get($filter.'&cari=102')->assertOk()->assertSee('Fatimah')->assertDontSee('Ahmad');
        $this->assertSame($kelas->id, $santri->refresh()->kelas_id);
        $this->get(route('ponpes.pengajar.index', ['departemen' => $dep->id]))->assertOk()
            ->assertSee('Ustaz A')->assertSee('Ustaz C')->assertDontSee('Ustaz B')->assertDontSee('Ustaz D');
        $this->get(route('ponpes.pengajar.index', ['departemen' => 'tanpa-departemen']))->assertOk()
            ->assertSee('Ustaz D')->assertDontSee('Ustaz C');
        $this->post('/ponpes/pengajar', ['guru_id' => $guru->id])->assertRedirect();
        $this->post('/ponpes/mapel', ['nama' => 'Tahfiz'])->assertRedirect();
        $this->get('/ponpes/mapel?cari=HFI')->assertOk()->assertSeeText('Tahfiz');
        $this->get('/ponpes/mapel?cari=bahasa')->assertOk()->assertSeeText('Tidak ada nama yang cocok', false)->assertDontSeeText('Tahfiz');
        $schedule = [
            'kelas_id' => $pondokId, 'mapel_id' => DB::table('ponpes_mapel')->value('id'),
            'pengajar_id' => DB::table('ponpes_pengajar')->value('id'),
            'hari' => 7, 'mulai' => '17:00', 'selesai' => '18:00',
        ];
        $this->post('/ponpes/jadwal', $schedule)->assertRedirect('/ponpes/jadwal');
        $this->post('/ponpes/jadwal', $schedule)->assertSessionHasErrors('mulai');
        $jadwal = DB::table('ponpes_jadwal')->value('id');
        $this->get('/ponpes/jadwal?tanggal=2026-12-06&kelas='.$pondokId)
            ->assertOk()->assertSee('Tabel List')->assertSee('Tahfiz');
        $this->get('/ponpes/jadwal?hari=7&tampilan=matriks')->assertOk()->assertSee('Waktu')->assertSee('Diniyah 1');
        $this->get('/ponpes/jadwal?tanggal=2026-12-05&kelas='.$pondokId)
            ->assertOk()->assertSee('Belum ada jadwal untuk pilihan ini.');
        $this->get('/ponpes/presensi')->assertOk()->assertSee('Belum diinput');

        $this->actingAs($guruLain, 'guru')->get("/absensi-mapel/{$jadwal}")->assertNotFound();
        $this->actingAs($guru, 'guru')->get('/absensi-mapel?mode=ponpes')->assertOk()->assertSee('Tahfiz');
        $this->get('/absensi-mapel?mode=ponpes&tampilan=kalender&tanggal=2026-12-13')
            ->assertOk()->assertSeeText('Desember 2026')->assertSeeText('Tahfiz')
            ->assertSeeText('Absensi dibuka saat sesi berlangsung.')
            ->assertDontSee(route('guru.ponpes.edit', [$jadwal, 'tanggal' => '2026-12-13']));
        $this->get('/absensi-mapel')->assertOk()->assertDontSee('Tahfiz')->assertDontSee('name="mode" value="ponpes"', false);
        $this->get('/guru/jadwal')->assertOk()->assertSee(route('absensi-mapel.index', ['mode' => 'ponpes']));
        $this->get("/absensi-mapel/{$jadwal}")->assertOk()->assertSee('Fatimah')
            ->assertSee('Jumlah Jam Pelajaran')->assertSee('Rencana Pertemuan Berikutnya')->assertDontSee('Realisasi mengajar (menit)');
        $this->post("/absensi-mapel/{$jadwal}", [
            'tanggal' => '2026-12-06', 'materi' => 'Murajaah', 'jumlah_jam' => 2,
            'keterangan_pembelajaran' => 'KBM berjalan kondusif', 'materi_selanjutnya' => 'Lanjut hafalan',
            'absensi' => [['siswa_id' => $santri->id, 'status' => 'Hadir'], ['siswa_id' => $santriLain->id, 'status' => 'Alpa', 'keterangan' => 'Tanpa kabar']],
        ])->assertRedirect(route('guru.ponpes.edit', [$jadwal, 'tanggal' => '2026-12-06']))->assertSessionHasNoErrors();
        $this->assertDatabaseCount('ponpes_presensi', 2);
        $this->assertDatabaseHas('ponpes_sesi', ['jadwal_id' => $jadwal, 'jumlah_jam' => 2, 'menit' => null]);
        $this->assertDatabaseHas('ponpes_presensi', ['siswa_id' => $santriLain->id, 'keterangan' => 'Tanpa kabar']);
        $this->get('/absensi-mapel?mode=ponpes')->assertOk()->assertSee('Terisi (2/2)');
        $this->get(route('guru.ponpes.edit', [$jadwal, 'tanggal' => '2026-12-06']))
            ->assertOk()->assertSee('Murajaah')->assertSee('Lanjut hafalan')->assertSee('Tanpa kabar')->assertSee('Input Absensi Ponpes');
        $this->assertDatabaseCount('presensi', 0);
        $this->get('/ponpes/dashboard')->assertOk()->assertSee('Statistik Santri')
            ->assertSee('Jurnal Terbaru')->assertSee('Murajaah')->assertSee('Akses Cepat');

        $this->get('/ponpes/presensi')->assertOk()->assertSee('Murajaah');
        $this->put('/ponpes/pengaturan', ['nama' => 'Ponpes Mayantara'])->assertSessionHasNoErrors();
        $this->put('/ponpes/pengaturan/kop-surat', [
            'nama_yayasan' => 'Yayasan Mayantara', 'alamat_kop' => 'Jalan Pesantren No. 8',
            'tempat' => 'Bandung Barat', 'penandatangan' => 'Ahmad Fauzi', 'jabatan_penandatangan' => 'Pimpinan Ponpes',
        ])->assertSessionHasNoErrors();
        $this->get('/ponpes/pengaturan')->assertOk()->assertSee('Pengaturan Kop Surat')->assertSee('Yayasan Mayantara');
        $this->get('/ponpes/laporan?dari=2026-12-06&sampai=2026-12-06&cetak=1')
            ->assertOk()->assertSee('Ponpes Mayantara')->assertSee('Fatimah')->assertSee('Alpa')
            ->assertSee('Yayasan Mayantara')->assertSee('Jalan Pesantren No. 8')->assertSee('Ahmad Fauzi')
            ->assertSee('size: A4 landscape; margin: 1.5cm');
        $this->get('/ponpes/laporan?bulan=2026-12')->assertOk()->assertSee('Matriks Presensi Santri')->assertSee('Fatimah');
        $this->get('/ponpes/rekap-jam-mengajar?bulan=2026-12&pengajar='.$schedule['pengajar_id'])
            ->assertOk()->assertSee('Rekap Jam Mengajar Ustadz dan Ustadzah')->assertSee('Ustaz A')->assertSee('Tahfiz');
        $this->get('/ponpes/rekap-jam-mengajar?dari=2026-12-06&sampai=2026-12-06&cetak=1')
            ->assertOk()->assertSee('Ponpes Mayantara')->assertSee('Total Jam (JP)')->assertDontSee('Realisasi lama (menit)')
            ->assertSee('size: A4 portrait; margin: 1.2cm')->assertSee('Yayasan Mayantara');
        $this->get('/ponpes/rekap-jam-mengajar?dari=2026-12-06&sampai=2026-12-06&detail=1&pengajar='.$schedule['pengajar_id'])
            ->assertOk()->assertSee('Rincian Jurnal Mengajar')->assertSee('Murajaah')->assertSee('KBM berjalan kondusif');

        $this->put("/ponpes/jadwal/{$jadwal}", array_replace($schedule, [
            'mulai' => '18:00', 'selesai' => '19:00', 'berlaku_mulai' => '2026-12-07',
        ]))->assertRedirect('/ponpes/jadwal');
        $this->assertDatabaseHas('ponpes_jadwal', ['id' => $jadwal, 'berlaku_sampai' => '2026-12-06']);
        $this->assertDatabaseHas('ponpes_jadwal', ['mulai' => '18:00:00', 'berlaku_mulai' => '2026-12-07']);
        $this->get('/ponpes/presensi')->assertOk()->assertSee('Murajaah');

        $this->post('/ponpes/hari-libur', ['tipe' => 'hari', 'hari' => 7, 'keterangan' => 'Libur Minggu'])
            ->assertSessionHasNoErrors();
        $this->get('/absensi-mapel?mode=ponpes')->assertOk()->assertSee('Hari libur Ponpes');
        $this->get('/ponpes/jadwal?tanggal=2026-12-06')->assertOk()->assertSee('Hari libur Ponpes.');
        $this->put('/ponpes/akun', [
            'current_password' => 'ponpes-aman-123', 'password' => 'ponpes-baru-321',
            'password_confirmation' => 'ponpes-baru-321',
        ])->assertSessionHasNoErrors();
    }

    private function siswa(Kelas $kelas, string $nis, string $nama): Siswa
    {
        return Siswa::create([
            'nis' => $nis, 'nama_lengkap' => $nama, 'kelas_id' => $kelas->id,
            'jenis_kelamin' => 'L', 'agama' => 'Islam', 'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '2010-01-01', 'status' => 'Aktif',
        ]);
    }

    private function guru(Departemen $departemen, string $nip, string $nama): Guru
    {
        return Guru::create([
            'nip' => $nip, 'nama_lengkap' => $nama, 'departemen_id' => $departemen->id,
            'jenis_kelamin' => 'L', 'agama' => 'Islam', 'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '1990-01-01', 'status' => 'Aktif',
        ]);
    }
}
