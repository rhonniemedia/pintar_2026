@php
// Persiapan data opsi role untuk x-ui.select
$roleOptionsList = [
['value' => '', 'label' => 'Semua Role']
];
if (isset($roles)) {
foreach ($roles as $roleItem) {
$roleOptionsList[] = [
'value' => $roleItem->name,
'label' => ucwords($roleItem->name)
];
}
}
@endphp

@extends('layouts.main.admin')

@section('title', 'Daftar Pengguna')
@section('page_title', 'Daftar Pengguna')
@section('page_subtitle', 'Kelola akun pengguna, hak akses, dan kata sandi')

@section('content')
<div class="px-5 py-8 md:p-8">

    <x-ui.page-header title="Daftar Pengguna" subtitle="Kelola akun, hak akses (role), dan kata sandi pengguna aplikasi." />

    <x-ui.panel title="Akun Pengguna" subtitle="Menampilkan seluruh akun pengguna yang terdaftar." icon="users">
        <x-slot:filters>
            <x-ui.filter-bar
                :url="route('admin.users.index')"
                list-id="user-list-container"
                :search="$search ?? ''"
                search-placeholder="Cari nama / username..."
                :filters="[['name' => 'role', 'options' => $roleOptionsList, 'value' => request('role') ?? '', 'placeholder' => 'Semua Role', 'icon' => 'shield']]" />
        </x-slot:filters>

        @include('pages.admin.users.partials._table')
    </x-ui.panel>

    <div id="modal-form-container"></div>

</div>
@endsection