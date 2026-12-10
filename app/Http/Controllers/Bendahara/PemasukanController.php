<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Departemen;
use App\Models\JenisIuran;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\SppPembayaran;
use App\Models\SppTagihan;
use App\Services\Keuangan\NomorKuitansi;
use App\Services\Keuangan\ReferensiPembayaran;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class PemasukanController extends Controller
{
    private const REFERENSI = ['kode_rekening' => 'kode-rekening', 'kode_sumber_dana' => 'sumber-dana'];

    public function index(Request $request, ReferensiPembayaran $referensiPembayaran)
    {
        $filter = $request->validate([
            'departemen_id' => ['nullable', 'uuid'],
            'cari' => ['nullable', 'string', 'max:120'],
            'kelas_id' => ['nullable', 'uuid'],
            'siswa_id' => ['nullable', 'uuid'],
            'jenis' => ['nullable', 'string', 'max:24'],
        ]);
        $instansi = $request->user('bendahara')->instansiAktif()->orderBy('nama_departemen')->get();
        $unit = isset($filter['departemen_id']) ? $instansi->find($filter['departemen_id']) : $instansi->first();
        abort_if(isset($filter['departemen_id']) && !$unit, 404);

        $jenisPembayaran = JenisIuran::where('departemen_id', $unit?->id)->orderBy('nama')->pluck('nama', 'id');
        if ($unit?->spp_jenis_terdaftar) {
            $jenisPembayaran->prepend('SPP', 'spp');
        }
        $jenis = $filter['jenis'] ?? $jenisPembayaran->keys()->first();
        abort_if(isset($filter['jenis']) && !$jenisPembayaran->has($jenis), 404);

        $kelas = Kelas::where('departemen_id', $unit?->id)->orderBy('nama_rombel')->get();
        $kelasId = $filter['kelas_id'] ?? null;
        abort_if($kelasId && !$kelas->find($kelasId), 404);
        $siswaInstansi = Siswa::with('kelas')->whereHas('kelas', fn ($kelas) => $kelas->where('departemen_id', $unit?->id));
        $siswaTerpilih = isset($filter['siswa_id']) ? (clone $siswaInstansi)->findOrFail($filter['siswa_id']) : null;
        $cari = $filter['cari'] ?? null;
        if (!$siswaTerpilih && filled($cari)) {
            $siswaTerpilih = (clone $siswaInstansi)->where('nis', $cari)->when($kelasId, fn ($q) => $q->where('kelas_id', $kelasId))->first();
        }
        $daftarSiswa = (clone $siswaInstansi)->when($kelasId, fn ($q) => $q->where('kelas_id', $kelasId))
            ->when(filled($cari), fn ($q) => $q->where(fn ($siswa) =>
                $siswa->where('nis', $cari)->orWhere('nama_lengkap', 'like', '%'.$cari.'%')))
            ->orderBy('nama_lengkap')->orderBy('id')->paginate(15, ['*'], 'hasil')->withQueryString();

        $tagihanSiswa = collect();
        $riwayat = collect();
        $pilihan = collect();
        if ($siswaTerpilih && $jenis !== null) {
            $tagihanSiswa = SppTagihan::where('departemen_id', $unit->id)->where('siswa_id', $siswaTerpilih->id)
                ->when($jenis === 'spp', fn ($q) => $q->whereNull('jenis_iuran_id'),
                    fn ($q) => $q->where('jenis_iuran_id', (int) $jenis))
                ->orderBy('periode')->orderBy('id')->get();
            $pilihan = $tagihanSiswa->filter(fn ($item) => $item->nominal > 0 && !$item->spp_pembayaran_id && !$item->spp_pengajuan_id);
            $riwayat = SppPembayaran::whereIn('id', $tagihanSiswa->pluck('spp_pembayaran_id')->filter())
                ->orderByDesc('tanggal_bayar')->orderByDesc('id')->get();
        }

        $referensi = $referensiPembayaran->daftar($unit?->id);
        $referensiTagihan = $unit && $pilihan->isNotEmpty() ? $referensiPembayaran->untukTagihan($unit, $pilihan) : collect();
        $requestId = (string) Str::uuid();

        return view('bendahara.pemasukan.index', compact('filter', 'instansi', 'unit', 'daftarSiswa', 'siswaTerpilih', 'kelas', 'tagihanSiswa', 'riwayat', 'pilihan', 'referensi', 'referensiTagihan', 'requestId', 'jenisPembayaran', 'jenis'));
    }

    public function bayar(Request $request)
    {
        $data = $request->validate([
            'departemen_id' => ['required', 'uuid'],
            'siswa_id' => ['required', 'uuid'],
            'jenis' => ['nullable', 'string', 'max:24'],
        ]);
        $unit = $request->user('bendahara')->instansiAktif()->findOrFail($data['departemen_id']);
        $siswa = Siswa::whereHas('kelas', fn ($kelas) => $kelas->where('departemen_id', $unit->id))
            ->findOrFail($data['siswa_id']);
        $jenis = $data['jenis'] ?? null;
        if ($jenis === 'spp') {
            abort_unless($unit->spp_jenis_terdaftar, 404);
        } elseif ($jenis !== null) {
            abort_unless(ctype_digit($jenis) && JenisIuran::where('departemen_id', $unit->id)->whereKey((int) $jenis)->exists(), 404);
        }

        $tagihan = $jenis === null ? null : $this->tagihanSiapBayar($unit->id, $jenis)
            ->where('siswa_id', $siswa->id)->orderBy('id')->first();
        if ($tagihan) {
            return redirect()->route('bendahara.spp.bayar', $tagihan->id);
        }

        return redirect()->route('bendahara.pemasukan', ['departemen_id' => $unit->id, 'jenis' => $jenis, 'cari' => $siswa->nis ?: $siswa->nama_lengkap])
            ->with('pesan_pembayaran_siswa', $jenis === null
                ? 'Tambahkan jenis pembayaran terlebih dahulu.'
                : 'Siswa ini belum memiliki tagihan yang bisa dibayar untuk jenis tersebut.');
    }

    private function tagihanSiapBayar(string $unit, string $jenis): Builder
    {
        return SppTagihan::where('departemen_id', $unit)
            ->where('nominal', '>', 0)->whereNull('spp_pembayaran_id')->whereNull('spp_pengajuan_id')
            ->when($jenis === 'spp', fn ($q) => $q->whereNull('jenis_iuran_id'),
                fn ($q) => $q->where('jenis_iuran_id', (int) $jenis));
    }

    public function store(Request $request, NomorKuitansi $nomor)
    {
        $data = $request->validate([
            'departemen_id' => ['required', 'uuid'], 'request_id' => ['required', 'uuid'],
            'nama_penyetor' => ['required', 'string', 'max:120'],
            'tanggal_bayar' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'metode' => ['required', 'in:tunai,transfer'],
            'total' => ['required', 'integer', 'between:1,1000000000000'],
            'keterangan' => ['required', 'string', 'max:255'],
            'kode_rekening' => ['nullable', 'string', 'max:24'], 'kode_sumber_dana' => ['nullable', 'string', 'max:24'],
            'referensi' => ['nullable', 'string', 'max:100'],
            'bukti' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);
        $akun = $request->user('bendahara');
        $unit = $akun->instansiAktif()->findOrFail($data['departemen_id']);


        $disk = Storage::disk('local');
        $path = $request->file('bukti')?->store('keuangan/pemasukan', 'local');
        if ($path === false) {
            throw ValidationException::withMessages(['bukti' => 'Bukti belum tersimpan. Silakan unggah kembali.']);
        }

        try {
            $pembayaran = DB::transaction(function () use ($akun, $unit, $data, $nomor, $path) {
                $unit = Departemen::lockForUpdate()->findOrFail($unit->id);
                $lama = SppPembayaran::where('request_id', $data['request_id'])->lockForUpdate()->first();
                if ($lama) {
                    abort_unless($lama->departemen_id === $unit->id, 409);

                    return $lama;
                }

                foreach (self::REFERENSI as $kolom => $jenis) {
                    if (isset($data[$kolom]) && !DB::table('keuangan_referensis')->where('departemen_id', $unit->id)
                        ->where('jenis', $jenis)->where('kode', $data[$kolom])
                        ->where(fn ($q) => $q->whereNull('arus_kas')->orWhere('arus_kas', 'pemasukan'))->exists()) {
                        throw ValidationException::withMessages([$kolom => 'Pilih referensi dari instansi ini.']);
                    }
                }

                return SppPembayaran::create(array_replace($data, $nomor->buat($unit, $data['tanggal_bayar']), [
                    'bukti' => $path, 'jenis_pemasukan' => 'lain',
                    'bendahara_account_id' => $akun->id, 'nama_petugas' => $akun->guru->nama_lengkap,
                ]));
            }, 3);
        } catch (Throwable $error) {
            if ($path) {
                $disk->delete($path);
            }
            throw $error;
        }

        if ($path && $pembayaran->bukti !== $path) {
            $disk->delete($path);
        }

        return redirect()->route('bendahara.spp.kuitansi', $pembayaran)->with('success', 'Pemasukan tercatat.');
    }

    public function bukti(Request $request, int $id)
    {
        $unit = $request->user('bendahara')->instansiAktif()->pluck('departemen.id');
        $transaksi = SppPembayaran::whereIn('departemen_id', $unit)->where('jenis_pemasukan', 'lain')->findOrFail($id);
        $disk = Storage::disk('local');
        abort_unless($transaksi->bukti && $disk->exists($transaksi->bukti), 404);

        return $disk->download($transaksi->bukti, null, ['Cache-Control' => 'private, no-store']);
    }
}
