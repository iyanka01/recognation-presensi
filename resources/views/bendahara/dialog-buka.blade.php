@unless($tanpaPemicu ?? false)
    <button type="button" data-dialog-buka="{{ $dialog }}" aria-haspopup="dialog" @isset($tautan) id="{{ $tautan }}" @endisset @isset($kelasPemicu) class="{{ $kelasPemicu }}" @endisset>
        @isset($ikonPemicu)<img src="{{ asset('admin-assets/fonts/feather-icons/icons/'.$ikonPemicu.'.svg') }}" alt="">@endisset
        <span>{{ $judul }}</span>
    </button>
@endunless
<dialog id="{{ $dialog }}" class="dialog-bendahara" @if($langsung ?? false) data-dialog-awal @endif aria-labelledby="{{ $dialog }}-judul" @if($errors->any() && old($kolom) !== null && (!isset($nilaiLama) || old($kolom) === $nilaiLama)) data-dialog-error @endif>
    <header class="dialog-bendahara-header">
        <h2 id="{{ $dialog }}-judul">{{ $judul }}</h2>
        <button type="button" data-dialog-tutup aria-label="Tutup formulir">×</button>
    </header>
    @if($errors->any() && old($kolom) !== null && (!isset($nilaiLama) || old($kolom) === $nilaiLama))
        <ul class="pesan-panel pesan-error" role="alert">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    @endif
