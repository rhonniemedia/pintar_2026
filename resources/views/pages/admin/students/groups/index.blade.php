@extends('layouts.main.admin')

@section('title', 'Rombongan Belajar')
@section('page_title', 'Rombongan Belajar')
@section('page_subtitle', 'Kelola data rombel dan penempatan siswa')

@section('content')
<div class="px-5 py-8 md:p-8"
    x-data="{
        filterModalOpen: false,
        isFilterActive: @js((bool) (($filterGrade ?? '') || ($filterConcentration ?? ''))),
        checkFilterStatus() {
            this.isFilterActive = Array.from(document.querySelectorAll('#class-group-filter-form input[name]'))
                .some(input => input.value !== '');
        }
    }"
    {{-- Ikutkan pilihan di modal saat mengetik di pencarian --}}
    @htmx:config-request="
        if ($event.detail.elt.closest('#filter-form')) {
            document.querySelectorAll('#class-group-filter-form input[name]')
                .forEach(input => $event.detail.parameters[input.name] = input.value);
        }
    "
    @htmx:after-request.document="checkFilterStatus()"
    @class-group-saved.window="
        const container = document.getElementById('form-modal-content');
        if (container) container.innerHTML = '';
    ">

    {{-- 1. PAGE HEADER --}}
    <x-ui.page-header title="Rombongan Belajar" subtitle="Kelola data rombel dan penempatan siswa secara menyeluruh.">
        <x-slot:actions>
            <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-center sm:gap-3 w-full sm:w-auto">
                @unless(auth()->user()->isReadOnly())
                {{-- Tombol Tambah Rombel --}}
                <button type="button"
                    hx-get="{{ route('admin.students.group.create') }}"
                    hx-target="#form-modal-content"
                    hx-swap="innerHTML"
                    class="flex items-center justify-center gap-2 px-3 py-2.5 sm:px-5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-full font-semibold text-sm transition-all duration-300 cursor-pointer shadow-sm shadow-emerald-600/30 whitespace-nowrap">
                    <i data-lucide="plus" class="size-4 shrink-0"></i>
                    <span>Tambah</span>
                </button>

                @endunless

                {{-- Tombol Cetak Daftar Hadir --}}
                <button type="button"
                    hx-get="{{ route('admin.students.attendance.modal') }}"
                    hx-target="#form-modal-content"
                    hx-swap="innerHTML"
                    class="flex items-center justify-center gap-2 px-3 py-2.5 sm:px-5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-full font-semibold text-sm transition-all duration-300 cursor-pointer shadow-sm shadow-emerald-600/30 whitespace-nowrap">
                    <i data-lucide="printer" class="size-4 shrink-0"></i>
                    <span>Daftar Hadir</span>
                </button>

                {{-- Tombol Segarkan --}}
                <a href="{{ route('admin.students.group.index') }}"
                    onclick="document.getElementById('refresh-icon').classList.add('animate-spin');"
                    class="col-span-2 sm:col-span-1 flex items-center justify-center gap-2 px-3 py-2.5 sm:px-4 ring-1 ring-border hover:ring-primary rounded-full text-foreground font-semibold text-sm transition-all bg-white cursor-pointer whitespace-nowrap">
                    <i id="refresh-icon" data-lucide="refresh-cw" class="size-4 shrink-0"></i>
                    <span>Segarkan</span>
                </a>
            </div>
        </x-slot:actions>
    </x-ui.page-header>

    {{-- 2. STATS CARDS --}}
    @include('pages.admin.students.groups.partials._stats-cards', [
    'totalStats' => $totalStats,
    'grade12Stats' => $grade12Stats,
    'grade11Stats' => $grade11Stats,
    'grade10Stats' => $grade10Stats,
    ])

    {{-- 3. PANEL DAFTAR ROMBEL --}}
    <x-ui.panel title="Daftar Rombel" subtitle="Gunakan fitur pencarian dan filter untuk merampingkan data." icon="notebook-pen">
        <x-slot:filters>
            <div class="flex items-center gap-3 w-full lg:w-auto [&>form]:flex-1 [&>form]:min-w-0">
                <x-ui.filter-bar
                    :url="route('admin.students.group.index')"
                    list-id="class-groups-container"
                    :search="$search ?? ''"
                    search-placeholder="Cari rombel..." />

                <button type="button" @click="filterModalOpen = true" title="Filter" aria-label="Filter"
                    class="relative flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-border bg-white hover:bg-muted transition-colors cursor-pointer focus:outline-none">
                    <i data-lucide="filter" class="size-4 text-secondary"></i>
                    <span x-show="isFilterActive" x-cloak class="absolute -top-1 -right-1 flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-primary border-2 border-white"></span>
                    </span>
                </button>
            </div>
        </x-slot:filters>

        @include('pages.admin.students.groups.partials._table', compact('classGroups'))
    </x-ui.panel>

    @include('pages.admin.students.groups.partials._filter-modal')

    {{-- 4. WADAH MODAL FORM (JANGAN DIHAPUS DENGAN outerHTML) --}}
    <div id="form-modal-content"></div>

</div>
@endsection