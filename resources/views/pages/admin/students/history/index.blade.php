@php
// Persiapan opsi tahun untuk x-ui.select di dalam filter-bar
$yearOptionsList = [
['value' => '', 'label' => 'Semua Tahun']
];
foreach ($yearOptions ?? [] as $year) {
$yearOptionsList[] = [
'value' => $year,
'label' => (string) $year
];
}
@endphp

@extends('layouts.main.admin')

@section('title', 'Riwayat Peserta Didik')
@section('page_title', 'Riwayat Peserta Didik')
@section('page_subtitle', 'Rekam jejak siswa yang sudah lulus, keluar, atau pindah')

@section('content')
<div class="px-5 py-8 md:p-8"
    x-data="{
        filterModalOpen: false,
        isFilterActive: {{ ($filterExitStatus || $filterConcentration || $filterExitSemester || $filterYear) ? 'true' : 'false' }},
        checkFilterStatus() {
            const exitStatus = document.querySelector('[name=filter_exit_status]')?.value || '';
            const concentration = document.querySelector('[name=filter_concentration]')?.value || '';
            const exitSemester = document.querySelector('[name=filter_exit_semester]')?.value || '';
            const year = document.querySelector('[name=filter_year]')?.value || '';

            this.isFilterActive = (exitStatus !== '' || concentration !== '' || exitSemester !== '' || year !== '');
        }
    }"
    @htmx:after-request.document="checkFilterStatus()">

    <x-ui.page-header
        title="Riwayat Peserta Didik"
        subtitle="Data siswa yang sudah tidak aktif: lulus, keluar, atau pindah sekolah.">
        <x-slot:actions>
            <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-center sm:gap-3 w-full md:w-auto">
                @unless(auth()->user()->isReadOnly())
                <button type="button" class="flex items-center justify-center gap-2 px-3 sm:px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-full font-semibold text-sm transition-all duration-300 cursor-pointer shadow-sm shadow-emerald-600/30 whitespace-nowrap">
                    <i data-lucide="download" class="size-4 shrink-0"></i>
                    <span>Download</span>
                </button>
                @endunless

                <a href="{{ route('admin.students.history.index') }}"
                    onclick="document.getElementById('refresh-icon-riwayat').classList.add('animate-spin');"
                    class="flex items-center justify-center gap-2 px-3 sm:px-4 py-2.5 ring-1 ring-border hover:ring-primary rounded-full text-foreground font-semibold text-sm transition-all bg-white cursor-pointer whitespace-nowrap">
                    <i id="refresh-icon-riwayat" data-lucide="refresh-cw" class="size-4 shrink-0"></i>
                    <span>Segarkan</span>
                </a>
            </div>
        </x-slot:actions>
    </x-ui.page-header>

    @include('pages.admin.students.history.partials._stats-cards', [
    'totalHistoryStats' => $totalHistoryStats,
    'transferInStats' => $transferInStats,
    'transferOutStats' => $transferOutStats,
    'droppedOutStats' => $droppedOutStats,
    'deceasedStats' => $deceasedStats,
    ])

    <x-ui.panel title="Daftar Riwayat" subtitle="Gunakan fitur pencarian dan filter untuk merampingkan data." icon="history">
        <x-slot:filters>
            <div class="flex items-center gap-2 w-full lg:w-auto">
                <div class="flex-1 lg:flex-none">
                    <x-ui.filter-bar
                        :url="route('admin.students.history.index')"
                        list-id="students-history-container"
                        :search="$search ?? ''"
                        search-placeholder="Cari peserta..."
                        :filters="[['name' => 'filter_year', 'options' => $yearOptionsList, 'value' => $filterYear ?? '', 'placeholder' => 'Semua Tahun', 'icon' => 'calendar-days']]" />
                </div>

                {{-- Tombol Filter Lengkap (Modal) --}}
                <button
                    type="button"
                    @click="filterModalOpen = true"
                    title="Filter Lengkap"
                    class="relative flex h-11 w-11 items-center justify-center rounded-xl border border-border bg-white hover:bg-muted transition-colors cursor-pointer focus:outline-none shrink-0">
                    <i data-lucide="filter" class="size-4 text-secondary"></i>

                    <span
                        x-show="isFilterActive"
                        x-cloak
                        x-transition:enter="transition ease-out duration-200 transform"
                        x-transition:enter-start="opacity-0 scale-50"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-150 transform"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-50"
                        class="absolute -top-1 -right-1 flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-primary border-2 border-white"></span>
                    </span>
                </button>
            </div>
        </x-slot:filters>

        @include('pages.admin.students.history.partials._table', compact('students'))
    </x-ui.panel>

    @include('pages.admin.students.history.partials._filter-modal', [
    'filterExitStatus' => $filterExitStatus,
    'filterConcentration' => $filterConcentration,
    'filterExitSemester' => $filterExitSemester,
    'concentrationOptions' => $concentrationOptions,
    'exitSemesterOptions' => $exitSemesterOptions,
    'exitStatusOptions' => $exitStatusOptions,
    ])

</div>
@endsection