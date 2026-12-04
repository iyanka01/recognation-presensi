<form action="{{ route('guru.logout') }}" method="POST" onsubmit="return confirm('Keluar dari akun guru?')">
    @csrf
    <button type="submit" class="guru-akun-keluar">
        <img src="{{ asset('admin-assets/fonts/feather-icons/icons/log-out.svg') }}" alt="" width="18" height="18">
        <span>Keluar dari Akun</span>
    </button>
</form>
