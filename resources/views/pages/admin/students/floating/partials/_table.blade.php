{{-- resources/views/pages/admin/students/floating/partials/_table.blade.php --}}
@php
$semester = app(\App\Services\AcademicPeriod::class)->current();
@endphp
<div id="students-container"
    hx-get="{{ request()->fullUrl() }}"
    hx-trigger="refreshStudentData from:body"
    hx-swap="outerHTML">

    {{-- ============ 1. DESKTOP TABLE ============ --}}
    <x-ui.table>
        <thead>
            <tr class="border-b border-border">
                <x-ui.table.th width="w-[30%]" sub="Nama | NIS">
                    Peserta Didik
                </x-ui.table.th>
                <x-ui.table.th width="w-[30%]" sub="Program Keahlian">Jurusan</x-ui.table.th>
                <x-ui.table.th width="w-[30%]" sub="Rombel | Keterangan">Rombel Terakhir</x-ui.table.th>
                <x-ui.table.th width="w-[10%]" sub="Kelola Data">Aksi</x-ui.table.th>
            </tr>
        </thead>
        <tbody>
            @forelse ($students as $r)
            @php
            $last = $r->classGroups
            ->filter(fn($g) => $semester && $g->semester->start_date < $semester->start_date && ! $g->pivot->exit_reason)
                ->sortByDesc(fn($g) => $g->semester->start_date)
                ->first();
                $kategori = ! $last ? 'Siswa baru' : ($last->semester->next_id === $semester?->id ? 'Belum diproses' : 'Riwayat terputus');
                @endphp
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
                @empty
                <tr>
                    <td colspan="4" class="px-4 py-16 text-center text-secondary">Tidak ada siswa mengambang</td>
                </tr>
                @endforelse
        </tbody>
    </x-ui.table>

    {{-- ============ 2. MOBILE CARDS ============ --}}
    <div class="lg:hidden divide-y divide-border border-y border-border bg-white -mx-5 mb-5 mt-2">
        @forelse ($students as $r)
        @php
        $last = $r->classGroups
        ->filter(fn($g) => $semester && $g->semester->start_date < $semester->start_date && ! $g->pivot->exit_reason)
            ->sortByDesc(fn($g) => $g->semester->start_date)
            ->first();
            $kategori = ! $last ? 'Siswa baru' : ($last->semester->next_id === $semester?->id ? 'Belum diproses' : 'Riwayat terputus');
            @endphp
            <div id="card-student-{{ $r->id }}" class="px-5 py-4">
                <div class="flex items-center gap-3">
                    <x-ui.avatar :name="$r->name" :gender="$r->gender" :index="$loop->index" />
                    <div class="min-w-0">
                        <p class="font-semibold text-sm text-foreground truncate">{{ $r->name }}</p>
                        <p class="text-xs text-secondary truncate">{{ $r->concentration->name ?? '-' }}</p>
                        <p class="text-xs text-secondary">{{ $last ? $last->name : '-' }} · {{ $kategori }}</p>
                    </div>
                </div>
                <div class="mt-3 flex flex-wrap justify-end gap-2">
                    @include('pages.admin.students.data.partials._row-actions', [
                    'r' => $r,
                    'rombel' => '-',
                    'labeled' => false,
                    'placeable' => true,
                    'transferable' => (bool) $last,
                    ])
                </div>
            </div>
            @empty
            <p class="py-16 text-center text-secondary">Tidak ada siswa mengambang</p>
            @endforelse
    </div>

    <x-ui.pagination :paginator="$students" hxTarget="#students-container" />

    <script>
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    </script>
</div>