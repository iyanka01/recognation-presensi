<x-portal.profil :nama="$guru->nama_lengkap" :foto="$guru->foto_guru">
    <span>{{ $guru->jabatan ?: 'Guru' }}</span>
    <span>NRY/NIP {{ $guru->nip ?: '—' }}</span>
    <span>{{ $guru->face_descriptor ? 'Wajah terdaftar' : 'Wajah belum terdaftar' }}</span>
    <x-slot:aksi>
        <form id="form-foto-guru" action="{{ route('guru.akun.foto') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="file" name="foto_guru" id="input-foto-guru" accept="image/jpeg,image/png,image/webp" hidden>
            <button class="portal-profil-tombol" type="button" id="pilih-foto-guru">Ganti foto</button>
        </form>
    </x-slot:aksi>
</x-portal.profil>
