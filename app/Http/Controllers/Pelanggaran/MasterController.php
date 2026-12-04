<?php

namespace App\Http\Controllers\Pelanggaran;

use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MasterController extends Controller
{
    public function index(Request $request, string $modul)
    {
        $filter = $request->validate([
            'cari' => ['nullable', 'string', 'max:150'],
            'kategori_id' => ['nullable', 'integer'],
            'edit' => ['nullable', 'integer'],
        ]);
        $tabel = $this->tabel($modul);
        $query = DB::table($tabel)->select("$tabel.*");
        if ($modul === 'bentuk') {
            $query->join('kategori_pelanggaran as kategori', 'kategori.id', '=', 'bentuk_pelanggaran.kategori_id')
                ->addSelect('kategori.nama as nama_kategori')
                ->when($filter['kategori_id'] ?? null, fn ($q, $id) => $q->where('kategori_id', $id));
        }

        if ($modul === 'kategori') {
            $query->selectSub(
                DB::table('bentuk_pelanggaran')->selectRaw('COUNT(*)')->whereColumn('kategori_id', 'kategori_pelanggaran.id'),
                'jumlah_bentuk'
            );
        }

        $view = $modul === 'kategori' ? 'pelanggaran.kategori.index' : 'pelanggaran.master.index';

        return view($view, [
            'modul' => $modul,
            'rows' => $query->when($filter['cari'] ?? null, fn ($q, $cari) => $q->where("$tabel.nama", 'like', "%$cari%"))
                ->orderBy("$tabel.nama")->paginate(20)->withQueryString(),
            'kategori' => $modul === 'bentuk' ? DB::table('kategori_pelanggaran')->orderBy('nama')->get() : collect(),
            'edit' => $request->user()->isPusat() && isset($filter['edit'])
                ? DB::table($tabel)->find($filter['edit'])
                : null,
        ]);
    }

    public function store(Request $request, string $modul)
    {
        abort_unless($request->user()->isPusat(), 403);
        $data = $this->validateMaster($request, $modul);
        DB::table($this->tabel($modul))->insert($data + ['created_at' => now(), 'updated_at' => now()]);

        return $this->kembali($modul)->with('success', 'Data berhasil ditambahkan.');
    }

    public function update(Request $request, string $modul, int $id)
    {
        abort_unless($request->user()->isPusat(), 403);
        $tabel = $this->tabel($modul);
        abort_unless(DB::table($tabel)->find($id), 404);
        DB::table($tabel)->where('id', $id)->update($this->validateMaster($request, $modul, $id) + ['updated_at' => now()]);

        return $this->kembali($modul)->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(Request $request, string $modul, int $id)
    {
        abort_unless($request->user()->isPusat(), 403);
        try {
            $deleted = DB::table($this->tabel($modul))->where('id', $id)->delete();
        } catch (QueryException $exception) {
            if ((string) $exception->getCode() !== '23000') {
                throw $exception;
            }

            return $this->kembali($modul)->with('error', 'Data masih digunakan dan tidak bisa dihapus.');
        }
        abort_unless($deleted, 404);

        return $this->kembali($modul)->with('success', 'Data berhasil dihapus.');
    }

    private function validateMaster(Request $request, string $modul, ?int $id = null): array
    {
        $unique = Rule::unique($this->tabel($modul), 'nama')->ignore($id);
        $rules = ['nama' => ['required', 'string', 'max:150', $unique]];
        if ($modul === 'bentuk') {
            $unique->where('kategori_id', $request->integer('kategori_id'));
            $rules['kategori_id'] = ['required', 'integer', 'exists:kategori_pelanggaran,id'];
            $rules['bobot'] = ['required', 'integer', 'between:0,65535'];
        }

        return $request->validate($rules, [
            'nama.required' => 'Nama wajib diisi.',
            'nama.string' => 'Nama harus berupa teks.',
            'nama.max' => 'Nama maksimal 150 karakter.',
            'nama.unique' => $modul === 'bentuk'
                ? 'Bentuk pelanggaran dengan nama ini sudah ada di kategori yang dipilih.'
                : 'Kategori pelanggaran dengan nama ini sudah ada.',
            'kategori_id.required' => 'Pilih kategori pelanggaran.',
            'kategori_id.integer' => 'Kategori pelanggaran tidak valid.',
            'kategori_id.exists' => 'Kategori pelanggaran tidak ditemukan.',
            'bobot.required' => 'Bobot pelanggaran wajib diisi.',
            'bobot.integer' => 'Bobot pelanggaran harus berupa bilangan bulat.',
            'bobot.between' => 'Bobot pelanggaran harus antara 0 dan 65.535 poin.',
        ]);
    }

    private function tabel(string $modul): string
    {
        return $modul === 'kategori' ? 'kategori_pelanggaran' : 'bentuk_pelanggaran';
    }

    private function kembali(string $modul)
    {
        return redirect()->route('pelanggaran.master', $modul);
    }
}
