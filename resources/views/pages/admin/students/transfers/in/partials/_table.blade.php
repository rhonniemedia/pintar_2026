<div id="mutasi-masuk-container"
    hx-trigger="refreshTable from:body"
    hx-get="{{ route('admin.students.transfer.in.index') }}{{ request('search') ? '?search=' . urlencode(request('search')) : '' }}"
    hx-target="#mutasi-masuk-container"
    hx-swap="outerHTML">

    @php
    // Aksi per baris, dipakai tabel desktop dan card mobile
    $rowActions = fn ($r) => [
    [
    'label' => 'Detail / Edit',
    'icon' => 'file-pen-line',
    'show' => (bool) $r->student,
    'attrs' => [
    'hx-get' => $r->student ? route('admin.students.detail.personal', $r->student->id) : null,
    'hx-target' => '#modal-container',
    'hx-swap' => 'outerHTML',
    ],
    ],
    [
    'label' => 'Hapus',
    'icon' => 'trash-2',
    'variant' => 'danger',
    // Belum ada route hapus. Jika sudah ada, ganti baris 'disabled' dengan:
    // 'confirm' => ['message' => '...', 'url' => route('...', $r->id), 'target' => '#mutasi-masuk-container'],
    'disabled' => true,
    ],
    ];
    @endphp

    {{-- ============ 1. DESKTOP TABLE ============ --}}
    <x-ui.table>
        <thead>
            <tr class="border-b border-border bg-gray-50/30">
                <x-ui.table.th width="w-[30%]" sub="Nama | NIK">Peserta Didik</x-ui.table.th>
                <x-ui.table.th width="w-[30%]" sub="Nama Sekolah | Daerah">Sekolah Asal</x-ui.table.th>
                <x-ui.table.th width="w-[30%]" sub="Rombel | Tanggal">Diterima</x-ui.table.th>
                <x-ui.table.th width="w-[10%]" sub="Detail | Hapus">Aksi</x-ui.table.th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $r)
            @php
            $student = $r->student;
            $nik = optional(optional($student)->vault)->nik_encrypted ?? '-';

            $mutationDateFormatted = \Carbon\Carbon::parse($r->mutation_date)->translatedFormat('d M Y');
            $className = optional($r->classGroup)->name ?? '-';
            $originSchool = $r->origin_school ?? '-';
            $originCity = $r->origin_school_city ?? '-';

            @endphp
            <tr id="row-mutasi-{{ $r->id }}" class="border-b border-border hover:bg-muted/50 transition-colors">

                {{-- Kolom Peserta Didik --}}
                <x-ui.table.td>
                    <div class="flex items-center gap-3 group">
                        <x-ui.avatar :name="$student->name ?? '-'" :gender="optional($student)->gender" :index="$loop->index" />

                        <div class="min-w-0">
                            <x-ui.table.text :text="$student->name ?? '-'" class="font-semibold text-foreground text-sm group-hover:text-primary transition-colors" />
                            <x-ui.table.text :text="$nik" class="text-xs text-secondary mt-0.5" />
                        </div>
                    </div>
                </x-ui.table.td>

                {{-- Kolom Sekolah Asal --}}
                <x-ui.table.td class="text-sm">
                    <x-ui.table.text :text="$originSchool" class="text-foreground font-medium" />
                    <x-ui.table.text :text="$originCity" class="text-xs text-secondary" />
                </x-ui.table.td>

                {{-- Kolom Diterima --}}
                <x-ui.table.td class="text-sm">
                    <x-ui.table.text :text="$className" class="text-foreground font-medium" />
                    <div class="mt-1 flex items-center gap-1.5 text-[11px] text-secondary">
                        <i data-lucide="calendar" class="size-3.5 shrink-0"></i>
                        <span class="truncate">{{ $mutationDateFormatted }}</span>
                    </div>
                </x-ui.table.td>

                {{-- Kolom Aksi --}}
                <x-ui.table.td>
                    <x-ui.table.actions :actions="$rowActions($r)" />
                </x-ui.table.td>

            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-4 py-16 text-center text-secondary">
                    <div class="flex flex-col items-center gap-3">
                        <i data-lucide="inbox" class="size-10 text-border"></i>
                        <p class="font-medium text-sm">Belum ada data siswa pindahan pada semester ini</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </x-ui.table>

    {{-- ============ 2. MOBILE CARDS ============ --}}
    <div class="lg:hidden divide-y divide-border border-y border-border bg-white -mx-5 mb-5 mt-2">
        @forelse ($data as $r)
        @php
        $student = $r->student;
        $nik = optional(optional($student)->vault)->nik_encrypted ?? '-';
        $mutationDateFormatted = \Carbon\Carbon::parse($r->mutation_date)->translatedFormat('d M Y');
        $className = optional($r->classGroup)->name ?? '-';
        $originSchool = $r->origin_school ?? '-';
        $originCity = $r->origin_school_city ?? '-';
        @endphp

        <div id="card-mutasi-{{ $r->id }}" class="px-5 py-4 border-border hover:bg-muted/40 active:bg-muted/60 transition-colors">

            <div class="flex items-start gap-3">
                <x-ui.avatar :name="$student->name ?? '-'" :gender="optional($student)->gender" :index="$loop->index" />

                <div class="min-w-0 flex-1">
                    {{-- Bagian Atas: Nama & NIK --}}
                    <div class="min-w-0">
                        <p class="font-semibold text-foreground text-sm uppercase truncate">
                            {{ $student->name ?? '-' }}
                        </p>
                        <p class="text-xs text-secondary mt-0.5 truncate" title="NIK">
                            {{ $nik }}
                        </p>
                    </div>

                    {{-- Bagian Tengah: Info Asal Sekolah & Diterima --}}
                    <div class="mt-3 border-t border-b border-border divide-y divide-border text-xs">
                        <div class="flex items-center justify-between gap-3 py-2.5">
                            <p class="text-secondary flex items-center gap-1.5 shrink-0">
                                <i data-lucide="school" class="size-3 text-slate-400"></i>
                                Asal
                            </p>
                            <div class="text-right truncate">
                                <p class="text-foreground font-medium truncate">{{ $originSchool }}</p>
                                <p class="text-secondary/80 truncate text-[10px]">{{ $originCity }}</p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-3 py-2.5">
                            <p class="text-secondary flex items-center gap-1.5 shrink-0">
                                <i data-lucide="calendar-check" class="size-3 text-slate-400"></i>
                                Masuk
                            </p>
                            <div class="text-right truncate flex flex-col items-end">
                                <span class="px-1.5 py-0.5 mb-1 rounded bg-primary/10 text-primary text-[10px] font-bold">{{ $className }}</span>
                                <span class="text-foreground truncate">{{ $mutationDateFormatted }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bagian Bawah: Aksi --}}
            <div class="mt-3 flex justify-end">
                <x-ui.table.actions :actions="$rowActions($r)" labeled />
            </div>

        </div>
        @empty
        <div class="px-4 py-16 text-center text-secondary">
            <div class="flex flex-col items-center gap-3">
                <i data-lucide="inbox" class="size-10 text-border"></i>
                <p class="font-medium text-sm">Belum ada data siswa pindahan pada semester ini</p>
            </div>
        </div>
        @endforelse
    </div>

    {{-- Memanggil komponen pagination --}}
    <x-ui.pagination :paginator="$data" hxTarget="#mutasi-masuk-container" />

    <script>
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    </script>
</div>