<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Departemen;
use App\Models\Guru;
use App\Models\HariLibur;
use App\Models\JadwalPelajaran;
use App\Models\JurnalMengajar;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\PengaturanJam;
use App\Models\Presensi;
use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MultiDepartemenTest extends TestCase
{
    use RefreshDatabase;

    private AdminUser $pusat;
    private Departemen $depA;
    private AdminUser $adminDepA;

    protected function setUp(): void
    {
        parent::setUp();

        $this->pusat = AdminUser::create([
            'nama_lengkap' => 'Admin Pusat',
            'username'     => 'admin_pusat',
            'password'     => Hash::make('password123'),
            'role'         => 'pusat',
        ]);

        $this->depA = Departemen::create([
            'kode_departemen' => 'SMP',
            'nama_departemen' => 'SMP Sabiilunnaja',
            'tingkatan'       => 'SMP',
            'status'          => 'Aktif',
        ]);

        $this->adminDepA = AdminUser::create([
            'nama_lengkap'  => 'Admin SMP',
            'username'      => 'admin_smp',
            'password'      => Hash::make('password123'),
            'role'          => 'departemen',
            'departemen_id' => $this->depA->id,
        ]);
    }

    public function test_database_mencegah_duplikat_libur_global(): void
    {
        foreach ([['tipe' => 'tanggal', 'tanggal' => '2026-12-06'], ['tipe' => 'hari', 'hari' => 'Minggu']] as $libur) {
            HariLibur::create($libur + ['keterangan' => 'Global']);
            $this->assertSame(0, HariLibur::query()->insertOrIgnore(
                $libur + ['id' => (string) \Illuminate\Support\Str::uuid(), 'keterangan' => 'Global duplikat']
            ));
            HariLibur::create($libur + ['keterangan' => 'Khusus SMP', 'departemen_id' => $this->depA->id]);
        }
        $this->assertDatabaseCount('hari_liburs', 4);
    }

    public function test_hari_libur_departemen_terpisah_di_menu_jam_dan_laporan(): void
    {
        $this->travelTo(\Carbon\Carbon::parse('2026-12-06 10:00'));
        $depB = Departemen::create(['kode_departemen' => 'SMA', 'nama_departemen' => 'SMA Cabang B', 'tingkatan' => 'SMA']);
        $tanggal = '2026-12-06';

        $this->actingAs($this->adminDepA, 'web')->post(route('hari-libur.store'), [
            'tipe' => 'hari', 'hari' => 'Minggu', 'keterangan' => 'Libur SMP', 'departemen_id' => $depB->id,
        ])->assertSessionHasNoErrors();
        $libur = HariLibur::where('keterangan', 'Libur SMP')->firstOrFail();
        $this->assertSame($this->depA->id, $libur->departemen_id);
        $this->assertNull(HariLibur::isHoliday($tanggal, $depB->id));
        $this->get(route('jam-absensi.index', ['pekan' => $tanggal]))
            ->assertOk()->assertViewHas('kalenderJadwal', fn ($jadwal) => $jadwal['Minggu']['libur']);

        $global = HariLibur::create(['tipe' => 'tanggal', 'tanggal' => '2026-12-05', 'keterangan' => 'Libur Lama', 'perlu_ditinjau' => true]);
        $this->delete(route('hari-libur.destroy', $global))->assertNotFound();
        $this->patch(route('hari-libur.review', $global), ['departemen_id' => $depB->id])->assertForbidden();
        $this->actingAs($this->pusat, 'web')->patch(route('hari-libur.review', $global), ['departemen_id' => $depB->id])
            ->assertSessionHasNoErrors();
        $this->assertNull(HariLibur::isHoliday('2026-12-05', $this->depA->id));

        foreach ([$this->depA, $depB] as $unit) {
            $kelas = Kelas::create(['tingkat' => '8', 'nama_rombel' => '8A', 'departemen_id' => $unit->id]);
            Siswa::create(['nis' => $unit->kode_departemen, 'nama_lengkap' => $unit->kode_departemen,
                'kelas_id' => $kelas->id, 'agama' => 'Islam', 'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '2013-01-01']);
        }
        $laporan = app(\App\Services\Laporan\LaporanService::class)
            ->getRekapLaporan(['tipe' => 'siswa', 'dari' => $tanggal, 'sampai' => $tanggal]);
        $rows = collect($laporan['laporan'])->keyBy('user.nis');
        $this->assertSame('Libur', $rows['SMP']['daily'][$tanggal]['status']);
        $this->assertSame(0, $rows['SMP']['alpa']);
        $this->assertSame('Alpa', $rows['SMA']['daily'][$tanggal]['status']);
        $this->assertSame(1, $rows['SMA']['alpa']);
    }

    public function test_admin_departemen_can_remove_own_schedule_and_return_to_central_schedule(): void
    {
        $jamPusat = PengaturanJam::create([
            'tipe' => 'guru', 'hari' => 'Senin', 'jam_mulai' => '06:00',
            'jam_terlambat' => '07:00', 'jam_pulang' => '14:00',
        ]);
        $jamCabang = PengaturanJam::create([
            'tipe' => 'departemen', 'departemen_id' => $this->depA->id, 'hari' => 'Senin',
            'jam_mulai' => '06:30', 'jam_terlambat' => '07:30', 'jam_pulang' => '14:30',
        ]);
        $target = 'dep_'.$this->depA->id;
        $this->actingAs($this->adminDepA, 'web');
        $this->get(route('jam-absensi.index'))->assertOk()->assertSeeText('Hapus')
            ->assertViewHas('matrix', fn ($matrix) => $matrix[$target]['Senin']->id === $jamCabang->id);

        $this->delete(route('jam-absensi.destroy', $jamPusat->id))->assertForbidden();
        $this->delete(route('jam-absensi.destroy', $jamCabang->id))->assertRedirect(route('jam-absensi.index'));
        $this->assertDatabaseMissing('pengaturan_jams', ['id' => $jamCabang->id]);

        $this->get(route('jam-absensi.index'))->assertOk()
            ->assertViewHas('matrix', fn ($matrix) => $matrix[$target]['Senin']->id === $jamPusat->id);
    }

    public function test_tambah_dan_impor_guru_cabang_tercatat_di_departemen_yang_sama_di_pusat(): void
    {
        $luar = Departemen::create(['kode_departemen' => 'LUAR', 'nama_departemen' => 'Cabang Luar', 'tingkatan' => 'SMA']);
        $dataGuru = [
            'nip' => '00025', 'nama_lengkap' => 'Guru Baru Cabang', 'jenis_kelamin' => 'L',
            'agama' => 'Islam', 'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '1990-01-01', 'jabatan' => 'Guru',
        ];
        $guruLuar = Guru::create(array_replace($dataGuru, [
            'nip' => '00029', 'nama_lengkap' => 'Guru Tetap Luar', 'departemen_id' => $luar->id,
        ]));

        $this->actingAs($this->adminDepA, 'web');
        $this->post(route('guru.store'), $dataGuru + ['departemen_ids' => [$luar->id]])
            ->assertRedirect(route('guru.index'));
        $baru = Guru::where('nip', '00025')->firstOrFail();
        $this->assertSame($this->depA->id, $baru->departemen_id);
        $this->assertSame([$this->depA->id], $baru->departemens()->pluck('departemen.id')->all());
        $this->post(route('guru.store'), $dataGuru)
            ->assertSessionHasErrors(['nip' => 'NRY/NIP ini sudah digunakan. Jika guru yang sama mengajar di cabang lain, minta Admin Pusat menambahkan cabangnya dari Data Guru.']);

        $csv = "NRY/NIP,Nama,L/P,Agama,Tempat,Tanggal,Jabatan,HP\n"
            ."00026,Guru Impor Cabang,L,Islam,Bandung,1990-01-01,Guru,\n"
            ."00029,Nama Tidak Boleh Diubah,L,Islam,Bandung,1990-01-01,Guru,\n"
            ."00025,Guru Baru Cabang Diperbarui,L,Islam,Bandung,1990-01-01,Guru,";
        $this->post(route('guru.import'), [
            'departemen_id' => $luar->id, 'file_import' => UploadedFile::fake()->createWithContent('guru.csv', $csv),
        ])->assertSessionHas('success');
        $impor = Guru::where('nip', '00026')->firstOrFail();
        $this->assertSame($this->depA->id, $impor->departemen_id);
        $this->assertSame([$this->depA->id], $impor->departemens()->pluck('departemen.id')->all());
        $this->assertSame('Guru Baru Cabang Diperbarui', $baru->fresh()->nama_lengkap);
        $this->assertSame('Guru Tetap Luar', $guruLuar->fresh()->nama_lengkap);
        $this->assertSame($luar->id, $guruLuar->fresh()->departemen_id);

        $this->actingAs($this->pusat, 'web')->get(route('guru.index', ['departemen_id' => $this->depA->id]))
            ->assertOk()->assertSeeText('Guru Impor Cabang')->assertSeeText('Guru Baru Cabang Diperbarui')->assertDontSeeText('Guru Tetap Luar');
    }

    public function test_impor_siswa_cabang_memakai_kelas_sendiri_dan_melindungi_siswa_cabang_lain(): void
    {
        $luar = Departemen::create(['kode_departemen' => 'LUAR', 'nama_departemen' => 'Cabang Luar', 'tingkatan' => 'SMA']);
        $kelasLuar = Kelas::create(['tingkat' => '7', 'nama_rombel' => '7A', 'departemen_id' => $luar->id]);
        $siswaLuar = Siswa::create([
            'nis' => '0039', 'nisn' => '00939', 'nama_lengkap' => 'Siswa Tetap Luar', 'kelas_id' => $kelasLuar->id,
            'agama' => 'Islam', 'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '2013-01-01',
        ]);
        $this->actingAs($this->adminDepA, 'web');
        $this->post(route('siswa.store'), [
            'nis' => '0040', 'nama_lengkap' => 'Siswa Salah Cabang', 'kelas_id' => $kelasLuar->id,
            'jenis_kelamin' => 'L', 'agama' => 'Islam', 'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '2013-01-01',
        ])->assertSessionHasErrors('kelas_id');

        $csv = "NIS,NISN,Nama,L/P,Agama,Tempat,Tanggal,Kelas,HP\n"
            ."0031,00931,Siswa Impor Cabang,L,Islam,Bandung,2013-01-01,7A,\n"
            ."0039,00939,Nama Tidak Boleh Diubah,L,Islam,Bandung,2013-01-01,7B,";
        $this->post(route('siswa.import'), [
            'departemen_id' => $luar->id, 'file_import' => UploadedFile::fake()->createWithContent('siswa.csv', $csv),
        ])->assertRedirect(route('siswa.index', ['departemen_id' => $this->depA->id]))->assertSessionHas('success');
        $impor = Siswa::where('nis', '0031')->firstOrFail();
        $this->assertSame($this->depA->id, $impor->kelas->departemen_id);
        $this->assertSame('Siswa Tetap Luar', $siswaLuar->fresh()->nama_lengkap);
        $this->assertSame($kelasLuar->id, $siswaLuar->fresh()->kelas_id);
        $this->assertDatabaseMissing('kelas', ['departemen_id' => $this->depA->id, 'nama_rombel' => '7B']);

        $this->actingAs($this->pusat, 'web')->get(route('siswa.index', ['departemen_id' => $this->depA->id]))
            ->assertOk()->assertSeeText('Siswa Impor Cabang')->assertDontSeeText('Siswa Tetap Luar');
    }

    public function test_pengaturan_kop_mengikuti_akun_departemen(): void
    {
        $this->actingAs($this->pusat)->get(route('pengaturan-departemen.edit'))->assertForbidden();
        $this->actingAs($this->adminDepA)->put(route('pengaturan-departemen.update'), [
            'nama_kop' => 'Sekolah Cabang A',
            'tempat_tanda_tangan' => 'Bandung Barat',
            'nama_departemen' => 'Nama tidak diubah',
        ])->assertSessionHasNoErrors();
        $this->get(route('pengaturan-departemen.edit'))->assertOk()->assertSeeText('Sekolah Cabang A');
        $this->assertSame('SMP Sabiilunnaja', $this->depA->fresh()->nama_departemen);
        $this->assertSame('Bandung Barat', $this->depA->fresh()->tempat_tanda_tangan);
    }

    public function test_rekap_dan_cetak_detail_menggunakan_departemen_yang_sama(): void
    {
        $depB = Departemen::create([
            'kode_departemen' => 'SMA', 'nama_departemen' => 'SMA Cabang B', 'tingkatan' => 'SMA',
        ]);
        $guru = Guru::create([
            'nip' => '101', 'nama_lengkap' => 'Guru Lintas Unit', 'departemen_id' => $this->depA->id,
            'jenis_kelamin' => 'L', 'agama' => 'Islam', 'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '1990-01-01', 'status' => 'Aktif',
        ]);
        $guru->departemens()->attach($depB->id);
        $mapel = MataPelajaran::create(['kode_mapel' => 'MAT', 'nama_mapel' => 'Matematika']);
        $tanggal = '2026-12-07';
        foreach ([[$this->depA, 2, 'Materi Unit A'], [$depB, 4, 'Materi Unit B']] as [$departemen, $jam, $materi]) {
            $kelas = Kelas::create(['tingkat' => '8', 'nama_rombel' => '8A', 'departemen_id' => $departemen->id]);
            $jadwal = JadwalPelajaran::create([
                'kelas_id' => $kelas->id, 'mata_pelajaran_id' => $mapel->id, 'guru_id' => $guru->id,
                'hari' => 'Senin', 'jam_mulai' => '08:00', 'jam_selesai' => '09:00',
            ]);
            JurnalMengajar::create(['jadwal_id' => $jadwal->id, 'tanggal' => $tanggal, 'jumlah_jam' => $jam, 'materi' => $materi]);
        }
        $filters = ['dari' => $tanggal, 'sampai' => $tanggal, 'departemen_id' => $depB->id, 'guru_id' => $guru->id];

        $this->actingAs($this->pusat, 'web')->get(route('rekap-jam-guru.index', $filters))
            ->assertOk()->assertViewHas('totalSemuaJam', 4);
        $this->get(route('rekap-jam-guru.print-detail', $filters))
            ->assertOk()->assertViewHas('totalJam', 4)->assertSeeText('Materi Unit B')->assertDontSeeText('Materi Unit A');

        $this->actingAs($this->adminDepA, 'web')->get(route('rekap-jam-guru.index', $filters))
            ->assertOk()->assertViewHas('totalSemuaJam', 2);
        $this->get(route('rekap-jam-guru.print-detail', $filters))
            ->assertOk()->assertViewHas('totalJam', 2)->assertSeeText('Materi Unit A')->assertDontSeeText('Materi Unit B');
    }

    public function test_cetak_mapel_per_siswa_mengikuti_departemen_admin(): void
    {
        $depB = Departemen::create([
            'kode_departemen' => 'SMA', 'nama_departemen' => 'SMA Cabang B', 'tingkatan' => 'SMA',
        ]);
        $filters = ['departemen_id' => $depB->id, 'dari' => '2026-12-01', 'sampai' => '2026-12-05'];
        $this->actingAs($this->adminDepA, 'web');

        foreach ([$this->depA, $depB] as $departemen) {
            $kelas = Kelas::create([
                'tingkat' => '8', 'nama_rombel' => '8A', 'departemen_id' => $departemen->id,
            ]);
            $siswa = Siswa::create([
                'nis' => $departemen->kode_departemen, 'nama_lengkap' => 'Siswa ' . $departemen->kode_departemen,
                'kelas_id' => $kelas->id, 'agama' => 'Islam', 'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '2013-01-01',
            ]);
            $params = ['siswa' => $siswa->id, 'kelas_id' => $kelas->id] + $filters;
            $response = $this->get(route('rekap-mapel.print-siswa', $params));
            if ($departemen->is($this->depA)) {
                $response->assertOk()->assertSeeText($siswa->nama_lengkap);
            } else {
                $response->assertNotFound();
            }
        }
    }

    public function test_aksi_log_presensi_dibatasi_ke_departemen_admin(): void
    {
        $depB = Departemen::create([
            'kode_departemen' => 'SMA', 'nama_departemen' => 'SMA Cabang B', 'tingkatan' => 'SMA',
        ]);
        $records = [];
        foreach ([$this->depA, $depB] as $index => $departemen) {
            $guru = Guru::create([
                'nip' => 'P'.($index + 1), 'nama_lengkap' => 'Guru '.$departemen->kode_departemen,
                'departemen_id' => $departemen->id, 'jenis_kelamin' => 'L', 'agama' => 'Islam',
                'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '1990-01-01', 'status' => 'Aktif',
            ]);
            $records[] = Presensi::create([
                'user_type' => 'guru', 'user_id' => $guru->id, 'tanggal' => '2026-12-01',
                'jam_masuk' => '07:00:00', 'status' => 'Hadir',
            ]);
        }
        [$sendiri, $luar] = $records;
        $this->actingAs($this->adminDepA, 'web');
        $this->get(route('presensi.index', ['tanggal' => '2026-12-01']))
            ->assertOk()->assertSeeText('Guru SMP')->assertDontSeeText('Guru SMA')
            ->assertSeeText('Buka Kunci')->assertDontSee('name="departemen_id"', false);
        $this->postJson(route('presensi.process'), ['qr_code' => $luar->user_id])
            ->assertJson(['success' => false, 'message' => 'Data tidak ditemukan di sistem.']);
        $this->post(route('presensi.unlock', $luar->id))->assertNotFound();
        $this->post(route('presensi.unlock', $sendiri->id))->assertRedirect();
        $this->assertTrue((bool) $sendiri->fresh()->is_unlocked);
        $this->post(route('presensi.bulkDestroy'), ['ids' => [$sendiri->id, $luar->id]])->assertForbidden();
        $this->assertDatabaseHas('presensi', ['id' => $sendiri->id]);
        $this->assertDatabaseHas('presensi', ['id' => $luar->id]);

        $this->actingAs($this->pusat, 'web')->post(route('presensi.bulkDestroy'), [
            'ids' => [$sendiri->id, $luar->id],
        ])->assertRedirect();
        $this->assertDatabaseCount('presensi', 0);
    }

    public function test_izin_admin_memakai_batas_departemen_yang_sama_dengan_presensi(): void
    {
        $depB = Departemen::create([
            'kode_departemen' => 'SMA', 'nama_departemen' => 'SMA Cabang B', 'tingkatan' => 'SMA',
        ]);
        foreach ([$this->depA, $depB] as $departemen) {
            Guru::create([
                'nip' => $departemen->kode_departemen, 'nama_lengkap' => 'Guru '.$departemen->kode_departemen,
                'departemen_id' => $departemen->id, 'jenis_kelamin' => 'L', 'agama' => 'Islam',
                'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '1990-01-01', 'status' => 'Aktif',
            ]);
        }
        $sendiri = Guru::where('departemen_id', $this->depA->id)->firstOrFail();
        $luar = Guru::where('departemen_id', $depB->id)->firstOrFail();
        $tanggal = '2026-12-01';
        $izinLuar = Presensi::create([
            'user_type' => 'guru', 'user_id' => $luar->id, 'tanggal' => $tanggal,
            'status' => 'Sakit', 'status_approval' => 'pending',
        ]);
        $payload = ['tanggal_mulai' => $tanggal, 'tanggal_selesai' => $tanggal, 'status' => 'Sakit'];
        $this->actingAs($this->adminDepA, 'web');
        $this->get(route('izin.index', ['tanggal' => $tanggal]))->assertOk()
            ->assertSeeText('Guru SMP')->assertDontSeeText('Guru SMA');
        $this->post(route('izin.store'), $payload + ['user_id' => 'guru|'.$luar->id])->assertNotFound();
        $this->post(route('izin.approve', $izinLuar->id))->assertNotFound();
        $this->post(route('izin.reject', $izinLuar->id))->assertNotFound();
        $this->delete(route('izin.destroy', $izinLuar->id))->assertNotFound();
        $this->assertSame('pending', $izinLuar->fresh()->status_approval);
        $this->post(route('izin.store'), $payload + ['user_id' => 'guru|'.$sendiri->id])->assertRedirect(route('izin.index'));
        $this->assertDatabaseHas('presensi', ['user_id' => $sendiri->id, 'status' => 'Sakit', 'status_approval' => 'approved']);
        $kelas = Kelas::create(['tingkat' => '7', 'nama_rombel' => '7A', 'departemen_id' => $this->depA->id]);
        $siswa = Siswa::create([
            'nis' => 'IZIN001', 'nama_lengkap' => 'Siswa Uji Izin', 'kelas_id' => $kelas->id,
            'agama' => 'Islam', 'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '2013-01-01',
        ]);
        $izinSiswa = Presensi::create([
            'user_type' => 'siswa', 'user_id' => $siswa->id, 'tanggal' => $tanggal,
            'status' => 'Izin', 'status_approval' => 'pending',
        ]);
        $tautanSiswa = ['tipe' => 'siswa', 'tanggal' => $tanggal];
        $this->get(route('izin.index', $tautanSiswa))->assertOk()
            ->assertSeeText('Siswa Uji Izin')->assertDontSeeText('Guru SMP');
        $this->get(route('izin.index', ['tipe' => 'pegawai', 'tanggal' => $tanggal]))->assertOk()
            ->assertSeeText('Guru SMP')->assertDontSeeText('Siswa Uji Izin')->assertDontSeeText('Guru SMA');
        $this->post(route('izin.approve', ['id' => $izinSiswa->id, 'tipe' => 'pegawai']))->assertNotFound();
        $this->post(route('izin.approve', ['id' => $izinSiswa->id, 'tipe' => 'siswa']))
            ->assertRedirect(route('izin.index', $tautanSiswa));
        $this->assertSame('approved', $izinSiswa->fresh()->status_approval);
        $this->get(route('laporan.index', ['tipe' => 'guru_staff', 'dari' => $tanggal, 'sampai' => $tanggal]))
            ->assertOk()->assertViewHas('laporan', fn ($rows) => count($rows) === 1 && $rows[0]['sakit'] === 1);
        $this->actingAs($this->pusat, 'web')->post(route('izin.approve', $izinLuar->id))->assertRedirect();
        $this->assertSame('approved', $izinLuar->fresh()->status_approval);
    }

    public function test_pusat_can_manage_admin_accounts(): void
    {
        $this->actingAs($this->pusat, 'web');

        $this->get(route('manajemen-akun.index'))
            ->assertOk()
            ->assertSee('Admin Pusat')
            ->assertSee('Admin SMP');

        $this->post(route('manajemen-akun.store'), [
            'nama_lengkap'          => 'Operator Baru',
            'username'              => 'operator_smp',
            'password'              => 'secret1234',
            'password_confirmation' => 'secret1234',
            'role'                  => 'departemen',
            'departemen_id'         => $this->depA->id,
        ])->assertRedirect(route('manajemen-akun.index'));

        $this->assertDatabaseHas('admin_users', [
            'username'      => 'operator_smp',
            'role'          => 'departemen',
            'departemen_id' => $this->depA->id,
        ]);

        $created = AdminUser::where('username', 'operator_smp')->firstOrFail();

        $this->put(route('manajemen-akun.update', $created->id), [
            'nama_lengkap'  => 'Operator Baru Updated',
            'username'      => 'operator_smp',
            'role'          => 'pusat',
            'departemen_id' => null,
        ])->assertRedirect(route('manajemen-akun.index'));

        $this->assertDatabaseHas('admin_users', [
            'id'            => $created->id,
            'nama_lengkap'  => 'Operator Baru Updated',
            'role'          => 'pusat',
            'departemen_id' => null,
        ]);

        $this->delete(route('manajemen-akun.destroy', $created->id))
            ->assertRedirect(route('manajemen-akun.index'));

        $this->assertDatabaseMissing('admin_users', ['id' => $created->id]);
    }

    public function test_departemen_admin_is_blocked_from_pusat_only_routes(): void
    {
        $this->actingAs($this->adminDepA, 'web');

        $this->get('/manajemen-akun')->assertForbidden();
        $this->get('/departemen')->assertForbidden();
        $this->get('/tahun-ajaran')->assertForbidden();
        $this->get('/pengaturan-lembaga')->assertForbidden();
        $this->get('/backup')->assertForbidden();
    }

    public function test_departemen_admin_can_update_only_own_gps(): void
    {
        $other = Departemen::create([
            'kode_departemen' => 'SD',
            'nama_departemen' => 'Cabang Lain',
            'tingkatan' => 'SD',
            'status' => 'Aktif',
        ]);

        $this->actingAs($this->adminDepA, 'web')
            ->get(route('gps-cabang.edit'))
            ->assertOk()
            ->assertSee('aria-label="GPS Cabang"', false)
            ->assertSee($this->depA->nama_departemen);

        $this->put(route('gps-cabang.update'), [
            'departemen_id' => $other->id,
            'latitude' => -6.2,
            'longitude' => 106.8,
            'radius_meter' => 150,
        ])->assertRedirect(route('gps-cabang.edit'));

        $this->assertSame(150, (int) $this->depA->refresh()->radius_meter);
        $this->assertNull($other->refresh()->radius_meter);
    }

    public function test_departemen_admin_only_sees_own_departemen_data(): void
    {
        $depB = Departemen::create([
            'kode_departemen' => 'SMA',
            'nama_departemen' => 'SMA Sabiilunnaja',
            'tingkatan'       => 'SMA',
            'status'          => 'Aktif',
        ]);

        $kelasA = \App\Models\Kelas::create([
            'departemen_id' => $this->depA->id,
            'tingkat'       => '7',
            'nama_rombel'   => '7A-SMP',
        ]);

        $kelasB = \App\Models\Kelas::create([
            'departemen_id' => $depB->id,
            'tingkat'       => '10',
            'nama_rombel'   => '10A-SMA',
        ]);

        $guruA = \App\Models\Guru::create([
            'nip'           => '1111111111',
            'nama_lengkap'  => 'Guru Cabang SMP',
            'jenis_kelamin' => 'L',
            'agama'         => 'Islam',
            'tempat_lahir'  => 'Jakarta',
            'tanggal_lahir' => '1990-01-01',
            'jabatan'       => 'Guru Mata Pelajaran',
            'departemen_id' => $this->depA->id,
            'status'        => 'Aktif',
        ]);

        $guruB = \App\Models\Guru::create([
            'nip'           => '2222222222',
            'nama_lengkap'  => 'Guru Cabang SMA',
            'jenis_kelamin' => 'P',
            'agama'         => 'Islam',
            'tempat_lahir'  => 'Bandung',
            'tanggal_lahir' => '1991-01-01',
            'jabatan'       => 'Guru Mata Pelajaran',
            'departemen_id' => $depB->id,
            'status'        => 'Aktif',
        ]);

        $this->actingAs($this->adminDepA, 'web');

        // Kelas hanya tampil milik SMP
        $this->get('/kelas')
            ->assertOk()
            ->assertSee('7A-SMP')
            ->assertDontSee('10A-SMA');

        // Guru hanya tampil milik SMP
        $this->get('/guru')
            ->assertOk()
            ->assertSee('Guru Cabang SMP')
            ->assertDontSee('Guru Cabang SMA');

        // Laporan guru hanya tampil milik SMP (bahkan jika mencoba bypass departemen_id=all di URL)
        $this->get('/laporan?tipe=guru&departemen_id=all')
            ->assertOk()
            ->assertSee('Guru Cabang SMP')
            ->assertDontSee('Guru Cabang SMA');

        // Presensi harian render bersih
        $this->get('/presensi')->assertOk();
    }

    public function test_multi_cabang_geofencing_uses_departemen_location_with_pusat_fallback(): void
    {
        \App\Models\PengaturanLembaga::create([
            'nama_yayasan' => 'Yayasan Pusat',
            'nama_lembaga' => 'Pusat',
            'nama_kepala'  => 'Kepala Pusat',
            'latitude'     => -6.200000,
            'longitude'    => 106.816666,
            'radius_meter' => 200,
        ]);

        $depCabang = Departemen::create([
            'kode_departemen' => 'CAB',
            'nama_departemen' => 'Cabang Bandung',
            'tingkatan'       => 'SMP',
            'status'          => 'Aktif',
            'latitude'        => -6.914744,
            'longitude'       => 107.609810,
            'radius_meter'    => 150,
        ]);

        $gps = new \App\Services\Presensi\GpsValidationService();

        // Di koordinat Bandung: valid untuk Cabang Bandung, ditolak jika fallback ke Pusat (Jakarta)
        $resCabang = $gps->validateRadius(-6.914744, 107.609810, $depCabang);
        $this->assertTrue($resCabang['valid']);

        $resFallback = $gps->validateRadius(-6.914744, 107.609810, $this->depA);
        $this->assertFalse($resFallback['valid']);
    }
}
