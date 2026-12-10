<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Services\Keuangan\PesanKeuangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class FormatPesanController extends Controller
{
    public function index(Request $request, PesanKeuangan $pesan)
    {
        $data = $request->validate(['departemen_id' => ['nullable', 'uuid']]);
        $instansi = $request->user('bendahara')->instansiAktif()->orderBy('nama_departemen')->get();
        $unit = isset($data['departemen_id']) ? $instansi->find($data['departemen_id']) : $instansi->first();
        abort_if(isset($data['departemen_id']) && !$unit, 404);
        $format = $unit ? $pesan->formatUntuk($unit->id) : [];

        return view('bendahara.format-pesan', compact('instansi', 'unit', 'format'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'departemen_id' => ['required', 'uuid'],
            'jenis' => ['required', Rule::in(array_keys(PesanKeuangan::FORMAT))],
            'pesan' => ['required', 'string', 'max:1000'],
        ]);
        $request->user('bendahara')->instansiAktif()->findOrFail($data['departemen_id']);
        DB::table('keuangan_format_pesans')->upsert([$data], ['departemen_id', 'jenis'], ['pesan']);

        return redirect()->route('bendahara.format-pesan', ['departemen_id' => $data['departemen_id']])
            ->with('success', 'Format pesan disimpan.');
    }
}
