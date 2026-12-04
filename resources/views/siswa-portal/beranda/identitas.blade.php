<x-portal.profil :nama="$siswa->nama_lengkap" :foto="$siswa->foto_siswa">
    <span>NIS {{ $siswa->nis }}</span>
    @if($siswa->kelas)<span>Kelas {{ $siswa->kelas->nama_rombel }}</span>@endif
</x-portal.profil>
