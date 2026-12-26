{{-- filters: [['name', 'options', 'value', 'placeholder', 'icon', 'searchable']]; kosongkan jika hanya butuh pencarian --}}
@props(['url', 'listId', 'search' => '', 'searchPlaceholder' => 'Cari...', 'filters' => []])

            <form id="filter-form" @submit.prevent x-data="{ query: @js($search ?? '') }"
                class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full lg:w-auto">

                @foreach ($filters as $filter)
                <div class="relative w-full sm:w-48 lg:w-52"
                    hx-get="{{ $url }}" hx-include="#filter-form" hx-trigger="change"
                    hx-target="#{{ $listId }}" hx-select="#{{ $listId }}" hx-swap="outerHTML" hx-push-url="true">
                    <i data-lucide="{{ $filter['icon'] ?? 'filter' }}" class="absolute left-3.5 top-1/2 -translate-y-1/2 size-4 text-secondary z-10 pointer-events-none"></i>
                    <div class="[&>div>button]:pl-10 [&>div>div>input]:pl-10">
                        @if ($filter['searchable'] ?? false)
                        <x-ui.searchable-select :name="$filter['name']" :options="$filter['options']" :value="$filter['value'] ?? ''" :placeholder="$filter['placeholder'] ?? 'Semua'" />
                        @else
                        <x-ui.select :name="$filter['name']" :options="$filter['options']" :value="$filter['value'] ?? ''" :placeholder="$filter['placeholder'] ?? 'Semua'" />
                        @endif
                    </div>
                </div>
                @endforeach

                <div class="relative w-full sm:w-auto flex items-center">
                    <i data-lucide="search" class="absolute left-3 size-4 transition-colors" :class="query.length > 0 ? 'text-primary' : 'text-secondary'"></i>
                    <input x-ref="searchInput" type="text" name="search" x-model="query"
                        placeholder="{{ $searchPlaceholder }}" autocomplete="off"
                        hx-get="{{ $url }}" hx-include="#filter-form" hx-trigger="keyup changed delay:400ms, search"
                        hx-target="#{{ $listId }}" hx-select="#{{ $listId }}" hx-swap="outerHTML" hx-push-url="true" data-no-loader
                        class="h-11 w-full sm:w-56 md:w-64 bg-white border rounded-xl pl-10 pr-10 text-sm focus:outline-none focus:border-primary transition-all"
                        :class="query.length > 0 ? 'border-primary/50 text-foreground font-medium' : 'border-border text-foreground'">
                    <button type="button" x-show="query.length > 0" x-cloak aria-label="Hapus pencarian"
                        @click="query = ''; $nextTick(() => $refs.searchInput.dispatchEvent(new Event('search')))"
                        class="absolute right-3 flex items-center justify-center size-5 rounded-full bg-slate-100 hover:bg-error/10 text-secondary hover:text-error transition-all cursor-pointer">
                        <i data-lucide="x" class="size-3"></i>
                    </button>
                </div>
            </form>
