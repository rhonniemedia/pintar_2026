@extends('layouts.main.admin')

@section('title', 'Rombongan Belajar')
@section('page_title', 'Rombongan Belajar')
@section('page_subtitle', 'Kelola data rombel dan penempatan siswa')

@section('content')
<div class="px-5 py-8 md:p-8"
    x-data="{}"
    @class-group-saved.window="
        const container = document.getElementById('form-modal-content');
        if (container) container.innerHTML = '';
    ">

    {{-- 1. PAGE HEADER --}}
    <x-ui.page-header title="Rombongan Belajar" subtitle="Kelola data rombel dan penempatan siswa secara menyeluruh.">
        <x-slot:actions>
            <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-center sm:gap-3 w-full sm:w-auto">
                {{-- Tombol Tambah Rombel --}}
                <button type="button"
                    hx-get="{{ route('admin.students.group.create') }}"
                    hx-target="#form-modal-content"
                    hx-swap="innerHTML"
                    class="flex items-center justify-center gap-2 px-3 py-2.5 sm:px-5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-full font-semibold text-sm transition-all duration-300 cursor-pointer shadow-sm shadow-emerald-600/30 whitespace-nowrap">
                    <i data-lucide="plus" class="size-4 shrink-0"></i>
                    <span>Tambah</span>
                </button>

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
            @php
            $gradeFilter = [
            ['value' => '', 'label' => 'Semua Kelas'],
            ['value' => '10', 'label' => 'Kelas X'],
            ['value' => '11', 'label' => 'Kelas XI'],
            ['value' => '12', 'label' => 'Kelas XII'],
            ];

            $concentrationFilter = [['value' => '', 'label' => 'Semua Jurusan']];
            foreach ($concentrationOptions as $id => $name) {
            $concentrationFilter[] = ['value' => $id, 'label' => $name];
            }
            @endphp

            <x-ui.filter-bar
                :url="route('admin.students.group.index')"
                list-id="class-groups-container"
                :search="$search ?? ''"
                search-placeholder="Cari rombel..."
                :filters="[
                    ['name' => 'filter_grade', 'options' => $gradeFilter, 'value' => $filterGrade ?? '', 'placeholder' => 'Semua Kelas'],
                    ['name' => 'filter_concentration', 'options' => $concentrationFilter, 'value' => $filterConcentration ?? '', 'placeholder' => 'Semua Jurusan'],
                ]" />
        </x-slot:filters>

        @include('pages.admin.students.groups.partials._table', compact('classGroups'))
    </x-ui.panel>

    {{-- 4. WADAH MODAL FORM (JANGAN DIHAPUS DENGAN outerHTML) --}}
    <div id="form-modal-content"></div>

</div>
@endsection