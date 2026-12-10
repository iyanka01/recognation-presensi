<x-portal.profil :nama="$siswa->nama_lengkap" :foto="$siswa->foto_siswa"
    :instansi="$siswa->kelas?->departemen?->nama_departemen">
    <span>NIS {{ $siswa->nis }}</span>
    @if($siswa->kelas)<span>Kelas {{ $siswa->kelas->nama_rombel }}</span>@endif
    <x-slot:aksi>
        <form action="{{ route('siswa.foto.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="file" name="foto_siswa" id="input-foto" accept="image/*" onchange="this.form.submit()" class="sr-only">
            <label for="input-foto" class="portal-profil-tombol">Ganti foto</label>
        </form>
    </x-slot:aksi>
</x-portal.profil>
