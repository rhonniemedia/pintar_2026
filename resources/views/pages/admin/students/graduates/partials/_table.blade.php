@php
$rowActions = function ($student) {
return [
[
'label' => 'Detail',
'title' => 'Detail Profil Alumni',
'icon' => 'user-search',
'attrs' => [
'hx-get' => route('admin.students.graduates.show', $student->id),
'hx-target' => 'body',
'hx-swap' => 'beforeend',
],
],
];
};
@endphp

<x-ui.list id="graduates-container" :paginator="$graduates"
    empty-icon="graduation-cap"
    empty-title="Belum Ada Alumni"
    empty-text="Belum ada data alumni yang terdaftar."
    :columns="[
        ['label' => 'Peserta Didik', 'sub' => 'Nama | NIK', 'width' => 'w-[30%]'],
        ['label' => 'Identitas Diri', 'sub' => 'Tempat & Tanggal Lahir', 'width' => 'w-[30%]'],
        ['label' => 'Data Kelulusan', 'sub' => 'Tanggal Lulus | Rombel & Tahun Ajaran', 'width' => 'w-[30%]'],
        ['label' => 'Aksi', 'sub' => 'Kelola Data', 'width' => 'w-[10%]'],
    ]">

    {{-- DESKTOP --}}
    <x-slot:rows>
        @foreach ($graduates as $student)
        @php
        $nik = optional($student->vault)->nik_encrypted ?? '-';
        $pob = optional($student->vault)->pob_encrypted ?? '-';
        $dob = optional($student->vault)->dob_encrypted;
        $last = $student->lastPlacement?->classGroup;
        $graduationDate = $student->graduation_date ? \Carbon\Carbon::parse($student->graduation_date)->translatedFormat('d F Y') : '-';
        @endphp
        <tr id="row-graduate-{{ $student->id }}" class="border-b border-border hover:bg-slate-50/80 transition-colors group">

            {{-- Peserta Didik --}}
            <x-ui.table.td>
                <div class="flex items-center gap-3">
                    <x-ui.avatar :name="$student->name" :gender="$student->gender" :index="$loop->index" />
                    <div class="min-w-0 flex-1">
                        <x-ui.table.text :text="$student->name ?? '-'" class="font-semibold text-foreground text-sm group-hover:text-primary transition-colors" />
                        <x-ui.table.text :text="$nik" class="text-xs text-secondary mt-0.5" />
                    </div>
                </div>
            </x-ui.table.td>

            {{-- Identitas Diri --}}
            <x-ui.table.td class="text-sm">
                <x-ui.table.text :text="$pob" class="text-foreground" />
                <div class="flex items-center gap-1.5 text-xs text-secondary mt-0.5">
                    <i data-lucide="calendar" class="size-3.5 shrink-0 text-slate-400"></i>
                    <span class="truncate">{{ $dob ? \Carbon\Carbon::parse($dob)->translatedFormat('d F Y') : '-' }}</span>
                </div>
            </x-ui.table.td>

            {{-- Data Kelulusan --}}
            <x-ui.table.td class="text-sm">
                <p class="text-sm font-medium text-foreground truncate">Lulus {{ $graduationDate }}</p>
                <div class="mt-0.5 flex flex-wrap items-center gap-x-2.5 gap-y-1 text-[11px]">
                    <span class="inline-flex items-center gap-1.5 font-medium text-foreground">
                        <span class="size-2 shrink-0 rounded-full bg-emerald-500 ring-2 ring-emerald-500/15"></span>
                        <span class="whitespace-nowrap">{{ $last?->name ?? '-' }}</span>
                    </span>
                    <span class="h-3 w-px bg-border"></span>
                    <span class="text-secondary whitespace-nowrap">TA {{ $last?->semester?->academicYear?->name ?? '-' }}</span>
                </div>
            </x-ui.table.td>

            {{-- Aksi --}}
            <x-ui.table.td>
                <x-ui.table.actions :actions="$rowActions($student)" />
            </x-ui.table.td>

        </tr>
        @endforeach
    </x-slot:rows>

    {{-- MOBILE --}}
    <x-slot:cards>
        @foreach ($graduates as $student)
        @php
        $nik = optional($student->vault)->nik_encrypted ?? '-';
        $pob = optional($student->vault)->pob_encrypted ?? '-';
        $dob = optional($student->vault)->dob_encrypted;
        $dobLabel = $dob ? \Carbon\Carbon::parse($dob)->translatedFormat('d M Y') : '-';
        $last = $student->lastPlacement?->classGroup;
        $graduationDate = $student->graduation_date ? \Carbon\Carbon::parse($student->graduation_date)->translatedFormat('d M Y') : '-';
        @endphp

        <x-ui.data-card
            id="card-graduate-{{ $student->id }}"
            :title="$student->name ?? '-'"
            :meta="$nik"
            badge="Lulus"
            tone="bg-emerald-50 text-emerald-700"
            :date="$graduationDate"
            :rows="[
                ['label' => 'TTL', 'value' => $pob . ', ' . $dobLabel, 'class' => 'font-medium text-foreground'],
                ['label' => 'Kelas Terakhir', 'value' => ($last?->name ?? '-') . ' · TA ' . ($last?->semester?->academicYear?->name ?? '-')],
            ]">

            <x-slot:media>
                <x-ui.avatar :name="$student->name" :gender="$student->gender" :index="$loop->index" />
            </x-slot:media>

            <x-slot:actions>
                <x-ui.table.actions :actions="$rowActions($student)" labeled />
            </x-slot:actions>
        </x-ui.data-card>
        @endforeach
    </x-slot:cards>

</x-ui.list>