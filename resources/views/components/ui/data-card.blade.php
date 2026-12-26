{{-- rows: [['label' => ..., 'value' => ..., 'class' => ...(opsional)]] --}}
@props(['title', 'meta' => null, 'badge' => null, 'tone' => 'bg-emerald-50 text-emerald-700', 'date' => null, 'rows' => []])

<article {{ $attributes->class('space-y-3 rounded-[18px] border border-border bg-white p-4') }}>
    <div class="flex items-center justify-between gap-3 text-xs">
        <span class="rounded-full px-2.5 py-1 font-semibold {{ $tone }}">{{ $badge }}</span>
        <span class="tabular-nums text-secondary">{{ $date }}</span>
    </div>

    <div class="flex items-center gap-3">
        @isset($media)
        <div class="shrink-0 [&_.rounded-full]:!rounded-xl">{{ $media }}</div>
        @endisset
        <div class="min-w-0">
            <p class="truncate text-sm font-semibold text-foreground">{{ $title }}</p>
            <p class="text-xs text-secondary">{{ $meta }}</p>
        </div>
    </div>

    <dl class="space-y-1.5 text-xs">
        @foreach ($rows as $row)
        <div class="flex justify-between gap-3 rounded-[10px] border border-border bg-slate-50 px-3 py-2">
            <dt class="shrink-0 text-secondary">{{ $row['label'] }}</dt>
            <dd class="min-w-0 break-words text-right {{ $row['class'] ?? 'font-semibold text-foreground' }}">{{ $row['value'] }}</dd>
        </div>
        @endforeach
    </dl>

    @isset($actions)
    <div class="flex justify-end [&_a]:!h-9 [&_a]:!px-3.5 [&_a]:!text-xs [&_button]:!h-9 [&_button]:!px-3.5 [&_button]:!text-xs">
        {{ $actions }}
    </div>
    @endisset
</article>