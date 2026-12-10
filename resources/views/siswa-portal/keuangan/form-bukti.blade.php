@foreach($errors->all() as $error)
    <p class="text-rose-700" role="alert">{{ $error }}</p>
@endforeach
<label class="grid gap-1 font-semibold">
    Tanggal transfer
    <input name="tanggal_transfer" type="date" max="{{ today()->toDateString() }}" value="{{ old('tanggal_transfer', $tanggalBukti ?? today()->toDateString()) }}" class="rounded-lg border border-slate-300 p-2" required>
</label>
<label class="grid gap-1 font-semibold">
    Bukti transfer
    <input name="bukti" type="file" accept="image/jpeg,image/png,application/pdf" required>
    <small class="font-normal text-slate-600">JPG, PNG, atau PDF. Maksimal 5 MB.</small>
</label>
<button class="rounded-xl bg-emerald-600 px-4 py-3 font-bold text-white disabled:opacity-50" type="submit">{{ $labelTombolBukti ?? 'Kirim bukti transfer' }}</button>
