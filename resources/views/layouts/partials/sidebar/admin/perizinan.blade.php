<div x-data="{ open: @js(request()->routeIs('izin.index')) }" class="space-y-0.5">
    <button type="button" @click="if (!sidebarOpen) { sidebarOpen = true; open = true } else { open = !open }"
        :aria-expanded="open && sidebarOpen" aria-controls="submenu-perizinan" aria-label="Perizinan"
        class="nav-item flex w-full items-center gap-3 rounded-[7px] px-3 py-2.5">
        <i class="ti ti-file-text shrink-0 text-lg" aria-hidden="true"></i>
        <span x-show="sidebarOpen" class="text-sm font-semibold">Perizinan</span>
        <i x-show="sidebarOpen" class="ti ti-chevron-down ml-auto text-xs" :class="open && 'rotate-180'" aria-hidden="true"></i>
    </button>
    <div id="submenu-perizinan" x-show="open && sidebarOpen" class="ml-4 space-y-0.5 border-l-2 border-slate-200 pl-3.5 dark:border-slate-800">
        @foreach(['siswa' => ['Siswa', 'ti-school'], 'pegawai' => ['Pegawai', 'ti-users']] as $tipeIzin => [$labelIzin, $ikonIzin])
            @php($aktifIzin = request()->routeIs('izin.index') && request()->query('tipe') === $tipeIzin)
            <a href="{{ route('izin.index', ['tipe' => $tipeIzin]) }}"
                @if($aktifIzin) aria-current="page" @endif
                aria-label="Perizinan {{ $labelIzin }}"
                class="nav-item flex items-center gap-2.5 rounded-[7px] px-3 py-2 text-xs {{ $aktifIzin ? 'nav-active' : '' }}">
                <i class="ti {{ $ikonIzin }} shrink-0 text-base" aria-hidden="true"></i>
                <span>{{ $labelIzin }}</span>
            </a>
        @endforeach
    </div>
</div>
