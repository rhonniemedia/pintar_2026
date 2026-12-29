@php
$buildActions = function ($r) use ($classGroup) {
$modal = fn ($url, $swap = 'outerHTML') => ['hx-get' => $url, 'hx-target' => '#modal-container', 'hx-swap' => $swap];

$actions = [
['label' => 'Data Peserta Didik', 'icon' => 'user', 'group' => 'Detail', 'attrs' => $modal(route('admin.students.detail.personal', $r->id))],
['label' => 'Data Orang Tua', 'icon' => 'users', 'group' => 'Detail', 'attrs' => $modal(route('admin.students.detail.guardian', $r->id))],

['label' => 'Edit Data', 'icon' => 'file-pen-line', 'group' => 'Manajemen Data', 'attrs' => $modal(route('admin.students.edit.personal', $r->id))],
['label' => 'Edit Foto', 'icon' => 'camera', 'group' => 'Manajemen Data', 'attrs' => $modal(route('admin.students.edit.photo', $r->id))],
['label' => 'Pindah Kelas', 'icon' => 'arrow-right-left', 'group' => 'Manajemen Data', 'attrs' => $modal(route('admin.students.group.student.move-form', ['classGroup' => $classGroup->id, 'student' => $r->id]), 'innerHTML')],

['label' => 'Surat Pernyataan', 'icon' => 'file-signature', 'group' => 'Cetak Dokumen', 'attrs' => $modal(route('admin.students.data.print.statement-modal', $r->id), 'innerHTML')],
['label' => 'Biodata Peserta Didik', 'icon' => 'printer', 'group' => 'Cetak Dokumen', 'attrs' => $modal(route('admin.students.data.print.biodata-modal', $r->id), 'innerHTML')],

['label' => 'Hapus Data', 'icon' => 'trash-2', 'group' => 'Hapus', 'variant' => 'danger', 'disabled' => true, 'attrs' => [
'hx-delete' => route('admin.students.data.destroy', $r->id),
'hx-target' => '#students-container',
'hx-select' => '#students-container',
'hx-swap' => 'outerHTML',
'hx-confirm' => "Yakin ingin menghapus data {$r->name}? Tindakan ini tidak dapat dibatalkan.",
]],
];

// User baca-saja hanya melihat aksi grup Detail
if (auth()->user()->isReadOnly()) {
return array_values(array_filter($actions, fn ($a) => $a['group'] === 'Detail'));
}

return $actions;
};
@endphp

