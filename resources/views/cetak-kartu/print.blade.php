<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ ($preview ?? false) ? 'Pratinjau '.$template->nama : 'Cetak Kartu ID' }}</title>
    <link rel="stylesheet" href="{{ asset('assets/cetak-kartu/print.css') }}">
    @unless($preview ?? false)
        <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js" defer></script>
        @vite('resources/js/cetak-kartu.js')
    @endunless
</head>
<body>
    <header class="print-toolbar">
        <h1>{{ ($preview ?? false) ? 'Pratinjau · '.$template->nama : ($template->nama ?? 'Cetak Kartu ID') }}</h1>
        @unless($preview ?? false)
            <div class="print-actions">
                <button type="button" id="unduh-kartu" data-zip="{{ ($unduhZip ?? false) ? '1' : '0' }}" disabled>
                    {{ ($unduhZip ?? false) ? 'Unduh ZIP' : 'Unduh PNG' }}
                </button>
                <button type="button" id="cetak-sekarang" disabled>Cetak Sekarang</button>
            </div>
            <p id="status-cetak" role="status" hidden></p>
        @endunless
    </header>
    <main class="cards-container">
        @foreach($users as $user)
            @include('cetak-kartu.kartu')
        @endforeach
    </main>
</body>
</html>
