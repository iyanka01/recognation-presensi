<x-portal.profil :nama="$siswa->nama_lengkap" :foto="$siswa->foto_siswa"
    :instansi="$siswa->kelas?->departemen?->nama_departemen">
    <span>NIS {{ $siswa->nis }}</span>
    @if($siswa->kelas)<span>Kelas {{ $siswa->kelas->nama_rombel }}</span>@endif
    <x-slot:aksi>
        <a href="{{ route('siswa.keuangan.uang-saku') }}" class="portal-instansi">Uang Saku <strong>Rp{{ number_format($saldoUangSaku, 0, ',', '.') }}</strong></a>
    </x-slot:aksi>
</x-portal.profil>
