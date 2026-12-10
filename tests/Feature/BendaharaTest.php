<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\BendaharaAccount;
use App\Models\Departemen;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\SppTagihan;
use App\Models\SppPengajuan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BendaharaTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengaturan_spp_baru_mendaftarkan_jenis_dan_menerbitkan_tagihan_bulan_ini(): void
    {
        $unit = Departemen::create(['kode_departemen' => 'SPPA', 'nama_departemen' => 'Program SPP', 'tingkatan' => 'SMP']);
        $guru = Guru::create(['nip' => '601', 'nama_lengkap' => 'Bendahara SPP', 'jenis_kelamin' => 'P',
            'agama' => 'Islam', 'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '1990-01-01', 'status' => 'Aktif']);
        $akun = BendaharaAccount::create(['guru_id' => $guru->id, 'username' => 'bendahara-spp', 'password' => Hash::make('KataBendahara!123')])->refresh();
        $akun->departemens()->attach($unit);
        $kelas = Kelas::create(['departemen_id' => $unit->id, 'tingkat' => '7', 'nama_rombel' => '7A']);
        $siswa = Siswa::create(['nis' => '601', 'nama_lengkap' => 'Siswa SPP Baru', 'kelas_id' => $kelas->id,
            'agama' => 'Islam', 'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '2013-01-01']);

        $this->actingAs($akun, 'bendahara')->withSession(['bendahara.versi' => $akun->versi_sesi]);
        $this->get(route('bendahara.besar-pembayaran'))->assertOk()->assertSeeText('Mulai SPP');
        $this->put(route('bendahara.spp.tarif'), ['departemen_id' => $unit->id, 'nominal' => 100000, 'kembali_ke_tarif' => 1])
            ->assertRedirect(route('bendahara.besar-pembayaran', ['departemen_id' => $unit->id]));
        $this->assertTrue((bool) $unit->fresh()->spp_jenis_terdaftar);
        $tagihan = SppTagihan::where('siswa_id', $siswa->id)->sole();
        $this->assertSame(100000, $tagihan->nominal);
        $this->assertSame(today()->startOfMonth()->toDateString(), $tagihan->periode->toDateString());
        $respon = $this->post(route('bendahara.tagihan-lain.jenis'), [
            'departemen_id' => $unit->id, 'nama' => 'ASTS', 'nominal' => 250000, 'pengaturan_terpadu' => 1,
        ])->assertSessionHasNoErrors();
        $iuran = \App\Models\JenisIuran::where('nama', 'ASTS')->sole();
        $this->assertSame(250000, $iuran->nominal);
        $respon->assertRedirect(route('bendahara.buku-tagihan', ['departemen_id' => $unit->id, 'biaya_awal' => $iuran->id]));
        $this->get(route('bendahara.buku-tagihan', ['siswa_id' => $siswa->id]))->assertOk()
            ->assertSeeText('Siswa SPP Baru')->assertSeeText('Generate Tagihan Siswa')->assertSeeText('Belum Terbit')->assertSeeText('Iuran Sekali Bayar')->assertSeeText('ASTS')->assertSeeText('Buat Tagihan');
        $dataPaket = ['departemen_id' => $unit->id, 'kelas_id' => $kelas->id,
            'biaya' => ['spp', (string) $iuran->id], 'jatuh_tempo' => today()->endOfMonth()->toDateString()];
        $tinjau = $this->get(route('bendahara.buku-tagihan.pratinjau', $dataPaket))->assertOk()->assertSeeText('Sudah terbit')->assertSeeText('Buat 12 Tagihan');
        $token = $tinjau->viewData('token');
        $this->post(route('bendahara.buku-tagihan.terbitkan'), $dataPaket + ['token' => str_repeat('a', 64)])
            ->assertSessionHasErrors('biaya');
        $this->post(route('bendahara.buku-tagihan.terbitkan'), $dataPaket + ['token' => $token])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame(12, SppTagihan::where('siswa_id', $siswa->id)->whereNull('jenis_iuran_id')->count());
        $this->assertDatabaseHas('spp_tagihans', ['jenis_iuran_id' => $iuran->id, 'siswa_id' => $siswa->id, 'nominal' => 250000]);
        $this->get(route('bendahara.buku-tagihan.pratinjau', $dataPaket))->assertOk()->assertSeeText('Tidak ada tagihan baru');
        $this->post(route('bendahara.referensi.store', 'kode-rekening'), [
            'departemen_id' => $unit->id, 'kode' => '5101', 'nama' => 'Biaya Operasional', 'arus_kas' => 'pengeluaran',
        ])->assertRedirect();
        $this->get(route('bendahara.referensi', 'kode-rekening'))->assertOk()->assertSeeText('Pos Keuangan')->assertSeeText('Biaya Operasional');
        $this->post(route('bendahara.tagihan-lain.jenis'), [
            'departemen_id' => $unit->id, 'nama' => 'Uji Pos Salah', 'nominal' => 10000, 'pengaturan_terpadu' => 1, 'kode_rekening' => '5101',
        ])->assertSessionHasErrors('kode_rekening');
    }

    public function test_bukti_spp_diverifikasi_sebelum_tagihan_lunas_dan_kuitansi_tersedia(): void
    {
        Storage::fake('local');
        $guru = Guru::create([
            'nip' => '102', 'nama_lengkap' => 'Petugas SPP', 'jenis_kelamin' => 'P',
            'agama' => 'Islam', 'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '1990-01-01', 'status' => 'Aktif',
        ]);
        $akun = BendaharaAccount::create([
            'guru_id' => $guru->id, 'username' => 'bendahara', 'password' => Hash::make('KataBendahara!123'),
        ])->refresh();
        $unit = Departemen::create(['kode_departemen' => 'SMP', 'nama_departemen' => 'SMP Cabang', 'tingkatan' => 'SMP']);
        $unitLain = Departemen::create(['kode_departemen' => 'SMA', 'nama_departemen' => 'SMA Cabang', 'tingkatan' => 'SMA']);
        $akun->departemens()->attach($unit);
        $this->actingAs($akun, 'bendahara')->withSession(['bendahara.versi' => $akun->versi_sesi]);
        $this->get(route('bendahara.pemasukan'))->assertOk()
            ->assertSeeText('Pilih siswa')
            ->assertDontSee('<option value="spp"', false);
        $kelas = Kelas::create(['departemen_id' => $unit->id, 'tingkat' => '7', 'nama_rombel' => '7A']);
        $siswa = Siswa::create(['nis' => '101', 'nama_lengkap' => 'Siswa SPP', 'kelas_id' => $kelas->id,
            'agama' => 'Islam', 'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '2013-01-01']);
        $siswaLain = $siswa->replicate()->fill(['nis' => '102', 'nama_lengkap' => 'Siswa Lain']);
        $siswaLain->save();
        $this->get(route('bendahara.pemasukan'))->assertOk()->assertSeeText('Siswa SPP')->assertSeeText('Siswa Lain')
            ->assertSeeText('Daftar Siswa')->assertDontSeeText('Terima Pembayaran');
        $this->get(route('bendahara.pemasukan', ['siswa_id' => $siswa->id]))->assertOk()->assertSeeText('Belum ada jenis pembayaran yang diatur');
        $tagihan = SppTagihan::create([
            'siswa_id' => $siswa->id, 'departemen_id' => $unit->id, 'bendahara_account_id' => $akun->id,
            'nama_siswa' => $siswa->nama_lengkap, 'nis' => $siswa->nis, 'kelas' => '7A', 'nominal' => 250000,
            'periode' => today()->startOfMonth(), 'jatuh_tempo' => today()->endOfMonth(),
        ]);

        $this->actingAs($akun, 'bendahara')->withSession(['bendahara.versi' => $akun->versi_sesi]);
        $this->put(route('bendahara.spp.rekening'), [
            'departemen_id' => $unit->id, 'spp_bank' => 'Bank Sekolah', 'spp_nomor_rekening' => '00012345', 'spp_nama_pemilik' => 'Yayasan',
        ])->assertSessionHasNoErrors();
        $this->post(route('bendahara.referensi.store', 'tahun-buku'), [
            'departemen_id' => $unit->id, 'kode' => 'TB-2026', 'nama' => 'Tahun Buku 2026',
            'mulai' => today()->startOfYear()->subMonths(6)->toDateString(), 'selesai' => today()->endOfYear()->toDateString(),
        ])->assertSessionHasNoErrors()->assertRedirect();
        $this->post(route('bendahara.referensi.store', 'tahun-buku'), [
            'departemen_id' => $unit->id, 'kode' => 'TB-LAIN', 'nama' => 'Periode tumpang tindih',
            'mulai' => today()->toDateString(), 'selesai' => today()->addMonth()->toDateString(),
        ])->assertSessionHasErrors('mulai');
        $this->get(route('bendahara.referensi', 'tahun-buku'))->assertOk()->assertSeeText('Tahun Buku 2026')->assertSeeText('No.')
            ->assertSee('edit-2.svg')->assertSee('trash-2.svg');
        $sumber = ['departemen_id' => $unit->id, 'kode' => 'DONASI', 'nama' => 'Donasi'];
        $this->post(route('bendahara.referensi.store', 'sumber-dana'), $sumber)->assertRedirect();
        $idSumber = \Illuminate\Support\Facades\DB::table('keuangan_referensis')->where('kode', 'DONASI')->value('id');
        $this->put(route('bendahara.referensi.update', ['sumber-dana', $idSumber]), array_replace($sumber, ['nama' => 'Donasi Yayasan']))
            ->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('keuangan_referensis', ['id' => $idSumber, 'nama' => 'Donasi Yayasan']);
        $this->delete(route('bendahara.referensi.destroy', ['sumber-dana', $idSumber]), ['departemen_id' => $unit->id])
            ->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseMissing('keuangan_referensis', ['id' => $idSumber]);
        $this->get(route('bendahara.referensi', ['tahun-buku', 'departemen_id' => $unitLain->id]))->assertNotFound();
        $rencana = ['departemen_id' => $unit->id, 'nominal' => 100000, 'total_pembayaran' => 1200000,
            'jumlah_cicilan' => 12, 'mulai_tagihan' => today()->format('Y-m')];
        $this->put(route('bendahara.spp.tarif'), array_replace($rencana, ['nominal' => 90000]))
            ->assertSessionHasErrors('nominal');
        $this->put(route('bendahara.spp.tarif'), $rencana)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('spp_tarifs', ['departemen_id' => $unit->id, 'nominal' => 100000, 'jumlah_cicilan' => 12]);
        $this->get(route('bendahara.pemasukan'))->assertOk()->assertDontSee('<option value="spp"', false);
        $this->get(route('bendahara.tunggakan'))->assertOk()->assertSeeText('Daftarkan SPP Bulanan');
        $this->get(route('bendahara.tunggakan', ['status' => 'belum-lunas']))->assertOk()->assertSeeText('Siswa SPP');
        $this->post(route('bendahara.tagihan-lain.jenis-spp'), ['departemen_id' => $unitLain->id])->assertNotFound();
        $this->post(route('bendahara.referensi.store', 'kode-rekening'), [
            'departemen_id' => $unit->id, 'kode' => '4.01', 'nama' => 'Pendapatan SPP',
        ])->assertRedirect();
        $this->post(route('bendahara.referensi.store', 'sumber-dana'), [
            'departemen_id' => $unit->id, 'kode' => 'WALI', 'nama' => 'Iuran Wali Murid',
        ])->assertRedirect();
        $this->post(route('bendahara.tagihan-lain.jenis-spp'), ['departemen_id' => $unit->id, 'kode_rekening' => '999'])
            ->assertSessionHasErrors('kode_rekening');
        $this->post(route('bendahara.tagihan-lain.jenis-spp'), [
            'departemen_id' => $unit->id, 'kode_rekening' => '4.01', 'kode_sumber_dana' => 'WALI',
        ])
            ->assertSessionHasNoErrors()->assertRedirect();
        $this->get(route('bendahara.pemasukan'))->assertOk()->assertSeeText('Daftar Siswa')
            ->assertSeeText('Siswa SPP')->assertSeeText('Pilih siswa')->assertDontSeeText('Terima Pembayaran');
        $this->get(route('bendahara.pemasukan.bayar', ['departemen_id' => $unit->id, 'siswa_id' => $siswa->id, 'jenis' => 'spp']))
            ->assertRedirect(route('bendahara.spp.bayar', $tagihan->id));
        $this->get(route('bendahara.pemasukan.bayar', ['departemen_id' => $unit->id, 'siswa_id' => $siswaLain->id, 'jenis' => 'spp']))
            ->assertRedirect()->assertSessionHas('pesan_pembayaran_siswa');
        $this->get(route('bendahara.pemasukan', ['cari' => 'tidak ada']))->assertOk()
            ->assertSeeText('Tidak ada siswa yang ditemukan.');
        $this->get(route('bendahara.pemasukan', ['cari' => '101', 'jenis' => 'spp']))
            ->assertOk()->assertSeeText('Tambah Pemasukan Lainnya')->assertSeeText('Siswa SPP')->assertSeeText('Rp250.000')->assertSeeText('Terima Pembayaran')->assertSeeText('Riwayat Kuitansi')->assertSeeText('Rekening 4.01 · Dana WALI');
        $this->get(route('bendahara.pemasukan', ['departemen_id' => $unitLain->id]))->assertNotFound();
        $bukti = fn (string $isi = 'SPP') => ['tanggal_transfer' => today()->toDateString(),
            'bukti' => UploadedFile::fake()->createWithContent('transfer.pdf', "%PDF-1.4\n%{$isi}\n%%EOF")];
        $url = route('siswa.keuangan.bayar.store', $tagihan->id);
        $this->actingAs($siswaLain, 'siswa')->post($url, $bukti() + ['tagihan_ids' => [$tagihan->id]])->assertNotFound();
        $this->actingAs($siswa, 'siswa')->get(route('siswa.keuangan.bayar', $tagihan->id))->assertOk()->assertSeeText('00012345');
        $this->post($url, $bukti() + ['tagihan_ids' => [$tagihan->id], 'total' => 1])->assertRedirect(route('siswa.keuangan.iuran'));
        $pengajuan = SppPengajuan::firstOrFail();
        $this->assertSame(250000, $pengajuan->total);
        Storage::disk('local')->assertExists($pengajuan->bukti);
        $this->assertDatabaseCount('spp_pembayarans', 0);
        $this->get(route('siswa.keuangan.iuran'))->assertOk()->assertSeeText('Menunggu verifikasi');
        $this->post($url, $bukti() + ['tagihan_ids' => [$tagihan->id]])->assertSessionHasErrors('tagihan_ids');

        $this->actingAs($akun, 'bendahara');
        $this->get(route('bendahara.dashboard'))->assertOk()
            ->assertViewHas('ringkasan', fn ($stat) => (int) $stat['penerimaan'] === 0
                && (int) $stat['sisa'] === 250000 && $stat['menunggu'] === 1);
        $this->get(route('bendahara.spp.verifikasi', ['status' => 'menunggu']))->assertOk()->assertSeeText('Siswa SPP')->assertSeeText('Proses');
        $this->get(route('bendahara.spp.verifikasi', ['status' => 'disetujui']))->assertOk()->assertDontSeeText('Siswa SPP');
        $this->post(route('bendahara.spp.bayar.store', $tagihan->id), [
            'tagihan_ids' => [$tagihan->id], 'tanggal_bayar' => today()->toDateString(), 'metode' => 'tunai',
        ])->assertSessionHasErrors('tagihan_ids');
        $putusan = route('bendahara.spp.putuskan', $pengajuan->id);
        $akun->departemens()->sync([$unitLain->id]);
        $this->get(route('bendahara.spp.bukti', $pengajuan->id))->assertNotFound();
        $akun->departemens()->sync([$unit->id]);
        $this->get(route('bendahara.spp.bukti', $pengajuan->id))->assertOk();
        $this->patch($putusan, ['aksi' => 'setujui'])->assertSessionHasErrors('mutasi_sesuai');
        $this->patch($putusan, ['aksi' => 'perbaikan', 'catatan' => 'Bukti buram.'])->assertRedirect(route('bendahara.spp.verifikasi'));
        $this->actingAs($siswa, 'siswa')->get(route('siswa.keuangan.perbaikan', $pengajuan->id))->assertOk()->assertSeeText('Bukti buram.');
        $this->put(route('siswa.keuangan.perbaikan.update', $pengajuan->id), $bukti('SPP perbaikan'))->assertRedirect(route('siswa.keuangan.iuran'));
        Storage::disk('local')->assertMissing($pengajuan->bukti);

        $this->actingAs($akun, 'bendahara')->patch($putusan, ['aksi' => 'setujui', 'mutasi_sesuai' => '1'])->assertRedirect();
        $this->patch($putusan, ['aksi' => 'setujui', 'mutasi_sesuai' => '1'])->assertConflict();
        $this->assertDatabaseCount('spp_pembayarans', 1);
        $pembayaranId = $tagihan->fresh()->spp_pembayaran_id;
        $this->assertDatabaseHas('spp_pembayarans', ['id' => $pembayaranId, 'kode_rekening' => '4.01', 'kode_sumber_dana' => 'WALI']);
        $this->get(route('bendahara.riwayat'))->assertOk()->assertSeeText('4.01')->assertSeeText('WALI');
        $kodeRekening = \Illuminate\Support\Facades\DB::table('keuangan_referensis')->where('kode', '4.01')->value('id');
        $this->delete(route('bendahara.referensi.destroy', ['kode-rekening', $kodeRekening]), ['departemen_id' => $unit->id])
            ->assertSessionHasErrors('referensi');
        $this->actingAs($siswaLain, 'siswa')->get(route('siswa.keuangan.kuitansi', $pembayaranId))->assertNotFound();
        $this->actingAs($siswa, 'siswa')->get(route('siswa.keuangan.kuitansi', $pembayaranId))->assertOk()->assertSeeText('Rp250.000');

        $this->actingAs($akun, 'bendahara');
        $this->post(route('bendahara.tagihan-lain.jenis'), [
            'departemen_id' => $unitLain->id, 'nama' => 'Seragam',
        ])->assertNotFound();
        $this->post(route('bendahara.tagihan-lain.jenis'), [
            'departemen_id' => $unit->id, 'nama' => 'Seragam',
        ])->assertRedirect();
        $this->get(route('bendahara.jenis-pembayaran'))->assertRedirect(route('bendahara.besar-pembayaran'));
        $this->get(route('bendahara.besar-pembayaran'))->assertOk()->assertSeeText('Seragam')
            ->assertDontSeeText('Terbitkan tagihan');
        $this->get(route('bendahara.tagihan-lain'))->assertOk()->assertSeeText('Terbitkan tagihan')
            ->assertDontSeeText('Simpan jenis');
        $jenis = \App\Models\JenisIuran::firstOrFail();
        $this->put(route('bendahara.tagihan-lain.jenis-update', $jenis->id), [
            'departemen_id' => $unit->id, 'nama' => 'Seragam',
        ])->assertSessionHasNoErrors()->assertRedirect();
        $this->delete(route('bendahara.tagihan-lain.jenis-spp-hapus'), ['departemen_id' => $unit->id])
            ->assertSessionHasErrors('jenis');
        $this->get(route('bendahara.besar-pembayaran'))->assertOk()->assertSeeText('Tahun Buku 2026')->assertSeeText('Seragam');
        $this->assertNull($jenis->fresh()->nominal);
        $this->get(route('bendahara.tagihan-lain', ['departemen_id' => $unit->id, 'jenis_iuran_id' => $jenis->id, 'pratinjau' => 1]))
            ->assertOk()->assertSeeText('Tarif Seragam belum diatur.')->assertDontSee('nominal_pratinjau');
        $this->put(route('bendahara.besar-pembayaran.iuran', $jenis->id), ['departemen_id' => $unit->id, 'nominal' => 150000])
            ->assertRedirect(route('bendahara.besar-pembayaran', ['departemen_id' => $unit->id]));
        $iuran = ['jenis_iuran_id' => $jenis->id, 'nis' => $siswa->nis, 'jatuh_tempo' => today()->endOfMonth()->toDateString()];
        $this->get(route('bendahara.tagihan-lain', $iuran + ['departemen_id' => $unit->id, 'pratinjau' => 1]))
            ->assertOk()->assertViewHas('pratinjau', 1)->assertSeeText('Rp150.000');
        $terbitkan = $iuran + ['nominal_pratinjau' => 150000, 'jumlah_pratinjau' => 1];
        $this->post(route('bendahara.tagihan-lain.terbitkan'), $terbitkan)->assertRedirect();
        $this->post(route('bendahara.tagihan-lain.terbitkan'), $terbitkan)->assertRedirect();
        $this->assertDatabaseCount('spp_tagihans', 2);
        $seragam = SppTagihan::where('jenis_iuran_id', $jenis->id)->firstOrFail();
        $iuranLain = \App\Models\JenisIuran::create(['departemen_id' => $unit->id, 'nama' => 'Buku Audit', 'nominal' => 35000]);
        $tagihanLain = $seragam->replicate(['kunci_jenis_iuran'])->fill(['jenis_iuran_id' => $iuranLain->id, 'nama_iuran' => 'Buku Audit', 'nominal' => 35000]);
        $tagihanLain->save();
        $this->get(route('bendahara.spp.bayar', $seragam->id))->assertOk()->assertViewHas('pilihan', fn ($pilihan) =>
            $pilihan->contains('id', $seragam->id) && !$pilihan->contains('id', $tagihanLain->id));
        $this->actingAs($siswa, 'siswa')->post(route('siswa.keuangan.bayar.store', $seragam->id),
            $bukti('Audit iuran') + ['tagihan_ids' => [$seragam->id, $tagihanLain->id]])->assertSessionHasErrors('tagihan_ids');
        $tagihanLain->delete();
        $this->actingAs($akun, 'bendahara');
        $this->delete(route('bendahara.tagihan-lain.jenis-hapus', $jenis->id), ['departemen_id' => $unit->id])
            ->assertSessionHasErrors('jenis');
        $this->actingAs($siswa, 'siswa')->get(route('siswa.keuangan.iuran'))->assertOk()->assertSeeText('Seragam');
        $this->post(route('siswa.keuangan.bayar.store', $seragam->id), $bukti('Seragam') + ['tagihan_ids' => [$seragam->id]])
            ->assertRedirect(route('siswa.keuangan.iuran'));
        $pengajuanSeragam = SppPengajuan::latest('id')->firstOrFail();
        $this->actingAs($akun, 'bendahara')->get(route('bendahara.spp.proses', $pengajuanSeragam->id))
            ->assertOk()->assertSeeText('Seragam')->assertSeeText('Rp150.000');
        $this->patch(route('bendahara.spp.putuskan', $pengajuanSeragam->id), ['aksi' => 'setujui', 'mutasi_sesuai' => '1'])->assertRedirect();
        $this->get(route('bendahara.laporan'))->assertOk()->assertSeeText('Rp400.000');
        $this->actingAs($siswa, 'siswa')->get(route('siswa.keuangan.kuitansi', $seragam->fresh()->spp_pembayaran_id))
            ->assertOk()->assertSeeText('Kuitansi Iuran Sekolah')->assertSeeText('Seragam')
            ->assertSeeText('KM-SMP-TB-2026-0002')->assertSeeText('Cetak Termal')->assertSeeText('Cetak A5');

        $this->actingAs($akun, 'bendahara');
        $this->get(route('bendahara.laporan.tagihan', ['per-siswa', 'nama' => '101']))->assertOk()
            ->assertSeeText('Siswa SPP')->assertSeeText('Rp400.000');
        $this->get(route('bendahara.laporan.tagihan', 'per-kelas'))->assertOk()->assertSeeText('7A')->assertSeeText('Rp400.000');
        $this->get(route('bendahara.kas'))->assertOk()->assertSeeText('Rp400.000');
        $this->post(route('bendahara.kas.saldo-awal'), ['departemen_id' => $unit->id, 'sumber' => 'tunai', 'nominal' => 100000])
            ->assertRedirect();
        $pengeluaran = ['departemen_id' => $unit->id, 'sumber' => 'tunai', 'tanggal' => today()->toDateString(),
            'nominal' => 25000, 'kategori' => 'ATK', 'keterangan' => 'Kertas', 'request_id' => (string) \Illuminate\Support\Str::uuid()];
        $unit->gurus()->attach($guru);
        $pengeluaran['guru_ids'] = [$guru->id];
        $this->post(route('bendahara.pengeluaran.store'), $pengeluaran + ['bukti' => $bukti()['bukti']])->assertRedirect();
        $biaya = \App\Models\KeuanganPengeluaran::firstOrFail();
        $this->assertSame([['nama' => $guru->nama_lengkap, 'nominal' => 25000]], $biaya->penerima);
        Storage::disk('local')->assertExists($biaya->bukti);
        $this->get(route('bendahara.pengeluaran.bukti', $biaya->id))->assertOk();
        $this->get(route('bendahara.pengeluaran.kuitansi', $biaya->id))->assertOk()
            ->assertSeeText('KK-SMP-TB-2026-0001')->assertSeeText('Rp25.000');
        $this->get(route('bendahara.pengeluaran.kuitansi', [$biaya->id, 'penerima' => 1]))->assertOk()
            ->assertSeeText('KK-SMP-TB-2026-0001/01')->assertSeeText('Petugas SPP');
        $this->get(route('bendahara.pengeluaran.kuitansi', [$biaya->id, 'penerima' => 2]))->assertNotFound();
        $this->post(route('bendahara.pengeluaran.store'), $pengeluaran)->assertRedirect();
        $this->assertDatabaseCount('keuangan_pengeluarans', 1);
        $this->post(route('bendahara.pengeluaran.store'), array_replace($pengeluaran, [
            'request_id' => (string) \Illuminate\Support\Str::uuid(), 'nominal' => 80000,
        ]))->assertSessionHasErrors('nominal');
        $this->get(route('bendahara.kas'))->assertSeeText('Rp75.000');
        $this->get(route('bendahara.kas', ['departemen_id' => $unitLain->id]))->assertNotFound();
        $this->get(route('bendahara.pengeluaran'))->assertOk()->assertSeeText('Kertas');
        $this->get(route('bendahara.laporan'))->assertOk()
            ->assertViewHas('pengeluaran', fn ($data) => (int) $data->sum('pengeluaran') === 25000);
        $tahun = \App\Models\TahunAjaran::create(['tahun_ajaran' => '2026/2027',
            'tanggal_mulai' => '2026-07-01', 'tanggal_akhir' => '2027-06-30']);
        $kelas->update(['tahun_ajaran_id' => $tahun->id]);
        $this->get(route('bendahara.data-master', ['cari' => $siswa->nis]))->assertOk()
            ->assertSeeText('Siswa SPP')->assertSeeText('2026/2027')->assertDontSeeText('Siswa Lain');
        $this->get(route('bendahara.data-master', ['departemen_id' => $unitLain->id]))->assertNotFound();

        $this->post(route('bendahara.format-pesan.store'), [
            'departemen_id' => $unit->id, 'jenis' => 'beasiswa', 'pesan' => '{nama_siswa} mendapat {nominal} pada {periode}.',
        ])->assertRedirect();
        $this->get(route('bendahara.format-pesan'))->assertOk()->assertSeeText('Nama Siswa mendapat Rp250.000');
        $siswa->update(['no_hp_wali' => '081234567890']);
        $this->mock(\App\Services\WhatsAppService::class)->shouldReceive('sendMessage')->once()
            ->with('081234567890', \Mockery::on(fn ($pesan) => str_contains($pesan, 'Siswa SPP mendapat pembebasan penuh')))
            ->andReturn(['success' => true]);
        $this->post(route('bendahara.keringanan.store'), [
            'departemen_id' => $unit->id, 'nis' => $siswa->nis, 'bulan' => today()->addMonthNoOverflow()->format('Y-m'),
            'jenis' => 'bebas', 'alasan' => 'Beasiswa', 'kirim_whatsapp' => '1',
        ])->assertRedirect()->assertSessionHas('success', 'Keringanan disimpan dan notifikasi WhatsApp dikirim.');

        $this->get(route('bendahara.uang-saku', ['departemen_id' => $unit->id, 'nis' => $siswa->nis]))->assertOk()->assertSeeText('Isi saldo manual');
        $isiSaldo = ['nominal' => 50000, 'request_id' => (string) \Illuminate\Support\Str::uuid()];
        $this->actingAs($siswa, 'siswa')->get(route('siswa.keuangan.uang-saku'))->assertOk()->assertSeeText('Bank Sekolah');
        $this->post(route('siswa.keuangan.uang-saku.store'), $isiSaldo + $bukti('SPP perbaikan'))->assertRedirect();
        $topup = \App\Models\UangSakuPengajuan::firstOrFail();
        $this->assertSame(0, $topup->rekening->saldo);
        $this->get(route('siswa.keuangan.uang-saku'))->assertOk()->assertSeeText('Menunggu verifikasi');
        $this->actingAs($siswaLain, 'siswa')->get(route('siswa.keuangan.uang-saku'))->assertOk()->assertDontSeeText('Rp50.000');

        $this->actingAs($akun, 'bendahara');
        $this->get(route('bendahara.uang-saku.proses', $topup->id))->assertOk()->assertSeeText('Rp50.000');
        $this->get(route('bendahara.uang-saku.bukti', $topup->id))->assertOk();
        $keputusan = ['aksi' => 'setujui', 'mutasi_sesuai' => '1'];
        $this->patch(route('bendahara.uang-saku.putuskan', $topup->id), $keputusan)->assertSessionHasErrors('aksi');
        $this->assertSame(0, $topup->rekening()->firstOrFail()->saldo);
        $this->assertSame('menunggu', $topup->fresh()->status);
        \Illuminate\Support\Facades\Storage::disk('local')->delete($topup->bukti);
        $this->get(route('bendahara.uang-saku.proses', $topup->id))->assertOk()
            ->assertSeeText('Bukti transfer tidak tersedia.')->assertDontSeeText('Unduh bukti transfer');
        $this->get(route('bendahara.uang-saku.bukti', $topup->id))->assertNotFound();
        $this->patch(route('bendahara.uang-saku.putuskan', $topup->id), $keputusan)->assertSessionHasErrors('aksi');
        $this->assertSame(0, $topup->rekening()->firstOrFail()->saldo);
        $this->patch(route('bendahara.uang-saku.putuskan', $topup->id), [
            'aksi' => 'tolak', 'catatan' => 'Bukti sudah digunakan.',
        ])->assertRedirect();
        $this->actingAs($siswa, 'siswa')->post(route('siswa.keuangan.uang-saku.store'), array_replace($isiSaldo, [
            'request_id' => (string) \Illuminate\Support\Str::uuid(),
        ]) + $bukti('Uang Saku'))->assertRedirect();
        $topup = \App\Models\UangSakuPengajuan::latest('id')->firstOrFail();
        $this->actingAs($akun, 'bendahara');
        $this->patch(route('bendahara.uang-saku.putuskan', $topup->id), $keputusan)->assertRedirect();
        $this->patch(route('bendahara.uang-saku.putuskan', $topup->id), $keputusan)->assertConflict();
        $mutasi = ['departemen_id' => $unit->id, 'siswa_id' => $siswa->id, 'jenis' => 'keluar', 'nominal' => 10000,
            'keterangan' => 'Uang jajan', 'request_id' => (string) \Illuminate\Support\Str::uuid()];
        $this->post(route('bendahara.uang-saku.store'), $mutasi)->assertRedirect();
        $this->post(route('bendahara.uang-saku.store'), $mutasi)->assertRedirect();
        $this->post(route('bendahara.uang-saku.store'), array_replace($mutasi, [
            'nominal' => 50000, 'request_id' => (string) \Illuminate\Support\Str::uuid(),
        ]))->assertSessionHasErrors('nominal');
        $this->assertDatabaseCount('uang_saku_mutasis', 2);
        $this->assertSame(40000, $topup->rekening()->firstOrFail()->saldo);
        $this->get(route('bendahara.kas'))->assertOk()->assertSeeText('Rp400.000');
        $pemasukan = ['departemen_id' => $unit->id, 'request_id' => (string) \Illuminate\Support\Str::uuid(),
            'nama_penyetor' => 'Donatur', 'tanggal_bayar' => today()->toDateString(), 'metode' => 'transfer',
            'total' => 350000, 'keterangan' => 'Donasi perpustakaan'];
        $this->post(route('bendahara.pemasukan.store'), $pemasukan + ['bukti' => $bukti('Donasi')['bukti']])
            ->assertSessionHasNoErrors()->assertRedirect();
        $masuk = \App\Models\SppPembayaran::where('jenis_pemasukan', 'lain')->firstOrFail();
        $kuitansi = route('bendahara.spp.kuitansi', $masuk->id);
        $this->post(route('bendahara.pemasukan.store'), $pemasukan)->assertRedirect($kuitansi);
        $this->assertDatabaseCount('spp_pembayarans', 3);
        $this->get($kuitansi)->assertOk()->assertSeeText('KM-SMP-TB-2026-0003')->assertSeeText('Donasi perpustakaan');
        $this->get(route('bendahara.pemasukan.bukti', $masuk->id))->assertOk();
        $this->get(route('bendahara.riwayat'))->assertOk()->assertSeeText('Donatur');
        $this->get(route('bendahara.kas'))->assertOk()->assertSeeText('Rp750.000');
        $this->actingAs($siswa, 'siswa')->get(route('siswa.keuangan.kuitansi', $masuk->id))->assertNotFound();
        $this->get(route('siswa.dashboard'))->assertOk()->assertSeeText('Rp40.000');

        $this->artisan('spp:terbitkan-bulanan')->assertExitCode(0);
        $otomatis = SppTagihan::where('siswa_id', $siswaLain->id)->sole();
        $this->assertSame(today()->startOfMonth()->toDateString(), $otomatis->periode->toDateString());
        $this->assertSame(today()->endOfMonth()->toDateString(), $otomatis->jatuh_tempo->toDateString());
        $this->assertSame(100000, $otomatis->nominal);
        $this->assertNull($otomatis->bendahara_account_id);
        $this->artisan('spp:terbitkan-bulanan')->expectsOutput('0 tagihan SPP diterbitkan.')->assertExitCode(0);
    }

    public function test_tarif_spp_dan_penerbitan_tagihan_dibatasi_per_instansi(): void
    {
        $this->travelTo(\Carbon\Carbon::parse('2027-01-05 10:00'));
        $guru = Guru::create([
            'nip' => '101', 'username' => 'petugas.guru', 'password' => Hash::make('KataGuru!123'),
            'nama_lengkap' => 'Staf Keuangan', 'jenis_kelamin' => 'P', 'agama' => 'Islam',
            'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '1990-01-01', 'status' => 'Aktif',
        ]);
        $akun = BendaharaAccount::create([
            'guru_id' => $guru->id, 'username' => 'bendahara', 'password' => Hash::make('KataBendahara!123'),
        ]);
        $unit = Departemen::create(['kode_departemen' => 'SMP', 'nama_departemen' => 'SMP Cabang', 'tingkatan' => 'SMP']);
        $unitLain = Departemen::create(['kode_departemen' => 'SMA', 'nama_departemen' => 'SMA Cabang', 'tingkatan' => 'SMA']);
        $akun->departemens()->attach($unit);
        $kelas = Kelas::create(['departemen_id' => $unit->id, 'tingkat' => '7', 'nama_rombel' => '7A']);
        foreach (['Aktif', 'Nonaktif'] as $status) {
            Siswa::create(['nis' => $status, 'nama_lengkap' => 'Siswa '.$status, 'kelas_id' => $kelas->id, 'status' => $status,
                'agama' => 'Islam', 'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '2013-01-01']);
        }
        $this->actingAs($akun->refresh(), 'bendahara')->withSession(['bendahara.versi' => $akun->versi_sesi]);
        $this->put(route('bendahara.spp.tarif'), ['departemen_id' => $unitLain->id, 'nominal' => 250000])->assertNotFound();
        $this->put(route('bendahara.spp.tarif'), ['departemen_id' => $unit->id, 'nominal' => 250000])->assertSessionHasNoErrors();

        $pilihan = ['departemen_id' => $unit->id, 'bulan' => '2026-12', 'kelas_id' => $kelas->id, 'jatuh_tempo' => '2026-12-20'];
        $this->get(route('bendahara.spp', $pilihan + ['pratinjau' => 1]))->assertOk()
            ->assertViewHas('pratinjau', ['jumlah' => 1, 'total' => 250000, 'potongan' => 0])->assertDontSeeText('SMA Cabang');
        $terbitkan = $pilihan + ['nominal_pratinjau' => 250000, 'jumlah_pratinjau' => 1];
        $this->post(route('bendahara.spp.terbitkan'), $terbitkan)->assertSessionHasNoErrors();
        $this->post(route('bendahara.spp.terbitkan'), $terbitkan)->assertSessionHasNoErrors();
        $this->assertDatabaseCount('spp_tagihans', 1);
        $this->assertDatabaseHas('spp_tagihans', ['nama_siswa' => 'Siswa Aktif', 'nominal' => 250000]);

        $this->put(route('bendahara.spp.tarif'), ['departemen_id' => $unit->id, 'nominal' => 300000])->assertSessionHasNoErrors();
        $this->assertSame(250000, SppTagihan::firstOrFail()->nominal);
        $this->post(route('bendahara.spp.terbitkan'), array_replace($terbitkan, ['bulan' => '2027-01',
            'jatuh_tempo' => '2027-01-20']))->assertSessionHasErrors('pratinjau');
        $this->assertDatabaseCount('spp_tagihans', 1);
        $this->post(route('bendahara.spp.terbitkan'), array_replace($terbitkan, [
            'bulan' => '2027-01', 'jatuh_tempo' => '2027-01-20', 'nominal_pratinjau' => 300000,
        ]))->assertSessionHasNoErrors();
        $ids = SppTagihan::orderBy('periode')->pluck('id')->all();
        $this->get(route('bendahara.tunggakan'))->assertOk()
            ->assertViewHas('total', fn ($total) => (int) $total === 250000)
            ->assertSeeText('Desember 2026')->assertDontSeeText('Januari 2027');
        $this->get(route('bendahara.spp.bayar', $ids[0]))->assertOk()->assertSeeText('Catat Pembayaran SPP');
        $dataBayar = ['tagihan_ids' => $ids, 'tanggal_bayar' => today()->toDateString(), 'metode' => 'tunai', 'total' => 1];
        $this->post(route('bendahara.spp.bayar.store', $ids[0]), $dataBayar)->assertRedirect();
        $pembayaran = \App\Models\SppPembayaran::firstOrFail();
        $this->assertSame(550000, $pembayaran->total);
        $this->get(route('bendahara.spp.kuitansi', $pembayaran->id))->assertOk()
            ->assertSeeText('Rp550.000')->assertSeeText('Desember 2026')->assertSeeText('Januari 2027');
        $this->post(route('bendahara.spp.bayar.store', $ids[0]), $dataBayar)->assertSessionHasErrors('tagihan_ids');
        $this->assertDatabaseCount('spp_pembayarans', 1);
        $this->get(route('bendahara.spp', ['departemen_id' => $unit->id, 'bulan' => '2026-12']))->assertOk()->assertSeeText('Lunas');
        $this->get(route('bendahara.tunggakan'))->assertOk()->assertSeeText('Tidak ada tunggakan');
        $this->get(route('bendahara.riwayat'))->assertOk()->assertSeeText('Siswa Aktif')->assertSeeText('Rp550.000');
        $this->get(route('bendahara.laporan', ['cetak' => 1]))->assertOk()->assertSeeText('Rp550.000')
            ->assertDontSee('aria-label="Navigasi Bendahara"', false);
        $excel = $this->get(route('bendahara.laporan.excel'))->assertOk()
            ->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $this->assertStringStartsWith('PK', $excel->streamedContent());

        $akun->departemens()->sync([$unitLain->id]);
        $this->get(route('bendahara.spp.kuitansi', $pembayaran->id))->assertNotFound();
        $this->get(route('bendahara.riwayat'))->assertOk()->assertDontSeeText('Siswa Aktif');
        $this->get(route('bendahara.laporan.excel', ['departemen_id' => $unit->id]))->assertNotFound();
        $this->post(route('bendahara.spp.bayar.store', $ids[0]), $dataBayar)->assertNotFound();

        $ketentuan = ['departemen_id' => $unit->id, 'bulan' => '2027-02', 'nis' => 'Aktif',
            'jenis' => 'potongan', 'potongan' => 100000, 'alasan' => 'Beasiswa'];
        $this->post(route('bendahara.keringanan.store'), $ketentuan)->assertNotFound();
        $akun->departemens()->sync([$unit->id]);
        $this->post(route('bendahara.keringanan.store'), $ketentuan)->assertRedirect();
        $this->get(route('bendahara.keringanan', ['departemen_id' => $unit->id, 'bulan' => '2027-02']))
            ->assertOk()->assertSeeText('Rp100.000');
        $tagihanFebruari = array_replace($terbitkan, ['bulan' => '2027-02', 'jatuh_tempo' => '2027-02-20',
            'nominal_pratinjau' => 300000, 'total_pratinjau' => 200000]);
        $this->get(route('bendahara.spp', $tagihanFebruari + ['pratinjau' => 1]))->assertOk()
            ->assertViewHas('pratinjau', ['jumlah' => 1, 'total' => 200000, 'potongan' => 100000]);
        $this->post(route('bendahara.spp.terbitkan'), $tagihanFebruari)->assertRedirect();
        $this->post(route('bendahara.keringanan.store'), $ketentuan)->assertSessionHasErrors('bulan');
        $this->assertDatabaseHas('spp_tagihans', ['nominal_awal' => 300000, 'potongan' => 100000, 'nominal' => 200000]);

        $this->post(route('bendahara.keringanan.store'), array_replace($ketentuan, ['bulan' => '2027-03', 'jenis' => 'bebas']))->assertRedirect();
        $this->post(route('bendahara.spp.terbitkan'), array_replace($tagihanFebruari, [
            'bulan' => '2027-03', 'jatuh_tempo' => '2027-03-20', 'total_pratinjau' => 0,
        ]))->assertRedirect();
        $dibebaskan = SppTagihan::whereDate('periode', '2027-03-01')->firstOrFail();
        $this->assertSame(0, $dibebaskan->nominal);
        $this->get(route('bendahara.spp.bayar', $dibebaskan->id))->assertNotFound();
        $siswa = Siswa::where('nis', 'Aktif')->firstOrFail();
        $this->actingAs($siswa, 'siswa')->get(route('siswa.keuangan.iuran'))->assertOk()
            ->assertSeeText('Dibebaskan')->assertSeeText('Potongan Rp100.000');
    }

    public function test_akses_bendahara_diatur_pusat_dan_kredensial_terpisah_dari_guru(): void
    {
        $guru = Guru::create([
            'nip' => '101', 'username' => 'petugas.guru', 'password' => Hash::make('KataGuru!123'),
            'nama_lengkap' => 'Staf Keuangan', 'jenis_kelamin' => 'P', 'agama' => 'Islam',
            'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '1990-01-01', 'status' => 'Aktif',
        ]);
        $smp = Departemen::create(['kode_departemen' => 'SMP', 'nama_departemen' => 'SMP Cabang', 'tingkatan' => 'SMP']);
        Departemen::create(['kode_departemen' => 'SMA', 'nama_departemen' => 'SMA Cabang', 'tingkatan' => 'SMA']);
        $pusat = AdminUser::create([
            'nama_lengkap' => 'Admin Pusat', 'username' => 'pusat', 'role' => 'pusat', 'password' => Hash::make('AdminPusat!123'),
        ]);
        $cabang = AdminUser::create([
            'nama_lengkap' => 'Admin Cabang', 'username' => 'cabang', 'role' => 'departemen',
            'departemen_id' => $smp->id, 'password' => Hash::make('AdminCabang!123'),
        ]);
        $penugasan = ['guru_id' => $guru->id, 'cakupan' => 'terpilih', 'departemen_ids' => [$smp->id]];

        $this->get('/admin')->assertOk()->assertSeeText('Akademik')->assertSee('/akademik')->assertSeeText('Admin Ponpes')->assertSeeText('Bendahara');
        $this->get(route('bendahara.dashboard'))->assertRedirect(route('bendahara.login'));
        $this->actingAs($cabang, 'web')->post(route('manajemen-akun.bendahara.store'), $penugasan)->assertForbidden();
        $this->actingAs($pusat, 'web')->get(route('manajemen-akun.index'))->assertOk()->assertSeeText('Staf Keuangan');
        $this->post(route('manajemen-akun.bendahara.store'), $penugasan)->assertSessionHasNoErrors();
        $akun = BendaharaAccount::firstOrFail();
        $this->assertNull($akun->password);

        $login = route('bendahara.login.store');
        $this->post($login, ['username' => 'petugas.guru', 'password' => 'KataGuru!123'])->assertRedirect(route('bendahara.akun'));
        $this->get(route('bendahara.dashboard'))->assertRedirect(route('bendahara.akun'));
        $this->put(route('bendahara.akun.update'), [
            'username' => 'petugas.bendahara', 'password_sekarang' => 'KataGuru!123',
            'password' => 'KataBendahara!123', 'password_confirmation' => 'KataBendahara!123',
        ])->assertRedirect(route('bendahara.dashboard'));
        $this->assertSame('petugas.guru', $guru->fresh()->username);
        $this->assertTrue(Hash::check('KataGuru!123', $guru->fresh()->password));
        $this->get(route('bendahara.dashboard'))->assertOk()->assertDontSeeText('Instansi yang dapat diakses');
        $this->get(route('bendahara.spp'))->assertOk()->assertSeeText('SMP Cabang')->assertDontSeeText('SMA Cabang');

        $this->put(route('manajemen-akun.bendahara.update', $akun), ['aktif' => '1', 'cakupan' => 'semua'])
            ->assertSessionHasNoErrors();
        $this->get(route('bendahara.dashboard'))->assertRedirect(route('bendahara.login'));
        $this->post($login, ['username' => 'petugas.bendahara', 'password' => 'KataGuru!123'])->assertSessionHasErrors('username');
        $this->post($login, ['username' => 'petugas.bendahara', 'password' => 'KataBendahara!123'])->assertRedirect(route('bendahara.dashboard'));
        $this->get(route('bendahara.dashboard'))->assertOk()->assertSeeText('Semua Instansi');
        $this->get(route('bendahara.spp'))->assertOk()->assertSeeText('SMP Cabang')->assertSeeText('SMA Cabang');
    }
}
