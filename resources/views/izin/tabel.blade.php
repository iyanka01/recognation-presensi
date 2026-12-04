<section aria-labelledby="judul-riwayat-izin" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
        <h2 id="judul-riwayat-izin" class="font-bold text-slate-900">Riwayat perizinan</h2>
        <span class="rounded-full bg-blue-50 px-3 py-1.5 text-sm font-bold text-blue-900">{{ $izins->count() }} catatan</span>
    </div>

    @if($izins->isEmpty())
        <div class="px-5 py-12 text-center">
            <i class="ti ti-calendar-off text-3xl text-blue-700" aria-hidden="true"></i>
            <p class="mt-2 font-bold text-slate-900">Tidak ada catatan pada tanggal ini</p>
            <p class="mt-1 text-sm text-slate-600">Pilih tanggal lain atau catat izin baru.</p>
        </div>
    @else
        @php
            $siswaById = $siswas->keyBy('id');
            $guruById = $gurus->keyBy('id');
        @endphp
        <div class="overflow-x-auto" role="region" aria-label="Tabel perizinan" tabindex="0">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-700">
                    <tr>
                        <th scope="col" class="p-3 sm:pl-5">No.</th>
                        <th scope="col" class="p-3">Nama</th>
                        <th scope="col" class="p-3">Kategori</th>
                        <th scope="col" class="p-3">Alasan dan lampiran</th>
                        <th scope="col" class="p-3">Persetujuan</th>
                        <th scope="col" class="p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($izins as $izin)
                        @php
                            $siswa = $izin->user_type === 'siswa';
                            $user = ($siswa ? $siswaById : $guruById)->get($izin->user_id);
                            $approval = $izin->status_approval ?? 'approved';
                            [$labelApproval, $warnaApproval] = match ($approval) {
                                'pending' => ['Menunggu', 'bg-amber-50 text-amber-900'],
                                'rejected' => ['Ditolak', 'bg-rose-50 text-rose-900'],
                                default => ['Disetujui', 'bg-blue-50 text-blue-900'],
                            };
                        @endphp
                        <tr class="align-top hover:bg-slate-50">
                            <td class="p-3 tabular-nums text-slate-600 sm:pl-5">{{ $loop->iteration }}</td>
                            <th scope="row" class="min-w-36 p-3 text-left font-bold text-slate-900">
                                {{ $user?->nama_lengkap ?? 'Data pengguna terhapus' }}
                                <span class="mt-1 block text-xs font-medium text-slate-600">
                                    @if($tipe === null) {{ $siswa ? 'Siswa' : 'Pegawai' }} &middot; @endif
                                    {{ $siswa ? 'NIS' : 'NRY/NIP' }} {{ ($siswa ? $user?->nis : $user?->nip) ?? '—' }}
                                </span>
                            </th>
                            <td class="whitespace-nowrap p-3"><span class="rounded-lg bg-slate-100 px-2.5 py-1.5 text-xs font-bold text-slate-800">{{ $izin->status }}</span></td>
                            <td class="min-w-44 p-3">
                                <p class="break-words text-sm text-slate-800">{{ $izin->keterangan ?: '—' }}</p>
                                @if($izin->bukti)
                                    <a href="{{ Storage::url($izin->bukti) }}" target="_blank" rel="noopener" class="mt-2 inline-flex items-center gap-1 text-xs font-bold text-blue-800 hover:underline">
                                        <i class="ti ti-paperclip" aria-hidden="true"></i> Lihat lampiran
                                    </a>
                                @endif
                                @if($izin->catatan_approval)
                                    <p class="mt-2 break-words text-xs text-slate-600">{{ $izin->catatan_approval }}</p>
                                @endif
                            </td>
                            <td class="whitespace-nowrap p-3"><span class="rounded-lg px-2.5 py-1.5 text-xs font-bold {{ $warnaApproval }}">{{ $labelApproval }}</span></td>
                            <td class="p-3">@include('izin.aksi')</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
