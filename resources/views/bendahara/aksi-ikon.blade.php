@if(isset($dialogEdit))
    <button type="button" class="aksi-ikon" data-dialog-buka="{{ $dialogEdit }}" aria-label="{{ $labelEdit }}" title="{{ $labelEdit }}">
        <img src="{{ asset('admin-assets/fonts/feather-icons/icons/edit-2.svg') }}" alt="">
    </button>
@elseif(isset($urlEdit))
    <a class="aksi-ikon" href="{{ $urlEdit }}" aria-label="{{ $labelEdit }}" title="{{ $labelEdit }}">
        <img src="{{ asset('admin-assets/fonts/feather-icons/icons/edit-2.svg') }}" alt="">
    </a>
@endif
@if(isset($urlHapus))
    <form method="POST" action="{{ $urlHapus }}" data-konfirmasi-hapus="{{ $labelHapus }}?">
        @csrf @method('DELETE')
        <input type="hidden" name="departemen_id" value="{{ $unit->id }}">
        <button type="submit" class="aksi-ikon aksi-hapus" aria-label="{{ $labelHapus }}" title="{{ $labelHapus }}">
            <img src="{{ asset('admin-assets/fonts/feather-icons/icons/trash-2.svg') }}" alt="">
        </button>
    </form>
@endif
