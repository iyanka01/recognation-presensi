<div class="pt-3" x-data="{ terbuka: @js(request()->routeIs('pelanggaran.*')) }">
    <button type="button" @click="terbuka = !terbuka" :aria-expanded="terbuka" aria-controls="nav-pelanggaran"
        class="nav-item flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left">
        <i class="ti ti-alert-circle shrink-0 text-lg" aria-hidden="true"></i>
        <span x-show="sidebarOpen" class="flex-1 text-sm font-semibold">Pelanggaran Siswa</span>
        <i x-show="sidebarOpen" class="ti ti-chevron-down" aria-hidden="true"></i>
    </button>
    <div id="nav-pelanggaran" x-show="terbuka && sidebarOpen" class="space-y-1 pl-5">
        @foreach([
            ['Kategori Pelanggaran', 'pelanggaran.master', 'kategori'],
            ['Bentuk Pelanggaran', 'pelanggaran.master', 'bentuk'],
            ['Pelanggaran Siswa', 'pelanggaran.catatan', 'siswa'],
            ['Laporan Pelanggaran', 'pelanggaran.laporan', null],
            ['Sanksi Pelanggaran', 'pelanggaran.catatan', 'sanksi'],
        ] as [$label, $rute, $modul])
            @php($aktif = request()->routeIs($rute) && request()->route('modul') === $modul)
            <a href="{{ route($rute, $modul ? ['modul' => $modul] : []) }}"
                @if($aktif) aria-current="page" @endif
                class="nav-item block rounded-lg px-3 py-2 text-sm {{ $aktif ? 'nav-active' : '' }}">{{ $label }}</a>
        @endforeach
    </div>
</div>
