<?php

namespace App\Http\Controllers;

use App\Services\Laporan\RekapJamGuruService;
use Illuminate\Http\Request;

class RekapJamGuruController extends Controller
{
    public function __construct(private RekapJamGuruService $rekapJamGuru) {}

    public function index(Request $request)
    {
        return view('rekap-jam-guru.index', $this->rekapJamGuru->getRekapData($request->query()));
    }

    public function print(Request $request)
    {
        return view('rekap-jam-guru.print', $this->rekapJamGuru->getRekapData($request->query()));
    }

    public function printDetail(Request $request, string $guru_id)
    {
        return view('rekap-jam-guru.print-detail', $this->rekapJamGuru->getDetailData($request->query(), $guru_id));
    }
}
