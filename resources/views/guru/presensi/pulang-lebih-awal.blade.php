<dialog id="early-checkout" aria-labelledby="early-checkout-title" class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl p-5 shadow-xl backdrop:bg-slate-900/60">
    <form method="dialog" class="space-y-4">
        <h2 id="early-checkout-title" class="text-lg font-bold">Pulang Lebih Awal</h2>
        <p id="early-checkout-time" class="text-sm text-slate-600"></p>
        <label class="block text-sm font-semibold" for="early-checkout-reason">Alasan pulang lebih awal</label>
        <textarea id="early-checkout-reason" class="w-full rounded-lg border border-slate-300 p-2" required maxlength="500" autofocus></textarea>
        <div class="flex justify-end gap-2">
            <button type="submit" value="batal" formnovalidate class="rounded-lg px-4 py-2">Batal</button>
            <button type="submit" value="simpan" class="rounded-lg bg-teal-700 px-4 py-2 text-white">Konfirmasi Pulang</button>
        </div>
    </form>
</dialog>
