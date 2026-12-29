@php
// Sumber nama disamakan dengan admin topbar
$user = auth()->user();
$fullNameWithTitle = $user->staff?->name_with_title ?? $user->staff?->name ?? 'Admin';
@endphp

<!-- ── Header ── -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-foreground text-2xl md:text-3xl font-bold mb-1">Dashboard Akademik</h1>
        <p class="text-secondary text-sm leading-relaxed">
            Selamat datang kembali, <span class="font-semibold text-foreground">{{ $fullNameWithTitle }}</span>
            — Tahun Ajaran {{ $data->academic_year->name }}, Semester {{$data->semester->label }}

            {{-- Margin top ditambahkan pada badge khusus di mobile agar sejajar saat turun baris --}}
            <span class="inline-flex items-center gap-1 mt-1.5 sm:mt-0 sm:ml-1 px-2 py-0.5 rounded-full text-[10px] font-bold {{ $data->stats->growth_students >= 0 ? 'bg-success/10 text-success-dark' : 'bg-error/10 text-error-dark' }} align-middle">
                <i data-lucide="{{ $data->stats->growth_students >= 0 ? 'trending-up' : 'trending-down' }}" class="size-2.5 shrink-0"></i>
                {{ $data->semester->label }} (Aktif)
            </span>
        </p>
    </div>

    {{-- Grup Tombol diubah menggunakan Grid di layar mobile --}}
    <div class="grid grid-cols-2 gap-2 sm:flex sm:items-center sm:gap-3 w-full md:w-auto mt-2 md:mt-0">

        <!-- Tombol Ekspor -->
        <button type="button" class="flex items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-2.5 sm:py-3 ring-1 ring-border hover:ring-primary rounded-full text-foreground font-semibold text-xs sm:text-sm transition-all duration-300 cursor-pointer bg-white w-full sm:w-auto">
            <i data-lucide="download-cloud" class="w-4 h-4 shrink-0"></i>
            <span class="whitespace-nowrap">Ekspor</span>
        </button>

        @unless(auth()->user()->isReadOnly())
        <!-- Tombol & Dropdown Cetak Laporan -->
        @php
        $reports = collect([
        ['Data Jurusan', 'book-open', 'concentration'],
        ['Data Peserta Didik', 'users', 'student-count'],
        ['Data Mutasi', 'arrow-right-left', 'mutation'],
        ])->map(fn ($r) => [
        'group' => 'Cetak Laporan',
        'label' => $r[0],
        'icon' => $r[1],
        'attrs' => [
        'hx-get' => route("admin.students.reports.{$r[2]}.modal"),
        'hx-target' => '#modal-container',
        'hx-swap' => 'outerHTML',
        ],
        ])->all();
        @endphp

        <x-ui.table.actions
            :actions="$reports"
            title="Cetak Laporan"
            x-init="$el.querySelector('button').insertAdjacentHTML('afterbegin', '<i data-lucide=printer class=size-4></i>'); $el.querySelector('button > span').innerHTML = '<span class=max-sm:hidden>Cetak </span>Laporan'; window.lucide?.createIcons()"
            class="w-full sm:w-auto [&>button]:w-full [&>button]:h-auto [&>button]:px-4 [&>button]:py-2.5 sm:[&>button]:py-3 [&>button]:border-primary [&>button]:bg-primary [&>button]:text-white [&>button]:font-bold sm:[&>button]:text-sm [&>button:hover]:bg-primary-hover [&_button_svg]:shrink-0" />
        @endunless
    </div>
</div>