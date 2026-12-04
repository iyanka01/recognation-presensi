@extends('layouts.app')

@section('title', 'Data Jabatan')

@section('content')
<div class="mx-auto max-w-7xl space-y-5" x-data="{
    openModal: false,
    isEdit: false,
    editData: {
        id: '',
        nama_jabatan: '',
        kategori: 'guru',
        urutan: 0,
        keterangan: ''
    },
    openCreate() {
        this.isEdit = false;
        this.editData = {
            id: '',
            nama_jabatan: '',
            kategori: 'guru',
            urutan: 0,
            keterangan: ''
        };
        this.openModal = true;
    },
    openEdit(item) {
        this.isEdit = true;
        this.editData = {
            id: item.id,
            nama_jabatan: item.nama_jabatan,
            kategori: item.kategori,
            urutan: item.urutan || 0,
            keterangan: item.keterangan || ''
        };
        this.openModal = true;
    }
}">

    <x-admin.page-header judul="Data Jabatan" deskripsi="Kelola jabatan untuk guru dan tenaga kependidikan." ikon="ti-briefcase">
        <button type="button" @click="openCreate()" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-white px-4 text-sm font-bold text-blue-950 hover:bg-blue-50">
            <i class="ti ti-plus" aria-hidden="true"></i> Tambah Jabatan
        </button>
    </x-admin.page-header>

    <!-- Alert Success / Error -->
    @if(session('success'))
    <div class="p-3.5 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-xs font-semibold flex items-center gap-2">
        <i class="ti ti-check text-base"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif
    @if(session('error'))
    <div class="p-3.5 bg-rose-50 border border-rose-200 rounded-xl text-rose-800 text-xs font-semibold flex items-center gap-2">
        <i class="ti ti-alert-circle text-base"></i>
        <span>{{ session('error') }}</span>
    </div>
    @endif

    @include('jabatan.tabel')

    <!-- Modal Form (Tambah / Edit) -->
    <div x-show="openModal" 
         class="fixed inset-0 z-50 overflow-y-auto" 
         style="display: none;"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs" @click="openModal = false"></div>

            <div class="relative bg-white rounded-2xl shadow-xl border border-slate-200 max-w-md w-full overflow-hidden"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">
                
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/70">
                    <h3 class="font-bold text-slate-800 text-sm" x-text="isEdit ? 'Edit Jabatan' : 'Tambah Jabatan Baru'"></h3>
                    <button type="button" @click="openModal = false" class="text-slate-400 hover:text-slate-600">
                        <i class="ti ti-x text-base"></i>
                    </button>
                </div>

                <form :action="isEdit ? '{{ url('admin/jabatan') }}/' + editData.id : '{{ route('jabatan.store') }}'" method="POST" class="p-5 space-y-4">
                    @csrf
                    <template x-if="isEdit">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Nama Jabatan <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama_jabatan" x-model="editData.nama_jabatan" required placeholder="Contoh: Guru Mata Pelajaran, Tata Usaha" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Kategori Pegawai <span class="text-rose-500">*</span></label>
                        <select name="kategori" x-model="editData.kategori" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                            <option value="guru">Pendidik (Guru)</option>
                            <option value="staff">Tenaga Kependidikan (Staff)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Urutan Tampilan</label>
                        <input type="number" name="urutan" x-model="editData.urutan" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Keterangan (Opsional)</label>
                        <textarea name="keterangan" x-model="editData.keterangan" rows="2" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500" placeholder="Deskripsi tugas atau peruntukan jabatan..."></textarea>
                    </div>

                    <div class="pt-2 flex justify-end gap-2 border-t border-slate-100">
                        <button type="button" @click="openModal = false" class="px-4 py-2 border border-slate-200 text-slate-600 font-semibold text-xs rounded-xl hover:bg-slate-50">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-sm">
                            Simpan Jabatan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
