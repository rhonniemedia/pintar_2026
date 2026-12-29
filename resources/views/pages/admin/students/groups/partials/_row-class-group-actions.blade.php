{{-- File: resources/views/pages/admin/students/groups/partials/_row-class-group-actions.blade.php --}}
{{-- Satu sumber definisi aksi untuk baris desktop & kartu mobile. Param: $g, $displayName, $totalStudents, $labeled (opsional) --}}
@php
// Tombol Hapus hanya untuk rombel tanpa siswa dan tanpa riwayat siswa
$canDelete = $totalStudents == 0 && !($g->has_student_history ?? false);

$deleteMessage = "Yakin ingin menghapus rombel '{$displayName}'? Tindakan ini tidak dapat dibatalkan.";

$actions = [
[
'label' => 'Edit',
'icon' => 'file-pen-line',
'attrs' => [
'hx-get' => route('admin.students.group.edit', $g->id),
'hx-target' => '#form-modal-content',
'hx-swap' => 'innerHTML',
],
],
[
'label' => 'Hapus',
'icon' => 'trash-2',
'variant' => 'danger',
'show' => $canDelete,
'attrs' => [
'hx-delete' => route('admin.students.group.destroy', $g->id),
'hx-trigger' => 'confirmed',
'hx-target' => '#class-groups-container',
'hx-swap' => 'none',
'hx-headers' => json_encode(['X-CSRF-TOKEN' => csrf_token()]),
'@click' => 'const btn = $el; ShowConfirm({ title: "Hapus Rombel?", message: '
. json_encode($deleteMessage, JSON_UNESCAPED_UNICODE)
. ', confirmText: "Ya, Hapus", cancelText: "Batal" }, () => btn.dispatchEvent(new CustomEvent("confirmed")))',
],
],
];

// User baca-saja tidak punya aksi (detail dibuka lewat nama rombel)
if (auth()->user()->isReadOnly()) {
$actions = [];
}
@endphp
<x-ui.table.actions :actions="$actions" :labeled="$labeled ?? false" />