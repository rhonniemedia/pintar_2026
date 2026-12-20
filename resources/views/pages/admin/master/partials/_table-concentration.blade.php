<div id="master-data-container"
    hx-trigger="refreshTable from:body"
    hx-get="{{ route('admin.master-data.academic') }}?tab=concentration{{ request('search') ? '&search=' . urlencode(request('search')) : '' }}"
    hx-target="#master-data-container"
    hx-swap="outerHTML">

    {{-- ============ 1. DESKTOP TABLE ============ --}}
    <x-ui.table>
        <thead>
            <tr class="border-b border-border bg-gray-50/30">
                <x-ui.table.th width="w-[30%]">Nama Jurusan</x-ui.table.th>
                <x-ui.table.th width="w-[30%]">Kode / Alias</x-ui.table.th>
                <x-ui.table.th width="w-[30%]">Status</x-ui.table.th>
                <x-ui.table.th width="w-[10%]">Aksi</x-ui.table.th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $r)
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
                        <span class="px-2 py-1 rounded-md bg-teal-500/10 text-teal-700 text-xs font-bold font-mono">{{ $r->code }}</span>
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

                {{-- :visible="true" agar dropdown (jika aksi > 2) tidak terpotong --}}
                <x-ui.table.td :visible="true">
                    @php
                    $actions = [
                    [
                    'label' => 'Edit',
                    'icon' => 'pencil',
                    'attrs' => [
                    'hx-get' => route('admin.master-data.concentration.edit', $r->id),
                    'hx-target' => '#modal-form-container',
                    'hx-swap' => 'innerHTML',
                    ],
                    ],
                    [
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
                    <x-ui.table.actions :actions="$actions" />
                </x-ui.table.td>
            </tr>
            @empty
            <tr>
                {{-- td mentah: py-16 bentrok dengan py-4 bawaan komponen td --}}
                <td colspan="4" class="px-4 py-16 text-center text-secondary">
                    <div class="flex flex-col items-center gap-3">
                        <i data-lucide="inbox" class="size-10 text-border"></i>
                        <p class="font-medium">Tidak ada data jurusan</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </x-ui.table>

    {{-- ============ 2. MOBILE CARDS ============ --}}
    <div class="lg:hidden divide-y divide-border border-y border-border bg-white -mx-5 mb-5 mt-2">
        @forelse ($data as $r)
        <div id="card-jurusan-{{ $r->id }}" class="px-5 py-4 border-border hover:bg-muted/40 active:bg-muted/60 transition-colors">

            <div class="flex items-start gap-3">
                @if($r->icon)
                <div class="size-10 rounded-full bg-slate-100 flex items-center justify-center shrink-0">
                    <i data-lucide="{{ $r->icon }}" class="size-5 text-secondary"></i>
                </div>
                @else
                <div class="size-10 rounded-full bg-slate-100 flex items-center justify-center shrink-0">
                    <i data-lucide="book-open" class="size-5 text-secondary"></i>
                </div>
                @endif

                <div class="min-w-0 flex-1">
                    {{-- Judul & Status --}}
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="font-semibold text-foreground text-sm uppercase truncate">
                                {{ $r->name }}
                            </p>
                        </div>

                        @if($r->status === 'active')
                        <span class="shrink-0 inline-flex items-center gap-1 px-2 py-1 text-[10px] font-bold rounded-md bg-emerald-100 text-emerald-700">
                            <span class="size-1.5 rounded-full bg-emerald-500"></span>AKTIF
                        </span>
                        @else
                        <span class="shrink-0 inline-flex items-center gap-1 px-2 py-1 text-[10px] font-bold rounded-md bg-gray-100 text-gray-500">
                            <span class="size-1.5 rounded-full bg-gray-400"></span>NONAKTIF
                        </span>
                        @endif
                    </div>

                    {{-- Info Kode, Alias & Deskripsi --}}
                    <div class="mt-3 border-t border-b border-border divide-y divide-border text-xs">
                        <div class="flex items-center justify-between gap-3 py-2.5">
                            <p class="text-secondary flex items-center gap-1.5 shrink-0">
                                <i data-lucide="tag" class="size-3 text-slate-400"></i>
                                Kode / Alias
                            </p>
                            <div class="flex items-center gap-1.5 justify-end">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-teal-500/10 text-teal-700">{{ $r->code }}</span>
                                <span class="text-foreground font-medium truncate">{{ $r->alias }}</span>
                            </div>
                        </div>

                        @if($r->description)
                        <div class="py-2.5 flex flex-col gap-1">
                            <p class="text-secondary flex items-center gap-1.5 text-[10px] uppercase font-bold tracking-wider">
                                Deskripsi
                            </p>
                            <p class="text-foreground leading-relaxed line-clamp-2">{{ $r->description }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Aksi --}}
            <div class="mt-3 flex justify-end gap-2" x-data="{}">
                <button type="button" title="Edit"
                    hx-get="{{ route('admin.master-data.concentration.edit', $r->id) }}"
                    hx-target="#modal-form-container"
                    hx-swap="innerHTML"
                    class="flex items-center justify-center gap-1.5 h-8 px-3 rounded-lg border border-border bg-white text-secondary hover:bg-primary/10 hover:text-primary transition-all cursor-pointer">
                    <i data-lucide="pencil" class="size-3.5 pointer-events-none"></i>
                    <span class="text-xs font-medium">Edit</span>
                </button>
                <button type="button" title="Hapus"
                    @click="
                        ShowConfirm({
                            title: 'Hapus Jurusan?',
                            message: 'Data jurusan \'{{ addslashes($r->name) }}\' akan dihapus permanen dan tidak dapat dikembalikan.',
                            confirmText: 'Ya, Hapus',
                            cancelText: 'Batal',
                        }, () => {
                            htmx.ajax('DELETE', '{{ route('admin.master-data.concentration.destroy', $r->id) }}', { target: '#master-data-container', swap: 'none' });
                        })
                    "
                    class="flex items-center justify-center gap-1.5 h-8 px-3 rounded-lg border border-error/20 bg-error/5 text-error hover:bg-error/10 transition-all cursor-pointer">
                    <i data-lucide="trash-2" class="size-3.5 pointer-events-none"></i>
                    <span class="text-xs font-medium">Hapus</span>
                </button>
            </div>

        </div>
        @empty
        <div class="px-4 py-16 text-center text-secondary">
            <div class="flex flex-col items-center gap-3">
                <i data-lucide="inbox" class="size-10 text-border"></i>
                <p class="font-medium text-sm">Tidak ada data jurusan</p>
            </div>
        </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $data->links() }}
    </div>

    <script>
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    </script>
</div>