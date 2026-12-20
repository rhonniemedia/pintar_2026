@php
$student = $r->student;

// Menentukan label dan warna berdasarkan status Mutasi
$mutationReasonMap = [
'transfer_in' => 'Pindahan Masuk',
'transfer_out' => 'Pindah Sekolah',
'dropped_out' => 'Putus Sekolah',
'deceased' => 'Meninggal Dunia',
];

$nisn = optional(optional($student)->vault)->nisn_encrypted ?? '-';
$rombel = optional($r->classGroup)->name ?? '-';

$exitLabel = $mutationReasonMap[$r->status->value ?? ''] ?? ucfirst(str_replace('_', ' ', $r->status->value ?? '-'));
$exitDate = $r->mutation_date;
$exitDateFormatted = $exitDate ? \Illuminate\Support\Carbon::parse($exitDate)->format('d/m/Y') : '-';

// Aksi (Kelola): dropdown walau hanya 2 item (:max="1"), supaya muat di kolom 10%
$modal = fn ($url) => ['hx-get' => $url, 'hx-target' => '#modal-container', 'hx-swap' => 'outerHTML'];
$actions = $student ? [
['label' => 'Data Peserta Didik', 'icon' => 'user', 'group' => 'Detail', 'attrs' => $modal(route('admin.students.detail.personal', $student->id))],
['label' => 'Data Orang Tua', 'icon' => 'users', 'group' => 'Detail', 'attrs' => $modal(route('admin.students.detail.guardian', $student->id))],
] : [];
@endphp

<tr id="row-student-history-{{ $r->id }}" class="border-b border-border hover:bg-slate-50/80 transition-colors group">

    {{-- Peserta Didik --}}
    <x-ui.table.td>
        <div class="flex items-center gap-3">
            <x-ui.avatar :name="$student->name ?? '-'" :gender="optional($student)->gender" :index="$loop->index" />

            <div class="min-w-0 flex-1">
                <x-ui.table.text :text="$student->name ?? '-'" class="font-semibold text-foreground text-sm uppercase group-hover:text-primary transition-colors" />
                <x-ui.table.text :text="optional(optional($student)->vault)->nik_encrypted ?? '-'" class="text-xs text-secondary mt-0.5" />
            </div>
        </div>
    </x-ui.table.td>

    {{-- Nomor Induk --}}
    <x-ui.table.td>
        <div class="flex items-center gap-2">
            @if(!empty($student->nis))
            <span class="inline-block w-20 shrink-0 text-center px-2.5 py-1 rounded-md bg-teal-500/10 text-teal-700 text-xs font-bold whitespace-nowrap">{{ $student->nis }}</span>
            @endif
            <span class="px-2.5 py-1 rounded-md bg-warning/10 text-warning-dark text-xs font-bold whitespace-nowrap">{{ $nisn }}</span>
        </div>
    </x-ui.table.td>

    {{-- Keluar: Rombel | Alasan & Tanggal --}}
    <x-ui.table.td>
        <x-ui.table.text :text="$rombel" class="text-sm font-semibold text-foreground" />

        {{-- Satu baris info: alasan | tanggal, dipisah garis tipis --}}
        <div class="mt-0.5 flex flex-wrap items-center gap-x-2.5 gap-y-1 text-xs">
            <span class="inline-flex items-center gap-1.5 font-medium text-foreground">
                <span class="size-2 shrink-0 rounded-full bg-error ring-2 ring-error/15"></span>
                <span class="whitespace-nowrap">{{ $exitLabel }}</span>
            </span>

            <span class="h-3 w-px bg-border"></span>

            <span class="inline-flex items-center gap-1 text-secondary">
                <i data-lucide="calendar" class="size-3.5 shrink-0 text-slate-400"></i>
                <span class="whitespace-nowrap tabular-nums">{{ $exitDateFormatted }}</span>
            </span>
        </div>
    </x-ui.table.td>

    {{-- Aksi (rata kiri) --}}
    <x-ui.table.td>
        <x-ui.table.actions :actions="$actions" :max="1" />
    </x-ui.table.td>
</tr>