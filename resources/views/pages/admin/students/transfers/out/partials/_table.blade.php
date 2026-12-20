<div id="mutasi-keluar-container"
    hx-trigger="refreshTable from:body"
    hx-get="{{ route('admin.students.transfer.out.index') }}{{ request('search') ? '?search=' . urlencode(request('search')) : '' }}"
    hx-target="#mutasi-keluar-container"
    hx-swap="outerHTML">

    {{-- Definisi aksi per siswa: satu sumber untuk desktop & mobile --}}
    @php
    $buildActions = function ($r, $student) {
    $modal = fn ($url) => ['hx-get' => $url, 'hx-target' => '#modal-container', 'hx-swap' => 'outerHTML'];

    return [
    ['label' => 'Data Peserta Didik', 'icon' => 'user', 'group' => 'Detail', 'attrs' => $modal(route('admin.students.detail.personal', $student->id))],
    ['label' => 'Data Orang Tua', 'icon' => 'users', 'group' => 'Detail', 'attrs' => $modal(route('admin.students.detail.guardian', $student->id))],

    // Hanya tampil jika sudah ada surat keterangan
    [
    'label' => 'Surat Keterangan',
    'icon' => 'file-text',
    'tag' => 'a',
    'group' => 'Cetak',
    'show' => (bool) $r->latest_letter,
    'attrs' => [
    'href' => $r->latest_letter ? route('admin.students.letters.download', $r->latest_letter->id) : '#',
    'target' => '_blank',
    'rel' => 'noopener',
    ],
    ],

    [
    'label' => 'Hapus Data',
    'icon' => 'trash-2',
    'group' => 'Manajemen Data',
    'variant' => 'danger',
    'disabled' => true,
    'attrs' => [
    'hx-delete' => route('admin.students.data.destroy', $student->id),
    'hx-target' => '#students-container',
    'hx-select' => '#students-container',
    'hx-swap' => 'outerHTML',
    'hx-confirm' => "Yakin ingin menghapus data {$student->name}? Tindakan ini tidak dapat dibatalkan.",
    ],
    ],
    ];
    };
    @endphp

    {{-- ============ 1. DESKTOP TABLE ============ --}}
    <x-ui.table>
        <thead>
            <tr class="border-b border-border bg-gray-50/30">
                <x-ui.table.th width="w-[30%]" sub="Nama | Nomor Induk Kependudukan">Peserta Didik</x-ui.table.th>
                <x-ui.table.th width="w-[30%]" sub="Sekolah Tujuan / Alasan">Tujuan Mutasi</x-ui.table.th>
                <x-ui.table.th width="w-[30%]" sub="Rombel & Tanggal Keluar">Ditinggalkan</x-ui.table.th>
                <x-ui.table.th width="w-[10%]" sub="Kelola Data">Aksi</x-ui.table.th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $r)
            @php
            $student = $r->student;
            $nik = optional(optional($student)->vault)->nik_encrypted ?? '-';

            $destination = $r->destination_school ?? ($r->mutation_reason_label ?? 'Tidak diketahui');
            $notes = $r->notes ?? 'Tidak ada catatan';
            $className = optional($r->classGroup)->name ?? '-';
            $mutationDateFormatted = \Carbon\Carbon::parse($r->mutation_date)->translatedFormat('d F Y');
            @endphp
            <tr class="border-b border-border hover:bg-muted/50 transition-colors">

                {{-- Kolom Peserta Didik --}}
                <x-ui.table.td>
                    <div class="flex items-center gap-3 group">
                        <x-ui.avatar :name="$student->name ?? '-'" :gender="optional($student)->gender" :index="$loop->index" />

                        <div class="min-w-0 flex-1">
                            <x-ui.table.text :text="$student->name ?? '-'" class="font-semibold text-foreground text-sm group-hover:text-primary transition-colors" />
                            <x-ui.table.text :text="$nik" class="text-xs text-secondary mt-0.5" />
                        </div>
                    </div>
                </x-ui.table.td>

                {{-- Kolom Tujuan Mutasi --}}
                <x-ui.table.td class="text-sm">
                    <x-ui.table.text :text="$destination" class="text-foreground font-medium" />
                    @if ($r->is_transfer_out)
                    <x-ui.table.text :text="$notes" class="text-xs text-secondary" />
                    @endif
                </x-ui.table.td>

                {{-- Kolom Rombel Terakhir --}}
                <x-ui.table.td class="text-sm">
                    <x-ui.table.text :text="$className" class="text-foreground font-medium" />
                    <div class="mt-1 flex items-center gap-1 text-[11px] text-secondary">
                        <i data-lucide="calendar-off" class="size-3 shrink-0"></i>
                        <span class="truncate">{{ $mutationDateFormatted }}</span>
                    </div>
                </x-ui.table.td>

                {{-- Kolom Aksi (dropdown fixed + drop-up otomatis, rata kiri) --}}
                <x-ui.table.td>
                    <x-ui.table.actions :actions="$buildActions($r, $student)" />
                </x-ui.table.td>

            </tr>
            @empty
            <tr>
                {{-- td mentah: py-16 bentrok dengan py-4 bawaan komponen td --}}
                <td colspan="4" class="px-4 py-16 text-center text-secondary">
                    <div class="flex flex-col items-center gap-3">
                        <i data-lucide="archive-restore" class="size-10 text-border"></i>
                        <p class="font-medium text-sm">Belum ada data siswa mutasi keluar pada semester ini</p>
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

        $destination = $r->destination_school ?? ($r->mutation_reason_label ?? 'Tidak diketahui');
        $notes = $r->notes ?? 'Tidak ada catatan';
        $className = optional($r->classGroup)->name ?? '-';
        $mutationDateFormatted = \Carbon\Carbon::parse($r->mutation_date)->translatedFormat('d F Y');
        @endphp

        <div id="card-mutasi-keluar-{{ $r->id }}" class="px-5 py-4 border-border hover:bg-muted/40 active:bg-muted/60 transition-colors">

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

                    {{-- Bagian Tengah: Tujuan Mutasi & Rombel Ditinggalkan --}}
                    <div class="mt-3 border-t border-b border-border divide-y divide-border text-xs">
                        <div class="flex items-center justify-between gap-3 py-2.5">
                            <p class="text-secondary flex items-center gap-1.5 shrink-0">
                                <i data-lucide="map-pin" class="size-3 text-slate-400"></i>
                                Tujuan
                            </p>
                            <div class="text-right truncate">
                                <p class="text-foreground font-medium truncate">{{ $destination }}</p>
                                @if ($r->is_transfer_out)
                                <p class="text-secondary/80 truncate text-[10px]">{{ $notes }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-3 py-2.5">
                            <p class="text-secondary flex items-center gap-1.5 shrink-0">
                                <i data-lucide="calendar-off" class="size-3 text-slate-400"></i>
                                Keluar
                            </p>
                            <div class="text-right truncate flex flex-col items-end">
                                <span class="px-1.5 py-0.5 mb-1 rounded bg-error/10 text-error text-[10px] font-bold">{{ $className }}</span>
                                <span class="text-foreground truncate">{{ $mutationDateFormatted }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bagian Bawah: Aksi (komponen yang sama dengan desktop, tombol berlabel) --}}
            <div class="mt-3 flex justify-end">
                <x-ui.table.actions :actions="$buildActions($r, $student)" :labeled="true" />
            </div>

        </div>
        @empty
        <div class="px-4 py-16 text-center text-secondary">
            <div class="flex flex-col items-center gap-3">
                <i data-lucide="archive-restore" class="size-10 text-border"></i>
                <p class="font-medium text-sm">Belum ada data siswa mutasi keluar pada semester ini</p>
            </div>
        </div>
        @endforelse
    </div>

    {{-- Memanggil komponen pagination --}}
    <x-ui.pagination :paginator="$data" hxTarget="#mutasi-keluar-container" />

    <script>
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    </script>
</div>