<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\UangSakuPengajuan;
use App\Models\UangSakuRekening;
use App\Services\Keuangan\SaldoUangSaku;
use App\Services\Keuangan\BuktiTransferTerverifikasi;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UangSakuController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->validate(['departemen_id' => ['nullable', 'uuid'], 'nis' => ['nullable', 'string', 'max:100']]);
        $instansi = $request->user('bendahara')->instansiAktif()->orderBy('nama_departemen')->get();
        $unit = isset($filter['departemen_id']) ? $instansi->find($filter['departemen_id']) : $instansi->first();
        abort_if(isset($filter['departemen_id']) && !$unit, 404);
        $nis = $filter['nis'] ?? null;
        $siswa = $unit && $nis ? $this->siswaInstansi($unit->id)->where('nis', $nis)->first() : null;
        $rekening = $siswa ? UangSakuRekening::where('siswa_id', $siswa->id)->where('departemen_id', $unit->id)->first() : null;
        $mutasi = $rekening?->mutasi()->latest('id')->paginate(15, ['*'], 'mutasi')->withQueryString();
        $pengajuan = $unit ? $this->pengajuan($request)->whereHas('rekening', fn (Builder $query) => $query->where('departemen_id', $unit->id))
            ->with('rekening.siswa')->orderByRaw("CASE WHEN status = 'menunggu' THEN 0 ELSE 1 END")
            ->latest('id')->paginate(15, ['*'], 'pengajuan')->withQueryString() : null;
        $requestId = (string) Str::uuid();

        return view('bendahara.uang-saku', compact('instansi', 'unit', 'nis', 'siswa', 'rekening', 'mutasi', 'pengajuan', 'requestId'));
    }

    public function store(Request $request, SaldoUangSaku $saldo)
    {
        $data = $request->validate([
            'departemen_id' => ['required', 'uuid'],
            'siswa_id' => ['required', 'uuid'],
            'jenis' => ['required', 'in:masuk,keluar'],
            'nominal' => ['required', 'integer', 'between:1,1000000000'],
            'keterangan' => ['required', 'string', 'max:255'],
            'request_id' => ['required', 'uuid'],
        ]);
        $akun = $request->user('bendahara');
        $unit = $akun->instansiAktif()->findOrFail($data['departemen_id']);
        $siswa = $this->siswaInstansi($unit->id)->findOrFail($data['siswa_id']);

        DB::transaction(function () use ($saldo, $akun, $unit, $siswa, $data) {
            $rekening = $saldo->rekening($siswa->id, $unit->id);
            $saldo->catat($rekening, $akun, $data);
        }, 3);

        return redirect()->route('bendahara.uang-saku', ['departemen_id' => $unit->id, 'nis' => $siswa->nis])
            ->with('success', 'Mutasi uang saku tercatat.');
    }

    public function proses(Request $request, int $id)
    {
        $pengajuan = $this->pengajuan($request)->with(['rekening.siswa', 'rekening.departemen'])->findOrFail($id);

        $buktiTersedia = Storage::disk('local')->exists($pengajuan->bukti);

        return view('bendahara.proses-uang-saku', compact('pengajuan', 'buktiTersedia'));
    }

    public function bukti(Request $request, int $id)
    {
        $pengajuan = $this->pengajuan($request)->findOrFail($id);
        $disk = Storage::disk('local');
        abort_unless($disk->exists($pengajuan->bukti), 404);

        return $disk->download($pengajuan->bukti, null, ['Cache-Control' => 'private, no-store']);
    }

    public function putuskan(Request $request, int $id, SaldoUangSaku $saldo, BuktiTransferTerverifikasi $bukti)
    {
        $data = $request->validate([
            'aksi' => ['required', 'in:setujui,tolak'],
            'mutasi_sesuai' => ['exclude_unless:aksi,setujui', 'required', 'accepted'],
            'catatan' => ['required_if:aksi,tolak', 'nullable', 'string', 'max:255'],
        ]);
        $akun = $request->user('bendahara');
        $unit = DB::transaction(function () use ($request, $id, $saldo, $akun, $data, $bukti) {
            $pengajuan = $this->pengajuan($request)->whereKey($id)->lockForUpdate()->firstOrFail();
            abort_unless($pengajuan->status === 'menunggu', 409);
            $rekening = UangSakuRekening::lockForUpdate()->findOrFail($pengajuan->uang_saku_rekening_id);
            $disetujui = $data['aksi'] === 'setujui';
            abort_if($disetujui && !$rekening->siswa_id, 409);
            if ($disetujui) {
                $bukti->catat($pengajuan->bukti);
            }
            $mutasi = $disetujui ? $saldo->catat($rekening, $akun, [
                'request_id' => (string) Str::uuid(), 'jenis' => 'masuk', 'nominal' => $pengajuan->nominal,
                'keterangan' => 'Isi saldo dari transfer terverifikasi',
            ]) : null;
            $pengajuan->update([
                'status' => $disetujui ? 'disetujui' : 'ditolak', 'uang_saku_mutasi_id' => $mutasi?->id,
                'bendahara_account_id' => $akun->id, 'catatan' => $data['catatan'] ?? null,
            ]);

            return $rekening->departemen_id;
        }, 3);

        return redirect()->route('bendahara.uang-saku', ['departemen_id' => $unit])->with('success', 'Pengajuan uang saku diproses.');
    }

    private function siswaInstansi(string $departemenId): Builder
    {
        return Siswa::where(fn (Builder $query) => $query
            ->whereHas('kelas', fn (Builder $kelas) => $kelas->where('departemen_id', $departemenId))
            ->orWhereIn('siswa.id', UangSakuRekening::where('departemen_id', $departemenId)->select('siswa_id')));
    }

    private function pengajuan(Request $request): Builder
    {
        return UangSakuPengajuan::whereHas('rekening', fn (Builder $query) => $query
            ->whereIn('departemen_id', $request->user('bendahara')->instansiAktif()->select('departemen.id')));
    }
}
