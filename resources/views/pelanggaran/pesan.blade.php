@if(session('success'))
    <p role="status" class="rounded-lg bg-emerald-50 p-3 text-sm text-emerald-900">{{ session('success') }}</p>
@endif
@if(session('error') || $errors->any())
    <div role="alert" class="rounded-lg bg-rose-50 p-3 text-sm text-rose-900">
        @if(session('error')) <p>{{ session('error') }}</p> @endif
        @foreach($errors->all() as $pesan)
            <p>{{ $pesan }}</p>
        @endforeach
    </div>
@endif
