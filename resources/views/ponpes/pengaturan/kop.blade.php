<section class="card" id="kop-surat">
    <h2>Pengaturan Kop Surat</h2>
    <p>Logo Ponpes diambil dari Profil Ponpes. Jika nama atau alamat kop dikosongkan, laporan memakai data profil.</p>
    <form class="stack" method="POST" action="{{ route('ponpes.pengaturan.kop') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <label>Nama yayasan <input name="nama_yayasan" maxlength="150" value="{{ old('nama_yayasan', $pengaturan?->nama_yayasan) }}"></label>
        <label>Nama Ponpes pada kop <input name="nama_kop" maxlength="150" value="{{ old('nama_kop', $pengaturan?->nama_kop) }}"></label>
        <label>Alamat pada kop <textarea name="alamat_kop" maxlength="2000">{{ old('alamat_kop', $pengaturan?->alamat_kop) }}</textarea></label>
        <div class="fields">
            <label>Kota penandatanganan <input name="tempat" maxlength="100" value="{{ old('tempat', $pengaturan?->tempat) }}"></label>
            <label>Telepon <input type="tel" name="no_telp" maxlength="50" value="{{ old('no_telp', $pengaturan?->no_telp) }}"></label>
            <label>Situs web <input name="website" maxlength="200" value="{{ old('website', $pengaturan?->website) }}"></label>
        </div>
        <div class="fields">
            <label>Nama penandatangan <input name="penandatangan" maxlength="150" value="{{ old('penandatangan', $pengaturan?->penandatangan) }}"></label>
            <label>Jabatan penandatangan <input name="jabatan_penandatangan" maxlength="100" value="{{ old('jabatan_penandatangan', $pengaturan?->jabatan_penandatangan) }}"></label>
            <label>NRY/NIP penandatangan <input name="nip_penandatangan" maxlength="50" value="{{ old('nip_penandatangan', $pengaturan?->nip_penandatangan) }}"></label>
        </div>
        @if ($pengaturan?->logo_yayasan)
            <label class="kop-remove-logo"><input type="checkbox" name="hapus_logo_yayasan" value="1"> Hapus logo yayasan</label>
        @endif
        <label>Logo yayasan (PNG, JPEG, atau WebP, maksimal 2 MB) <input type="file" name="logo_yayasan" accept="image/png,image/jpeg,image/webp"></label>
        <div><button>Simpan kop surat</button></div>
    </form>

    <div class="kop-preview">
        <h3>Pratinjau kop yang tersimpan</h3>
        @include('ponpes.laporan.kop')
    </div>
</section>
