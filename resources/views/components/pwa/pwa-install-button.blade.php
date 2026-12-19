<div
    x-data="pwaInstall()"
    x-show="canInstall"
    x-cloak
    x-transition.opacity.duration.300ms
    class="w-full">
    <button
        type="button"
        @click="install()"
        :disabled="installing"
        class="inline-flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 active:scale-[0.99] text-white text-sm font-semibold shadow-sm transition-all cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed">
        <i data-lucide="download" class="size-4 shrink-0"></i>
        <span x-text="installing ? 'Memasang...' : 'Install Aplikasi Pintar'"></span>
    </button>
</div>