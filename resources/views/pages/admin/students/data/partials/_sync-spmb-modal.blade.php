{{-- resources/views/pages/admin/students/data/partials/_sync-spmb-modal.blade.php --}}

<div x-data="{ isSyncingBtn: false, isDoneBtn: false }"
    x-init="$watch('syncModalOpen', value => { if (value) isDoneBtn = false })"
    @all-sync-finished.window="isSyncingBtn = false; isDoneBtn = true">

    <x-ui.modal
        show="syncModalOpen"
        maxWidth="lg"
        title="Tarik Data dari SPMB"
        subtitle="Tarik data peserta didik baru yang lolos seleksi."
        icon="calendar-sync"
        :buttons="[
            ['type' => 'cancel', 'attrs' => ['x-show' => '!isDoneBtn']],
            ['type' => 'button', 'variant' => 'primary', 'label' => 'Mulai Sinkronisasi', 'icon' => 'download-cloud', 'attrs' => [
                'x-show' => '!isSyncingBtn && !isDoneBtn',
                '@click' => 'isSyncingBtn = true; $dispatch(\'start-real-sync\')',
            ]],
            ['type' => 'button', 'variant' => 'primary', 'label' => 'Menyinkronkan...', 'icon' => 'loader-2', 'attrs' => [
                'x-show' => 'isSyncingBtn',
                'x-cloak' => true,
                'disabled' => true,
                'class' => '[&_svg]:animate-spin',
            ]],
            ['type' => 'close', 'variant' => 'primary', 'icon' => 'check-circle-2', 'attrs' => [
                'x-show' => 'isDoneBtn',
                'x-cloak' => true,
            ]],
        ]">

        {{-- Info Box --}}
        <div class="bg-blue-50/50 border border-blue-100 p-4 rounded-xl flex gap-3">
            <i data-lucide="info" class="size-5 text-blue-600 shrink-0 mt-0.5"></i>
            <div>
                <p class="text-sm font-bold text-blue-800">Informasi Sinkronisasi</p>
                <p class="text-sm text-blue-700 mt-1 leading-relaxed">
                    Data di bawah ini ditarik secara <em>real-time</em> dari aplikasi SPMB. Proses sinkronisasi akan mengimpor peserta dan mengabaikan data yang sudah ada (mencegah duplikasi).
                </p>
            </div>
        </div>

        {{-- Container Target HTMX --}}
        <div id="spmb-info-container">
            <div class="min-h-[120px] flex items-center justify-center border border-dashed border-border rounded-xl bg-white p-6">
                <div class="flex flex-col items-center justify-center text-secondary">
                    <i data-lucide="loader-2" class="size-6 animate-spin mb-2 text-primary"></i>
                    <span class="text-sm font-medium">Memeriksa ketersediaan data di SPMB...</span>
                </div>
            </div>
        </div>

    </x-ui.modal>
</div>