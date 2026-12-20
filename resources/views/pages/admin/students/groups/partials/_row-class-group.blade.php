@php
$grades = ['10' => 'X', '11' => 'XI', '12' => 'XII'];
$gradeLabel = $grades[$g->grade_level] ?? $g->grade_level;
$concentrationName = $g->concentration->name ?? '-';
$displayName = $g->name ?: trim("{$gradeLabel} {$concentrationName} {$g->group_number}");

$homeroomName = $g->homeroomTeacher->name_with_title ?? null;
$totalStudents = $g->total_students_count ?? 0;
$maleStudents = $g->male_students_count ?? 0;
$femaleStudents = $g->female_students_count ?? 0;
@endphp

<tr id="row-class-group-{{ $g->id }}" class="border-b border-border hover:bg-muted/50 transition-colors">
    {{-- Kolom Rombel --}}
    <x-ui.table.td>
        <a href="{{ route('admin.students.group.show', $g->id) }}" class="flex items-center gap-3 group transition-all">

            {{-- Bungkus dengan relative agar ikon bisa ditumpuk di tengah avatar --}}
            <div class="relative size-10 shrink-0 rounded-full overflow-hidden">
                {{-- Komponen avatar asli --}}
                <x-ui.avatar name=" " :index="$loop->index ?? 0" class="size-10 absolute inset-0" />

                {{-- text-white agar ikon kontras dengan background --}}
                <div class="absolute inset-0 flex items-center justify-center text-white">
                    <i data-lucide="notebook-pen" class="size-5 stroke-[2] pointer-events-none"></i>
                </div>
            </div>

            <div class="min-w-0 flex-1">
                {{-- Teks merespon hover dari tag <a> utama menggunakan 'group-hover:' --}}
                <x-ui.table.text :text="$displayName" class="font-semibold text-foreground text-sm uppercase group-hover:text-primary transition-colors" />
                <div class="flex items-center gap-1.5 text-xs text-secondary mt-0.5">
                    <span class="inline-block size-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                    <span class="truncate">{{ $concentrationName }}</span>
                </div>
            </div>
        </a>
    </x-ui.table.td>

    {{-- Kolom Wali Kelas & statistik siswa --}}
    <x-ui.table.td>
        {{-- Nama Wali Kelas --}}
        @if($homeroomName)
        <x-ui.table.text :text="$homeroomName" class="text-sm font-semibold text-foreground mb-2" />
        @else
        <div class="text-sm mb-2 truncate">
            <span class="text-secondary/70 italic font-medium">Belum ada wali kelas</span>
        </div>
        @endif

        {{-- Statistik Siswa --}}
        <div class="flex flex-wrap items-center gap-1.5 text-[11px]">

            <!-- Total -->
            <div class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 border border-slate-200"
                title="Total Siswa">
                <i data-lucide="users" class="size-3 text-slate-500"></i>
                <span class="font-semibold">Total</span>
                <span class="font-bold">{{ $totalStudents }}</span>
            </div>

            <!-- Laki-laki -->
            <div class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200"
                title="Laki-laki">
                <svg class="size-3 text-blue-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="10" cy="14" r="5"></circle>
                    <line x1="13.5" y1="10.5" x2="20" y2="4"></line>
                    <polyline points="15 4 20 4 20 9"></polyline>
                </svg>
                <span class="font-semibold">L</span>
                <span class="font-bold">{{ $maleStudents }}</span>
            </div>

            <!-- Perempuan -->
            <div class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-pink-50 text-pink-700 border border-pink-200"
                title="Perempuan">
                <svg class="size-3 text-pink-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="10" r="5"></circle>
                    <line x1="12" y1="15" x2="12" y2="22"></line>
                    <line x1="9" y1="19" x2="15" y2="19"></line>
                </svg>
                <span class="font-semibold">P</span>
                <span class="font-bold">{{ $femaleStudents }}</span>
            </div>

        </div>
    </x-ui.table.td>

    {{-- Kolom Aksi --}}
    <x-ui.table.td>
        @include('pages.admin.students.groups.partials._row-class-group-actions', [
        'g' => $g,
        'displayName' => $displayName,
        'totalStudents' => $totalStudents,
        ])
    </x-ui.table.td>
</tr>