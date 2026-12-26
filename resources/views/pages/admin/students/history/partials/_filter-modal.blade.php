<x-ui.modal
    show="filterModalOpen"
    maxWidth="md"
    id="student-history-filter-form"
    icon="filter"
    title="Filter Riwayat Siswa"
    subtitle="Persempit daftar berdasarkan kriteria berikut"
    :fields="[
        ['label' => 'Status Keluar', 'name' => 'filter_exit_status', 'options' => $exitStatusOptions ?? [], 'value' => $filterExitStatus ?? '', 'placeholder' => 'Semua Status'],
        ['label' => 'Jurusan', 'name' => 'filter_concentration', 'options' => $concentrationOptions ?? [], 'value' => $filterConcentration ?? '', 'placeholder' => 'Semua Jurusan'],
        ['label' => 'Semester Keluar', 'name' => 'filter_exit_semester', 'options' => collect($exitSemesterOptions ?? [])->mapWithKeys(fn ($s) => [$s => $s]), 'value' => $filterExitSemester ?? '', 'placeholder' => 'Semua Semester'],
    ]"
    :buttons="[
        ['type' => 'reset', 'label' => 'Reset Filter'],
        ['type' => 'apply', 'label' => 'Terapkan Filter', 'url' => route('admin.students.history.index'), 'target' => '#students-history-container', 'include' => '#filter-form'],
    ]" />