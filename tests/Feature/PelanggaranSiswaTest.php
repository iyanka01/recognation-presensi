<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Departemen;
use App\Models\Guru;
use App\Models\JadwalPelajaran;
use App\Models\MataPelajaran;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PelanggaranSiswaTest extends TestCase
{
    use RefreshDatabase;

    public function test_master_pelanggaran_dan_bobot_tercatat(): void
    {
        $this->actingAs($this->admin());
        $this->get(route('pelanggaran.master', 'kategori'))->assertOk()->assertSee('Kategori Pelanggaran');
        $bentukId = $this->buatBentuk();
        $this->get(route('pelanggaran.master', 'bentuk'))->assertOk()->assertSee('Terlambat apel');
        $this->get(route('pelanggaran.catatan', 'siswa'))->assertOk();

        $siswa = $this->siswa('A');
        $payload = ['siswa_id' => $siswa->id, 'bentuk_id' => $bentukId, 'tanggal' => '2026-12-04'];
        $this->post(route('pelanggaran.catatan.store', 'siswa'), $payload)
            ->assertRedirect(route('pelanggaran.catatan', 'siswa'));
        $catatan = DB::table('pelanggaran_siswa')->first();
        $this->assertSame(5, (int) $catatan->bobot);
        $this->assertSame('Admin Pusat', $catatan->diinput_oleh);

        $this->put(route('pelanggaran.master.update', ['bentuk', $bentukId]), [
            'nama' => 'Terlambat apel', 'kategori_id' => DB::table('kategori_pelanggaran')->value('id'), 'bobot' => 10,
        ])->assertRedirect(route('pelanggaran.master', 'bentuk'));
        $this->put(route('pelanggaran.catatan.update', ['siswa', $catatan->id]), [
            'bentuk_id' => $bentukId, 'tanggal' => '2026-12-05',
        ])->assertRedirect(route('pelanggaran.catatan', 'siswa'));
        $this->assertDatabaseHas('pelanggaran_siswa', ['id' => $catatan->id, 'bobot' => 5]);
        $this->get(route('pelanggaran.laporan', ['dari' => '2026-12-05', 'sampai' => '2026-12-05']))
            ->assertOk()->assertViewHas('ringkasan', fn ($ringkasan) => (int) $ringkasan->bobot === 5);
        $this->delete(route('pelanggaran.master.destroy', ['bentuk', $bentukId]))
            ->assertSessionHas('error');
    }

    public function test_bentuk_duplicate_name_is_rejected_only_in_the_same_category(): void
    {
        $this->actingAs($this->admin());
        $this->buatBentuk();
        $payload = [
            'nama' => 'Terlambat apel',
            'kategori_id' => DB::table('kategori_pelanggaran')->value('id'),
            'bobot' => 5,
        ];

        $this->from(route('pelanggaran.master', 'bentuk'))
            ->post(route('pelanggaran.master.store', 'bentuk'), $payload)
            ->assertRedirect(route('pelanggaran.master', 'bentuk'))
            ->assertSessionHasErrors([
                'nama' => 'Bentuk pelanggaran dengan nama ini sudah ada di kategori yang dipilih.',
            ]);

        $payload['kategori_id'] = DB::table('kategori_pelanggaran')->insertGetId(['nama' => 'Tata Tertib']);
        $this->post(route('pelanggaran.master.store', 'bentuk'), $payload)
            ->assertRedirect(route('pelanggaran.master', 'bentuk'))
            ->assertSessionHasNoErrors();
        $this->assertDatabaseCount('bentuk_pelanggaran', 2);
    }

    public function test_cabang_hanya_dapat_mengelola_catatan_dan_surat_miliknya(): void
    {
        Storage::fake('local');
        $a = $this->siswa('A');
        $b = $this->siswa('B');
        $this->actingAs($this->admin());
        $bentuk = $this->buatBentuk();

        foreach ([$a, $b] as $siswa) {
            $this->post(route('pelanggaran.catatan.store', 'siswa'), [
                'siswa_id' => $siswa->id, 'bentuk_id' => $bentuk, 'tanggal' => '2026-12-04',
            ])->assertRedirect(route('pelanggaran.catatan', 'siswa'));
            $this->post(route('pelanggaran.catatan.store', 'sanksi'), [
                'siswa_id' => $siswa->id, 'tanggal' => '2026-12-04',
                'surat' => UploadedFile::fake()->create('surat.pdf', 50, 'application/pdf'),
            ])->assertRedirect(route('pelanggaran.catatan', 'sanksi'));
        }

        $depA = $a->kelas->departemen_id;
        $depB = $b->kelas->departemen_id;
        $this->get(route('pelanggaran.laporan', ['departemen_id' => $depB, 'kelas_id' => $b->kelas_id, 'siswa_id' => $b->id]))
            ->assertOk()->assertSeeText('Siswa B')->assertViewHas('ringkasan', fn ($rekap) => (int) $rekap->jumlah === 1);

        $this->actingAs($this->admin($depA));
        $this->get(route('pelanggaran.catatan', ['modul' => 'siswa', 'departemen_id' => $depB]))
            ->assertOk()->assertSeeText('Siswa A')->assertDontSeeText('Siswa B')->assertDontSee('name="departemen_id"', false);
        $this->post(route('pelanggaran.catatan.store', 'siswa'), [
            'siswa_id' => $b->id, 'bentuk_id' => $bentuk, 'tanggal' => '2026-12-05',
        ])->assertNotFound();
        $this->post(route('pelanggaran.master.store', 'kategori'), ['nama' => 'Kategori Cabang'])->assertForbidden();

        $suratA = DB::table('sanksi_pelanggaran')->where('siswa_id', $a->id)->first();
        $suratB = DB::table('sanksi_pelanggaran')->where('siswa_id', $b->id)->first();
        $this->get(route('pelanggaran.catatan', 'sanksi'))
            ->assertOk()->assertSeeText('Riwayat sanksi')->assertSeeText('Unduh PDF')->assertDontSeeText('Siswa B');
        $this->get(route('pelanggaran.catatan', ['modul' => 'sanksi', 'tambah' => 1]))
            ->assertOk()->assertSeeText('PDF, maksimal 5 MB.');
        $this->get(route('pelanggaran.surat', $suratA->id))->assertDownload('surat-sanksi-'.$suratA->id.'.pdf');
        $this->get(route('pelanggaran.surat', $suratB->id))->assertNotFound();
        $this->put(route('pelanggaran.catatan.update', ['sanksi', $suratB->id]), ['tanggal' => '2026-12-05'])->assertNotFound();
        $this->delete(route('pelanggaran.catatan.destroy', ['sanksi', $suratB->id]))->assertNotFound();
        $this->delete(route('pelanggaran.catatan.destroy', ['sanksi', $suratA->id]))
            ->assertRedirect(route('pelanggaran.catatan', 'sanksi'));
        Storage::disk('local')->assertMissing($suratA->surat);
        Storage::disk('local')->assertExists($suratB->surat);
    }

    public function test_portal_siswa_only_shows_own_records_and_letters(): void
    {
        Storage::fake('local');
        $sendiri = $this->siswa('A');
        $lain = $this->siswa('B');
        $this->get(route('siswa.pelanggaran'))->assertRedirect();

        $this->actingAs($this->admin(), 'web');
        $bentukId = $this->buatBentuk();
        foreach ([$sendiri, $lain] as $siswa) {
            $this->post(route('pelanggaran.catatan.store', 'siswa'), [
                'siswa_id' => $siswa->id, 'bentuk_id' => $bentukId, 'tanggal' => '2026-12-04',
            ])->assertRedirect(route('pelanggaran.catatan', 'siswa'));
            $this->post(route('pelanggaran.catatan.store', 'sanksi'), [
                'siswa_id' => $siswa->id, 'tanggal' => '2026-12-04',
                'surat' => UploadedFile::fake()->create('surat.pdf', 50, 'application/pdf'),
            ])->assertRedirect(route('pelanggaran.catatan', 'sanksi'));
        }
        DB::table('pelanggaran_siswa')->where('siswa_id', $lain->id)->update([
            'nama_bentuk' => 'Pelanggaran siswa lain', 'bobot' => 90,
        ]);
        $suratSendiri = DB::table('sanksi_pelanggaran')->where('siswa_id', $sendiri->id)->value('id');
        $suratLain = DB::table('sanksi_pelanggaran')->where('siswa_id', $lain->id)->value('id');

        $this->actingAs($sendiri, 'siswa');
        $this->get(route('siswa.dashboard'))->assertOk()->assertSee(route('siswa.pelanggaran'));
        $this->get(route('siswa.pelanggaran', ['siswa_id' => $lain->id]))
            ->assertOk()->assertSeeText('Terlambat apel')->assertDontSeeText('Pelanggaran siswa lain')
            ->assertViewHas('totalPoin', fn ($total) => (int) $total === 5)
            ->assertSee(route('siswa.pelanggaran.surat', $suratSendiri))
            ->assertDontSee(route('siswa.pelanggaran.surat', $suratLain));
        $this->get(route('siswa.pelanggaran.surat', $suratSendiri))
            ->assertDownload('surat-sanksi-'.$suratSendiri.'.pdf');
        $this->get(route('siswa.pelanggaran.surat', $suratLain))->assertNotFound();
    }

    public function test_guru_can_record_violations_only_for_assigned_classes(): void
    {
        $this->travelTo(\Carbon\Carbon::parse('2026-12-04 10:00'));
        $wali = $this->siswa('A');
        $mengajar = $this->siswa('B');
        $luar = $this->siswa('C');
        $guru = Guru::create([
            'nip' => 'G001', 'nama_lengkap' => 'Guru Pencatat', 'jenis_kelamin' => 'L',
            'agama' => 'Islam', 'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '1990-01-01',
        ]);
        $wali->kelas->update(['wali_kelas_id' => $guru->id]);
        $mapel = MataPelajaran::create(['kode_mapel' => 'MTK', 'nama_mapel' => 'Matematika']);
        JadwalPelajaran::create([
            'guru_id' => $guru->id, 'kelas_id' => $mengajar->kelas_id, 'mata_pelajaran_id' => $mapel->id,
            'hari' => 'Jumat', 'jam_mulai' => '08:00', 'jam_selesai' => '09:00',
        ]);
        $this->actingAs($this->admin(), 'web');
        $bentukId = $this->buatBentuk();
        $this->actingAs($guru, 'guru');

        $this->get(route('guru.pelanggaran.index', ['kelas_id' => $wali->kelas_id]))->assertOk()
            ->assertSeeText('Siswa A')->assertSeeText('Terlambat apel (5 poin)')->assertDontSeeText('Siswa C');
        $this->get(route('guru.pelanggaran.index', ['kelas_id' => $luar->kelas_id]))->assertNotFound();
        $data = ['bentuk_id' => $bentukId, 'tanggal' => '2026-12-04'];
        $this->post(route('guru.pelanggaran.store'), $data + ['siswa_id' => $luar->id])->assertNotFound();
        $this->post(route('guru.pelanggaran.store'), $data + ['siswa_id' => $mengajar->id])
            ->assertRedirect(route('guru.pelanggaran.index', ['kelas_id' => $mengajar->kelas_id]));
        $this->assertDatabaseHas('pelanggaran_siswa', [
            'siswa_id' => $mengajar->id, 'departemen_id' => $mengajar->kelas->departemen_id,
            'diinput_oleh' => 'Guru Pencatat', 'bobot' => 5,
        ]);
        $this->assertDatabaseMissing('pelanggaran_siswa', ['siswa_id' => $luar->id]);

        $this->actingAs($mengajar, 'siswa')->get(route('siswa.pelanggaran'))->assertOk()->assertSeeText('Terlambat apel');
    }

    private function buatBentuk(): int
    {
        $this->post(route('pelanggaran.master.store', 'kategori'), ['nama' => 'Kedisiplinan'])
            ->assertRedirect(route('pelanggaran.master', 'kategori'));
        $this->post(route('pelanggaran.master.store', 'bentuk'), [
            'nama' => 'Terlambat apel', 'kategori_id' => DB::table('kategori_pelanggaran')->value('id'), 'bobot' => 5,
        ])->assertRedirect(route('pelanggaran.master', 'bentuk'));

        return DB::table('bentuk_pelanggaran')->value('id');
    }

    private function admin(?string $departemen = null): AdminUser
    {
        return AdminUser::create([
            'nama_lengkap' => $departemen ? 'Admin Cabang' : 'Admin Pusat',
            'username' => $departemen ? 'admin_cabang' : 'admin_pusat',
            'password' => Hash::make('password123'),
            'role' => $departemen ? 'departemen' : 'pusat',
            'departemen_id' => $departemen,
        ]);
    }

    private function siswa(string $kode): Siswa
    {
        $departemen = Departemen::create(['kode_departemen' => $kode, 'nama_departemen' => "Cabang $kode", 'tingkatan' => 'SMP']);
        $kelas = Kelas::create(['tingkat' => '7', 'nama_rombel' => "7$kode", 'departemen_id' => $departemen->id]);

        return Siswa::create([
            'nis' => "NIS$kode", 'nama_lengkap' => "Siswa $kode", 'jenis_kelamin' => 'L',
            'agama' => 'Islam', 'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '2013-01-01', 'kelas_id' => $kelas->id,
        ]);
    }
}
