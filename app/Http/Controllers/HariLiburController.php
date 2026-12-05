<?php

namespace App\Http\Controllers;

use App\Http\Requests\HariLibur\StoreHariLiburRequest;
use App\Models\HariLibur;
use App\Models\Departemen;
use App\Services\Security\DepartemenScopeService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;

class HariLiburController extends Controller
{
    public function index()
    {
        $departemenId = DepartemenScopeService::currentDepartemenId();
        $liburs = HariLibur::with('departemen')
            ->when($departemenId, fn ($query) => $query->untukDepartemen($departemenId))
            ->orderByDesc('tanggal')->get();
        $departemens = $departemenId ? collect() : Departemen::orderBy('nama_departemen')->get();

        return view('hari-libur.index', compact('liburs', 'departemenId', 'departemens'));
    }

    public function store(StoreHariLiburRequest $request)
    {
        try {
            HariLibur::create($request->validated());
        } catch (UniqueConstraintViolationException) {
            return back()->withInput()->withErrors([
                $request->input('tipe') === 'hari' ? 'hari' : 'tanggal' => 'Libur ini sudah tersedia untuk cakupan yang dipilih.',
            ]);
        }

        return redirect()->route('hari-libur.index')->with('success', 'Hari libur berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $libur = HariLibur::when(DepartemenScopeService::currentDepartemenId(),
            fn ($query, $departemenId) => $query->where('departemen_id', $departemenId))->findOrFail($id);
        $libur->delete();

        return redirect()->route('hari-libur.index')->with('success', 'Hari libur berhasil dihapus.');
    }

    public function review(Request $request, string $id)
    {
        abort_if(DepartemenScopeService::currentDepartemenId(), 403);
        $libur = HariLibur::where('perlu_ditinjau', true)->findOrFail($id);
        $data = $request->validate(['departemen_id' => ['present', 'nullable', 'uuid', 'exists:departemen,id']]);
        $departemenId = $data['departemen_id'];
        $kolom = $libur->tipe === 'hari' ? 'hari' : 'tanggal';

        $duplikat = HariLibur::where('departemen_id', $departemenId)
            ->where($kolom, $libur->$kolom)->whereKeyNot($libur->id)->exists();
        if ($duplikat) {
            return back()->withErrors(['departemen_id' => 'Libur ini sudah tersedia untuk cakupan yang dipilih.']);
        }

        try {
            HariLibur::whereKey($libur->id)->where('perlu_ditinjau', true)
                ->update(['departemen_id' => $departemenId, 'perlu_ditinjau' => false]);
        } catch (UniqueConstraintViolationException) {
            return back()->withErrors(['departemen_id' => 'Libur ini sudah tersedia untuk cakupan yang dipilih.']);
        }

        return back()->with('success', 'Cakupan hari libur diperbarui.');
    }
}
