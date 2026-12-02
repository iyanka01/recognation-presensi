@php($profilPonpes = \Illuminate\Support\Facades\DB::table('ponpes_pengaturan')->find(1))
<aside class="sidebar">
    <div class="brand">
        @if($profilPonpes?->logo)
            <img src="{{ Storage::url($profilPonpes->logo) }}" alt="">
        @else
            <span class="brand-mark"><i class="ti ti-building-mosque" aria-hidden="true"></i></span>
        @endif
        <div><strong>Panel Ponpes</strong>
            @if($profilPonpes?->nama)<small>{{ $profilPonpes->nama }}</small>@endif
        </div>
    </div>
    <nav aria-label="Navigasi Ponpes">
        @include('ponpes.navigation.items.dashboard')
        @include('ponpes.navigation.items.data-kelas')
        @include('ponpes.navigation.items.kelas-santri')
        @include('ponpes.navigation.items.ustaz-ustazah')
        @include('ponpes.navigation.items.mapel-kegiatan')
        @include('ponpes.navigation.items.jadwal')
        @include('ponpes.navigation.items.presensi-jurnal')
        @include('ponpes.navigation.items.laporan')
        @include('ponpes.navigation.items.rekap-jam')
        @include('ponpes.navigation.items.pengaturan')
        @include('ponpes.navigation.items.akun')
    </nav>
    <form method="POST" action="{{ route('ponpes.logout') }}">
        @csrf
        <button type="submit" class="sidebar-logout"><i class="ti ti-logout" aria-hidden="true"></i> Keluar</button>
    </form>
</aside>
