@props(['nama', 'foto' => null])
<section class="portal-profil" aria-label="Profil akun">
    <div class="portal-avatar" aria-hidden="true">
        @if($foto)<img src="{{ Storage::url($foto) }}" alt="">
        @else {{ mb_strtoupper(mb_substr($nama, 0, 1)) }} @endif
    </div>
    <div>
        <h1>{{ $nama }}</h1>
        <div class="portal-detail">{{ $slot }}</div>
    </div>
    @isset($aksi)
        <div class="portal-profil-aksi">{{ $aksi }}</div>
    @endisset
</section>
