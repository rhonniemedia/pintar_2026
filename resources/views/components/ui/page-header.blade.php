{{-- createItems: [['label' => ..., 'url' => ..., 'icon' => ...(opsional)]] --}}
@props(['title', 'subtitle' => null, 'createLabel' => 'Tambah', 'createIcon' => 'plus', 'createHeading' => null, 'createItems' => []])

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-5 sm:mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-foreground mb-1">{{ $title }}</h1>
            <p class="text-xs sm:text-sm text-secondary">{{ $subtitle }}</p>
        </div>

        <div class="flex items-center gap-2 w-full md:w-auto">
            {{ $actions ?? '' }}

            @if (count($createItems))
            <div class="relative inline-block text-left w-full md:w-auto" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                <button type="button" @click="open = !open" :aria-expanded="open"
                    class="flex items-center justify-center w-full md:w-auto gap-2 px-5 py-2.5 bg-primary hover:bg-primary-hover text-white rounded-full font-semibold text-sm transition-all duration-300 cursor-pointer shadow-sm shadow-primary/30">
                    <i data-lucide="{{ $createIcon }}" class="size-4"></i>
                    <span>{{ $createLabel }}</span>
                    <i data-lucide="chevron-down" class="size-4 ml-1 transition-transform" :class="open ? 'rotate-180' : ''"></i>
                </button>

                <div x-show="open" x-cloak x-transition.origin.top
                    class="absolute right-0 left-0 md:left-auto mt-2 w-full md:w-64 rounded-2xl border border-border bg-white shadow-xl p-2 flex flex-col z-50">
                    @if ($createHeading)
                    <p class="px-3 pt-2 pb-2 text-[10px] font-bold uppercase tracking-wider text-secondary border-b border-border mb-1.5">{{ $createHeading }}</p>
                    @endif
                    <div class="max-h-[60vh] overflow-y-auto flex flex-col gap-1">
                        @foreach ($createItems as $item)
                        <button type="button" @click="open = false"
                            hx-get="{{ $item['url'] }}" hx-target="#modal-form-container" hx-swap="innerHTML"
                            class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-secondary hover:bg-slate-100 hover:text-primary transition-all cursor-pointer text-left">
                            <i data-lucide="{{ $item['icon'] ?? 'file-text' }}" class="size-4 pointer-events-none"></i>
                            <span>{{ $item['label'] }}</span>
                        </button>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
