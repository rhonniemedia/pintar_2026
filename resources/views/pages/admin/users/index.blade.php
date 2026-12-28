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

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-foreground mb-1">Daftar Pengguna</h1>
            <p class="text-sm text-secondary">Kelola akun, hak akses (role), dan kata sandi pengguna aplikasi.</p>
        </div>

        <button type="button"
            hx-get="{{ route('admin.users.create') }}"
            hx-target="#modal-form-container"
            hx-swap="innerHTML"
            class="flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-primary hover:bg-primary-hover text-white text-sm font-semibold shadow-sm shadow-primary/30 cursor-pointer shrink-0">
            <i data-lucide="user-plus" class="size-4"></i>
            <span>Tambah Pengguna</span>
        </button>
    </div>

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