<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Departemen;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TemplateKartuId;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CetakKartuTest extends TestCase
{
    use RefreshDatabase;

    public function test_cabang_lists_and_prints_only_its_students_and_teachers(): void
    {
        [$cabang, $siswa, $guru] = $this->cabang('A');
        [$cabangLain, $siswaLain, $guruLain] = $this->cabang('B');
        $guruLintas = $this->guru($cabangLain, 'Lintas');
        $guruLintas->departemens()->attach($cabang->id);
        $this->actingAs($this->admin($cabang), 'web');

        $this->get(route('cetak-kartu.index', ['departemen_id' => $cabangLain->id]))->assertOk()
            ->assertSeeText('Kelas A')->assertDontSeeText('Kelas B')
            ->assertSeeText('Guru A')->assertSeeText('Guru Lintas')->assertDontSeeText('Guru B');
        $this->getJson(route('cetak-kartu.getSiswa', $siswa->kelas_id))->assertOk()
            ->assertJsonFragment(['nama_lengkap' => 'Siswa A']);
        $this->getJson(route('cetak-kartu.getSiswa', $siswaLain->kelas_id))->assertNotFound();

        $this->post(route('cetak-kartu.print'), ['type' => 'siswa', 'filter' => 'kelas', 'kelas_id' => $siswa->kelas_id])
            ->assertOk()->assertSeeText('Siswa A')->assertDontSeeText('Siswa B')
            ->assertSee('class="foto-kartu"', false)
            ->assertSeeText('Unduh ZIP');
        $this->post(route('cetak-kartu.print'), [
            'type' => 'siswa', 'filter' => 'individu', 'kelas_id' => $siswa->kelas_id, 'siswa_id' => $siswa->id,
        ])->assertOk()->assertSeeText('Unduh PNG')->assertDontSeeText('Unduh ZIP');
        $this->post(route('cetak-kartu.print'), [
            'type' => 'siswa', 'filter' => 'individu', 'kelas_id' => $siswa->kelas_id, 'siswa_id' => $siswaLain->id,
        ])->assertNotFound();
        $this->post(route('cetak-kartu.print'), ['type' => 'guru', 'filter' => 'semua'])
            ->assertOk()->assertSeeText('Guru A')->assertSeeText('Guru Lintas')->assertDontSeeText('Guru B');
        $this->get(route('siswa.id-card', $siswaLain->id))->assertNotFound();
        $this->get(route('guru.id-card', $guruLain->id))->assertNotFound();
        $this->get(route('guru.id-card', $guru->id))->assertOk()->assertSeeText('Cabang A');
    }

    public function test_each_branch_can_upload_multiple_templates_and_only_use_its_own(): void
    {
        Storage::fake('local');
        [$cabang, $siswa] = $this->cabang('A');
        [$cabangLain] = $this->cabang('B');
        $adminB = $this->admin($cabangLain);
        $this->actingAs($adminB, 'web')->post(route('cetak-kartu.template.store'), [
            'nama' => 'Tema Cabang B', 'gambar' => UploadedFile::fake()->image('tema-b.jpg', 540, 860),
        ])->assertRedirect(route('cetak-kartu.index'));
        $templateLain = TemplateKartuId::where('departemen_id', $cabangLain->id)->firstOrFail();

        $this->actingAs($this->admin($cabang), 'web');
        foreach (['Tema Biru', 'Tema Putih'] as $nama) {
            $this->post(route('cetak-kartu.template.store'), [
                'departemen_id' => $cabangLain->id, 'nama' => $nama, 'gambar' => UploadedFile::fake()->image('tema.png', 540, 860),
            ])->assertRedirect(route('cetak-kartu.index'));
        }
        $this->assertSame(2, TemplateKartuId::where('departemen_id', $cabang->id)->count());
        $template = TemplateKartuId::where('nama', 'Tema Biru')->firstOrFail();
        Storage::disk('local')->assertExists($template->gambar);

        $this->get(route('cetak-kartu.index'))->assertOk()->assertSeeText('Tema Biru')->assertSeeText('Tema Putih')->assertDontSeeText('Tema Cabang B');
        $this->get(route('cetak-kartu.template.preview', $template->id))
            ->assertOk()->assertSeeText('Contoh Nama Siswa')->assertSee(route('cetak-kartu.template.gambar', $template->id))
            ->assertDontSee('id="unduh-kartu"', false);
        $this->get(route('cetak-kartu.template.gambar', $template->id))->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->get(route('cetak-kartu.template.gambar', $templateLain->id))->assertNotFound();
        $this->get(route('cetak-kartu.template.preview', $templateLain->id))->assertNotFound();

        $pilihan = ['type' => 'siswa', 'filter' => 'kelas', 'kelas_id' => $siswa->kelas_id];
        $this->post(route('cetak-kartu.print'), $pilihan + ['template_id' => $template->id])
            ->assertOk()->assertSee(route('cetak-kartu.template.gambar', $template->id));
        $this->post(route('cetak-kartu.print'), $pilihan + ['template_id' => $templateLain->id])->assertNotFound();

        $this->post(route('cetak-kartu.template.store'), [
            'nama' => 'Terlalu besar', 'gambar' => UploadedFile::fake()->image('besar.png', 540, 860)->size(2049),
        ])->assertSessionHasErrors(['gambar' => 'Ukuran template maksimal 2 MB.']);
        $this->assertDatabaseMissing('template_kartu_ids', ['nama' => 'Terlalu besar']);

        $this->actingAs($this->admin(), 'web')
            ->get(route('cetak-kartu.index', ['departemen_id' => $cabangLain->id]))
            ->assertOk()->assertSeeText('Tema Cabang B')->assertDontSeeText('Tema Biru');
    }

    private function cabang(string $kode): array
    {
        $departemen = Departemen::create(['kode_departemen' => $kode, 'nama_departemen' => "Cabang $kode", 'tingkatan' => 'SMP']);
        $kelas = Kelas::create(['tingkat' => '7', 'nama_rombel' => "Kelas $kode", 'departemen_id' => $departemen->id]);
        $siswa = Siswa::create([
            'nis' => "NIS$kode", 'nama_lengkap' => "Siswa $kode", 'jenis_kelamin' => 'L',
            'agama' => 'Islam', 'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '2013-01-01', 'kelas_id' => $kelas->id,
            'foto_siswa' => 'foto_siswa/siswa.jpg',
        ]);

        return [$departemen, $siswa, $this->guru($departemen, $kode)];
    }

    private function guru(Departemen $departemen, string $kode): Guru
    {
        return Guru::create([
            'nip' => "NIP$kode", 'nama_lengkap' => "Guru $kode", 'departemen_id' => $departemen->id,
            'jenis_kelamin' => 'L', 'agama' => 'Islam', 'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '1990-01-01',
        ]);
    }

    private function admin(?Departemen $departemen = null): AdminUser
    {
        return AdminUser::create([
            'username' => 'admin_'.($departemen?->kode_departemen ?? 'pusat'),
            'nama_lengkap' => 'Admin Cetak Kartu',
            'password' => bcrypt('test-password'),
            'role' => $departemen ? 'departemen' : 'pusat',
            'departemen_id' => $departemen?->id,
        ]);
    }
}
