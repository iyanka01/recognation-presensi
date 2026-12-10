<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\SppPengajuan;
use App\Models\SppTagihan;
use App\Services\Keuangan\CatatPembayaranSpp;
use App\Services\Keuangan\BuktiTransferTerverifikasi;
use App\Services\Keuangan\PesanKeuangan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class VerifikasiSppController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->validate([
            'status' => ['nullable', Rule::in(array_keys(SppPengajuan::STATUS))],
            'departemen_id' => ['nullable', 'uuid'],
        ]);
        $instansi = $request->user('bendahara')->instansiAktif()->orderBy('nama_departemen')->get();
        $status = $filter['status'] ?? null;
        $departemenId = $filter['departemen_id'] ?? null;
        abort_if($departemenId && !$instansi->find($departemenId), 404);
        $pengajuan = $this->pengajuan($request)->with('departemen')
            ->when($status, fn (Builder $query) => $query->where('status', $status))
            ->when($departemenId, fn (Builder $query) => $query->where('departemen_id', $departemenId))
            ->orderByRaw("CASE WHEN status = 'menunggu' THEN 0 ELSE 1 END")->latest('id')->paginate(20)->withQueryString();

        return view('bendahara.verifikasi-spp', compact('pengajuan', 'instansi', 'status', 'departemenId'));
    }

    public function proses(Request $request, int $id)
    {
        $pengajuan = $this->pengajuan($request)->with(['tagihans', 'departemen'])->findOrFail($id);

        $buktiTersedia = Storage::disk('local')->exists($pengajuan->bukti);

        return view('bendahara.proses-spp', compact('pengajuan', 'buktiTersedia'));
    }

    public function bukti(Request $request, int $id)
    {
        $pengajuan = $this->pengajuan($request)->findOrFail($id);
        $disk = Storage::disk('local');
        abort_unless($disk->exists($pengajuan->bukti), 404);

        return $disk->download($pengajuan->bukti, null, ['Cache-Control' => 'private, no-store']);
    }

    public function putuskan(Request $request, int $id, CatatPembayaranSpp $pencatat, PesanKeuangan $pesan, BuktiTransferTerverifikasi $bukti)
    {
        $data = $request->validate([
            'aksi' => ['required', 'in:setujui,perbaikan,tolak'],
            'catatan' => ['required_if:aksi,perbaikan,tolak', 'nullable', 'string', 'max:500'],
            'mutasi_sesuai' => ['exclude_unless:aksi,setujui', 'required', 'accepted'],
            'kirim_whatsapp' => ['exclude_unless:aksi,setujui', 'sometimes', 'boolean'],
        ]);

        $pembayaran = DB::transaction(function () use ($request, $id, $data, $pencatat, $bukti) {
            $pengajuan = $this->pengajuan($request)->whereKey($id)->lockForUpdate()->firstOrFail();
            abort_unless($pengajuan->status === 'menunggu', 409);

            $akun = $request->user('bendahara');
            $pembayaran = null;
            $status = $data['aksi'];
            if ($status === 'setujui') {
                $tagihan = SppTagihan::where('spp_pengajuan_id', $pengajuan->id)->orderBy('id')->lockForUpdate()->get();
                if ($tagihan->isEmpty() || $tagihan->count() !== $pengajuan->tagihans()->count()
                    || $tagihan->sum('nominal') !== $pengajuan->total
                    || $tagihan->contains(fn ($item) => $item->spp_pembayaran_id || !$item->siswa_id)) {
                    throw ValidationException::withMessages(['aksi' => 'Tagihan sudah berubah. Pengajuan ini tidak dapat disetujui.']);
                }
                $bukti->catat($pengajuan->bukti);
                $pembayaran = $pencatat->catat($akun, $tagihan, $pengajuan->tanggal_transfer->toDateString(), 'transfer');
                $status = 'disetujui';
            } elseif ($status === 'tolak') {
                SppTagihan::where('spp_pengajuan_id', $pengajuan->id)->update(['spp_pengajuan_id' => null]);
                $status = 'ditolak';
            }

            $pengajuan->update([
                'status' => $status, 'catatan' => $data['catatan'] ?? null,
                'bendahara_account_id' => $akun->id, 'spp_pembayaran_id' => $pembayaran?->id,
            ]);

            return $pembayaran;
        }, 3);

        if (!$pembayaran) {
            return redirect()->route('bendahara.spp.verifikasi')->with('success', 'Status pengajuan diperbarui.');
        }

        $respon = redirect()->route('bendahara.spp.kuitansi', $pembayaran)->with('success', 'Pembayaran disetujui.');
        if ($request->boolean('kirim_whatsapp')) {
            $terkirim = $pesan->pembayaran($pembayaran);
            return $respon->with($terkirim ? 'success' : 'error', $terkirim
                ? 'Pembayaran disetujui dan notifikasi WhatsApp dikirim.'
                : 'Pembayaran disetujui, tetapi pengiriman WhatsApp belum berhasil.');
        }

        return $respon;
    }

    public function rekening(Request $request)
    {
        $data = $request->validate([
            'departemen_id' => ['required', 'uuid'],
            'spp_bank' => ['required', 'string', 'max:80'],
            'spp_nomor_rekening' => ['required', 'digits_between:5,40'],
            'spp_nama_pemilik' => ['required', 'string', 'max:100'],
        ]);
        $unit = $request->user('bendahara')->instansiAktif()->findOrFail($data['departemen_id']);
        $unit->update($request->only('spp_bank', 'spp_nomor_rekening', 'spp_nama_pemilik'));

        return redirect()->route('bendahara.spp', ['departemen_id' => $unit->id])->with('success', 'Rekening SPP disimpan.');
    }

    private function pengajuan(Request $request): Builder
    {
        return SppPengajuan::whereIn('departemen_id', $request->user('bendahara')->instansiAktif()->select('departemen.id'));
    }
}
