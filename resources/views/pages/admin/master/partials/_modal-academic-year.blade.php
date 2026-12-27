@php
$isEdit = isset($academicYear);
$statusOptions = [
['value' => 'inactive', 'label' => 'Tidak Aktif'],
['value' => 'active', 'label' => 'Aktif'],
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
        :title="$isEdit ? 'Edit Tahun Ajaran' : 'Tambah Tahun Ajaran'"
        :subtitle="$isEdit ? 'Perbarui detail durasi operasional sekolah.' : 'Masukkan detail durasi operasional sekolah.'"
        :icon="$isEdit ? 'calendar-range' : 'calendar-plus'"
        :form="[
            'hx-post' => $isEdit ? route('admin.master-data.academic-year.update', $academicYear->id) : route('admin.master-data.academic-year.store'),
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

        {{-- Input Nama --}}
        <div>
            <label class="block text-[10px] font-semibold text-secondary uppercase tracking-wider mb-2">Nama Tahun Ajaran</label>
            <input type="text" name="name" required maxlength="50"
                value="{{ old('name', $isEdit ? $academicYear->name : '') }}" placeholder="Contoh: 2026/2027"
                class="w-full bg-white border @error('name') border-error @else border-border @enderror rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-primary transition-all">
            @error('name') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            {{-- Input Tanggal Mulai --}}
            <div>
                <label class="block text-[10px] font-semibold text-secondary uppercase tracking-wider mb-2">Tanggal Mulai</label>
                <input type="date" name="start_date" required
                    value="{{ old('start_date', $isEdit ? \Illuminate\Support\Carbon::parse($academicYear->start_date)->format('Y-m-d') : '') }}"
                    class="w-full bg-white border @error('start_date') border-error @else border-border @enderror rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-primary transition-all">
                @error('start_date') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
            </div>

            {{-- Input Tanggal Selesai --}}
            <div>
                <label class="block text-[10px] font-semibold text-secondary uppercase tracking-wider mb-2">Tanggal Selesai</label>
                <input type="date" name="end_date" required
                    value="{{ old('end_date', $isEdit ? \Illuminate\Support\Carbon::parse($academicYear->end_date)->format('Y-m-d') : '') }}"
                    class="w-full bg-white border @error('end_date') border-error @else border-border @enderror rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-primary transition-all">
                @error('end_date') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>

        {{-- Input Status --}}
        <div class="pt-1">
            <label class="block text-[10px] font-semibold text-secondary uppercase tracking-wider mb-2">Status Tahun Ajaran</label>
            <x-ui.select
                name="status"
                :options="$statusOptions"
                value="{{ old('status', $isEdit ? $academicYear->status : 'inactive') }}"
                placeholder="Pilih Status" />
            @error('status') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
        </div>

    </x-ui.modal>
</div>