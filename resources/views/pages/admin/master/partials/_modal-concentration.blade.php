@php
$isEdit = isset($concentration);
$statusOptions = [
['value' => 'active', 'label' => 'Aktif'],
['value' => 'archived', 'label' => 'Tidak Aktif'],
];
@endphp

<div x-data="{ open: false }"
    x-init="
        setTimeout(() => open = true, 10);
        $watch('open', value => { if (!value) setTimeout(() => document.getElementById('modal-form-container').innerHTML = '', 200) })
    ">

    {{-- novalidate dimatikan agar atribut required tetap diperiksa browser --}}
    <x-ui.modal
        show="open"
        maxWidth="lg"
        :title="$isEdit ? 'Edit Jurusan' : 'Tambah Jurusan'"
        :subtitle="$isEdit ? 'Perbarui detail program keahlian.' : 'Tambahkan program keahlian atau konsentrasi baru.'"
        :icon="$isEdit ? 'pen-tool' : 'graduation-cap'"
        :form="[
            ($isEdit ? 'hx-put' : 'hx-post') => $isEdit ? route('admin.master-data.concentration.update', $concentration->id) : route('admin.master-data.concentration.store'),
            'hx-target' => '#modal-form-container',
            'hx-swap' => 'innerHTML',
            'novalidate' => false,
            '@htmx:validation:halted' => 'saving = false',
        ]"
        :buttons="[
            ['type' => 'cancel', 'attrs' => [':disabled' => 'saving']],
            ['type' => 'submit', 'label' => 'Simpan'],
        ]">

        @if($isEdit) @method('PUT') @endif

        {{-- Input Nama Jurusan --}}
        <div>
            <label class="block text-[10px] font-semibold text-secondary uppercase tracking-wider mb-2">Nama Jurusan (Lengkap)</label>
            <input type="text" name="name" value="{{ old('name', $isEdit ? $concentration->name : '') }}" placeholder="Contoh: Rekayasa Perangkat Lunak"
                class="w-full bg-white border @error('name') border-error @else border-border @enderror rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-primary transition-all">
            @error('name') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            {{-- Input Alias --}}
            <div>
                <label class="block text-[10px] font-semibold text-secondary uppercase tracking-wider mb-2">Singkatan (Alias)</label>
                <input type="text" name="alias" value="{{ old('alias', $isEdit ? $concentration->alias : '') }}" placeholder="Contoh: RPL"
                    class="w-full bg-white border @error('alias') border-error @else border-border @enderror rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-primary transition-all">
                @error('alias') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
            </div>

            {{-- Input Kode --}}
            <div>
                <label class="block text-[10px] font-semibold text-secondary uppercase tracking-wider mb-2">Kode Jurusan</label>
                <input type="text" name="code" value="{{ old('code', $isEdit ? $concentration->code : '') }}" placeholder="Contoh: JUR-001"
                    class="w-full bg-white border @error('code') border-error @else border-border @enderror rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-primary transition-all">
                @error('code') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>

        {{-- Input Ikon --}}
        <div>
            <label class="block text-[10px] font-semibold text-secondary uppercase tracking-wider mb-2">Ikon (Lucide)</label>
            <input type="text" name="icon" value="{{ old('icon', $isEdit ? $concentration->icon : '') }}" placeholder="Contoh: monitor, cpu, database"
                class="w-full bg-white border @error('icon') border-error @else border-border @enderror rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-primary transition-all">
            <p class="text-[11px] text-secondary mt-1">Gunakan nama ikon dari <a href="https://lucide.dev/icons/" target="_blank" class="text-primary hover:underline">Lucide Icons</a>.</p>
            @error('icon') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
        </div>

        {{-- Input Deskripsi --}}
        <div>
            <label class="block text-[10px] font-semibold text-secondary uppercase tracking-wider mb-2">Deskripsi Singkat</label>
            <textarea name="description" rows="3" placeholder="Jelaskan secara singkat fokus jurusan ini..."
                class="w-full bg-white border @error('description') border-error @else border-border @enderror rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-primary transition-all resize-none">{{ old('description', $isEdit ? $concentration->description : '') }}</textarea>
            @error('description') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
        </div>

        {{-- Input Status --}}
        <div>
            <label class="block text-[10px] font-semibold text-secondary uppercase tracking-wider mb-2">Status Jurusan</label>
            <x-ui.select
                name="status"
                :options="$statusOptions"
                value="{{ old('status', $isEdit ? $concentration->status : 'active') }}"
                placeholder="Pilih Status" />
            @error('status') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
        </div>

    </x-ui.modal>
</div>