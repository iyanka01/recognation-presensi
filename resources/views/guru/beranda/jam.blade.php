@php($waktuJakarta = now('Asia/Jakarta')->locale('id'))
<div class="guru-beranda-jam">
    <span class="guru-jam-ikon" aria-hidden="true">
        <img src="{{ asset('admin-assets/fonts/feather-icons/icons/clock.svg') }}" alt="" width="22" height="22">
    </span>
    <div class="guru-jam-isi">
        <div class="guru-jam-waktu">
            <span id="live-clock-guru">{{ $waktuJakarta->format('H:i:s') }}</span>
            <span class="guru-jam-zona">WIB</span>
        </div>
        <time id="live-date-guru" datetime="{{ $waktuJakarta->toDateString() }}">{{ $waktuJakarta->isoFormat('dddd, D MMMM Y') }}</time>
    </div>
</div>
