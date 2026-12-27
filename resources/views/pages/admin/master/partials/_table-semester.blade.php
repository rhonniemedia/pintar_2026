@php
// Satu definisi aksi untuk tabel desktop dan kartu mobile
$rowActions = fn ($r) => [
[
'group' => 'Perubahan',
'label' => 'Edit',
'icon' => 'pencil',
'attrs' => [
'hx-get' => route('admin.master-data.semester.edit', $r->id),
'hx-target' => '#modal-form-container',
'hx-swap' => 'innerHTML',
],
],
[
'group' => 'Manajemen Data',
'label' => 'Hapus',
'icon' => 'trash-2',
'variant' => 'danger',
'confirm' => [
'title' => 'Hapus Semester?',
'message' => "Semester '{$r->code}' beserta rombel dan salinan penempatan siswanya akan dihapus permanen.",
'url' => route('admin.master-data.semester.destroy', $r->id),
],
],
];
@endphp

<x-ui.list id="master-data-container" :paginator="$data->withQueryString()"
    empty-icon="inbox"
    empty-title="Belum Ada Data"
    empty-text="Tidak ada data semester."
    :columns="[
        ['label' => 'Kode Semester', 'width' => 'w-[30%]'],
        ['label' => 'Tipe & Tahun Ajaran', 'width' => 'w-[30%]'],
        ['label' => 'Status', 'width' => 'w-[30%]'],
        ['label' => 'Aksi', 'width' => 'w-[10%]'],
    ]">

    {{-- DESKTOP --}}
    <x-slot:rows>
        @foreach ($data as $r)
        <tr id="row-sem-{{ $r->id }}" class="border-b border-border hover:bg-muted/50 transition-colors">
            <x-ui.table.td>
                <x-ui.table.text :text="$r->code" class="inline-block max-w-full align-top font-semibold text-foreground text-sm bg-muted px-2 py-1 rounded" />
            </x-ui.table.td>

            <x-ui.table.td>
                <x-ui.table.text :text="'Semester ' . ($r->type === 'odd' ? 'Ganjil' : 'Genap')" class="font-semibold text-foreground text-sm" />
                <x-ui.table.text :text="'TA: ' . ($r->academicYear->name ?? '-')" class="text-xs text-secondary mt-0.5" />
            </x-ui.table.td>

            <x-ui.table.td>
                @if($r->status === 'active')
                <span class="px-2 py-1 rounded-md bg-emerald-500/10 text-emerald-700 text-xs font-bold border border-emerald-500/20">Aktif</span>
                @else
                <span class="px-2 py-1 rounded-md bg-slate-500/10 text-slate-700 text-xs font-bold border border-slate-500/20">Tidak Aktif</span>
                @endif
            </x-ui.table.td>

            <x-ui.table.td :visible="true">
                <x-ui.table.actions :actions="$rowActions($r)" />
            </x-ui.table.td>
        </tr>
        @endforeach
    </x-slot:rows>

    {{-- MOBILE --}}
    <x-slot:cards>
        @foreach ($data as $r)
        <x-ui.data-card
            id="card-sem-{{ $r->id }}"
            :title="$r->type === 'odd' ? 'Semester Ganjil' : 'Semester Genap'"
            :meta="$r->code"
            :badge="$r->status === 'active' ? 'Aktif' : 'Tidak Aktif'"
            :tone="$r->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-500'"
            :rows="[
                ['label' => 'Tahun Ajaran', 'value' => $r->academicYear->name ?? '-'],
            ]">
            <x-slot:actions>
                <x-ui.table.actions :actions="$rowActions($r)" labeled />
            </x-slot:actions>
        </x-ui.data-card>
        @endforeach
    </x-slot:cards>

</x-ui.list>