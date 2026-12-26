@php
$classOptions = $availableClasses->map(function ($class) {
return [
'value' => $class->id,
'label' => $class->name . ' (Jurusan: ' . ($class->concentration->name ?? '-') . ')',
];
})->toArray();
@endphp

<div x-data="{ open: false }"
    x-init="setTimeout(() => open = true, 10)"
    @keydown.escape.window="open = false">

    <x-ui.modal
        show="open"
        maxWidth="md"
        title="Pindah Kelas"
        subtitle="Pindahkan siswa ke rombel lain pada tingkat yang sama."
        icon="arrow-right-left"
        :form="[
            'hx-post' => route('admin.students.group.student.move', ['classGroup' => $currentClass->id, 'student' => $student->id]),
        ]"
        :buttons="[
            ['type' => 'cancel', 'label' => 'Batal'],
            ['type' => 'submit', 'label' => 'Pindahkan', 'icon' => 'arrow-right-left'],
        ]">

        @csrf

        {{-- Info Siswa --}}
        <div class="p-3 bg-blue-50/50 border border-blue-100 rounded-xl flex items-center gap-3">
            <div class="size-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 shrink-0">
                <i data-lucide="user" class="size-5"></i>
            </div>
            <div>
                <p class="text-sm font-bold text-foreground">{{ $student->name }}</p>
                <p class="text-xs text-secondary">Dari Kelas: <span class="font-semibold text-blue-700">{{ $currentClass->name }}</span></p>
            </div>
        </div>

        {{-- Dropdown Target Kelas --}}
        <div>
            <label class="block text-sm font-bold text-foreground mb-2">Pilih Kelas Tujuan</label>
            <x-ui.select
                name="target_class_group_id"
                :options="$classOptions"
                placeholder="-- Pilih Rombel Tujuan --" />
            <p class="text-xs text-secondary mt-1.5 flex items-center gap-1">
                <i data-lucide="info" class="size-3"></i> Hanya menampilkan kelas tingkat {{ $currentClass->grade_level }}.
            </p>
        </div>

    </x-ui.modal>

    <script>
        if (typeof lucide !== 'undefined') lucide.createIcons();
    </script>
</div>