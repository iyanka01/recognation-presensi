<a href="{{ route('rekap-mapel.print-siswa', ['siswa' => $siswaCetak->id, 'kelas_id' => $filterKelas, 'mapel_id' => $filterMapel, 'departemen_id' => $filterDepartemen, 'dari' => $dari, 'sampai' => $sampai]) }}"
    target="_blank" rel="noopener" aria-label="Cetak detail kehadiran {{ $siswaCetak->nama_lengkap }}" title="Cetak detail"
    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-blue-200 text-blue-800 hover:bg-blue-50">
    <i class="ti ti-printer text-base" aria-hidden="true"></i>
</a>
