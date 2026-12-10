<form class="form-panel" action="{{ route('bendahara.spp.tarif') }}" method="POST">
                @csrf @method('PUT')
                @if($diPengaturan ?? false)<input type="hidden" name="kembali_ke_tarif" value="1"><input type="hidden" name="jenis_form" value="spp">@endif
                <input type="hidden" name="departemen_id" value="{{ $unit->id }}">
                                <p>Isi nominal untuk setiap bulan. Tagihan hanya dibuat untuk bulan yang sedang berjalan sesuai periode cicilan.</p>
                <label for="nominal">Nominal per bulan (Rp)</label>
                <input id="nominal" name="nominal" type="number" min="1" max="1000000000" step="1" value="{{ old('nominal', $tarif?->nominal) }}" required>
                <details class="pemasukan-opsional" @if($tarif?->mulai_tagihan || old('mulai_tagihan') || $errors->hasAny(['total_pembayaran', 'jumlah_cicilan', 'mulai_tagihan'])) open @endif>
                    <summary>Atur awal dan jumlah cicilan <small>Opsional</small></summary>
                    <div class="form-panel terima-tambahan">
                <label for="total_pembayaran">Total pembayaran (Rp)</label>
                <input id="total_pembayaran" name="total_pembayaran" type="number" min="1" value="{{ old('total_pembayaran', $tarif?->total_pembayaran) }}">
                <label for="jumlah_cicilan">Jumlah cicilan bulanan</label>
                <input id="jumlah_cicilan" name="jumlah_cicilan" type="number" min="1" max="120" value="{{ old('jumlah_cicilan', $tarif?->jumlah_cicilan) }}">
                <label for="mulai_tagihan">Mulai tagihan</label>
                <input id="mulai_tagihan" name="mulai_tagihan" type="month" value="{{ old('mulai_tagihan', $tarif?->mulai_tagihan?->format('Y-m')) }}">
                    </div>
                </details>
                @if($diPengaturan ?? false)
                    <details class="pemasukan-opsional" @if($unit->spp_kode_rekening || $unit->spp_kode_sumber_dana || $errors->hasAny(['kode_rekening', 'kode_sumber_dana'])) open @endif>
                        <summary>Kode rekening dan sumber dana <small>Opsional</small></summary>
                        <div class="form-panel terima-tambahan">
                            @include('bendahara.referensi-pembayaran-input', ['awalan' => 'spp-tarif', 'modeForm' => 'spp', 'nilai' => ['kode_rekening' => $unit->spp_kode_rekening, 'kode_sumber_dana' => $unit->spp_kode_sumber_dana]])
                        </div>
                    </details>
                @endif
                <button type="submit">{{ $unit->spp_jenis_terdaftar ? 'Simpan Tarif SPP' : 'Simpan dan Aktifkan SPP' }}</button>
            </form>
