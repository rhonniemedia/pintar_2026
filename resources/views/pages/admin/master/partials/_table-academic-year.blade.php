@php
// Satu definisi aksi untuk tabel desktop dan kartu mobile
$rowActions = fn ($r) => [
[
'group' => 'Perubahan',
'label' => 'Edit',
'icon' => 'pencil',
'attrs' => [
'hx-get' => route('admin.master-data.academic-year.edit', $r->id),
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
'title' => 'Hapus Tahun Ajaran?',
'message' => "Data '{$r->name}' akan dihapus permanen dan tidak dapat dikembalikan.",
'url' => route('admin.master-data.academic-year.destroy', $r->id),
],
],
];
@endphp

<x-ui.list id="master-data-container" :paginator="$data->withQueryString()"
    empty-icon="inbox"
    empty-title="Belum Ada Data"
    empty-text="Tidak ada data tahun ajaran."
    :columns="[
        ['label' => 'Tahun Ajaran', 'width' => 'w-[30%]'],
        ['label' => 'Durasi Waktu', 'width' => 'w-[30%]'],
        ['label' => 'Status', 'width' => 'w-[30%]'],
        ['label' => 'Aksi', 'width' => 'w-[10%]'],
    ]">

    {{-- DESKTOP --}}
    <x-slot:rows>
        @foreach ($data as $r)
        <tr id="row-ay-{{ $r->id }}" class="border-b border-border hover:bg-muted/50 transition-colors">
            <x-ui.table.td>
                <x-ui.table.text :text="$r->name" class="font-semibold text-foreground text-sm" />
                <x-ui.table.text :text="'ID: ' . substr($r->id, 0, 8) . '...'" class="text-xs text-secondary mt-0.5" />
            </x-ui.table.td>

            <x-ui.table.td class="text-sm text-foreground">
                <div class="flex items-center gap-2">
                    <span class="px-2 py-1 bg-white border border-border rounded-md text-xs">{{ \Carbon\Carbon::parse($r->start_date)->translatedFormat('M Y') }}</span>
                    <i data-lucide="arrow-right" class="size-3 text-secondary shrink-0"></i>
                    <span class="px-2 py-1 bg-white border border-border rounded-md text-xs">{{ \Carbon\Carbon::parse($r->end_date)->translatedFormat('M Y') }}</span>
                </div>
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
            id="card-ay-{{ $r->id }}"
            :title="$r->name"
            :meta="'ID: ' . substr($r->id, 0, 8)"
            :badge="$r->status === 'active' ? 'Aktif' : 'Tidak Aktif'"
            :tone="$r->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-500'"
            :rows="[
                ['label' => 'Durasi', 'value' => \Carbon\Carbon::parse($r->start_date)->translatedFormat('M Y') . ' – ' . \Carbon\Carbon::parse($r->end_date)->translatedFormat('M Y')],
            ]">
            <x-slot:actions>
                <x-ui.table.actions :actions="$rowActions($r)" labeled />
            </x-slot:actions>
        </x-ui.data-card>
        @endforeach
    </x-slot:cards>

</x-ui.list>