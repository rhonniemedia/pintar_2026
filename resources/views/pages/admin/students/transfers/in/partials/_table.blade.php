@php
$rowActions = function ($r) {
$actions = [
[
'group' => 'Detail',
'label' => 'Detail Peserta Didik',
'icon' => 'user-search',
'show' => (bool) $r->student,
'attrs' => [
'hx-get' => $r->student ? route('admin.students.detail.personal', $r->student->id) : null,
'hx-target' => '#modal-container',
'hx-swap' => 'outerHTML',
],
],
[
'group' => 'Manajemen Data',
'label' => 'Hapus',
'icon' => 'trash-2',
'variant' => 'danger',
'disabled' => true,
],
];

// User baca-saja hanya melihat aksi grup Detail
if (auth()->user()->isReadOnly()) {
return array_values(array_filter($actions, fn ($a) => $a['group'] === 'Detail'));
}

return $actions;
};
@endphp

<x-ui.list id="mutasi-masuk-container" :paginator="$data"
    empty-icon="inbox"
    empty-title="Belum Ada Data"
    empty-text="Belum ada data siswa pindahan pada semester ini."
    :columns="[
        ['label' => 'Peserta Didik', 'sub' => 'Nama | NIK', 'width' => 'w-[30%]'],
        ['label' => 'Sekolah Asal', 'sub' => 'Nama Sekolah | Daerah', 'width' => 'w-[30%]'],
        ['label' => 'Diterima', 'sub' => 'Rombel | Tanggal', 'width' => 'w-[30%]'],
        ['label' => 'Aksi', 'sub' => 'Detail | Hapus', 'width' => 'w-[10%]'],
    ]">

    {{-- DESKTOP --}}
    <x-slot:rows>
        @foreach ($data as $r)
        @php
        $student = $r->student;
        $nik = optional(optional($student)->vault)->nik_encrypted ?? '-';
        $mutationDateFormatted = \Carbon\Carbon::parse($r->mutation_date)->translatedFormat('d M Y');
        $className = optional($r->classGroup)->name ?? '-';
        $originSchool = $r->origin_school ?? '-';
        $originCity = $r->origin_school_city ?? '-';
        @endphp
        <tr id="row-mutasi-{{ $r->id }}" class="border-b border-border hover:bg-slate-50/80 transition-colors group">

            {{-- Peserta Didik --}}
            <x-ui.table.td>
                <div class="flex items-center gap-3">
                    <x-ui.avatar :name="$student->name ?? '-'" :gender="optional($student)->gender" :index="$loop->index" />
                    <div class="min-w-0">
                        <x-ui.table.text :text="$student->name ?? '-'" class="font-semibold text-foreground text-sm group-hover:text-primary transition-colors" />
                        <x-ui.table.text :text="$nik" class="text-xs text-secondary mt-0.5" />
                    </div>
                </div>
            </x-ui.table.td>

            {{-- Sekolah Asal --}}
            <x-ui.table.td class="text-sm">
                <x-ui.table.text :text="$originSchool" class="text-foreground font-medium" />
                <x-ui.table.text :text="$originCity" class="text-xs text-secondary" />
            </x-ui.table.td>

            {{-- Diterima --}}
            <x-ui.table.td class="text-sm">
                <x-ui.table.text :text="$className" class="text-foreground font-medium" />
                <div class="mt-1 flex items-center gap-1.5 text-[11px] text-secondary">
                    <i data-lucide="calendar" class="size-3.5 shrink-0"></i>
                    <span class="truncate">{{ $mutationDateFormatted }}</span>
                </div>
            </x-ui.table.td>

            {{-- Aksi --}}
            <x-ui.table.td>
                <x-ui.table.actions :actions="$rowActions($r)" />
            </x-ui.table.td>

        </tr>
        @endforeach
    </x-slot:rows>

    {{-- MOBILE --}}
    <x-slot:cards>
        @foreach ($data as $r)
        @php
        $student = $r->student;
        $nik = optional(optional($student)->vault)->nik_encrypted ?? '-';
        $mutationDateFormatted = \Carbon\Carbon::parse($r->mutation_date)->translatedFormat('d M Y');
        $className = optional($r->classGroup)->name ?? '-';
        $originSchool = $r->origin_school ?? '-';
        $originCity = $r->origin_school_city ?? '-';
        @endphp

        <x-ui.data-card
            id="card-mutasi-{{ $r->id }}"
            :title="$student->name ?? '-'"
            :meta="$nik"
            badge="Masuk"
            tone="bg-emerald-50 text-emerald-700"
            :date="$mutationDateFormatted"
            :rows="[
                ['label' => 'Asal', 'value' => $originSchool . ($originCity !== '-' ? ' — ' . $originCity : ''), 'class' => 'font-medium text-foreground'],
                ['label' => 'Rombel', 'value' => $className],
            ]">

            <x-slot:media>
                <x-ui.avatar :name="$student->name ?? '-'" :gender="optional($student)->gender" :index="$loop->index" />
            </x-slot:media>

            <x-slot:actions>
                <x-ui.table.actions :actions="$rowActions($r)" labeled />
            </x-slot:actions>
        </x-ui.data-card>
        @endforeach
    </x-slot:cards>

</x-ui.list>