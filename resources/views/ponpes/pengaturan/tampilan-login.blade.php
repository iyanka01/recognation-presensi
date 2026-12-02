<section id="tampilan-login" class="card">
    <h2>Tampilan Login</h2>
    <form class="stack" method="POST" action="{{ route('ponpes.pengaturan.login') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <label>Foto latar login
            <input id="foto-login" type="file" name="latar_login" accept="image/jpeg,image/png,image/webp" required aria-describedby="foto-login-info">
        </label>
        <small id="foto-login-info">JPEG, PNG, atau WebP, maksimal 2 MB. Pilih foto horizontal untuk hasil terbaik.</small>
        <div class="login-previews">
            @foreach (['desktop' => 'Desktop', 'mobile' => 'Ponsel'] as $mode => $label)
                <figure>
                    <figcaption>{{ $label }}</figcaption>
                    <div class="login-preview login-preview-{{ $mode }}" aria-label="Pratinjau latar {{ $label }}">
                        <div class="preview-scene"><img alt="" @if($pengaturan?->latar_login) src="{{ asset('storage/'.$pengaturan->latar_login) }}" @else hidden @endif></div>
                        <span class="preview-brand">{{ $pengaturan?->nama ?: 'Panel Ponpes' }}</span>
                        <span class="preview-form" aria-hidden="true"><b>Masuk</b><i></i><i></i></span>
                    </div>
                </figure>
            @endforeach
        </div>
        <div><button>Simpan foto latar</button></div>
    </form>
    @if($pengaturan?->latar_login)
        <form method="POST" action="{{ route('ponpes.pengaturan.login') }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="hapus_latar" value="1">
            <button class="module-remove">Hapus foto dan gunakan latar hijau</button>
        </form>
    @endif
</section>
<script>
    const fotoLogin = document.getElementById('foto-login');
    const pratinjau = document.querySelectorAll('.preview-scene img');
    const fotoTersimpan = pratinjau[0].getAttribute('src');
    let fotoSementara;
    fotoLogin.addEventListener('change', () => {
        if (fotoSementara) URL.revokeObjectURL(fotoSementara);
        const file = fotoLogin.files[0];
        const valid = !file || (file.size <= 2097152 && ['image/jpeg', 'image/png', 'image/webp'].includes(file.type));
        fotoLogin.setCustomValidity(valid ? '' : 'Pilih gambar JPEG, PNG, atau WebP maksimal 2 MB.');
        if (!valid) fotoLogin.reportValidity();
        fotoSementara = file && valid ? URL.createObjectURL(file) : null;
        for (const gambar of pratinjau) {
            const sumber = fotoSementara || fotoTersimpan;
            gambar.hidden = !sumber;
            if (sumber) gambar.src = sumber;
            else gambar.removeAttribute('src');
        }
    });
</script>
