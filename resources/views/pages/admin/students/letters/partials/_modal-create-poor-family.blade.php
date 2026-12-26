@include('pages.admin.students.letters.partials._modal-create', [
'title' => 'Keterangan Tidak Mampu',
'icon' => 'hand-heart',
'action' => route('admin.students.letters.store-poor-family'),
])