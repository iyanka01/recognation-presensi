<div class="guru-akun-menu">
    <details id="edit-profil" @if($errors->hasAny(['tempat_lahir', 'tanggal_lahir', 'no_hp'])) open @endif>
        <summary>
            <span><strong>Profil Saya</strong><small>Ubah data pribadi dan kontak</small></span>
        </summary>
        @include('guru.akun.profil')
    </details>
    <details id="edit-kata-sandi" @if(request()->query('bagian') === 'kata-sandi' || $errors->hasAny(['current_password', 'password', 'password_confirmation'])) open @endif>
        <summary>
            <span><strong>Ubah Kata Sandi</strong><small>Kelola kata sandi akun guru</small></span>
        </summary>
        @include('guru.akun.kata-sandi')
    </details>
</div>
