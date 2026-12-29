@php
$yearOptionsList = [
['value' => '', 'label' => 'Semua Tahun']
];
if (isset($yearOptions)) {
foreach ($yearOptions as $year) {
$yearOptionsList[] = [
'value' => (string) $year,
'label' => 'Angkatan ' . $year
];
}
}
@endphp

@extends('layouts.main.admin')

@section('title', 'Data Kelulusan')
@section('page_title', 'Data Kelulusan')
@section('page_subtitle', 'Kelola daftar peserta didik yang telah menyelesaikan pendidikan')

@section('content')
<div class="px-5 py-8 md:p-8">

    <x-ui.page-header
        title="Data Kelulusan"
        subtitle="Menampilkan riwayat kelulusan dan nomor ijazah peserta didik.">
        <x-slot:actions>
            @unless(auth()->user()->isReadOnly())
            <button type="button" class="flex items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-5 py-2.5 w-full sm:w-auto bg-emerald-600 hover:bg-emerald-700 text-white rounded-full font-semibold text-xs sm:text-sm transition-all shadow-sm whitespace-nowrap cursor-pointer">
                <i data-lucide="printer" class="size-3.5 sm:size-4 shrink-0"></i>
                <span>Cetak Rekap Kelulusan</span>
            </button>
            @endunless
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.panel title="Daftar Lulusan" :subtitle="'Total ' . $graduates->total() . ' alumni terdaftar.'" icon="graduation-cap">
        <x-slot:filters>
            <x-ui.filter-bar
                :url="route('admin.students.graduates.index')"
                list-id="graduates-container"
                :search="$search ?? ''"
                search-placeholder="Cari nama / NIS..."
                :filters="[['name' => 'filter_year', 'options' => $yearOptionsList, 'value' => $filterYear ?? '', 'placeholder' => 'Semua Tahun', 'icon' => 'calendar']]" />
        </x-slot:filters>

        @include('pages.admin.students.graduates.partials._table', ['graduates' => $graduates])
    </x-ui.panel>

</div>
@endsection