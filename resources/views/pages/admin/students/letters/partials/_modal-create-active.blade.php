@include('pages.admin.students.letters.partials._modal-create', [
'title' => 'Keterangan Aktif',
'icon' => 'file-check-2',
'action' => route('admin.students.letters.store-active'),
])