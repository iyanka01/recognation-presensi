@extends('layouts.app')

@section('title', 'Mata Pelajaran')

@section('content')
<div class="mx-auto max-w-7xl space-y-5">

    <x-admin.page-header judul="Mata Pelajaran" deskripsi="Kelola kode mata pelajaran dan lihat penggunaannya di jadwal." ikon="ti-book">
        <button type="button" onclick="document.getElementById('modal-tambah').classList.remove('hidden')" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-white px-4 text-sm font-bold text-blue-950 hover:bg-blue-50">
            <i class="ti ti-plus" aria-hidden="true"></i> Tambah Mata Pelajaran
        </button>
    </x-admin.page-header>

    @include('mapel.tabel')

    @push('modals')
    <!-- Modal Tambah -->
    <div id="modal-tambah" class="fixed inset-0 z-[100] overflow-y-auto hidden">
        <div class="flex min-h-screen items-center justify-center px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="document.getElementById('modal-tambah').classList.add('hidden')"></div>
            <span class="hidden sm:inline-block sm:h-screen sm:align-middle" aria-hidden="true">&#8203;</span>

            <div class="inline-block transform overflow-hidden rounded-2xl bg-white text-left align-bottom shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:align-middle w-full relative z-10">
                <div class="bg-white px-6 pt-6 pb-6 border-b border-slate-100">
                    <h3 class="text-xl font-bold text-slate-800">Tambah Mata Pelajaran</h3>
                </div>

                <form action="{{ route('mapel.store') }}" method="POST">
                    @csrf
                    <div class="px-6 py-6 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Kode Mapel</label>
                            <input type="text" name="kode_mapel" placeholder="Misal: MAT, IND, IPA" required maxlength="20" class="w-full px-4 py-2.5 bg-slate-50 border border-sky-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-sky-400/30 focus:border-sky-400 transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Mata Pelajaran</label>
                            <input type="text" name="nama_mapel" placeholder="Misal: Matematika" required maxlength="100" class="w-full px-4 py-2.5 bg-slate-50 border border-sky-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-sky-400/30 focus:border-sky-400 transition-all">
                        </div>
                    </div>

                    <div class="bg-sky-50/30 px-6 py-4 flex items-center justify-end gap-3 rounded-b-2xl">
                        <button type="button" onclick="document.getElementById('modal-tambah').classList.add('hidden')" class="px-5 py-2.5 text-sm font-medium text-slate-600 hover:text-slate-800 hover:bg-slate-100 rounded-xl transition-colors">Batal</button>
                        <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-blue-800 hover:bg-blue-900 rounded-xl transition-all duration-300 hover:-translate-y-1 hover:shadow-lg shadow-sm shadow-blue-300/40">Simpan Mapel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit -->
    <div id="modal-edit" class="fixed inset-0 z-[100] overflow-y-auto hidden">
        <div class="flex min-h-screen items-center justify-center px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="document.getElementById('modal-edit').classList.add('hidden')"></div>
            <span class="hidden sm:inline-block sm:h-screen sm:align-middle" aria-hidden="true">&#8203;</span>

            <div class="inline-block transform overflow-hidden rounded-2xl bg-white text-left align-bottom shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:align-middle w-full relative z-10">
                <div class="bg-white px-6 pt-6 pb-6 border-b border-slate-100">
                    <h3 class="text-xl font-bold text-slate-800">Edit Mata Pelajaran</h3>
                </div>

                <form id="form-edit" action="" method="POST">
                    @csrf @method('PUT')
                    <div class="px-6 py-6 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Kode Mapel</label>
                            <input type="text" name="kode_mapel" id="edit-kode" required maxlength="20" class="w-full px-4 py-2.5 bg-slate-50 border border-sky-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-sky-400/30 focus:border-sky-400 transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Mata Pelajaran</label>
                            <input type="text" name="nama_mapel" id="edit-nama" required maxlength="100" class="w-full px-4 py-2.5 bg-slate-50 border border-sky-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-sky-400/30 focus:border-sky-400 transition-all">
                        </div>
                    </div>

                    <div class="bg-sky-50/30 px-6 py-4 flex items-center justify-end gap-3 rounded-b-2xl">
                        <button type="button" onclick="document.getElementById('modal-edit').classList.add('hidden')" class="px-5 py-2.5 text-sm font-medium text-slate-600 hover:text-slate-800 hover:bg-slate-100 rounded-xl transition-colors">Batal</button>
                        <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-sky-600 hover:bg-sky-700 rounded-xl transition-all duration-300 hover:-translate-y-1 hover:shadow-lg shadow-sm shadow-sky-300/40">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endpush

    <script>
        function openEdit(id, kode, nama) {
            const form = document.getElementById('form-edit');
            form.action = '{{ url('mapel') }}/' + id;
            document.getElementById('edit-kode').value = kode;
            document.getElementById('edit-nama').value = nama;
            document.getElementById('modal-edit').classList.remove('hidden');
        }
    </script>
</div>
@endsection
