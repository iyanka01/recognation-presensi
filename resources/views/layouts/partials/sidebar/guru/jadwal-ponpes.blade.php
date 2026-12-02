<a href="{{ route('absensi-mapel.index', ['mode' => 'ponpes']) }}"
   class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-[7px] {{ (request()->routeIs('guru.ponpes.*') || (request()->routeIs('absensi-mapel.index') && request()->query('mode') === 'ponpes')) ? 'nav-active' : '' }}">
    <i class="ti ti-calendar-event text-lg shrink-0" aria-hidden="true"></i>
    <span x-show="sidebarOpen" class="text-sm font-semibold">Jadwal Ponpes</span>
</a>
