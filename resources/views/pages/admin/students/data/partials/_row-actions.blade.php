{{-- File: resources/views/pages/admin/students/data/partials/_row-actions.blade.php --}}
{{-- Satu sumber definisi aksi untuk baris desktop & kartu mobile. Param: $r, $rombel, $labeled, $placeable, $transferable (opsional) --}}
@php
$hasRombel = $rombel !== '-';
$modal = fn ($url) => ['hx-get' => $url, 'hx-target' => '#modal-container', 'hx-swap' => 'outerHTML'];

// Label grup dinamis: siswa mengambang (tanpa rombel) hanya punya aksi hapus
$editGroup = $hasRombel ? 'Edit & Delete' : 'Hapus';

$actions = [
// Tempatkan hanya muncul di halaman siswa mengambang (param $placeable)
['label' => 'Tempatkan ke Rombel', 'icon' => 'user-plus', 'group' => 'Penempatan', 'show' => $placeable ?? false, 'attrs' => [
'hx-get' => route('admin.students.floating.place.form', ['student_ids' => [$r->id]]),
'hx-target' => 'body',
'hx-swap' => 'beforeend',
]],

['label' => 'Data Peserta Didik', 'icon' => 'user', 'group' => 'Detail', 'attrs' => $modal(route('admin.students.detail.personal', $r->id))],
['label' => 'Data Orang Tua', 'icon' => 'users', 'group' => 'Detail', 'attrs' => $modal(route('admin.students.detail.guardian', $r->id))],

// Edit hanya untuk siswa yang punya rombel (bukan siswa mengambang)
['label' => 'Edit Data', 'icon' => 'file-pen-line', 'group' => $editGroup, 'show' => $hasRombel, 'attrs' => $modal(route('admin.students.edit.personal', $r->id))],
['label' => 'Edit Foto', 'icon' => 'camera', 'group' => $editGroup, 'show' => $hasRombel, 'attrs' => $modal(route('admin.students.edit.photo', $r->id))],

// Mutasi Keluar hanya muncul jika param $transferable bernilai true
['label' => 'Mutasi Keluar', 'icon' => 'log-out', 'group' => $editGroup, 'variant' => 'danger', 'show' => $transferable ?? false, 'attrs' => $modal(route('admin.students.transfer.out.create', ['student_id' => $r->id]))],

['label' => 'Hapus Data', 'icon' => 'trash-2', 'group' => $editGroup, 'variant' => 'danger', 'disabled' => true, 'attrs' => [
'hx-delete' => route('admin.students.data.destroy', $r->id),
'hx-target' => '#students-container',
'hx-select' => '#students-container',
'hx-swap' => 'outerHTML',
'hx-confirm' => "Yakin ingin menghapus data {$r->name}? Tindakan ini tidak dapat dibatalkan.",
]],
];

// User baca-saja hanya melihat aksi grup Detail
if (auth()->user()->isReadOnly()) {
$actions = array_values(array_filter($actions, fn ($a) => $a['group'] === 'Detail'));
}
@endphp
<x-ui.table.actions :actions="$actions" :labeled="$labeled ?? false" />