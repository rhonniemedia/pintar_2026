@php
$mutationReasonMap = [
'transfer_in' => 'Pindahan Masuk',
'transfer_out' => 'Pindah Sekolah',
'dropped_out' => 'Putus Sekolah',
'deceased' => 'Meninggal Dunia',
];

$getExitLabel = fn ($r) => $mutationReasonMap[$r->status->value ?? ''] ?? ucfirst(str_replace('_', ' ', $r->status->value ?? '-'));

$getExitTone = fn ($r) => match ($r->status?->value) {
'transfer_in' => 'bg-teal-500/10 text-teal-700',
'transfer_out' => 'bg-blue-500/10 text-blue-600',
'dropped_out' => 'bg-error/10 text-error',
'deceased' => 'bg-gray-500/10 text-gray-700',
default => 'bg-secondary/10 text-secondary',
};

$rowActions = function ($r) {
if (! $r->student) {
return [];
}

return [
[
'label' => 'Detail',
'title' => 'Detail Peserta Didik',
'icon' => 'user-search',
'attrs' => [
'hx-get' => route('admin.students.history.show', $r->id),
'hx-target' => 'body',
'hx-swap' => 'beforeend',
],
],
];
};
@endphp

<x-ui.list id="students-history-container" :paginator="$students"
    empty-icon="inbox"
    empty-title="Riwayat Kosong"
    empty-text="Tidak ada riwayat peserta didik yang ditemukan."
    :columns="[
        ['label' => 'Peserta Didik', 'sub' => 'Nama | NIK', 'width' => 'w-[30%]'],
        ['label' => 'Nomor Induk Siswa', 'sub' => 'NIS | NISN', 'width' => 'w-[30%]'],
        ['label' => 'Keluar', 'sub' => 'Alasan | Rombel & Tanggal', 'width' => 'w-[30%]'],
        ['label' => 'Aksi', 'sub' => 'Kelola Data', 'width' => 'w-[10%]'],
    ]">

    {{-- DESKTOP --}}
    <x-slot:rows>
        @foreach ($students as $r)
        @php
        $student = $r->student;
        $nik = optional(optional($student)->vault)->nik_encrypted ?? '-';
        $nisn = optional(optional($student)->vault)->nisn_encrypted ?? '-';
        $rombel = optional($r->classGroup)->name ?? '-';
        $exitLabel = $getExitLabel($r);
        $exitDateFormatted = $r->mutation_date ? \Illuminate\Support\Carbon::parse($r->mutation_date)->format('d/m/Y') : '-';
        @endphp
        <tr id="row-student-history-{{ $r->id }}" class="border-b border-border hover:bg-slate-50/80 transition-colors group">

            {{-- Peserta Didik --}}
            <x-ui.table.td>
                <div class="flex items-center gap-3">
                    <x-ui.avatar :name="$student->name ?? '-'" :gender="optional($student)->gender" :index="$loop->index" />
                    <div class="min-w-0 flex-1">
                        <x-ui.table.text :text="$student->name ?? '-'" class="font-semibold text-foreground text-sm uppercase group-hover:text-primary transition-colors" />
                        <x-ui.table.text :text="$nik" class="text-xs text-secondary mt-0.5" />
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

            {{-- Keluar: Alasan | Rombel & Tanggal --}}
            <x-ui.table.td>
                <p class="text-sm font-medium text-foreground truncate">{{ $exitLabel }}</p>

                <div class="mt-0.5 flex flex-wrap items-center gap-x-2.5 gap-y-1 text-[11px]">
                    <span class="inline-flex items-center gap-1.5 font-medium text-foreground">
                        <span class="size-2 shrink-0 rounded-full bg-error ring-2 ring-error/15"></span>
                        <span class="whitespace-nowrap">{{ $rombel }}</span>
                    </span>

                    <span class="h-3 w-px bg-border"></span>

                    <span class="inline-flex items-center gap-1 text-secondary">
                        <i data-lucide="calendar" class="size-3.5 shrink-0 text-slate-400"></i>
                        <span class="whitespace-nowrap tabular-nums">{{ $exitDateFormatted }}</span>
                    </span>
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
        @foreach ($students as $r)
        @php
        $student = $r->student;
        $nik = optional(optional($student)->vault)->nik_encrypted ?? '-';
        $nisn = optional(optional($student)->vault)->nisn_encrypted ?? '-';
        $rombel = optional($r->classGroup)->name ?? '-';
        $jurusan = optional(optional($r->classGroup)->concentration)->name ?? '-';
        $exitLabel = $getExitLabel($r);
        $exitDateFormatted = $r->mutation_date ? \Illuminate\Support\Carbon::parse($r->mutation_date)->translatedFormat('d M Y') : '-';
        @endphp

        <x-ui.data-card
            id="card-student-history-{{ $r->id }}"
            :title="$student->name ?? '-'"
            :meta="$nik"
            :badge="$exitLabel"
            :tone="$getExitTone($r)"
            :date="$exitDateFormatted"
            :rows="[
                ['label' => 'NIS / NISN', 'value' => (!empty($student->nis) ? $student->nis . ' / ' : '') . $nisn],
                ['label' => 'Rombel', 'value' => $rombel . ($jurusan !== '-' ? ' — ' . $jurusan : ''), 'class' => 'font-medium text-foreground'],
            ]">

            <x-slot:media>
                <x-ui.avatar :name="$student->name ?? '-'" :gender="optional($student)->gender" :index="$loop->index" />
            </x-slot:media>

            @if ($student)
            <x-slot:actions>
                <x-ui.table.actions :actions="$rowActions($r)" labeled />
            </x-slot:actions>
            @endif
        </x-ui.data-card>
        @endforeach
    </x-slot:cards>

</x-ui.list>