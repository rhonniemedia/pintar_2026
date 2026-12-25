@props(['tabs' => []])

{{--
    Tab dan isi modal detail siswa/alumni/wali. Butuh variabel Alpine `tab` di elemen induk.
    $tabs: [['key', 'label', 'icon', 'sections' => [['title', 'icon', 'items' => [[label, nilai, keterangan?]]]]]]
--}}
<div class="shrink-0 border-b border-border bg-white px-4 sm:px-6 pt-1">
    <div class="flex items-stretch gap-1 -mb-px" role="tablist">
        @foreach ($tabs as $t)
        <button type="button" role="tab"
            @click="tab = '{{ $t['key'] }}'; $nextTick(() => { const body = $root.querySelector('[data-detail-body]'); if (body) body.scrollTop = 0 })"
            :aria-selected="tab === '{{ $t['key'] }}'"
            :class="tab === '{{ $t['key'] }}'
                ? 'border-b-2 border-b-primary text-primary'
                : 'border-b-2 border-b-transparent text-secondary hover:text-foreground hover:bg-slate-50/70'"
            class="flex-1 min-w-0 flex flex-col items-center justify-center gap-1.5 px-2 sm:px-3 py-3 text-xs font-semibold leading-none text-center transition-colors cursor-pointer">
            <i data-lucide="{{ $t['icon'] }}" class="size-5 shrink-0"></i>
            <span class="truncate max-w-full">{{ $t['label'] }}</span>
        </button>
        @endforeach
    </div>
</div>

<div data-detail-body class="flex-1 min-h-0 overflow-y-auto h-[55vh] px-5 sm:px-8 py-6">
    @foreach ($tabs as $t)
    <div x-show="tab === '{{ $t['key'] }}'" @if (! $loop->first) x-cloak @endif role="tabpanel" class="space-y-8">
        @forelse ($t['sections'] as $section)
        <section>
            <div class="flex items-center gap-2.5">
                <span class="size-7 rounded-lg bg-primary/10 text-primary flex items-center justify-center shrink-0">
                    <i data-lucide="{{ $section['icon'] }}" class="size-4"></i>
                </span>
                <h4 class="text-sm font-bold text-foreground">{{ $section['title'] }}</h4>
            </div>
            <dl class="mt-2 divide-y divide-border/60">
                @forelse ($section['items'] as $item)
                @php $isEmpty = blank($item[1]) || $item[1] === '-'; @endphp
                <div class="flex flex-row items-baseline justify-between gap-4 sm:gap-6 py-3">
                    <dt class="w-[42%] sm:w-[40%] shrink-0 text-[13px] text-secondary pr-2">{{ $item[0] }}</dt>
                    <dd class="flex-1 sm:flex-none sm:w-[60%] min-w-0 text-right sm:text-left text-sm tabular-nums break-words {{ $isEmpty ? 'text-secondary/50' : 'font-medium text-foreground' }}">
                        {{ $isEmpty ? '–' : $item[1] }}
                        @if (! $isEmpty && filled($item[2] ?? null))
                        <span class="ml-1.5 text-xs font-normal text-secondary">{{ $item[2] }}</span>
                        @endif
                    </dd>
                </div>
                @empty
                <p class="py-3 text-sm text-secondary">Belum ada data.</p>
                @endforelse
            </dl>
        </section>
        @empty
        <p class="py-10 text-center text-sm text-secondary">Belum ada data.</p>
        @endforelse
    </div>
    @endforeach
</div>