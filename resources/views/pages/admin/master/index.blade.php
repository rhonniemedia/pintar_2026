@extends('layouts.main.admin')

@section('title', 'Data Master')
@section('page_title', 'Data Master')
@section('page_subtitle', 'Kelola data referensi utama sistem')

@section('content')
@php
$tabs = [
'academic-year' => ['label' => 'Tahun Ajaran', 'icon' => 'calendar-days'],
'semester' => ['label' => 'Semester', 'icon' => 'layers'],
'concentration' => ['label' => 'Jurusan', 'icon' => 'graduation-cap'],
];
$current = $tabs[$activeTab] ?? $tabs['academic-year'];
@endphp

<div class="px-5 py-8 md:p-8" x-data="{}">

    {{-- PAGE HEADER --}}
    <x-ui.page-header title="Data Master" subtitle="Kelola data tahun ajaran, semester, dan jurusan.">
        <x-slot:actions>
            <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-center w-full sm:w-auto">
                @php
                $modalRoute = match($activeTab) {
                'academic-year' => route('admin.master-data.academic-year.create'),
                'semester' => route('admin.master-data.semester.create'),
                'concentration' => route('admin.master-data.concentration.create'),
                default => '#',
                };
                @endphp

                <button type="button"
                    hx-get="{{ $modalRoute }}"
                    hx-target="#modal-form-container"
                    hx-swap="innerHTML"
                    class="flex items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-5 py-2.5 w-full sm:w-auto bg-primary hover:bg-primary-focus text-white rounded-full font-semibold text-xs sm:text-sm transition-all duration-300 cursor-pointer shadow-sm shadow-primary/30 whitespace-nowrap">
                    <i data-lucide="plus" class="size-3.5 sm:size-4 shrink-0"></i>
                    <span>Tambah Data</span>
                </button>

                <a href="{{ route('admin.master-data.academic') }}"
                    onclick="document.getElementById('refresh-icon').classList.add('animate-spin');"
                    class="flex items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-2.5 w-full sm:w-auto ring-1 ring-border hover:ring-primary rounded-full text-foreground font-semibold text-xs sm:text-sm transition-all bg-white cursor-pointer whitespace-nowrap">
                    <i id="refresh-icon" data-lucide="refresh-cw" class="size-3.5 sm:size-4 shrink-0"></i>
                    <span>Segarkan</span>
                </a>
            </div>
        </x-slot:actions>
    </x-ui.page-header>

    {{-- NAVIGASI TAB: ikon di atas label pada HP, sebaris pada layar lebih lebar --}}
    <nav class="grid grid-cols-3 sm:flex sm:gap-6 border-b border-border mb-6">
        @foreach ($tabs as $key => $tab)
        <a href="{{ route('admin.master-data.academic', ['tab' => $key]) }}"
            @if ($activeTab===$key) aria-current="page" @endif
            class="min-w-0 flex flex-col sm:flex-row items-center justify-center gap-1.5 sm:gap-2 px-1 py-3 sm:pt-0 -mb-px text-xs sm:text-sm font-semibold sm:font-bold text-center border-b-2 transition-colors {{ $activeTab === $key ? 'border-primary text-primary' : 'border-transparent text-secondary hover:text-foreground hover:border-border' }}">
            <i data-lucide="{{ $tab['icon'] }}" class="size-5 sm:size-4 shrink-0"></i>
            <span class="truncate max-w-full">{{ $tab['label'] }}</span>
        </a>
        @endforeach
    </nav>

    {{-- KONTEN UTAMA --}}
    <x-ui.panel :title="'Daftar ' . $current['label']" subtitle="Gunakan fitur pencarian untuk merampingkan data." :icon="$current['icon']">
        <x-slot:filters>
            <x-ui.filter-bar
                :url="route('admin.master-data.academic', ['tab' => $activeTab])"
                list-id="master-data-container"
                :search="$search ?? ''"
                search-placeholder="Cari data..." />
        </x-slot:filters>

        @include($viewPartial, ['data' => $data])
    </x-ui.panel>

    {{-- Wadah modal form --}}
    <div id="modal-form-container" @close-modal.camel.window="$el.innerHTML = ''"></div>

</div>
@endsection