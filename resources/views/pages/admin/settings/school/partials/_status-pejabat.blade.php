<div class="mt-2">
    <x-ui.select
        :name="$name"
        :options="[
            ['value' => 'definitif', 'label' => 'Definitif'],
            ['value' => 'plt', 'label' => 'Plt. (Pelaksana Tugas)'],
            ['value' => 'plh', 'label' => 'Plh. (Pelaksana Harian)'],
        ]"
        :value="$current ?? 'definitif'"
        placeholder="-- Pilih Status --" />
    @error($name) <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
</div>