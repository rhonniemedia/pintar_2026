@php
// Satu definisi aksi untuk tabel desktop dan kartu mobile
$rowActions = fn ($r) => [
[
'group' => 'Perubahan',
'label' => 'Edit',
'icon' => 'pencil',
'attrs' => [
'hx-get' => route('admin.master-data.concentration.edit', $r->id),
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
'title' => 'Hapus Jurusan?',
'message' => "Data jurusan '{$r->name}' akan dihapus permanen dan tidak dapat dikembalikan.",
'url' => route('admin.master-data.concentration.destroy', $r->id),
],
],
];
@endphp

<x-ui.list id="master-data-container" :paginator="$data->withQueryString()"
    empty-icon="inbox"
    empty-title="Belum Ada Data"
    empty-text="Tidak ada data jurusan."
    :columns="[
        ['label' => 'Nama Jurusan', 'width' => 'w-[30%]'],
        ['label' => 'Kode / Alias', 'width' => 'w-[30%]'],
        ['label' => 'Status', 'width' => 'w-[30%]'],
        ['label' => 'Aksi', 'width' => 'w-[10%]'],
    ]">

    {{-- DESKTOP --}}
    <x-slot:rows>
        @foreach ($data as $r)
        <tr id="row-jurusan-{{ $r->id }}" class="border-b border-border hover:bg-muted/50 transition-colors">
            <x-ui.table.td>
                <div class="flex items-center gap-3">
                    @if($r->icon)
                    <div class="size-8 rounded-lg bg-muted flex items-center justify-center shrink-0">
                        <i data-lucide="{{ $r->icon }}" class="size-4 text-secondary"></i>
                    </div>
                    @endif
                    <div class="min-w-0 flex-1">
                        <x-ui.table.text :text="$r->name" class="font-semibold text-foreground text-sm" />
                        @if($r->description)
                        <x-ui.table.text :text="$r->description" class="text-xs text-secondary mt-0.5" />
                        @endif
                    </div>
                </div>
            </x-ui.table.td>

            <x-ui.table.td>
                <div class="flex flex-col items-start gap-1">
                    <span class="px-2 py-1 rounded-md bg-teal-500/10 text-teal-700 text-xs font-bold">{{ $r->code }}</span>
                    <x-ui.table.text :text="$r->alias" class="w-full text-xs font-medium text-secondary" />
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
            id="card-jurusan-{{ $r->id }}"
            :title="$r->name"
            :meta="$r->alias"
            :badge="$r->status === 'active' ? 'Aktif' : 'Tidak Aktif'"
            :tone="$r->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-500'"
            :rows="array_values(array_filter([
                ['label' => 'Kode', 'value' => $r->code],
                $r->description ? ['label' => 'Deskripsi', 'value' => \Illuminate\Support\Str::limit($r->description, 80), 'class' => 'text-foreground'] : null,
            ]))">

            <x-slot:media>
                <div class="size-10 rounded-full bg-slate-100 flex items-center justify-center">
                    <i data-lucide="{{ $r->icon ?: 'book-open' }}" class="size-5 text-secondary"></i>
                </div>
            </x-slot:media>

            <x-slot:actions>
                <x-ui.table.actions :actions="$rowActions($r)" labeled />
            </x-slot:actions>
        </x-ui.data-card>
        @endforeach
    </x-slot:cards>

</x-ui.list>