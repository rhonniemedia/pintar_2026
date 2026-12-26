@php
$isEdit = isset($classGroup);
$actionUrl = $isEdit ? route('admin.students.group.update', $classGroup->id) : route('admin.students.group.store');
$title = $isEdit ? 'Edit Data Rombel' : 'Tambah Data Rombel';
$subtitle = $isEdit ? 'Perbarui informasi rombongan belajar' : 'Tambahkan rombongan belajar baru ke sistem';
$icon = $isEdit ? 'edit-3' : 'component';

$gradeOptions = [
['value' => '10', 'label' => 'Kelas X'],
['value' => '11', 'label' => 'Kelas XI'],
['value' => '12', 'label' => 'Kelas XII'],
];

$concOptions = [];
foreach ($concentrationOptions as $id => $name) {
$concOptions[] = ['value' => $id, 'label' => $name];
}

$teacherListOptions = [];
foreach ($teacherOptions as $id => $name) {
$teacherListOptions[] = ['value' => $id, 'label' => $name];
}
@endphp

<div x-data="{ open: false }"
    x-init="setTimeout(() => open = true, 10)"
    @keydown.escape.window="open = false">

    <x-ui.modal
        show="open"
        maxWidth="lg"
        :title="$title"
        :subtitle="$subtitle"
        :icon="$icon"
        :form="[
            ($isEdit ? 'hx-put' : 'hx-post') => $actionUrl,
        ]"
        :buttons="[
            ['type' => 'cancel', 'label' => 'Batal'],
            ['type' => 'submit', 'label' => 'Simpan', 'icon' => 'save'],
        ]">

        @csrf

        <div>
            <label class="block text-[10px] font-semibold text-secondary uppercase tracking-wider mb-2">Rombongan Belajar</label>
            <input type="text" name="name" value="{{ $classGroup->name ?? '' }}" placeholder="Contoh: X DPIB 1"
                class="w-full bg-white border border-border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-primary transition-all">
        </div>

        <div>
            <label class="block text-[10px] font-semibold text-secondary uppercase tracking-wider mb-2">Kelas</label>
            <x-ui.select
                name="grade_level"
                :options="$gradeOptions"
                value="{{ $classGroup->grade_level ?? '10' }}"
                placeholder="Pilih Tingkat Kelas" />
        </div>

        <div>
            <label class="block text-[10px] font-semibold text-secondary uppercase tracking-wider mb-2">Nomor Kelompok</label>
            <input type="number" name="group_number" value="{{ $classGroup->group_number ?? '1' }}" min="1" required placeholder="Contoh: 1"
                class="w-full bg-white border border-border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-primary transition-all">
            <p class="text-[11px] text-secondary mt-1.5">Angka urut pembeda kelas (misal: isi 1 untuk X DPIB 1).</p>
        </div>

        <div>
            <label class="block text-[10px] font-semibold text-secondary uppercase tracking-wider mb-2">Jurusan</label>
            <x-ui.select
                name="concentration_id"
                :options="$concOptions"
                value="{{ $classGroup->concentration_id ?? '' }}"
                placeholder="Pilih Jurusan" />
        </div>

        <div>
            <label class="block text-[10px] font-semibold text-secondary uppercase tracking-wider mb-2">Wali Kelas (Opsional)</label>
            <x-ui.select
                name="homeroom_teacher_id"
                :options="$teacherListOptions"
                value="{{ $classGroup->homeroom_teacher_id ?? '' }}"
                placeholder="Pilih Wali Kelas" />
        </div>

    </x-ui.modal>

    <script>
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    </script>
</div>