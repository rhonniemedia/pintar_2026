{{--
    Komponen aksi baris tabel.
      - Aksi <= $max (default 2)  : tombol/link ikon langsung tampil.
      - Aksi  > $max              : dropdown (posisi fixed + drop-up otomatis, tidak terpotong overflow).

    Props:
      actions  array item aksi (lihat di bawah)
      title    label tombol dropdown (default 'Aksi'); tidak ditampilkan di dalam menu
      max      batas jumlah aksi sebelum jadi dropdown (default 2)
      labeled  true = tombol selalu berlabel (untuk mobile card);
               false = ikon titik tiga, berlabel mulai 2xl

    Item $actions:
      label    (wajib)  teks / tooltip
      icon     nama ikon lucide
      tag      'button' | 'a' (default 'button')
      variant  'default' | 'danger'
      group    judul grup di dropdown (opsional; item tanpa grup tampil di atas tanpa judul)
      show     false untuk menyembunyikan, tidak dihitung ke jumlah aksi
      disabled true untuk menonaktifkan item
      attrs    atribut HTML apa saja: ['href' => ..., 'hx-get' => ..., '@click' => ...]
      confirm  shortcut dialog hapus: ['title', 'message', 'url', 'method'?, 'target'?, 'confirmText'?, 'cancelText'?]
--}}
@props([
'actions' => [],
'title' => 'Aksi',
'max' => 2,
'labeled' => false,
])
@php
$js = fn ($v) => json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

$items = collect($actions)
->filter(fn ($a) => $a['show'] ?? true)
->values()
->map(function ($a) use ($js) {
$attrs = $a['attrs'] ?? [];

if (! empty($a['confirm'])) {
$c = $a['confirm'];
$attrs['@click'] = 'ShowConfirm({ title: ' . $js($c['title'] ?? 'Hapus data?')
. ', message: ' . $js($c['message'] ?? '')
. ', confirmText: ' . $js($c['confirmText'] ?? 'Ya, Hapus')
. ', cancelText: ' . $js($c['cancelText'] ?? 'Batal')
. ' }, () => { htmx.ajax(' . $js($c['method'] ?? 'DELETE')
. ', ' . $js($c['url'] ?? '')
. ', { target: ' . $js($c['target'] ?? '#master-data-container')
. ", swap: 'none' }); })";
}

$a['tag'] = ($a['tag'] ?? 'button') === 'a' ? 'a' : 'button';

// Jangan jalankan e() pada href agar query string URL tidak ter-escape ganda
$a['attrs'] = collect($attrs)
->map(function ($v, $k) {
if (! is_string($v)) {
return $v;
}

return $k === 'href' ? $v : e($v);
})
->all();

return $a;
});

$triggerSize = $labeled ? 'h-8 px-3' : 'size-8 2xl:size-auto 2xl:px-3 2xl:py-1.5';
$dotsCls = $labeled ? 'hidden' : 'size-4 2xl:hidden';
$labelCls = $labeled ? '' : 'hidden 2xl:inline';
$chevronCls = $labeled ? 'size-4' : 'hidden 2xl:inline size-4';
@endphp

