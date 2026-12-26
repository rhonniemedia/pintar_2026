<x-ui.list id="class-groups-container" :paginator="$classGroups"
    empty-icon="inbox"
    empty-title="Belum Ada Data"
    empty-text="Tidak ada data rombel ditemukan."
    :columns="[
        ['label' => 'Rombel', 'sub' => 'Nama Rombel | Jurusan', 'width' => 'w-[45%]'],
        ['label' => 'Wali Kelas', 'sub' => 'Wali Kelas | Jumlah Siswa', 'width' => 'w-[45%]'],
        ['label' => 'Aksi', 'sub' => 'Kelola Data', 'width' => 'w-[10%]'],
    ]">

    {{-- DESKTOP --}}
    <x-slot:rows>
        @foreach ($classGroups as $g)
        @include('pages.admin.students.groups.partials._row-class-group', ['g' => $g])
        @endforeach
    </x-slot:rows>

    {{-- MOBILE --}}
    <x-slot:cards>
        @foreach ($classGroups as $g)
        @php
        $grades = ['10' => 'X', '11' => 'XI', '12' => 'XII'];
        $gradeLabel = $grades[$g->grade_level] ?? $g->grade_level;
        $concentrationName = $g->concentration->name ?? '-';
        $displayName = $g->name ?: trim("{$gradeLabel} {$concentrationName} {$g->group_number}");
        $homeroomName = $g->homeroomTeacher->name_with_title ?? 'Belum ada';
        $totalStudents = $g->total_students_count ?? 0;
        $maleStudents = $g->male_students_count ?? 0;
        $femaleStudents = $g->female_students_count ?? 0;
        @endphp

        <div @click="window.location.href = '{{ route('admin.students.group.show', $g->id) }}'"
            class="cursor-pointer">
            <x-ui.data-card
                id="card-class-group-{{ $g->id }}"
                :title="$displayName"
                :meta="$concentrationName"
                badge="Rombongan Belajar"
                tone="bg-slate-100 text-slate-700"
                :rows="[
                    ['label' => 'Wali Kelas', 'value' => $homeroomName, 'class' => $homeroomName === 'Belum ada' ? 'text-secondary/70 italic' : 'font-medium text-foreground'],
                    ['label' => 'Siswa', 'value' => 'L: ' . $maleStudents . ' · P: ' . $femaleStudents . ' · T: ' . $totalStudents],
                ]">

                <x-slot:media>
                    <div class="relative size-10 shrink-0 rounded-full overflow-hidden">
                        <x-ui.avatar name=" " :index="$loop->index ?? 0" class="size-10 absolute inset-0" />
                        <div class="absolute inset-0 flex items-center justify-center text-white">
                            <i data-lucide="notebook-pen" class="size-5 stroke-[2] pointer-events-none"></i>
                        </div>
                    </div>
                </x-slot:media>

                <x-slot:actions>
                    <div @click.stop>
                        @include('pages.admin.students.groups.partials._row-class-group-actions', [
                        'g' => $g,
                        'displayName' => $displayName,
                        'totalStudents' => $totalStudents,
                        'labeled' => true,
                        ])
                    </div>
                </x-slot:actions>
            </x-ui.data-card>
        </div>
        @endforeach
    </x-slot:cards>

</x-ui.list>