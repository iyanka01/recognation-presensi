<?php

namespace App\Http\Controllers;

use App\Models\SppPembayaran;
use App\Models\SppPengajuan;
use App\Models\SppTagihan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class SiswaKeuanganController extends Controller
{
    public function index()
    {
        return view('siswa-portal.keuangan.index');
    }

    public function iuran(Request $request)
    {
        $tagihan = $this->tagihan($request)->with('departemen')->orderByDesc('periode')->paginate(12, ['*'], 'tagihan');
        $pengajuan = $this->pengajuan($request)->latest('id')->paginate(8, ['*'], 'pengajuan');

        return view('siswa-portal.keuangan.iuran', compact('tagihan', 'pengajuan'));
    }

    public function bayar(Request $request, int $id)
    {
        $acuan = $this->tagihan($request)->with('departemen')->findOrFail($id);
        abort_if($acuan->nominal === 0 || $acuan->spp_pembayaran_id || $acuan->spp_pengajuan_id, 404);
        $pilihan = $this->tagihanSejenis($request, $acuan)
            ->whereNull('spp_pembayaran_id')->whereNull('spp_pengajuan_id')->orderBy('periode')->get();

        return view('siswa-portal.keuangan.bayar', compact('acuan', 'pilihan'));
    }

    public function store(Request $request, int $id)
    {
        $data = $this->validasiBukti($request, [
            'tagihan_ids' => ['required', 'array', 'min:1', 'max:120'],
            'tagihan_ids.*' => ['required', 'integer', 'min:1', 'distinct'],
        ]);
        $acuan = $this->tagihan($request)->with('departemen')->findOrFail($id);
        abort_if($acuan->nominal === 0, 404);
        if (!$acuan->departemen->spp_nomor_rekening) {
            throw ValidationException::withMessages(['bukti' => 'Rekening pembayaran sekolah belum tersedia.']);
        }

        $path = $this->simpanBukti($request);
        try {
            DB::transaction(function () use ($request, $data, $acuan, $path) {
                $tagihan = $this->tagihanSejenis($request, $acuan)
                    ->whereKey(array_map('intval', $data['tagihan_ids']))->orderBy('id')->lockForUpdate()->get();
                if ($tagihan->count() !== count($data['tagihan_ids'])
                    || $tagihan->contains(fn ($item) => $item->spp_pembayaran_id || $item->spp_pengajuan_id)) {
                    throw ValidationException::withMessages(['tagihan_ids' => 'Ada tagihan yang sudah dibayar atau sedang diproses. Pilih kembali tagihannya.']);
                }

                $pengajuan = SppPengajuan::create([
                    'siswa_id' => $acuan->siswa_id,
                    'nama_siswa' => $acuan->nama_siswa,
                    'departemen_id' => $acuan->departemen_id,
                    'tanggal_transfer' => $data['tanggal_transfer'],
                    'bukti' => $path,
                    'total' => $tagihan->sum('nominal'),
                    'status' => 'menunggu',
                ]);
                $pengajuan->tagihans()->attach($tagihan->modelKeys());
                SppTagihan::whereKey($tagihan->modelKeys())->update(['spp_pengajuan_id' => $pengajuan->id]);
            }, 3);
        } catch (Throwable $error) {
            Storage::disk('local')->delete($path);
            throw $error;
        }

        return redirect()->route('siswa.keuangan.iuran')->with('success', 'Bukti pembayaran dikirim untuk diverifikasi.');
    }

    public function perbaikan(Request $request, int $id)
    {
        $pengajuan = $this->pengajuan($request)->where('status', 'perbaikan')->findOrFail($id);

        return view('siswa-portal.keuangan.perbaikan', compact('pengajuan'));
    }

    public function update(Request $request, int $id)
    {
        $data = $this->validasiBukti($request);
        $pengajuan = $this->pengajuan($request)->where('status', 'perbaikan')->findOrFail($id);
        $path = $this->simpanBukti($request);

        try {
            $berhasil = $this->pengajuan($request)->whereKey($id)->where('status', 'perbaikan')
                ->where('bukti', $pengajuan->bukti)->update([
                'bukti' => $path, 'tanggal_transfer' => $data['tanggal_transfer'], 'status' => 'menunggu', 'catatan' => null,
            ]);
            abort_unless($berhasil, 409);
        } catch (Throwable $error) {
            Storage::disk('local')->delete($path);
            throw $error;
        }
        Storage::disk('local')->delete($pengajuan->bukti);

        return redirect()->route('siswa.keuangan.iuran')->with('success', 'Bukti baru dikirim untuk diverifikasi.');
    }

    public function kuitansi(Request $request, int $id)
    {
        $pembayaran = SppPembayaran::with(['tagihans', 'departemen'])
            ->whereHas('tagihans', fn (Builder $query) => $query->where('siswa_id', $request->user('siswa')->id))
            ->findOrFail($id);

        return response()->view('bendahara.kuitansi-spp', ['pembayaran' => $pembayaran, 'portalSiswa' => true])
            ->header('Cache-Control', 'private, no-store');
    }

    private function tagihan(Request $request): Builder
    {
        return SppTagihan::where('siswa_id', $request->user('siswa')->id);
    }

    private function pengajuan(Request $request): Builder
    {
        return SppPengajuan::where('siswa_id', $request->user('siswa')->id);
    }

    private function tagihanSejenis(Request $request, SppTagihan $acuan): Builder
    {
        return $this->tagihan($request)->where('departemen_id', $acuan->departemen_id)->where('nominal', '>', 0)
            ->when($acuan->jenis_iuran_id, fn (Builder $query) => $query->where('jenis_iuran_id', $acuan->jenis_iuran_id),
                fn (Builder $query) => $query->whereNull('jenis_iuran_id'));
    }

    private function validasiBukti(Request $request, array $aturan = []): array
    {
        return $request->validate($aturan + [
            'tanggal_transfer' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'bukti' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);
    }

    private function simpanBukti(Request $request): string
    {
        $path = $request->file('bukti')->store('spp/bukti', 'local');
        if (!$path) {
            throw ValidationException::withMessages(['bukti' => 'Bukti belum tersimpan. Silakan unggah kembali.']);
        }

        return $path;
    }
}
