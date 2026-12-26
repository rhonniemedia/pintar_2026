@php
$gradeOptions = [
['value' => '10', 'label' => 'Kelas X'],
['value' => '11', 'label' => 'Kelas XI'],
['value' => '12', 'label' => 'Kelas XII'],
];

$concOptions = [];
if (isset($concentrationOptions)) {
foreach ($concentrationOptions as $id => $name) {
$concOptions[] = ['value' => $id, 'label' => $name];
}
}

$fields = [
[
'label' => 'Kelas',
'name' => 'filter_grade',
'type' => 'select',
'options' => $gradeOptions,
'value' => $filterGrade ?? '',
'placeholder' => 'Semua Kelas',
],
[
'label' => 'Jurusan',
'name' => 'filter_concentration',
'type' => 'select',
'options' => $concOptions,
'value' => $filterConcentration ?? '',
'placeholder' => 'Semua Jurusan',
],
];

$buttons = [
['type' => 'reset'],
[
'type' => 'apply',
'label' => 'Terapkan Filter',
'url' => route('admin.students.group.index'),
'target' => '#class-groups-container',
'include' => "[name='search']",
],
];
@endphp

<x-ui.modal
    show="filterModalOpen"
    maxWidth="md"
    id="class-group-filter-form"
    title="Filter Rombongan Belajar"
    subtitle="Persempit daftar berdasarkan kriteria berikut"
    icon="filter"
    :fields="$fields"
    :buttons="$buttons" />