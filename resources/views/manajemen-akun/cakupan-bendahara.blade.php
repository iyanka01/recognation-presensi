<fieldset class="space-y-2" x-data="{ cakupan: @js($pilihanCakupan) }">
    <legend class="text-sm font-semibold">Akses instansi</legend>
    <label class="mr-3 text-sm"><input type="radio" name="cakupan" value="semua" x-model="cakupan" @checked($pilihanCakupan === 'semua')> Semua Instansi</label>
    <label class="text-sm"><input type="radio" name="cakupan" value="terpilih" x-model="cakupan" @checked($pilihanCakupan === 'terpilih')> Instansi Terpilih</label>
    <div x-show="cakupan === 'terpilih'" class="space-y-1">
        @foreach($departemens as $unit)
            <label class="block text-sm">
                <input type="checkbox" name="departemen_ids[]" value="{{ $unit->id }}" @checked(in_array($unit->id, $instansiTerpilih, true))>
                {{ $unit->nama_departemen }}
            </label>
        @endforeach
    </div>
</fieldset>
