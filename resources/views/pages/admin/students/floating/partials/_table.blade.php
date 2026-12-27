{{-- resources/views/pages/admin/students/floating/partials/_table.blade.php --}}
@php
$semester = app(\App\Services\AcademicPeriod::class)->current();

// Rombel terakhir sebelum semester berjalan dan keterangannya, dipakai tabel desktop dan kartu mobile
$history = function ($r) use ($semester) {
$last = $r->classGroups
->filter(fn ($g) => $semester && $g->semester->start_date < $semester->start_date && ! $g->pivot->exit_reason)
    ->sortByDesc(fn ($g) => $g->semester->start_date)
    ->first();
    $kategori = ! $last ? 'Siswa baru' : ($last->semester->next_id === $semester?->id ? 'Belum diproses' : 'Riwayat terputus');

    return [$last, $kategori];
    };
    @endphp

    {{-- Refresh setelah data berubah. Dibuat terpisah (bukan pembungkus) agar atribut hx tidak diwarisi tombol di dalam daftar.
     hx-vals membawa filter, pencarian, dan halaman yang sedang aktif di URL. --}}
    <div hx-get="{{ route('admin.students.floating.index') }}"
        hx-vals="js:{...Object.fromEntries(new URLSearchParams(window.location.search))}"
        hx-trigger="refreshStudentData from:body"
        hx-target="#students-container"
        hx-select="#students-container"
        hx-swap="outerHTML"
        data-no-loader></div>

    <x-ui.list id="students-container" :paginator="$students"
        empty-icon="user-x"
        empty-title="Belum Ada Data"
        empty-text="Tidak ada siswa mengambang."
        :columns="[
        ['label' => 'Peserta Didik', 'sub' => 'Nama | NIS', 'width' => 'w-[30%]'],
        ['label' => 'Jurusan', 'sub' => 'Program Keahlian', 'width' => 'w-[30%]'],
        ['label' => 'Rombel Terakhir', 'sub' => 'Rombel | Keterangan', 'width' => 'w-[30%]'],
        ['label' => 'Aksi', 'sub' => 'Kelola Data', 'width' => 'w-[10%]'],
    ]">

        {{-- DESKTOP --}}
        <x-slot:rows>
            @foreach ($students as $r)
            @php [$last, $kategori] = $history($r); @endphp
            <tr id="row-student-{{ $r->id }}" class="border-b border-border hover:bg-muted/50 transition-colors">
                <x-ui.table.td>
                    <div class="flex items-center gap-3 min-w-0">
                        <x-ui.avatar :name="$r->name" :gender="$r->gender" :index="$loop->index" />
                        <div class="min-w-0">
                            <p class="font-semibold text-sm text-foreground truncate">{{ $r->name }}</p>
                            <p class="text-xs text-secondary">{{ $r->nis ?? '-' }}</p>
                        </div>
                    </div>
                </x-ui.table.td>
                <x-ui.table.td class="text-sm text-foreground">{{ $r->concentration->name ?? '-' }}</x-ui.table.td>
                <x-ui.table.td>
                    <p class="text-sm text-foreground">{{ $last ? $last->name . ' (' . $last->semester->label . ')' : '-' }}</p>
                    <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-bold bg-warning/10 text-warning-dark">{{ $kategori }}</span>
                </x-ui.table.td>
                <x-ui.table.td :visible="true">
                    <div class="flex items-center gap-2">
                        @include('pages.admin.students.data.partials._row-actions', [
                        'r' => $r,
                        'rombel' => '-',
                        'labeled' => false,
                        'placeable' => true,
                        'transferable' => (bool) $last,
                        ])
                    </div>
                </x-ui.table.td>
            </tr>
            @endforeach
        </x-slot:rows>

        {{-- MOBILE --}}
        <x-slot:cards>
            @foreach ($students as $r)
            @php [$last, $kategori] = $history($r); @endphp

            <x-ui.data-card
                id="card-student-{{ $r->id }}"
                :title="$r->name"
                :meta="'NIS ' . ($r->nis ?? '-')"
                :badge="$kategori"
                tone="bg-warning/10 text-warning-dark"
                :rows="[
                ['label' => 'Jurusan', 'value' => $r->concentration->name ?? '-', 'class' => 'font-medium text-foreground'],
                ['label' => 'Rombel Terakhir', 'value' => $last ? $last->name . ' (' . $last->semester->label . ')' : '-'],
            ]">

                <x-slot:media>
                    <x-ui.avatar :name="$r->name" :gender="$r->gender" :index="$loop->index" />
                </x-slot:media>

                <x-slot:actions>
                    @include('pages.admin.students.data.partials._row-actions', [
                    'r' => $r,
                    'rombel' => '-',
                    'labeled' => true,
                    'placeable' => true,
                    'transferable' => (bool) $last,
                    ])
                </x-slot:actions>
            </x-ui.data-card>
            @endforeach
        </x-slot:cards>

    </x-ui.list>