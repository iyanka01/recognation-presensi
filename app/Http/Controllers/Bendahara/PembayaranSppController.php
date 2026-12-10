<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\SppPembayaran;
use App\Models\SppTagihan;
use App\Services\Keuangan\CatatPembayaranSpp;
use App\Services\Keuangan\PesanKeuangan;
use App\Services\Keuangan\ReferensiPembayaran;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PembayaranSppController extends Controller
{
    public function create(Request $request, int $id, ReferensiPembayaran $referensiPembayaran)
    {
        $tagihan = $this->tagihan($request)->findOrFail($id);
        abort_if($tagihan->nominal === 0, 404);
        if ($tagihan->spp_pembayaran_id) {
            return redirect()->route('bendahara.spp.kuitansi', $tagihan->spp_pembayaran_id);
        }
        abort_unless($tagihan->siswa_id, 404);

        if ($tagihan->spp_pengajuan_id) {
            return redirect()->route('bendahara.spp.proses', $tagihan->spp_pengajuan_id);
        }
        $pilihan = $this->tagihanSiswa($tagihan)->whereNull('spp_pembayaran_id')->whereNull('spp_pengajuan_id')->orderBy('periode')->get();

        $referensiTagihan = $referensiPembayaran->untukTagihan($tagihan->departemen, $pilihan);

        return view('bendahara.pembayaran-spp', compact('tagihan', 'pilihan', 'referensiTagihan'));
    }

    public function store(Request $request, int $id, CatatPembayaranSpp $pencatat, PesanKeuangan $pesan)
    {
        $data = $request->validate([
            'tagihan_ids' => ['required', 'array', 'min:1', 'max:120'],
            'tagihan_ids.*' => ['required', 'integer', 'min:1', 'distinct'],
            'tanggal_bayar' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'metode' => ['required', 'in:tunai,transfer'],
            'nama_penyetor' => ['nullable', 'string', 'max:120'],
            'referensi' => ['nullable', 'string', 'max:100'],
            'kirim_whatsapp' => ['sometimes', 'boolean'],
        ]);

        $akun = $request->user('bendahara');
        $acuan = $this->tagihan($request)->findOrFail($id);
        abort_unless($acuan->siswa_id && $acuan->nominal > 0, 404);

        $pembayaran = DB::transaction(function () use ($akun, $acuan, $data, $pencatat) {
            $tagihan = $this->tagihanSiswa($acuan)->whereKey(array_map('intval', $data['tagihan_ids']))
                ->orderBy('id')->lockForUpdate()->get();

            if ($tagihan->count() !== count($data['tagihan_ids'])
                || $tagihan->contains(fn (SppTagihan $item) => $item->spp_pembayaran_id || $item->spp_pengajuan_id)) {
                throw ValidationException::withMessages(['tagihan_ids' => 'Ada tagihan yang sudah lunas atau menunggu verifikasi. Muat ulang dan pilih kembali.']);
            }

            return $pencatat->catat($akun, $tagihan, $data['tanggal_bayar'], $data['metode'],
                $data['metode'] === 'transfer' ? ($data['referensi'] ?? null) : null, $data['nama_penyetor'] ?? null);
        }, 3);

        $respon = redirect()->route('bendahara.spp.kuitansi', $pembayaran)->with('success', 'Pembayaran tercatat.');
        if ($request->boolean('kirim_whatsapp')) {
            $terkirim = $pesan->pembayaran($pembayaran);
            return $respon->with($terkirim ? 'success' : 'error', $terkirim
                ? 'Pembayaran tercatat dan notifikasi WhatsApp dikirim.'
                : 'Pembayaran tercatat, tetapi pengiriman WhatsApp belum berhasil.');
        }

        return $respon;
    }

    public function kuitansi(Request $request, int $id)
    {
        $pembayaran = SppPembayaran::with(['tagihans', 'departemen'])
            ->whereIn('departemen_id', $request->user('bendahara')->instansiAktif()->select('departemen.id'))
            ->findOrFail($id);

        return response()->view('bendahara.kuitansi-spp', compact('pembayaran'))
            ->header('Cache-Control', 'private, no-store');
    }

    private function tagihan(Request $request): Builder
    {
        return SppTagihan::whereIn('departemen_id', $request->user('bendahara')->instansiAktif()->select('departemen.id'));
    }

    private function tagihanSiswa(SppTagihan $tagihan): Builder
    {
        return SppTagihan::where('departemen_id', $tagihan->departemen_id)->where('siswa_id', $tagihan->siswa_id)->where('nominal', '>', 0)
            ->when($tagihan->jenis_iuran_id, fn (Builder $query) => $query->where('jenis_iuran_id', $tagihan->jenis_iuran_id),
                fn (Builder $query) => $query->whereNull('jenis_iuran_id'));
    }
}
