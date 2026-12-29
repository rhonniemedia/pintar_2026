@php
$rowActions = function ($r) {
$student = $r->student;

$actions = [
[
'group' => 'Detail',
'label' => 'Detail Peserta Didik',
'icon' => 'user-search',
'show' => (bool) $student,
'attrs' => [
'hx-get' => route('admin.students.transfer.out.show', $r->id),
'hx-target' => 'body',
'hx-swap' => 'beforeend',
],
],
[
'group' => 'Cetak',
'label' => 'Surat Keterangan',
'icon' => 'file-text',
'tag' => 'a',
'show' => (bool) $r->latest_letter,
'attrs' => [
'href' => $r->latest_letter ? route('admin.students.letters.download', $r->latest_letter->id) : null,
'target' => '_blank',
],
],
[
'group' => 'Manajemen Data',
'label' => 'Hapus Data',
'icon' => 'trash-2',
'variant' => 'danger',
'show' => (bool) $student,
'disabled' => true,
'attrs' => [
'hx-delete' => $student ? route('admin.students.data.destroy', $student->id) : null,
'hx-target' => '#students-container',
'hx-select' => '#students-container',
'hx-swap' => 'outerHTML',
'hx-confirm' => 'Yakin ingin menghapus data ' . ($student->name ?? '') . '? Tindakan ini tidak dapat dibatalkan.',
],
],
];

// User baca-saja hanya melihat aksi grup Detail
if (auth()->user()->isReadOnly()) {
return array_values(array_filter($actions, fn ($a) => $a['group'] === 'Detail'));
}

return $actions;
};
@endphp

<x-ui.list id="mutasi-keluar-container" :paginator="$data"
    empty-icon="archive-restore"
    empty-title="Belum Ada Data"
    empty-text="Belum ada data siswa mutasi keluar pada semester ini."
    :columns="[
        ['label' => 'Peserta Didik', 'sub' => 'Nama | Nomor Induk Kependudukan', 'width' => 'w-[30%]'],
        ['label' => 'Tujuan Mutasi', 'sub' => 'Sekolah Tujuan / Alasan', 'width' => 'w-[30%]'],
        ['label' => 'Ditinggalkan', 'sub' => 'Rombel & Tanggal Keluar', 'width' => 'w-[30%]'],
        ['label' => 'Aksi', 'sub' => 'Detail | Batal', 'width' => 'w-[10%]'],
    ]">

    {{-- DESKTOP --}}
    <x-slot:rows>
        @foreach ($data as $r)
        @php
        $student = $r->student;
        $nik = optional(optional($student)->vault)->nik_encrypted ?? '-';
        $destination = $r->destination_school ?? ($r->mutation_reason_label ?? 'Tidak diketahui');
        $notes = $r->notes ?? 'Tidak ada catatan';
        $className = optional($r->classGroup)->name ?? '-';
        $mutationDateFormatted = \Carbon\Carbon::parse($r->mutation_date)->translatedFormat('d F Y');
        @endphp
        <tr id="row-mutasi-keluar-{{ $r->id }}" class="border-b border-border hover:bg-slate-50/80 transition-colors group">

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

            {{-- Tujuan Mutasi --}}
            <x-ui.table.td class="text-sm">
                <x-ui.table.text :text="$destination" class="text-foreground font-medium" />
                @if ($r->is_transfer_out)
                <x-ui.table.text :text="$notes" class="text-xs text-secondary" />
                @endif
            </x-ui.table.td>

            {{-- Ditinggalkan --}}
            <x-ui.table.td class="text-sm">
                <x-ui.table.text :text="$className" class="text-foreground font-medium" />
                <div class="mt-1 flex items-center gap-1.5 text-[11px] text-secondary">
                    <i data-lucide="calendar-off" class="size-3.5 shrink-0"></i>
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
        $destination = $r->destination_school ?? ($r->mutation_reason_label ?? 'Tidak diketahui');
        $notes = $r->notes ?? 'Tidak ada catatan';
        $className = optional($r->classGroup)->name ?? '-';
        $mutationDateFormatted = \Carbon\Carbon::parse($r->mutation_date)->translatedFormat('d M Y');
        @endphp

        <x-ui.data-card
            id="card-mutasi-keluar-{{ $r->id }}"
            :title="$student->name ?? '-'"
            :meta="$nik"
            :badge="$r->is_transfer_out ? 'Pindah' : 'Keluar'"
            tone="bg-rose-50 text-rose-700"
            :date="$mutationDateFormatted"
            :rows="[
                ['label' => 'Tujuan', 'value' => $destination . ($r->is_transfer_out && $notes ? ' — ' . $notes : ''), 'class' => 'font-medium text-foreground'],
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