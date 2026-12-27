@php
// NISN diakses langsung karena cast 'encrypted' pada model StudentVault
// otomatis mendekripsi nilainya saat properti diambil.
$nisn = $r->vault->nisn_encrypted ?? '-';

$rombel = optional($r->activeClassGroup->first())->name ?? '-';
$jurusan = $r->concentration->name ?? '-';
$alias = $r->concentration->alias ?? '-';
@endphp

<tr id="row-student-{{ $r->id }}" class="border-b border-border hover:bg-muted/50 transition-colors">
    {{-- Kolom Peserta Didik --}}
    <x-ui.table.td>
        <div class="flex items-center gap-3">
            <x-ui.avatar :name="$r->name" :gender="$r->gender" :index="$loop->index" />
            <div class="min-w-0 flex-1">
                <x-ui.table.text :text="$r->name" class="font-semibold text-foreground text-sm uppercase" />
                <x-ui.table.text :text="$r->vault->nik_encrypted ?? '-'" class="text-xs text-secondary mt-0.5" />
            </div>
        </div>
    </x-ui.table.td>

    {{-- Kolom NIS dan NISN --}}
    <x-ui.table.td>
        <div class="flex items-center gap-2">
            {{-- Badge NIS hanya tampil jika data NIS tidak kosong --}}
            @if(!empty($r->nis))
            <span class="inline-block w-24 shrink-0 text-center px-3 py-1.5 rounded-md bg-teal-500/10 text-teal-700 text-xs font-bold whitespace-nowrap">{{ $r->nis }}</span>
            @endif

            <span class="px-3 py-1.5 rounded-md bg-warning/10 text-warning-dark text-xs font-bold whitespace-nowrap">{{ $nisn }}</span>
        </div>
    </x-ui.table.td>

    {{-- Kolom Rombel dan Jurusan --}}
    <x-ui.table.td>
        {{-- Siswa aktif: rombel. Siswa mengambang: alias jurusan --}}
        <x-ui.table.text :text="$rombel !== '-' ? $rombel : $alias" class="text-sm font-semibold text-foreground" />
        <x-ui.table.text :text="$jurusan" class="text-xs text-secondary" />
    </x-ui.table.td>

    {{-- Kolom Aksi (dropdown fixed, tidak terpotong overflow-hidden) --}}
    <x-ui.table.td>
        @include('pages.admin.students.data.partials._row-actions', ['r' => $r, 'rombel' => $rombel, 'labeled' => true])
    </x-ui.table.td>
</tr>