@if ($items->isEmpty())
{{-- tidak ada aksi --}}
@elseif ($items->count() <= $max)
    {{-- ===== MODE TOMBOL / LINK LANGSUNG ===== --}}
    <div x-data="{}" {{ $attributes->class('inline-flex items-center gap-2') }}>
    @foreach ($items as $item)
    @php
    $tag = $item['tag'];
    $danger = ($item['variant'] ?? 'default') === 'danger';
    $disabled = ! empty($item['disabled']);
    $attrs = $item['attrs'];

    if ($tag === 'a' && $disabled) {
    unset($attrs['href']);
    }
    @endphp
    <{{ $tag }}
        @if ($tag==='button' )
        type="button"
        @if ($disabled) disabled @endif
        @else
        @if ($disabled) aria-disabled="true" tabindex="-1" @endif
        @endif
        title="{{ $item['label'] }}"
        aria-label="{{ $item['label'] }}"
        {{ (new \Illuminate\View\ComponentAttributeBag($attrs))->class([
                    'inline-flex items-center justify-center gap-1.5 h-8 rounded-lg border border-border bg-white text-secondary transition-all',
                    $labeled ? 'px-3' : 'w-8',
                    $disabled
                        ? 'opacity-50 cursor-not-allowed pointer-events-none'
                        : ($danger
                            ? 'hover:bg-error/10 hover:text-error hover:border-error/30 cursor-pointer'
                            : 'hover:bg-primary/10 hover:text-primary hover:border-primary/30 cursor-pointer'),
                ]) }}>
        <i data-lucide="{{ $item['icon'] ?? 'circle' }}" class="size-4 pointer-events-none"></i>
        @if ($labeled)
        <span class="text-xs font-medium">{{ $item['label'] }}</span>
        @endif
    </{{ $tag }}>
    @endforeach
    </div>
    @else
    {{-- ===== MODE DROPDOWN ===== --}}
    <div x-data="{
            open: false,
            menuX: 0,
            menuY: 0,
            toggle() {
                if (this.open) {
                    this.open = false;
                    return;
                }
                this.open = true;
                this.$nextTick(() => requestAnimationFrame(() => {
                    const btn = this.$refs.button.getBoundingClientRect();
                    const menu = { width: this.$refs.menu.offsetWidth, height: this.$refs.menu.offsetHeight };
                    const spaceBelow = window.innerHeight - btn.bottom;
                    const spaceAbove = btn.top;
                    const dropUp = spaceBelow < menu.height && spaceAbove > menu.height;

                    const rawX = btn.right - menu.width;
                    const maxX = Math.max(8, window.innerWidth - menu.width - 8);
                    this.menuX = Math.min(Math.max(8, rawX), maxX);
                    this.menuY = dropUp ? Math.max(8, btn.top - menu.height - 4) : (btn.bottom + 4);
                }));
            }
        }"
        @click.outside="open = false"
        @keydown.escape.window="open = false"
        @scroll.window.capture="open = false"
        @resize.window="open = false"
        {{ $attributes->class('relative inline-block text-left') }}>

        <button x-ref="button" type="button" @click="toggle()" title="{{ $title }}" aria-label="{{ $title }}"
            aria-haspopup="menu" :aria-expanded="open"
            class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-border bg-white text-sm font-medium text-foreground hover:bg-muted transition-colors focus:outline-none cursor-pointer whitespace-nowrap {{ $triggerSize }}">
            <i data-lucide="ellipsis-vertical" class="pointer-events-none {{ $dotsCls }}"></i>
            <span class="{{ $labelCls }}">{{ $title }}</span>
            <span class="inline-flex transition-transform duration-200" :class="{ 'rotate-180': open }">
                <i data-lucide="chevron-down" class="pointer-events-none {{ $chevronCls }}"></i>
            </span>
        </button>

        {{-- p-1.5: item yang di-hover tidak menempel ke tepi menu --}}
        <div x-ref="menu" x-show="open" x-cloak role="menu" @click="open = false"
            x-transition:enter="transition ease-out duration-100"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-75"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            :style="`top: ${menuY}px; left: ${menuX}px;`"
            class="fixed z-[9999] flex w-56 flex-col rounded-xl border border-border bg-white p-1.5 text-left shadow-lg origin-top-right">

            @foreach ($items->groupBy(fn ($a) => (string) ($a['group'] ?? '')) as $group => $groupItems)
            @unless ($loop->first)
            <div class="my-1 border-t border-border"></div>
            @endunless
            @if ((string) $group !== '')
            <div class="px-2.5 pb-1 pt-1.5 text-[11px] font-semibold uppercase tracking-wider text-secondary">{{ $group }}</div>
            @endif

            @foreach ($groupItems as $item)
            @php
            $tag = $item['tag'];
            $danger = ($item['variant'] ?? 'default') === 'danger';
            $disabled = ! empty($item['disabled']);
            $attrs = $item['attrs'];

            if ($tag === 'a' && $disabled) {
            unset($attrs['href']);
            }
            @endphp
            <{{ $tag }}
                role="menuitem"
                @if ($tag==='button' )
                type="button"
                @if ($disabled) disabled @endif
                @else
                @if ($disabled) aria-disabled="true" tabindex="-1" @endif
                @endif
                {{ (new \Illuminate\View\ComponentAttributeBag($attrs))->class([
                            'flex w-full items-center gap-2.5 rounded-lg px-2.5 py-2 text-left text-sm transition-colors',
                            $disabled
                                ? ($danger ? 'text-error' : 'text-foreground') . ' opacity-50 cursor-not-allowed pointer-events-none'
                                : ($danger
                                    ? 'text-error hover:bg-error/10 cursor-pointer'
                                    : 'text-foreground hover:bg-muted cursor-pointer'),
                        ]) }}>
                <i data-lucide="{{ $item['icon'] ?? 'circle' }}" class="size-4 shrink-0 pointer-events-none {{ $danger ? '' : 'text-secondary' }}"></i>
                <span class="truncate">{{ $item['label'] }}</span>
            </{{ $tag }}>
            @endforeach
            @endforeach
        </div>
    </div>
    @endif