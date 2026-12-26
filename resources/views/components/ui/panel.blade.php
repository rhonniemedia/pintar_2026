@props(['title', 'subtitle' => null, 'icon' => 'list'])

<div {{ $attributes->class('lg:rounded-2xl lg:border lg:border-border lg:bg-white lg:p-5') }}>
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-5">
        <div class="flex items-center gap-3 min-w-0">
            <div class="hidden lg:flex size-10 rounded-xl bg-primary/10 text-primary items-center justify-center shrink-0">
                <i data-lucide="{{ $icon }}" class="size-5"></i>
            </div>
            <div class="min-w-0">
                <h2 class="text-base sm:text-lg lg:leading-tight font-bold text-foreground">{{ $title }}</h2>
                <p class="text-xs sm:text-sm lg:leading-snug text-secondary mt-0.5 sm:mt-1 lg:mt-0">{{ $subtitle }}</p>
            </div>
        </div>

        {{ $filters ?? '' }}
    </div>

    {{ $slot }}
</div>
