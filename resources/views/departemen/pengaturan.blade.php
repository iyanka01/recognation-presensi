@extends('layouts.app')
@section('title', 'Pengaturan Departemen')
@section('content')
    <section class="unit-settings">
        <header class="unit-banner">
            <h1 class="text-2xl font-bold">Pengaturan Departemen</h1>
            <p>{{ $departemen->nama_departemen }}</p>
        </header>
        <aside class="unit-head">
            <h2 class="font-semibold">Kepala sekolah</h2>
            <p>{{ $departemen->kepalaSekolah?->nama_lengkap ?? 'Belum ditetapkan oleh admin utama.' }}</p>
            @if($departemen->kepalaSekolah?->nip)<p>NRY/NIP {{ $departemen->kepalaSekolah->nip }}</p>@endif
            <small>Penandatangan laporan mengikuti penetapan kepala sekolah di admin utama.</small>
        </aside>
        <form method="POST" enctype="multipart/form-data" action="{{ route('pengaturan-departemen.update') }}"
              class="unit-editor">
            @csrf
            @method('PUT')
            <h2 class="text-lg font-bold">Logo dan kop surat</h2>
            <div class="unit-upload">
                <div class="unit-logo">
                    @if($departemen->logo)
                        <img src="{{ asset('storage/'.$departemen->logo) }}" alt="Logo sekolah tersimpan">
                    @else
                        <i class="ti ti-photo" aria-hidden="true"></i>
                    @endif
                </div>
                <div class="unit-upload-controls">
                    <label for="unit-logo-file" class="block text-sm font-semibold">Logo sekolah</label>
                    <small id="unit-logo-hint">PNG, JPEG, atau WebP · Maks. 2 MB</small>
                    <input id="unit-logo-file" type="file" name="logo" accept="image/jpeg,image/png,image/webp"
                           aria-describedby="unit-logo-hint @error('logo') unit-logo-error @enderror"
                           @error('logo') aria-invalid="true" @enderror>
                    @error('logo')<p id="unit-logo-error" class="text-red-700">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="unit-fields">
            @foreach (['yayasan_kop' => ['Nama yayasan', $pengaturan?->nama_yayasan, 255],
                       'nama_kop' => ['Nama sekolah pada kop', $departemen->nama_departemen, 255],
                       'alamat' => ['Alamat sekolah', $pengaturan?->alamat, 2000],
                       'no_telp' => ['Telepon sekolah', $pengaturan?->no_telp, 50],
                       'website_kop' => ['Website', $pengaturan?->website, 200],
                       'tempat_tanda_tangan' => ['Tempat tanda tangan laporan siswa', 'Contoh: Bandung Barat', 100]] as $field => [$label, $fallback, $limit])
                <div><label class="block text-sm font-semibold">{{ $label }}
                    <input name="{{ $field }}" value="{{ old($field, $departemen->$field) }}" maxlength="{{ $limit }}"
                           placeholder="{{ $fallback }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                </label>
                @error($field)<p class="text-red-700">{{ $message }}</p>@enderror</div>
            @endforeach
            </div>
            <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white">Simpan pengaturan</button>
        </form>
        <section class="unit-preview">
            <h2 class="mb-4 font-semibold">Pratinjau kop tersimpan</h2>
            @include('components.kop-surat', ['activeDepartemen' => $departemen])
        </section>
    </section>
@endsection

@push('styles')
<style>
.unit-settings { display:grid; grid-template-columns:minmax(0,1.3fr) minmax(17rem,1fr); grid-template-areas:"banner banner" "editor head" "editor preview"; grid-template-rows:auto auto 1fr; gap:1rem; align-items:start; }
.unit-banner { grid-area:banner; padding:clamp(1.3rem,3vw,2.4rem); background:linear-gradient(110deg,#123f38,#246653); border-radius:1rem; color:white; }
.unit-banner p { margin-top:.4rem; color:#deeee4; }
.unit-editor,.unit-head,.unit-preview { padding:clamp(1rem,2vw,1.6rem); border:1px solid #d2dfd6; border-radius:1rem; background:white; color:#243d32; min-width:0; }
.unit-head { grid-area:head; border-top:3px solid #4e8668; }
.unit-head h2 { font-size:.9rem; color:#51695c; }
.unit-head p:first-of-type { font-size:1.2rem; font-weight:700; margin:.5rem 0; }
.unit-head small { display:block; margin-top:.65rem; }
.unit-editor { grid-area:editor; display:grid; gap:1.2rem; }
.unit-upload { display:flex; align-items:flex-start; flex-wrap:wrap; gap:1rem; padding:1rem; border:1px solid #d9e6dd; border-radius:.8rem; background:#f4f8f5; }
.unit-logo { display:grid; place-items:center; width:4.25rem; height:4.25rem; flex:none; padding:.55rem; border:1px solid #d9e6dd; border-radius:.65rem; background:white; color:#506e5e; font-size:1.5rem; }
.unit-logo img { width:100%; height:100%; object-fit:contain; }
.unit-upload-controls { flex:1 1 11rem; min-width:0; }
.unit-upload-controls small { display:block; margin-top:.2rem; color:#50665a; }
.unit-upload input { display:block; width:100%; min-width:0; margin-top:.65rem; font-size:.8rem; color:#41564a; }
.unit-upload input::file-selector-button { margin-inline-end:.55rem; padding:.55rem .7rem; border:1px solid #9abfac; border-radius:.45rem; background:#fff; color:#195c48; font-weight:600; cursor:pointer; }
.unit-upload input::file-selector-button:hover { background:#e0efe5; }
.unit-fields { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:1rem; }
.unit-fields > div:nth-child(3) { grid-column:1/-1; }
.unit-editor button { justify-self:start; background:#195c48; }
.unit-editor button:hover { background:#124a39; }
.unit-preview { grid-area:preview; overflow-x:auto; }
.unit-preview .kop-container { min-width:24rem; }
@media(max-width:1100px){ .unit-settings { grid-template-columns:minmax(0,1fr); grid-template-areas:"banner" "head" "editor" "preview"; grid-template-rows:auto; } }
@media(max-width:560px){ .unit-fields { grid-template-columns:minmax(0,1fr); } }
</style>
@endpush
