@extends('layouts.main.admin')

@section('title', 'Mutasi Keluar')
@section('page_title', 'Mutasi Peserta Didik')
@section('page_subtitle', 'Data siswa yang pindah atau keluar dari sekolah')

@section('content')
<div class="px-5 py-8 md:p-8">

    <x-ui.page-header title="Mutasi Keluar">
        <x-slot:subtitle>
            Kelola data peserta didik yang pindah ke luar sekolah.
            @if($semesterAktif)
            Semester aktif: <span class="font-semibold text-foreground">{{ $semesterAktif->code }}</span>
            @else
            <span class="text-error font-semibold">Belum ada semester aktif.</span>
            @endif
        </x-slot:subtitle>

        <x-slot:actions>
            <button type="button"
                hx-get="{{ route('admin.students.transfer.out.create') }}"
                hx-target="#mutasi-keluar-container" hx-swap="afterend"
                class="flex items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-5 py-2.5 w-full sm:w-auto bg-primary hover:bg-primary-focus text-white rounded-full font-semibold text-xs sm:text-sm transition-colors cursor-pointer shadow-sm shadow-error/30 whitespace-nowrap">
                <i data-lucide="user-minus" class="size-3.5 sm:size-4 shrink-0"></i>
                <span>Mutasi Keluar</span>
            </button>
        </x-slot:actions>
    </x-ui.page-header>

    {{-- TABS NAVIGATION --}}
    <div class="flex items-center gap-5 sm:gap-6 border-b border-border mb-6 overflow-x-auto scrollbar-hide">
        <a href="{{ route('admin.students.transfer.in.index') }}"
            class="flex items-center gap-2 pb-3 text-sm font-bold border-b-2 whitespace-nowrap transition-colors border-transparent text-secondary hover:text-foreground hover:border-border">
            <i data-lucide="user-plus" class="size-4"></i>
            <span>Mutasi Masuk</span>
        </a>
        <a href="{{ route('admin.students.transfer.out.index') }}"
            class="flex items-center gap-2 pb-3 text-sm font-bold border-b-2 whitespace-nowrap transition-colors border-primary text-primary">
            <i data-lucide="user-minus" class="size-4"></i>
            <span>Mutasi Keluar</span>
        </a>
    </div>

    <x-ui.panel title="Daftar Peserta Didik Keluar" subtitle="Menampilkan riwayat siswa pindah/keluar pada semester aktif." icon="user-minus">
        <x-slot:filters>
            <x-ui.filter-bar
                :url="route('admin.students.transfer.out.index')"
                list-id="mutasi-keluar-container"
                :search="$search ?? ''"
                search-placeholder="Cari nama / NIS..." />
        </x-slot:filters>

        @include('pages.admin.students.transfers.out.partials._table', ['data' => $data, 'search' => $search])
    </x-ui.panel>

    {{-- MODAL ADD / EDIT KOSONG --}}
    <div id="form-modal-content"></div>

    {{-- MODAL DETAIL (Data Peserta Didik / Data Orang Tua) --}}
    <div id="modal-container"></div>

</div>
@endsection