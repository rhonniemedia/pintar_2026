{{--
    Dua cara pakai:
    1. Lama : isi sendiri lewat slot (tanpa title, fields, buttons). Hasilnya sama seperti sebelumnya.
    2. Data : title, subtitle, icon, fields, buttons. Slot tetap bisa dipakai untuk isian tambahan.

    fields : [['label', 'name', 'type' => select|searchable|text|number|date|email|textarea|hidden,
               'options', 'value', 'placeholder', 'required']]
             options: [nilai => label] atau [['value' => ..., 'label' => ...]]
    buttons: cukup ['type' => ...]. 'label', 'icon', 'variant', 'attrs', 'show' opsional.
             type   : submit (Simpan), cancel (Batal), close (Tutup), reset, apply (Terapkan),
                      edit, delete (Hapus), button (bebas, atur lewat attrs)
             apply  : 'url', 'target', 'include'
             edit   : 'url', 'target'?, 'swap'?
             delete : 'url', 'target'?, 'title'?, 'message'?
             variant: primary | secondary | danger
             reset  : jika ada tombol apply, filter dikosongkan lalu diterapkan;
                      jika tidak, isian kembali ke nilai awal (perlu window.Alpine)
    form   : atribut <form>, mis. ['hx-post' => $url, 'hx-swap' => 'none']
    id     : id wadah isian
--}}
@props([
'show',
'maxWidth' => 'lg',
'id' => null,
'title' => null,
'subtitle' => null,
'icon' => 'file-text',
'fields' => [],
'buttons' => [],
'form' => [],
])

@php
// PERBAIKAN 1: Tambahkan prefix 'sm:' di setiap class agar max-width HANYA aktif di desktop.
// Di mobile, modal akan murni w-full sehingga jarak p-4 (16px) di kiri-kanan-atas-bawah akan presisi sama.
$maxWidthClass = [
'sm' => 'sm:max-w-sm',
'md' => 'sm:max-w-md',
'lg' => 'sm:max-w-lg',
'xl' => 'sm:max-w-xl',
'2xl' => 'sm:max-w-2xl',
'3xl' => 'sm:max-w-3xl',
'4xl' => 'sm:max-w-4xl',
'full' => 'sm:max-w-full',
][$maxWidth] ?? 'sm:max-w-lg';

$id = $id ?? 'modal-' . \Illuminate\Support\Str::random(6);
$structured = $title || count($fields);
$inputClass = 'w-full bg-white border border-border rounded-xl px-3.5 py-2.5 text-sm text-foreground focus:outline-none focus:border-primary transition-colors';
$variants = [
'primary' => 'flex-1 sm:flex-none sm:min-w-[140px] bg-primary text-white hover:bg-primary/90 shadow-sm shadow-primary/30',
'secondary' => 'flex-1 sm:flex-none border border-border bg-white text-secondary hover:bg-muted hover:border-gray-300',
'danger' => 'flex-1 sm:flex-none border border-error/20 bg-error/5 text-error hover:bg-error/10',
];

// type => [label, ikon, variant]
$presets = [
'submit' => ['Simpan', 'save', 'primary'],
'apply' => ['Terapkan', 'check', 'primary'],
'cancel' => ['Batal', 'x', 'secondary'],
'close' => ['Tutup', 'x', 'secondary'],
'reset' => ['Reset', 'rotate-ccw', 'secondary'],
'edit' => ['Edit', 'pencil', 'primary'],
'delete' => ['Hapus', 'trash-2', 'danger'],
'button' => ['', null, 'secondary'],
];

$buttons = collect($buttons)->filter(fn ($b) => $b['show'] ?? true)->values()->all();
$hasApply = collect($buttons)->contains(fn ($b) => ($b['type'] ?? null) === 'apply');

// Form: tombol submit mati selama isian wajib kosong, dan menampilkan "Memproses..." saat dikirim.
// data-no-loader karena tombol sudah punya indikator sendiri.
if ($form) {
$requiredNames = collect($fields)->filter(fn ($f) => ! empty($f['required']))->pluck('name')->values()->all();

$form = array_merge([
'novalidate' => true,
'data-no-loader' => true,
'x-data' => '{ saving: false, isValid: false, required: ' . \Illuminate\Support\Js::from($requiredNames) . ', '
. 'check() { const data = new FormData(this.$root); '
. 'this.isValid = this.required.every(name => String(data.get(name) ?? \'\').trim() !== \'\') } }',
'x-init' => '$nextTick(() => check())',
'@input' => 'check()',
'@change' => 'check()',
'@htmx:confirm' => 'if ($event.detail.elt !== $el) return; if (!isValid) $event.preventDefault(); else saving = true',
'@htmx:after-request' => 'saving = false',
], $form);
}

