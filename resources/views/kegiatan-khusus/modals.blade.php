@push('modals')
    <!-- Modal Tambah Kegiatan -->
    <div id="modal-tambah" class="fixed inset-0 z-50 overflow-y-auto hidden">
        <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="closeModal('modal-tambah')"></div>
            <span class="hidden sm:inline-block sm:h-screen sm:align-middle" aria-hidden="true">&#8203;</span>

            <div class="inline-block transform overflow-hidden rounded-xl bg-white dark:bg-slate-800 text-left align-bottom shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:align-middle w-full relative z-10 border border-slate-200 dark:border-slate-700">
                <div class="bg-white dark:bg-slate-800 px-6 py-4 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100 flex items-center gap-2">
                        <i class="ti ti-calendar-plus text-blue-600 text-lg"></i>
                        Tambah Kegiatan Khusus
                    </h3>
                    <button type="button" onclick="closeModal('modal-tambah')" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                        <i class="ti ti-x text-lg"></i>
                    </button>
                </div>

                <form action="{{ route('kegiatan-khusus.store') }}" method="POST">
                    @csrf
                    <div class="px-6 py-5 space-y-3.5">
                        <div class="grid grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Kode Kegiatan</label>
                                <input type="text" name="kode_kegiatan" placeholder="Otomatis" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-medium text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                            </div>
                            <div class="col-span-2">
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Nama Kegiatan <span class="text-rose-500">*</span></label>
                                <input type="text" name="nama_kegiatan" required placeholder="Contoh: Diklat, Upacara, dll" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-medium text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Tipe Kegiatan <span class="text-rose-500">*</span></label>
                                <select name="tipe_kegiatan" id="tambah_tipe" onchange="toggleTipeKegiatan('tambah')" required class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-800 dark:text-slate-200 focus:outline-none">
                                    <option value="sekali">Sekali Saja (Insidental)</option>
                                    <option value="rutin">Rutin (Pilih Hari)</option>
                                </select>
                            </div>
                            <div id="tambah_tanggal_wrapper">
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Tanggal <span class="text-rose-500">*</span></label>
                                <input type="date" id="tambah_tanggal_input" name="tanggal" value="{{ date('Y-m-d') }}" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-medium text-slate-800 dark:text-slate-200 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Jam Mulai <span class="text-rose-500">*</span></label>
                                <input type="time" name="jam_mulai" value="07:00" required class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-medium text-slate-800 dark:text-slate-200 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Jam Selesai <span class="text-rose-500">*</span></label>
                                <input type="time" name="jam_selesai" value="12:00" required class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-medium text-slate-800 dark:text-slate-200 focus:outline-none">
                            </div>
                        </div>

                        <!-- Pilihan Hari Rutin (Checkboxes) -->
                        <div id="tambah_hari_wrapper" class="hidden p-3 rounded-xl bg-blue-50/50 dark:bg-blue-950/20 border border-blue-200/80 dark:border-blue-800/40">
                            <label class="block text-xs font-bold text-blue-900 dark:text-blue-300 mb-2">
                                <i class="ti ti-calendar-repeat text-blue-600 mr-1"></i>
                                Pilih Hari Pelaksanaan Rutin:
                            </label>
                            <div class="grid grid-cols-4 sm:grid-cols-7 gap-2">
                                @php($listHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'])
                                @foreach($listHari as $hari)
                                    <label class="flex items-center gap-1.5 text-xs text-slate-700 dark:text-slate-300 font-medium cursor-pointer">
                                        <input type="checkbox" name="hari[]" value="{{ $hari }}" class="tambah-hari-cb rounded text-blue-600 focus:ring-blue-500">
                                        <span>{{ $hari }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Mode Absen <span class="text-rose-500">*</span></label>
                                <select name="mode_absen" required class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-medium text-slate-800 dark:text-slate-200 focus:outline-none">
                                    <option value="Datang Saja">Datang Saja</option>
                                    <option value="Datang & Pulang">Datang &amp; Pulang</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Sasaran Peserta <span class="text-rose-500">*</span></label>
                                <select name="sasaran_peserta" id="tambah_sasaran" onchange="toggleKelasSelect('tambah')" required class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-medium text-slate-800 dark:text-slate-200 focus:outline-none">
                                    <option value="Semua Siswa">Semua Siswa</option>
                                    <option value="Pilih Kelas">Pilih Rombel Kelas Tertentu</option>
                                    <option value="Khusus Guru">Khusus Guru / Tendik</option>
                                    <option value="Semua">Semua (Siswa &amp; Guru)</option>
                                </select>
                            </div>
                        </div>

                        <div id="tambah_kelas_wrapper" class="hidden">
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Pilih Kelas</label>
                            <div class="grid grid-cols-2 gap-2 max-h-32 overflow-y-auto p-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl">
                                @foreach($kelasList as $kelas)
                                    <label class="flex items-center gap-2 text-xs text-slate-700 dark:text-slate-300 cursor-pointer">
                                        <input type="checkbox" name="kelas_ids[]" value="{{ $kelas->id }}" class="rounded text-blue-600">
                                        <span>Kelas {{ $kelas->tingkat }} {{ $kelas->nama_rombel }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Keterangan / Catatan</label>
                            <textarea name="keterangan" rows="2" placeholder="Catatan tambahan lokasi, dress code, dll..." class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-medium text-slate-800 dark:text-slate-200 focus:outline-none"></textarea>
                        </div>

                        <!-- Opsi Kirim Auto Notifikasi (WhatsApp & Telegram) -->
                        <div class="p-3 rounded-xl bg-emerald-50/50 dark:bg-emerald-950/20 border border-emerald-200/80 dark:border-emerald-800/40">
                            <label class="flex items-start gap-2.5 cursor-pointer">
                                <input type="checkbox" name="kirim_notifikasi" value="1" checked class="w-4 h-4 mt-0.5 rounded text-emerald-600 focus:ring-emerald-500">
                                <div class="text-xs">
                                    <span class="font-bold text-slate-800 dark:text-slate-100 flex items-center gap-1.5">
                                        <i class="ti ti-bell-ringing text-emerald-600 text-sm"></i>
                                        Kirim Auto-Notifikasi ke Orang Tua / Wali
                                    </span>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Kirim laporan kehadiran otomatis via WhatsApp (Wanesia) dan Telegram saat peserta scan kartu QR.</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="bg-slate-50 dark:bg-slate-900/50 px-6 py-3.5 border-t border-slate-200 dark:border-slate-700 flex items-center justify-end gap-2.5">
                        <button type="button" onclick="closeModal('modal-tambah')" class="px-4 py-2 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-800 rounded-xl transition-colors cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-xl transition-all shadow-sm cursor-pointer">Simpan Kegiatan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Kegiatan -->
    <div id="modal-edit" class="fixed inset-0 z-50 overflow-y-auto hidden">
        <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="closeModal('modal-edit')"></div>
            <span class="hidden sm:inline-block sm:h-screen sm:align-middle" aria-hidden="true">&#8203;</span>

            <div class="inline-block transform overflow-hidden rounded-xl bg-white dark:bg-slate-800 text-left align-bottom shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:align-middle w-full relative z-10 border border-slate-200 dark:border-slate-700">
                <div class="bg-white dark:bg-slate-800 px-6 py-4 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100 flex items-center gap-2">
                        <i class="ti ti-edit text-blue-600 text-lg"></i>
                        Edit Kegiatan Khusus
                    </h3>
                    <button type="button" onclick="closeModal('modal-edit')" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                        <i class="ti ti-x text-lg"></i>
                    </button>
                </div>

                <form id="form-edit" method="POST">
                    @csrf @method('PUT')
                    <div class="px-6 py-5 space-y-3.5">
                        <div class="grid grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Kode Kegiatan</label>
                                <input type="text" id="edit_kode" name="kode_kegiatan" required class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-medium text-slate-800 dark:text-slate-200 focus:outline-none">
                            </div>
                            <div class="col-span-2">
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Nama Kegiatan <span class="text-rose-500">*</span></label>
                                <input type="text" id="edit_nama" name="nama_kegiatan" required class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-medium text-slate-800 dark:text-slate-200 focus:outline-none">
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Tipe Kegiatan <span class="text-rose-500">*</span></label>
                                <select name="tipe_kegiatan" id="edit_tipe" onchange="toggleTipeKegiatan('edit')" required class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-800 dark:text-slate-200 focus:outline-none">
                                    <option value="sekali">Sekali Saja (Insidental)</option>
                                    <option value="rutin">Rutin (Pilih Hari)</option>
                                </select>
                            </div>
                            <div id="edit_tanggal_wrapper">
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Tanggal</label>
                                <input type="date" id="edit_tanggal" name="tanggal" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-medium text-slate-800 dark:text-slate-200 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Jam Mulai</label>
                                <input type="time" id="edit_mulai" name="jam_mulai" required class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-medium text-slate-800 dark:text-slate-200 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Jam Selesai</label>
                                <input type="time" id="edit_selesai" name="jam_selesai" required class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-medium text-slate-800 dark:text-slate-200 focus:outline-none">
                            </div>
                        </div>

                        <!-- Pilihan Hari Rutin (Checkboxes Edit) -->
                        <div id="edit_hari_wrapper" class="hidden p-3 rounded-xl bg-blue-50/50 dark:bg-blue-950/20 border border-blue-200/80 dark:border-blue-800/40">
                            <label class="block text-xs font-bold text-blue-900 dark:text-blue-300 mb-2">
                                <i class="ti ti-calendar-repeat text-blue-600 mr-1"></i>
                                Pilih Hari Pelaksanaan Rutin:
                            </label>
                            <div class="grid grid-cols-4 sm:grid-cols-7 gap-2">
                                @foreach($listHari as $hari)
                                    <label class="flex items-center gap-1.5 text-xs text-slate-700 dark:text-slate-300 font-medium cursor-pointer">
                                        <input type="checkbox" name="hari[]" value="{{ $hari }}" class="edit-hari-cb rounded text-blue-600 focus:ring-blue-500">
                                        <span>{{ $hari }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Mode Absen</label>
                                <select id="edit_mode" name="mode_absen" required class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-medium text-slate-800 dark:text-slate-200 focus:outline-none">
                                    <option value="Datang Saja">Datang Saja</option>
                                    <option value="Datang & Pulang">Datang &amp; Pulang</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Sasaran Peserta</label>
                                <select id="edit_sasaran" name="sasaran_peserta" onchange="toggleKelasSelect('edit')" required class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-medium text-slate-800 dark:text-slate-200 focus:outline-none">
                                    <option value="Semua Siswa">Semua Siswa</option>
                                    <option value="Pilih Kelas">Pilih Rombel Kelas Tertentu</option>
                                    <option value="Khusus Guru">Khusus Guru / Tendik</option>
                                    <option value="Semua">Semua (Siswa &amp; Guru)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Status Kegiatan</label>
                                <select id="edit_status" name="status" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-medium text-slate-800 dark:text-slate-200 focus:outline-none">
                                    <option value="Aktif">Aktif</option>
                                    <option value="Selesai">Selesai</option>
                                </select>
                            </div>
                        </div>

                        <div id="edit_kelas_wrapper" class="hidden">
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Pilih Kelas</label>
                            <div class="grid grid-cols-2 gap-2 max-h-32 overflow-y-auto p-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl">
                                @foreach($kelasList as $kelas)
                                    <label class="flex items-center gap-2 text-xs text-slate-700 dark:text-slate-300 cursor-pointer">
                                        <input type="checkbox" name="kelas_ids[]" value="{{ $kelas->id }}" class="edit-kelas-cb rounded text-blue-600">
                                        <span>Kelas {{ $kelas->tingkat }} {{ $kelas->nama_rombel }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Keterangan / Catatan</label>
                            <textarea id="edit_keterangan" name="keterangan" rows="2" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-medium text-slate-800 dark:text-slate-200 focus:outline-none"></textarea>
                        </div>

                        <!-- Opsi Kirim Auto Notifikasi (WhatsApp & Telegram) -->
                        <div class="p-3 rounded-xl bg-emerald-50/50 dark:bg-emerald-950/20 border border-emerald-200/80 dark:border-emerald-800/40">
                            <label class="flex items-start gap-2.5 cursor-pointer">
                                <input type="checkbox" id="edit_notifikasi" name="kirim_notifikasi" value="1" class="w-4 h-4 mt-0.5 rounded text-emerald-600 focus:ring-emerald-500">
                                <div class="text-xs">
                                    <span class="font-bold text-slate-800 dark:text-slate-100 flex items-center gap-1.5">
                                        <i class="ti ti-bell-ringing text-emerald-600 text-sm"></i>
                                        Kirim Auto-Notifikasi ke Orang Tua / Wali
                                    </span>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Kirim laporan kehadiran otomatis via WhatsApp (Wanesia) dan Telegram saat peserta scan kartu QR.</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="bg-slate-50 dark:bg-slate-900/50 px-6 py-3.5 border-t border-slate-200 dark:border-slate-700 flex items-center justify-end gap-2.5">
                        <button type="button" onclick="closeModal('modal-edit')" class="px-4 py-2 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-800 rounded-xl transition-colors cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-xl transition-all shadow-sm cursor-pointer">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endpush

    <script>
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
        }
        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
        }

        function toggleTipeKegiatan(prefix) {
            const tipe = document.getElementById(prefix + '_tipe').value;
            const hariWrap = document.getElementById(prefix + '_hari_wrapper');
            const tglWrap = document.getElementById(prefix + '_tanggal_wrapper');
            const tglInput = prefix === 'tambah'
                ? document.getElementById('tambah_tanggal_input')
                : document.getElementById('edit_tanggal');

            if (tipe === 'rutin') {
                hariWrap.classList.remove('hidden');
                tglWrap.classList.add('hidden');
                if (tglInput) tglInput.required = false;
            } else {
                hariWrap.classList.add('hidden');
                tglWrap.classList.remove('hidden');
                if (tglInput) tglInput.required = true;
            }
        }

        function toggleKelasSelect(prefix) {
            const val = document.getElementById(prefix + '_sasaran').value;
            const wrap = document.getElementById(prefix + '_kelas_wrapper');
            if (val === 'Pilih Kelas') {
                wrap.classList.remove('hidden');
            } else {
                wrap.classList.add('hidden');
            }
        }

        function openEditModal(data) {
            const form = document.getElementById('form-edit');
            form.action = '{{ url('kegiatan-khusus') }}/' + data.id;

            document.getElementById('edit_kode').value = data.kode_kegiatan || '';
            document.getElementById('edit_nama').value = data.nama_kegiatan || '';
            document.getElementById('edit_tipe').value = data.tipe_kegiatan || 'sekali';
            document.getElementById('edit_tanggal').value = data.tanggal ? data.tanggal.substring(0, 10) : '';
            document.getElementById('edit_mulai').value = data.jam_mulai ? data.jam_mulai.substring(0, 5) : '';
            document.getElementById('edit_selesai').value = data.jam_selesai ? data.jam_selesai.substring(0, 5) : '';
            document.getElementById('edit_mode').value = data.mode_absen || 'Datang Saja';
            document.getElementById('edit_sasaran').value = data.sasaran_peserta || 'Semua Siswa';
            document.getElementById('edit_status').value = data.status || 'Aktif';
            document.getElementById('edit_keterangan').value = data.keterangan || '';
            document.getElementById('edit_notifikasi').checked = Boolean(data.kirim_notifikasi !== false && data.kirim_notifikasi !== 0);

            toggleTipeKegiatan('edit');
            toggleKelasSelect('edit');

            // Reset dan set checked hari
            const selectedHari = data.hari || [];
            document.querySelectorAll('.edit-hari-cb').forEach(cb => {
                cb.checked = selectedHari.includes(cb.value);
            });

            // Reset dan set checked kelas
            const selectedClasses = data.kelas_ids || [];
            document.querySelectorAll('.edit-kelas-cb').forEach(cb => {
                cb.checked = selectedClasses.includes(cb.value);
            });

            openModal('modal-edit');
        }
    </script>
</div>
