@extends('layouts.main.admin')

@section('title', 'Mutasi Masuk')
@section('page_title', 'Mutasi Peserta Didik')
@section('page_subtitle', 'Data siswa pindahan dari sekolah lain')

@section('content')
<div class="px-5 py-8 md:p-8">

    <x-ui.page-header title="Mutasi Masuk">
        <x-slot:subtitle>
            Kelola data peserta didik pindahan dari sekolah lain.
            @if($semesterAktif)
            Semester aktif: <span class="font-semibold text-foreground">{{ $semesterAktif->code }}</span>
            @else
            <span class="text-error font-semibold">Belum ada semester aktif.</span>
            @endif
        </x-slot:subtitle>

        <x-slot:actions>
            @unless(auth()->user()->isReadOnly())
            <button type="button"
                hx-get="{{ route('admin.students.transfer.in.create') }}"
                hx-target="#modal-form-container"
                hx-swap="innerHTML"
                class="flex items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-5 py-2.5 w-full sm:w-auto bg-emerald-600 hover:bg-emerald-700 text-white rounded-full font-semibold text-xs sm:text-sm transition-all duration-300 cursor-pointer shadow-sm shadow-green-500/30 whitespace-nowrap">
                <i data-lucide="plus" class="size-3.5 sm:size-4 shrink-0"></i>
                <span>Mutasi Masuk</span>
            </button>
            @endunless
        </x-slot:actions>
    </x-ui.page-header>

    {{-- TABS NAVIGATION --}}
    <div class="grid grid-cols-2 sm:flex sm:gap-6 border-b border-border mb-6">
        <a href="{{ route('admin.students.transfer.in.index') }}"
            class="min-w-0 flex flex-col sm:flex-row items-center justify-center gap-1.5 sm:gap-2 px-1 py-3 sm:pt-0 -mb-px text-xs sm:text-sm font-semibold sm:font-bold text-center border-b-2 transition-colors border-primary text-primary" aria-current="page">
            <i data-lucide="user-plus" class="size-5 sm:size-4 shrink-0"></i>
            <span class="truncate max-w-full">Mutasi Masuk</span>
        </a>
        <a href="{{ route('admin.students.transfer.out.index') }}"
            class="min-w-0 flex flex-col sm:flex-row items-center justify-center gap-1.5 sm:gap-2 px-1 py-3 sm:pt-0 -mb-px text-xs sm:text-sm font-semibold sm:font-bold text-center border-b-2 transition-colors border-transparent text-secondary hover:text-foreground hover:border-border">
            <i data-lucide="user-minus" class="size-5 sm:size-4 shrink-0"></i>
            <span class="truncate max-w-full">Mutasi Keluar</span>
        </a>
    </div>

    <x-ui.panel title="Daftar Peserta Didik Pindahan" subtitle="Menampilkan data mutasi masuk pada semester aktif." icon="user-plus">
        <x-slot:filters>
            <x-ui.filter-bar
                :url="route('admin.students.transfer.in.index')"
                list-id="mutasi-masuk-container"
                :search="$search ?? ''"
                search-placeholder="Cari nama / NIS..." />
        </x-slot:filters>

        @include('pages.admin.students.transfers.in.partials._table', ['data' => $data, 'search' => $search])
    </x-ui.panel>

    {{-- MODAL ADD / EDIT KOSONG --}}
    <div id="modal-form-container"></div>

    {{-- MODAL DETAIL (Data Peserta Didik / Data Orang Tua) --}}
    <div id="modal-container"></div>

</div>
@endsection