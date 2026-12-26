{{--
    Isi daftar: tabel desktop, kartu mobile, data kosong, pagination, dan auto-refresh.
    columns: [['label' => ..., 'sub' => ..., 'width' => 'w-[30%]']]
    Slot   : rows (baris <tr>) dan cards (kartu mobile)
--}}
@props(['id', 'paginator', 'columns', 'emptyTitle' => 'Belum Ada Data', 'emptyText' => null, 'emptyIcon' => 'file-text'])

<div id="{{ $id }}" hx-trigger="refreshTable from:body" hx-get="{{ request()->fullUrl() }}"
    hx-target="#{{ $id }}" hx-swap="outerHTML" data-no-loader>

    <x-ui.table>
        <thead>
            <tr class="border-b border-border bg-slate-50/50">
                @foreach ($columns as $column)
                <x-ui.table.th :width="$column['width'] ?? ''" :sub="$column['sub'] ?? null">{{ $column['label'] }}</x-ui.table.th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @if ($paginator->isEmpty())
            <tr>
                <td colspan="{{ count($columns) }}" class="px-4 py-16 text-center">
                    <div class="flex flex-col items-center gap-3 text-secondary">
                        <div class="size-16 rounded-full bg-slate-100 flex items-center justify-center">
                            <i data-lucide="{{ $emptyIcon }}" class="size-8 text-slate-400"></i>
                        </div>
                        <div>
                            <p class="font-bold text-foreground text-base">{{ $emptyTitle }}</p>
                            <p class="text-sm mt-0.5">{{ $emptyText }}</p>
                        </div>
                    </div>
                </td>
            </tr>
            @else
            {{ $rows }}
            @endif
        </tbody>
    </x-ui.table>

    <div class="lg:hidden mb-5 space-y-3">
        @if ($paginator->isEmpty())
        <div class="rounded-2xl border border-dashed border-border bg-white px-6 py-12 text-center">
            <div class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-primary/10 text-primary">
                <i data-lucide="{{ $emptyIcon }}" class="size-6"></i>
            </div>
            <p class="mt-4 text-base font-bold text-foreground">{{ $emptyTitle }}</p>
            <p class="mt-1 text-sm text-secondary">{{ $emptyText }}</p>
        </div>
        @else
        {{ $cards }}
        @endif
    </div>

    <div class="mt-4">
        <x-ui.pagination :paginator="$paginator" hxTarget="#{{ $id }}" />
    </div>

    <script>
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    </script>
</div>
