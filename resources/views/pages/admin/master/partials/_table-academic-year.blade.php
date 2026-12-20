<div id="master-data-container"
    hx-trigger="refreshTable from:body"
    hx-get="{{ route('admin.master-data.academic') }}?tab=academic-year{{ request('search') ? '&search=' . urlencode(request('search')) : '' }}"
    hx-target="#master-data-container"
    hx-swap="outerHTML">

    {{-- ============ 1. DESKTOP TABLE ============ --}}
    <x-ui.table>
        <thead>
            <tr class="border-b border-border bg-gray-50/30">
                <x-ui.table.th width="w-[30%]">Tahun Ajaran</x-ui.table.th>
                <x-ui.table.th width="w-[30%]">Durasi Waktu</x-ui.table.th>
                <x-ui.table.th width="w-[30%]">Status</x-ui.table.th>
                <x-ui.table.th width="w-[10%]">Aksi</x-ui.table.th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $r)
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

                {{-- :visible="true" agar dropdown (jika aksi > 2) tidak terpotong --}}
                <x-ui.table.td :visible="true">
                    @php
                    $actions = [
                    [
                    'label' => 'Edit',
                    'icon' => 'pencil',
                    'attrs' => [
                    'hx-get' => route('admin.master-data.academic-year.edit', $r->id),
                    'hx-target' => '#modal-form-container',
                    'hx-swap' => 'innerHTML',
                    ],
                    ],
                    [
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
                    <x-ui.table.actions :actions="$actions" />
                </x-ui.table.td>
            </tr>
            @empty
            <tr>
                {{-- td mentah: py-16 bentrok dengan py-4 bawaan komponen td --}}
                <td colspan="4" class="px-4 py-16 text-center text-secondary">
                    <div class="flex flex-col items-center gap-3">
                        <i data-lucide="inbox" class="size-10 text-border"></i>
                        <p class="font-medium">Tidak ada data tahun ajaran</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </x-ui.table>

    {{-- ============ 2. MOBILE CARDS ============ --}}
    <div class="lg:hidden divide-y divide-border border-y border-border bg-white -mx-5 mb-5 mt-2">
        @forelse ($data as $r)
        @php
        $startDate = \Carbon\Carbon::parse($r->start_date)->translatedFormat('M Y');
        $endDate = \Carbon\Carbon::parse($r->end_date)->translatedFormat('M Y');
        @endphp

        <div id="card-ay-{{ $r->id }}" class="px-5 py-4 border-border hover:bg-muted/40 active:bg-muted/60 transition-colors">
            <div class="flex items-start justify-between gap-2">
                <div class="min-w-0">
                    <p class="font-semibold text-foreground text-sm uppercase truncate">
                        {{ $r->name }}
                    </p>
                    <p class="text-[10px] font-mono text-secondary mt-0.5 truncate">
                        ID: {{ substr($r->id, 0, 8) }}
                    </p>
                </div>

                {{-- Badge Status --}}
                @if($r->status === 'active')
                <span class="shrink-0 inline-flex items-center gap-1 px-2 py-1 text-[10px] font-bold rounded-md bg-emerald-100 text-emerald-700">
                    <span class="size-1.5 rounded-full bg-emerald-500"></span>AKTIF
                </span>
                @else
                <span class="shrink-0 inline-flex items-center gap-1 px-2 py-1 text-[10px] font-bold rounded-md bg-gray-100 text-gray-500">
                    <span class="size-1.5 rounded-full bg-gray-400"></span>TIDAK AKTIF
                </span>
                @endif
            </div>

            {{-- Detail Durasi --}}
            <div class="mt-3 border-t border-border pt-2.5">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-secondary flex items-center gap-1.5 shrink-0 text-xs">
                        <i data-lucide="calendar-clock" class="size-3 text-slate-400"></i>
                        Durasi
                    </p>
                    <div class="flex items-center gap-1.5 text-xs text-foreground font-medium">
                        <span class="px-2 py-0.5 bg-muted rounded">{{ $startDate }}</span>
                        <i data-lucide="arrow-right" class="size-3 text-secondary"></i>
                        <span class="px-2 py-0.5 bg-muted rounded">{{ $endDate }}</span>
                    </div>
                </div>
            </div>

            {{-- Aksi --}}
            <div class="mt-4 flex justify-end gap-2" x-data="{}">
                <button type="button" title="Edit"
                    hx-get="{{ route('admin.master-data.academic-year.edit', $r->id) }}"
                    hx-target="#modal-form-container"
                    hx-swap="innerHTML"
                    class="flex items-center justify-center gap-1.5 h-8 px-3 rounded-lg border border-border bg-white text-secondary hover:bg-primary/10 hover:text-primary transition-all cursor-pointer">
                    <i data-lucide="pencil" class="size-3.5 pointer-events-none"></i>
                    <span class="text-xs font-medium">Edit</span>
                </button>
                <button type="button" title="Hapus"
                    @click="
                        ShowConfirm({
                            title: 'Hapus Tahun Ajaran?',
                            message: 'Data \'{{ addslashes($r->name) }}\' akan dihapus permanen dan tidak dapat dikembalikan.',
                            confirmText: 'Ya, Hapus',
                            cancelText: 'Batal',
                        }, () => {
                            htmx.ajax('DELETE', '{{ route('admin.master-data.academic-year.destroy', $r->id) }}', { target: '#master-data-container', swap: 'none' });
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
                <p class="font-medium text-sm">Tidak ada data tahun ajaran</p>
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