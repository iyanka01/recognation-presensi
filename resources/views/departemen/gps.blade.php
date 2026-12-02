@extends('layouts.app')

@section('title', 'GPS Cabang')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
@endpush

@section('content')
<div class="max-w-2xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <h2 class="text-xl font-bold text-slate-800">GPS Cabang</h2>
    <p class="mt-1 text-sm text-slate-600">{{ $departemen->nama_departemen }}</p>
    <p class="mt-3 text-sm text-slate-600">Isi kedua koordinat untuk memakai lokasi cabang. Radius standar 100 meter. Kosongkan ketiga kolom untuk mengikuti GPS pusat.</p>

    <div id="gps-cabang-peta" class="relative isolate mt-4 rounded-lg border border-slate-200 bg-slate-50"
         style="height: 20rem" role="region" aria-label="Peta lokasi GPS cabang" aria-describedby="gps-cabang-petunjuk"></div>
    <p id="gps-cabang-petunjuk" class="mt-2 text-sm text-slate-600" role="status">Klik peta atau geser penanda untuk mengisi koordinat. Lingkaran menunjukkan radius presensi.</p>

    <form method="POST" action="{{ route('gps-cabang.update') }}" class="mt-5 space-y-4">
        @csrf
        @method('PUT')

        @foreach (['latitude' => 'Latitude', 'longitude' => 'Longitude', 'radius_meter' => 'Radius (meter)'] as $field => $label)
            <div>
                <label for="{{ $field }}" class="block text-sm font-semibold text-slate-700">{{ $label }}</label>
                <input id="{{ $field }}" name="{{ $field }}" type="number"
                       @if ($field === 'radius_meter') min="10" max="10000" step="1"
                       @elseif ($field === 'latitude') min="-90" max="90" step="any"
                       @else min="-180" max="180" step="any" @endif
                       value="{{ old($field, $departemen->$field) }}"
                       class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                @error($field)
                    <p class="mt-1 text-sm text-rose-700">{{ $message }}</p>
                @enderror
            </div>
        @endforeach

        <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Simpan GPS</button>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
(() => {
    const mapElement = document.getElementById('gps-cabang-peta');
    const hint = document.getElementById('gps-cabang-petunjuk');
    if (!window.L) {
        mapElement.hidden = true;
        hint.textContent = 'Peta gagal dimuat. Koordinat tetap bisa diisi manual.';
        return;
    }

    const latitude = document.getElementById('latitude');
    const longitude = document.getElementById('longitude');
    const radius = document.getElementById('radius_meter');
    const map = L.map(mapElement).setView([-2.5, 118], 5);
    const tiles = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    }).addTo(map);
    tiles.on('tileerror', () => {
        hint.textContent = 'Sebagian peta gagal dimuat. Koordinat tetap bisa diisi manual.';
    });

    let marker;
    let circle;

    function selectPoint(point) {
        latitude.value = point.lat.toFixed(7);
        longitude.value = point.wrap().lng.toFixed(7);
        refreshPoint();
    }

    function refreshPoint(center = false) {
        if (!latitude.value || !longitude.value || !latitude.validity.valid || !longitude.validity.valid) {
            if (marker) {
                marker.remove();
                circle.remove();
                marker = circle = null;
            }
            return;
        }

        const point = [latitude.valueAsNumber, longitude.valueAsNumber];
        if (!marker) {
            marker = L.marker(point, { draggable: true, title: 'Titik GPS cabang' }).addTo(map);
            marker.on('dragend', () => selectPoint(marker.getLatLng()));
            circle = L.circle(point, { interactive: false }).addTo(map);
        }

        marker.setLatLng(point);
        circle.setLatLng(point).setRadius(radius.value && radius.validity.valid ? radius.valueAsNumber : 100);
        if (center) {
            map.fitBounds(circle.getBounds(), { maxZoom: 17, padding: [24, 24] });
        }
    }

    map.on('click', event => selectPoint(event.latlng));
    latitude.addEventListener('change', () => refreshPoint(true));
    longitude.addEventListener('change', () => refreshPoint(true));
    radius.addEventListener('input', () => refreshPoint());
    refreshPoint(true);
})();
</script>
@endpush
