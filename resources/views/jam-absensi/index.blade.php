@extends('layouts.app')

@section('title', 'Jam Absensi')

@section('content')
<div class="mx-auto max-w-7xl space-y-5" x-data="{
    selectedTarget: @js($selectedTarget),
    matrix: @js($matrix),
    targets: @js($allTargets),
    
    // Modal Tambah State
    modalTambah: false,
    target_id: @js($fixedTarget ?? 'guru'),
    hari: 'Senin',
    jam_mulai: '06:00',
    jam_terlambat: '07:00',
    jam_pulang: '14:00',
    showCopyDep: false,
    copyDepartemens: [],

    // Modal Edit State
    modalEdit: false,
    editId: '',
    editHari: '',
    editTargetNama: '',
    editMulai: '06:00',
    editTerlambat: '07:00',
    editPulang: '14:00',

    openTambahForDay(targetKey, day) {
        this.target_id = targetKey;
        this.hari = day;
        this.modalTambah = true;
    },

    openEdit(item, targetName) {
        if (this.selectedTarget.startsWith('dep_') && item.tipe === 'guru') {
            this.jam_mulai = item.jam_mulai.substring(0, 5);
            this.jam_terlambat = item.jam_terlambat.substring(0, 5);
            this.jam_pulang = item.jam_pulang.substring(0, 5);
            this.openTambahForDay(this.selectedTarget, item.hari);
            return;
        }
        this.editId = item.id;
        this.editHari = item.hari;
        this.editTargetNama = targetName;
        this.editMulai = item.jam_mulai.substring(0, 5);
        this.editTerlambat = item.jam_terlambat.substring(0, 5);
        this.editPulang = item.jam_pulang.substring(0, 5);
        this.modalEdit = true;
    },

    getSelectedTargetName() {
        let t = this.targets.find(x => x.id === this.selectedTarget);
        return t ? t.nama : '';
    }
}">

    <header class="flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-blue-950 p-5 text-white sm:p-7">
        <div class="flex items-start gap-4">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-blue-800 text-xl" aria-hidden="true"><i class="ti ti-clock"></i></span>
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight">Jam Absensi</h1>
                <p class="mt-1 text-sm text-blue-100">Atur jam masuk, batas terlambat, dan jam pulang untuk setiap hari.</p>
            </div>
        </div>
        <button type="button" @click="target_id = selectedTarget || target_id; modalTambah = true"
            class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-white px-4 text-sm font-bold text-blue-950 hover:bg-blue-50">
            <i class="ti ti-plus" aria-hidden="true"></i> Atur Jam
        </button>
    </header>

    @if(session('success'))
    <div class="p-3.5 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 rounded-[7px] flex items-start gap-2.5 text-xs">
        <i class="ti ti-circle-check text-base text-emerald-500 shrink-0"></i>
        <p class="font-medium">{{ session('success') }}</p>
    </div>
    @endif

    @if(session('error'))
    <div class="p-3.5 bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300 rounded-[7px] flex items-start gap-2.5 text-xs">
        <i class="ti ti-alert-triangle text-base text-rose-500 shrink-0"></i>
        <p class="font-medium">{{ session('error') }}</p>
    </div>
    @endif

    @include('jam-absensi.jadwal')
    @include('jam-absensi.modals')
</div>
@endsection