<x-ui.list id="students-container" :paginator="$students"
    empty-icon="users"
    empty-title="Belum Ada Data"
    empty-text="Belum ada data siswa di rombel ini."
    :columns="[
        ['label' => 'Peserta Didik', 'sub' => 'Nama | NIK', 'width' => 'w-[30%]'],
        ['label' => 'Kelahiran', 'sub' => 'Tempat | Tanggal', 'width' => 'w-[30%]'],
        ['label' => 'Nomor Induk Siswa', 'sub' => 'NIS | NISN', 'width' => 'w-[30%]'],
        ['label' => 'Aksi', 'sub' => 'Kelola Data', 'width' => 'w-[10%]'],
    ]">

    {{-- DESKTOP --}}
    <x-slot:rows>
        @foreach ($students as $r)
        @php
        $nik = $r->vault->nik_encrypted ?? '-';
        $tempatLahir = $r->vault->pob_encrypted ?? '-';
        $rawDob = $r->vault->dob_encrypted ?? null;
        $tanggalLahir = ($rawDob && $rawDob !== '-') ? $rawDob : null;
        $nisn = $r->vault->nisn_encrypted ?? '-';

        $tanggalLahirFormatted = '-';
        if (!empty($tanggalLahir) && $tanggalLahir !== '-') {
        try {
        $tanggalLahirFormatted = \Carbon\Carbon::parse($tanggalLahir)->translatedFormat('d F Y');
        } catch (\Throwable $e) {
        $tanggalLahirFormatted = '-';
        }
        }
        @endphp

        <tr id="row-student-{{ $r->id }}" class="border-b border-border hover:bg-slate-50/80 transition-colors group">
            <x-ui.table.td>
                <div class="flex items-center gap-3">
                    <x-ui.avatar :name="$r->name" :gender="$r->gender" :index="$loop->index" />
                    <div class="min-w-0 flex-1">
                        <x-ui.table.text :text="$r->name" class="font-semibold text-foreground text-sm group-hover:text-primary transition-colors" />
                        <x-ui.table.text :text="$nik" class="text-xs text-secondary" />
                    </div>
                </div>
            </x-ui.table.td>

            <x-ui.table.td class="text-sm">
                <x-ui.table.text :text="$tempatLahir" class="font-semibold text-foreground" />
                <div class="text-xs text-secondary mt-0.5 flex items-center gap-1.5">
                    <i data-lucide="calendar" class="size-3.5 shrink-0"></i>
                    <span class="truncate">{{ $tanggalLahirFormatted }}</span>
                </div>
            </x-ui.table.td>

            <x-ui.table.td>
                <div class="flex items-center gap-2">
                    <span class="inline-block w-24 shrink-0 text-center px-3 py-1.5 rounded-md bg-teal-500/10 text-teal-700 text-xs font-bold whitespace-nowrap">{{ $r->nis ?? '-' }}</span>
                    <span class="px-3 py-1.5 rounded-md bg-warning/10 text-warning-dark text-xs font-bold whitespace-nowrap">{{ $nisn }}</span>
                </div>
            </x-ui.table.td>

            <x-ui.table.td>
                <x-ui.table.actions :actions="$buildActions($r)" />
            </x-ui.table.td>
        </tr>
        @endforeach
    </x-slot:rows>

    {{-- MOBILE --}}
    <x-slot:cards>
        @foreach ($students as $r)
        @php
        $nik = $r->vault->nik_encrypted ?? '-';
        $tempatLahir = $r->vault->pob_encrypted ?? '-';
        $rawDob = $r->vault->dob_encrypted ?? null;
        $tanggalLahir = ($rawDob && $rawDob !== '-') ? $rawDob : null;
        $nisn = $r->vault->nisn_encrypted ?? '-';

        $tanggalLahirFormatted = '-';
        if (!empty($tanggalLahir) && $tanggalLahir !== '-') {
        try {
        $tanggalLahirFormatted = \Carbon\Carbon::parse($tanggalLahir)->translatedFormat('d F Y');
        } catch (\Throwable $e) {
        $tanggalLahirFormatted = '-';
        }
        }
        @endphp

        <x-ui.data-card
            id="card-student-{{ $r->id }}"
            :title="$r->name"
            :meta="$nik"
            :rows="[
                ['label' => 'NIS / NISN', 'value' => ($r->nis ?? '-') . ' / ' . $nisn, 'class' => 'font-medium text-foreground'],
                ['label' => 'Kelahiran', 'value' => $tempatLahir . ', ' . $tanggalLahirFormatted],
            ]">

            <x-slot:media>
                <x-ui.avatar :name="$r->name" :gender="$r->gender" :index="$loop->index" />
            </x-slot:media>

            <x-slot:actions>
                <x-ui.table.actions :actions="$buildActions($r)" labeled />
            </x-slot:actions>
        </x-ui.data-card>
        @endforeach
    </x-slot:cards>

</x-ui.list>

<script>
    (function() {
        const params = new URLSearchParams(window.location.search);
        const highlightId = params.get('highlight');
        if (!highlightId) return;

        const row = document.getElementById('row-student-' + highlightId);
        const card = document.getElementById('card-student-' + highlightId);
        const target = row || card;
        if (!target) return;

        target.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });

        const highlightClasses = row ? ['bg-primary/10'] : ['ring-2', 'ring-primary', 'rounded-xl', 'bg-primary/5'];
        target.classList.add(...highlightClasses, 'transition-colors', 'duration-700');

        setTimeout(() => {
            target.classList.remove(...highlightClasses);
        }, 2500);

        params.delete('highlight');
        const query = params.toString();
        window.history.replaceState({}, '', window.location.pathname + (query ? '?' + query : ''));
    })();
</script>