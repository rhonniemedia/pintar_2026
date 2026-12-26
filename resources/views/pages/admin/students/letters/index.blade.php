@php
// Persiapan data opsi jenis surat untuk x-ui.select
$letterTypeOptionsList = [
['value' => '', 'label' => 'Semua Jenis Surat']
];
if (isset($letterTypes)) {
foreach ($letterTypes as $type) {
$letterTypeOptionsList[] = [
'value' => $type->value,
'label' => $type->label()
];
}
}

// Pemetaan Rute untuk Dropdown (Berasal dari modal create sebelumnya)
$createRoutes = [
\App\Enums\Student\LetterType::ACTIVE->value => 'admin.students.letters.create-active',
\App\Enums\Student\LetterType::GOOD_CONDUCT->value => 'admin.students.letters.create-good-conduct',
\App\Enums\Student\LetterType::POOR_FAMILY->value => 'admin.students.letters.create-poor-family',
];

$createItems = collect($letterTypes ?? [])
->filter(fn ($type) => isset($createRoutes[$type->value]))
->map(fn ($type) => ['label' => $type->label(), 'url' => route($createRoutes[$type->value])])
->values()
->all();
@endphp

@extends('layouts.main.admin')

@section('title', 'Persuratan Peserta Didik')
@section('page_title', 'Persuratan Peserta Didik')
@section('page_subtitle', 'Riwayat surat keterangan yang pernah diterbitkan')

@section('content')
<div class="px-5 py-8 md:p-8">

    <x-ui.page-header
        title="Persuratan Peserta Didik"
        subtitle="Kelola dan terbitkan surat keterangan peserta didik."
        create-label="Buat Surat"
        create-icon="file-plus-2"
        create-heading="Pilih Jenis Surat"
        :create-items="$createItems" />

    <x-ui.panel title="Riwayat Surat" subtitle="Menampilkan seluruh surat yang pernah diterbitkan." icon="history">
        <x-slot:filters>
            <x-ui.filter-bar
                :url="route('admin.students.letters.index')"
                list-id="letter-list-container"
                :search="$search ?? ''"
                search-placeholder="Cari nama / NIS..."
                :filters="[['name' => 'letter_type', 'options' => $letterTypeOptionsList, 'value' => $letterType ?? '', 'placeholder' => 'Semua Jenis Surat', 'icon' => 'file-text']]" />
        </x-slot:filters>

        @include('pages.admin.students.letters.partials._table')
    </x-ui.panel>

    <div id="modal-form-container"></div>

</div>
@endsection
