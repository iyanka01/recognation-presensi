@extends('layouts.app')

@section('title', 'Manajemen Akun Admin')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/bendahara/manajemen-akun.css') }}">
@endpush

@section('content')
<div class="space-y-6" x-data="manajemenAkunApp()">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-xs">
        <div>
            <h1 class="text-xl font-extrabold text-slate-800 dark:text-slate-100">Manajemen Akun Admin</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Kelola akun Admin Pusat dan Admin Cabang / Departemen beserta hak aksesnya.</p>
        </div>
        <button type="button" @click="openCreateModal()"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-sm shadow-blue-200 transition-all cursor-pointer">
            <i class="ti ti-plus text-sm"></i>
            <span>Tambah Akun Admin</span>
        </button>
    </div>

    {{-- Error Validation --}}
    @if ($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl p-4 text-xs space-y-1">
            <p class="font-bold">Gagal menyimpan data akun:</p>
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Tabel Akun --}}
    @include('manajemen-akun.bendahara')

    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-800/60 border-b border-slate-200 dark:border-slate-800 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="px-5 py-3.5">No</th>
                        <th class="px-5 py-3.5">Nama Lengkap</th>
                        <th class="px-5 py-3.5">Username</th>
                        <th class="px-5 py-3.5">Level / Role</th>
                        <th class="px-5 py-3.5">Departemen / Cabang</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-xs text-slate-700 dark:text-slate-300">
                    @forelse($akuns as $idx => $akun)
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="px-5 py-3.5 font-semibold text-slate-400">{{ $idx + 1 }}</td>
                            <td class="px-5 py-3.5 font-bold text-slate-800 dark:text-slate-100">
                                {{ $akun->nama_lengkap }}
                                @if(auth()->guard('web')->id() === $akun->id)
                                    <span class="ml-1.5 px-2 py-0.5 text-[10px] font-bold bg-emerald-100 text-emerald-700 rounded-full">Sedang Login</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 font-mono text-slate-600 dark:text-slate-400">{{ $akun->username }}</td>
                            <td class="px-5 py-3.5">
                                @if($akun->isPusat())
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                        <i class="ti ti-shield-check text-xs"></i> Admin Pusat
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        <i class="ti ti-building text-xs"></i> Admin Departemen
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                @if($akun->isPusat())
                                    <span class="text-slate-400 italic">Semua Departemen (Pusat)</span>
                                @else
                                    <span class="font-semibold text-slate-700 dark:text-slate-200">
                                        {{ $akun->departemen ? ($akun->departemen->kode_departemen . ' - ' . $akun->departemen->nama_departemen) : '-' }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-1.5">
                                <button type="button"
                                        @click='openEditModal(@json($akun))'
                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-lg font-bold text-[11px] transition-colors cursor-pointer">
                                    <i class="ti ti-edit text-xs"></i> Edit
                                </button>
                                @if(auth()->guard('web')->id() !== $akun->id)
                                    <form action="{{ route('manajemen-akun.destroy', $akun->id) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Yakin ingin menghapus akun {{ addslashes($akun->nama_lengkap) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-lg font-bold text-[11px] transition-colors cursor-pointer">
                                            <i class="ti ti-trash text-xs"></i> Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-slate-400">Belum ada data akun admin.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Tambah / Edit Akun --}}
    <div x-show="modalOpen" style="display: none;"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs">
        <div @click.away="modalOpen = false"
             class="bg-white dark:bg-slate-900 rounded-2xl w-full max-w-md shadow-2xl border border-slate-200 dark:border-slate-800 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                <h3 class="font-extrabold text-sm text-slate-800 dark:text-slate-100" x-text="isEdit ? 'Edit Akun Admin' : 'Tambah Akun Admin'"></h3>
                <button type="button" @click="modalOpen = false" class="text-slate-400 hover:text-slate-600">
                    <i class="ti ti-x text-lg"></i>
                </button>
            </div>

            <form :action="formAction" method="POST" class="p-6 space-y-4 text-xs">
                @csrf
                <template x-if="isEdit">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" x-model="form.nama_lengkap" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Username Login</label>
                    <input type="text" name="username" x-model="form.username" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Level / Role</label>
                    <select name="role" x-model="form.role" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="pusat">Admin Pusat (Akses Penuh)</option>
                        <option value="departemen">Admin Departemen / Cabang</option>
                    </select>
                </div>

                <div x-show="form.role === 'departemen'" x-transition>
                    <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Departemen / Cabang</label>
                    <select name="departemen_id" x-model="form.departemen_id" :required="form.role === 'departemen'"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="">-- Pilih Departemen --</option>
                        @foreach($departemens as $dep)
                            <option value="{{ $dep->id }}">{{ $dep->kode_departemen }} - {{ $dep->nama_departemen }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">
                        Password <span x-show="isEdit" class="text-slate-400 font-normal">(Kosongkan jika tidak diubah)</span>
                    </label>
                    <input type="password" name="password" :required="!isEdit" minlength="8" placeholder="Minimal 8 karakter"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" :required="!isEdit" minlength="8" placeholder="Ulangi password"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="modalOpen = false"
                            class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">Batal</button>
                    <button type="submit"
                            class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function manajemenAkunApp() {
    return {
        modalOpen: false,
        isEdit: false,
        formAction: '{{ route("manajemen-akun.store") }}',
        form: {
            nama_lengkap: '',
            username: '',
            role: 'departemen',
            departemen_id: ''
        },
        openCreateModal() {
            this.isEdit = false;
            this.formAction = '{{ route("manajemen-akun.store") }}';
            this.form = { nama_lengkap: '', username: '', role: 'departemen', departemen_id: '' };
            this.modalOpen = true;
        },
        openEditModal(akun) {
            this.isEdit = true;
            this.formAction = '{{ url("manajemen-akun") }}/' + akun.id;
            this.form = {
                nama_lengkap: akun.nama_lengkap,
                username: akun.username,
                role: akun.role === 'departemen' ? 'departemen' : 'pusat',
                departemen_id: akun.departemen_id || ''
            };
            this.modalOpen = true;
        }
    };
}
</script>
@endsection
