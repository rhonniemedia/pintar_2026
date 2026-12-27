@php
$isEdit = isset($semester);

$ayOptions = [];
foreach($academicYears as $ay) {
$ayOptions[] = [
'value' => $ay->id,
'label' => $ay->name . ' (' . \Carbon\Carbon::parse($ay->start_date)->format('Y') . ')'
];
}

$typeOptions = [
['value' => 'odd', 'label' => 'Ganjil (Odd)'],
['value' => 'even', 'label' => 'Genap (Even)'],
];

$statusOptions = [
['value' => 'inactive', 'label' => 'Tidak Aktif'],
['value' => 'active', 'label' => 'Aktif'],
];

$sourceSemOptions = [];
foreach($semesters ?? [] as $s) {
$typeLabel = $s->type === 'odd' ? 'Ganjil' : 'Genap';
$ayName = $s->academicYear->name ?? '-';
$sourceSemOptions[] = [
'value' => $s->id,
'label' => $s->code . ' · Semester ' . $typeLabel . ' · ' . $ayName,
'type' => $s->type,
'ay' => (string) $s->academic_year_id,
];
}

$selectedType = (string) old('type', $isEdit ? $semester->type : '');
$selectedAy = (string) old('academic_year_id', $isEdit ? $semester->academic_year_id : '');

// Daftar awal semester sumber; setelah itu disaring ulang oleh Alpine.
$filteredSourceOptions = array_values(array_filter($sourceSemOptions, fn($o) => match ($selectedType) {
'even' => $o['type'] === 'odd' && $o['ay'] === $selectedAy,
'odd' => $o['type'] === 'even',
default => false,
}));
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
        :title="$isEdit ? 'Edit Semester' : 'Tambah Semester'"
        :subtitle="$isEdit ? 'Perbarui detail periode semester.' : 'Tentukan periode semester untuk tahun ajaran aktif.'"
        :icon="$isEdit ? 'calendar' : 'calendar-days'"
        :form="[
            'hx-post' => $isEdit ? route('admin.master-data.semester.update', $semester->id) : route('admin.master-data.semester.store'),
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

        {{-- Menyaring pilihan semester sumber saat tipe atau tahun ajaran berubah --}}
        <div class="space-y-4"
            x-data="{
        duplikat: {{ old('duplikat_rombel') ? 'true' : 'false' }},
        tipe: @js($selectedType),
        tahun: @js($selectedAy),
        sumber: @js($sourceSemOptions),
        saring() {
            return this.sumber.filter(s => this.tipe === 'even'
                ? s.type === 'odd' && s.ay === this.tahun
                : this.tipe === 'odd' && s.type === 'even');
        }
    }"
            @change="
        const field = $event.target.name;
        if (field === 'type' || field === 'academic_year_id') {
            if (field === 'type') tipe = $event.target.value;
            else tahun = $event.target.value;
            $dispatch('update-options', { name: 'sumber_semester_id', options: saring() });
        }
    ">

            {{-- Pilihan Tahun Ajaran Induk --}}
            <div>
                <label class="block text-[10px] font-semibold text-secondary uppercase tracking-wider mb-2">Tahun Ajaran Induk</label>
                <x-ui.select
                    name="academic_year_id"
                    :options="$ayOptions"
                    value="{{ old('academic_year_id', $isEdit ? $semester->academic_year_id : '') }}"
                    placeholder="-- Pilih Tahun Ajaran --" />
                @error('academic_year_id') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Tipe Semester --}}
                <div>
                    <label class="block text-[10px] font-semibold text-secondary uppercase tracking-wider mb-2">Tipe Semester</label>
                    <x-ui.select
                        name="type"
                        :options="$typeOptions"
                        value="{{ old('type', $isEdit ? $semester->type : '') }}"
                        placeholder="-- Pilih Tipe --" />
                    @error('type') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
                </div>

                {{-- Kode Semester --}}
                <div>
                    <label class="block text-[10px] font-semibold text-secondary uppercase tracking-wider mb-2">Kode Semester</label>
                    <input type="text" name="code" value="{{ old('code', $isEdit ? $semester->code : '') }}" placeholder="Contoh: 2026-1"
                        class="w-full bg-white border @error('code') border-error @else border-border @enderror rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-primary transition-all">
                    @error('code') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Input Tanggal Mulai --}}
                <div>
                    <label class="block text-[10px] font-semibold text-secondary uppercase tracking-wider mb-2">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="{{ old('start_date', $isEdit ? \Illuminate\Support\Carbon::parse($semester->start_date)->format('Y-m-d') : '') }}"
                        class="w-full bg-white border @error('start_date') border-error @else border-border @enderror rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-primary transition-all">
                    @error('start_date') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
                </div>

                {{-- Input Tanggal Selesai --}}
                <div>
                    <label class="block text-[10px] font-semibold text-secondary uppercase tracking-wider mb-2">Tanggal Selesai</label>
                    <input type="date" name="end_date" value="{{ old('end_date', $isEdit ? \Illuminate\Support\Carbon::parse($semester->end_date)->format('Y-m-d') : '') }}"
                        class="w-full bg-white border @error('end_date') border-error @else border-border @enderror rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-primary transition-all">
                    @error('end_date') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            {{-- Input Status Semester --}}
            <div>
                <label class="block text-[10px] font-semibold text-secondary uppercase tracking-wider mb-2">Status Semester</label>
                <x-ui.select
                    name="status"
                    :options="$statusOptions"
                    value="{{ old('status', $isEdit ? $semester->status : 'inactive') }}"
                    placeholder="Pilih Status" />
                @error('status') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
            </div>

            @unless($isEdit)
            {{-- Duplikasi Rombel --}}
            <div class="pt-3 border-t border-border">
                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                    <input type="hidden" name="duplikat_rombel" value="0">
                    <input type="checkbox" name="duplikat_rombel" value="1" x-model="duplikat"
                        {{ old('duplikat_rombel') ? 'checked' : '' }}
                        class="size-4 rounded border-border text-primary focus:ring-primary/30 cursor-pointer">
                    <span class="text-sm font-bold text-foreground">Duplikasi Rombel dari Semester Sebelumnya</span>
                </label>
                {{-- Keterangan mengikuti tipe semester yang dipilih --}}
                <div class="text-xs text-secondary mt-1 ml-6.5">
                    <p x-show="tipe === ''">Pilih tipe semester untuk melihat data apa saja yang akan disalin.</p>
                    <p x-show="tipe === 'odd'" x-cloak><strong class="text-foreground">Ganjil:</strong> hanya rombel yang disalin, <strong class="text-foreground">tanpa siswa</strong>. Tingkat kelas naik (X &rarr; XI &rarr; XII), rombel X dibuat lagi, dan rombel XII lama tidak disalin. Sumbernya semester genap.</p>
                    <p x-show="tipe === 'even'" x-cloak><strong class="text-foreground">Genap:</strong> rombel <strong class="text-foreground">beserta siswa aktif</strong> disalin, dengan tingkat kelas dan wali kelas yang sama. Sumbernya semester ganjil di tahun ajaran yang sama.</p>
                </div>

                <div x-show="duplikat" x-cloak class="mt-3">
                    <label class="block text-[10px] font-semibold text-secondary uppercase tracking-wider mb-2">Semester Sumber</label>
                    <x-ui.select
                        name="sumber_semester_id"
                        :options="$filteredSourceOptions"
                        value="{{ old('sumber_semester_id') }}"
                        placeholder="-- Pilih Semester Sumber --" />
                    @error('sumber_semester_id') <span class="text-xs text-error mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
            @endunless
        </div>

    </x-ui.modal>
</div>