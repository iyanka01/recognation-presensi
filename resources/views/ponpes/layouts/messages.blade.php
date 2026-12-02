@if (session('success'))
    <p class="notice" role="status">{{ session('success') }}</p>
@endif
@if (session('error'))
    <p class="error" role="alert">{{ session('error') }}</p>
@endif
@if ($errors->any())
    <ul class="error" role="alert">
        @foreach ($errors->all() as $message)
            <li>{{ $message }}</li>
        @endforeach
    </ul>
@endif
