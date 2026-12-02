<?php

namespace App\Http\Controllers\Ponpes\Mapel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MapelController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->validate(['cari' => 'nullable|string|max:150'])['cari'] ?? '';
        $mapel = DB::table('ponpes_mapel')->orderBy('nama')->get(['id', 'nama']);
        $hasil = $cari === '' ? $mapel : $mapel->filter(
            fn ($item) => mb_stripos($item->nama, $cari) !== false
        );

        return view('ponpes.mapel.index', compact('mapel', 'hasil', 'cari'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['nama' => 'required|string|max:150|unique:ponpes_mapel']);
        DB::table('ponpes_mapel')->insert($data + ['created_at' => now(), 'updated_at' => now()]);

        return back()->with('success', 'Mapel atau kegiatan ditambahkan.');
    }

    public function update(Request $request, int $mapel)
    {
        abort_unless(DB::table('ponpes_mapel')->where('id', $mapel)->exists(), 404);
        $data = $request->validate(['nama' => 'required|string|max:150|unique:ponpes_mapel,nama,'.$mapel]);
        DB::table('ponpes_mapel')->where('id', $mapel)->update($data + ['updated_at' => now()]);

        return back()->with('success', 'Mapel atau kegiatan diperbarui.');
    }
}