// Nilai awal untuk reset pada form
$initial = collect($fields)->mapWithKeys(fn ($f) => [$f['name'] => (string) old($f['name'], $f['value'] ?? '')])->all();
@endphp

<div x-show="{{ $show }}" x-cloak
    class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-3 sm:p-6">

    {{-- Backdrop (Latar Belakang Hitam Transparan) --}}
    <div x-show="{{ $show }}"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-black/50"
        @click="{{ $show }} = false">
    </div>

    {{-- Panel Modal Utama --}}
    {{-- Mobile: muncul dari bawah dan turun saat ditutup. Desktop: tetap turun dari atas. --}}
    <div x-show="{{ $show }}"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="translate-y-[110%] sm:-translate-y-12 sm:opacity-0"
        x-transition:enter-end="translate-y-0 sm:opacity-100"
        x-transition:leave="transition ease-in duration-300 sm:duration-200"
        x-transition:leave-start="translate-y-0 sm:opacity-100"
        x-transition:leave-end="translate-y-[110%] sm:-translate-y-12 sm:opacity-0"
        class="relative z-10 bg-white rounded-2xl w-full {{ $maxWidthClass }} h-auto max-h-[90dvh] sm:max-h-[90vh] flex flex-col overflow-hidden shadow-2xl">
        @if ($form)
        <form {{ new \Illuminate\View\ComponentAttributeBag($form) }} class="flex flex-col flex-auto min-h-0">
            @unless (isset($form['hx-get']))
            @csrf
            @endunless
            @endif

            {{-- HEADER --}}
            @if ($title)
            <div class="flex items-start sm:items-center justify-between gap-3 px-4 sm:px-6 py-4 sm:py-5 border-b border-border bg-slate-50/50 shrink-0">
                <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                    <div class="size-11 sm:size-12 rounded-full bg-primary/10 text-primary flex items-center justify-center shrink-0 shadow-sm">
                        <i data-lucide="{{ $icon }}" class="size-5 sm:size-6"></i>
                    </div>
                    <div class="min-w-0">
                        <h3 class="font-bold text-foreground text-base sm:text-lg leading-tight truncate">{{ $title }}</h3>
                        @if ($subtitle)
                        <p class="text-xs sm:text-sm text-secondary mt-0.5 truncate">{{ $subtitle }}</p>
                        @endif
                    </div>
                </div>
                <button type="button" @click="{{ $show }} = false" aria-label="Tutup"
                    class="size-8 sm:size-9 flex items-center justify-center rounded-lg border border-border bg-white text-secondary hover:bg-error/10 hover:text-error hover:border-error/30 transition-colors cursor-pointer shrink-0">
                    <i data-lucide="x" class="size-4 pointer-events-none"></i>
                </button>
            </div>
            @endif

            {{-- ISI --}}
            @if ($structured)
            <div id="{{ $id }}" class="flex-1 min-h-0 overflow-y-auto p-4 sm:p-6 space-y-4 sm:space-y-5 bg-slate-50/35">
                @foreach ($fields as $field)
                @php
                $type = $field['type'] ?? 'select';
                $name = $field['name'];
                $value = $field['value'] ?? '';
                $options = collect($field['options'] ?? [])
                ->map(fn ($label, $key) => is_array($label) ? $label : ['value' => $key, 'label' => $label])
                ->values()->all();
                @endphp

                @if ($type === 'hidden')
                <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                @else
                <div>
                    <label class="block text-[10px] sm:text-xs font-semibold text-secondary uppercase tracking-wider mb-1.5 sm:mb-2">{{ $field['label'] }}
                        @if (! empty($field['required'])) <span class="text-error">*</span> @endif
                    </label>

                    @if ($type === 'select')
                    <x-ui.select :name="$name" :options="$options" :value="$value" :placeholder="$field['placeholder'] ?? '-- Pilih --'" />
                    @elseif ($type === 'searchable')
                    <x-ui.searchable-select :name="$name" :options="$options" :value="$value" :placeholder="$field['placeholder'] ?? '-- Pilih --'" :required="$field['required'] ?? false" />
                    @elseif ($type === 'textarea')
                    <textarea name="{{ $name }}" rows="3" class="{{ $inputClass }}" placeholder="{{ $field['placeholder'] ?? '' }}" @required($field['required'] ?? false)>{{ old($name, $value) }}</textarea>
                    @else
                    <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $value) }}" class="{{ $inputClass }}" placeholder="{{ $field['placeholder'] ?? '' }}" @required($field['required'] ?? false)>
                    @endif

                    @error($name)
                    <p class="mt-1 text-xs text-error">{{ $message }}</p>
                    @enderror
                </div>
                @endif
                @endforeach

                {{ $slot }}
            </div>
            @else
            {{ $slot }}
            @endif

            {{-- FOOTER --}}
            @if (count($buttons))
            <div class="px-4 sm:px-6 py-3.5 sm:py-4 border-t border-border bg-slate-50/50 flex items-stretch sm:flex-wrap sm:items-center justify-end gap-2 shrink-0">
                @foreach ($buttons as $button)
                @php
                $type = $button['type'] ?? 'button';
                [$presetLabel, $presetIcon, $presetVariant] = $presets[$type] ?? $presets['button'];
                $buttonLabel = $button['label'] ?? $presetLabel;
                $buttonIcon = $button['icon'] ?? $presetIcon;
                $variant = $button['variant'] ?? $presetVariant;
                $attrs = [];

                if (in_array($type, ['close', 'cancel'])) {
                $attrs['@click'] = $show . ' = false';
                }

                if ($type === 'reset' && $hasApply) {
                $attrs['@click'] = "const footer = \$el.parentElement; \$dispatch('reset-filters'); "
                . "document.querySelectorAll('#{$id} input:not([name=_token]), #{$id} textarea').forEach(el => el.value = ''); "
                . "setTimeout(() => footer.querySelector('[data-apply]').click(), 50)";
                } elseif ($type === 'reset') {
                $attrs['@click'] = 'const values = ' . \Illuminate\Support\Js::from($initial) . '; '
                . "document.querySelectorAll('#{$id} [name]').forEach(el => { "
                . "if (!(el.name in values)) return; const value = values[el.name]; el.value = value; "
                . "if (el.type !== 'hidden') return; const data = Alpine.\$data(el.closest('[x-data]')); "
                . "if (!('selectedId' in data)) return; data.selectedId = value; "
                . "const option = data.options.find(o => String(o.value) === value); "
                . "data.selectedLabel = option ? option.label : ''; "
                . "if ('search' in data) data.search = data.selectedLabel; })";
                }

                if ($type === 'apply') {
                $attrs = [
                'data-apply' => true,
                'hx-get' => $button['url'],
                'hx-include' => '#' . $id . (empty($button['include']) ? '' : ', ' . $button['include']),
                'hx-target' => $button['target'],
                'hx-select' => $button['target'],
                'hx-swap' => 'outerHTML',
                'hx-push-url' => 'true',
                '@click' => $show . ' = false',
                ];
                }

                if ($type === 'edit') {
                $attrs = [
                'hx-get' => $button['url'],
                'hx-target' => $button['target'] ?? '#modal-form-container',
                'hx-swap' => $button['swap'] ?? 'innerHTML',
                '@click' => $show . ' = false',
                ];
                }

                if ($type === 'delete') {
                $js = fn ($v) => (string) \Illuminate\Support\Js::from($v);
                $attrs['@click'] = 'ShowConfirm({ title: ' . $js($button['title'] ?? 'Hapus data?')
                . ', message: ' . $js($button['message'] ?? 'Data yang dihapus tidak dapat dikembalikan.')
                . ", confirmText: 'Ya, Hapus' }, () => { " . $show . " = false; htmx.ajax('DELETE', " . $js($button['url'])
                . ', { target: ' . $js($button['target'] ?? 'body') . ", swap: 'none' }) })";
                }

                if ($type === 'submit' && $form) {
                $attrs[':disabled'] = 'saving || !isValid';
                }

                // attrs dari data selalu menang
                $attrs = array_merge($attrs, $button['attrs'] ?? []);
                @endphp
                <button type="{{ $type === 'submit' ? 'submit' : 'button' }}"
                    {{ (new \Illuminate\View\ComponentAttributeBag($attrs))->class([
                    'flex min-w-0 items-center justify-center gap-2 px-3 sm:px-5 py-2.5 rounded-xl text-sm font-semibold text-center leading-tight transition-all cursor-pointer sm:whitespace-nowrap',
                    $variants[$variant] ?? $variants['secondary'],
                    'disabled:opacity-70 disabled:cursor-not-allowed',
                ]) }}>
                    @if ($type === 'submit' && $form)
                    <span x-show="!saving" class="flex items-center gap-2">
                        @if ($buttonIcon)
                        <i data-lucide="{{ $buttonIcon }}" class="size-4 shrink-0 pointer-events-none"></i>
                        @endif
                        <span>{{ $buttonLabel }}</span>
                    </span>
                    <span x-show="saving" x-cloak class="flex items-center gap-2">
                        <i data-lucide="loader-2" class="size-4 shrink-0 animate-spin"></i>
                        <span>Memproses...</span>
                    </span>
                    @else
                    @if ($buttonIcon)
                    <i data-lucide="{{ $buttonIcon }}" class="size-4 shrink-0 pointer-events-none"></i>
                    @endif
                    <span>{{ $buttonLabel }}</span>
                    @endif
                </button>
                @endforeach
            </div>
            @endif

            @if ($form)
        </form>
        @endif
    </div>

</div>

@if ($structured)
<script>
    if (typeof lucide !== 'undefined') lucide.createIcons();
</script>
@endif