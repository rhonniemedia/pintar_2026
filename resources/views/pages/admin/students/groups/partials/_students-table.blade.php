<div id="students-container">

    {{-- Definisi aksi per siswa: satu sumber untuk desktop & mobile --}}
    @php
    $buildActions = function ($r) use ($classGroup) {
    $modal = fn ($url, $swap = 'outerHTML') => ['hx-get' => $url, 'hx-target' => '#modal-container', 'hx-swap' => $swap];

    return [
    ['label' => 'Data Peserta Didik', 'icon' => 'user', 'group' => 'Detail', 'attrs' => $modal(route('admin.students.detail.personal', $r->id))],
    ['label' => 'Data Orang Tua', 'icon' => 'users', 'group' => 'Detail', 'attrs' => $modal(route('admin.students.detail.guardian', $r->id))],

    ['label' => 'Edit Data', 'icon' => 'file-pen-line', 'group' => 'Manajemen Data', 'attrs' => $modal(route('admin.students.edit.personal', $r->id))],
    ['label' => 'Edit Foto', 'icon' => 'camera', 'group' => 'Manajemen Data', 'attrs' => $modal(route('admin.students.edit.photo', $r->id))],
    ['label' => 'Pindah Kelas', 'icon' => 'arrow-right-left', 'group' => 'Manajemen Data', 'attrs' => $modal(route('admin.students.group.student.move-form', ['classGroup' => $classGroup->id, 'student' => $r->id]), 'innerHTML')],

    ['label' => 'Surat Pernyataan', 'icon' => 'file-signature', 'group' => 'Cetak Dokumen', 'attrs' => $modal(route('admin.students.data.print.statement-modal', $r->id), 'innerHTML')],
    ['label' => 'Biodata Peserta Didik', 'icon' => 'printer', 'group' => 'Cetak Dokumen', 'attrs' => $modal(route('admin.students.data.print.biodata-modal', $r->id), 'innerHTML')],

    ['label' => 'Hapus Data', 'icon' => 'trash-2', 'group' => 'Hapus', 'variant' => 'danger', 'disabled' => true, 'attrs' => [
    'hx-delete' => route('admin.students.data.destroy', $r->id),
    'hx-target' => '#students-container',
    'hx-select' => '#students-container',
    'hx-swap' => 'outerHTML',
    'hx-confirm' => "Yakin ingin menghapus data {$r->name}? Tindakan ini tidak dapat dibatalkan.",
    ]],
    ];
    };
    @endphp

    {{-- ============ 1. DESKTOP TABLE ============ --}}
    <x-ui.table>
        <thead>
            <tr class="border-b border-border">
                <x-ui.table.th width="w-[30%]" sub="Nama | NIK">Peserta Didik</x-ui.table.th>
                <x-ui.table.th width="w-[30%]" sub="Tempat | Tanggal">Kelahiran</x-ui.table.th>
                <x-ui.table.th width="w-[30%]" sub="NIS | NISN">Nomor Induk Siswa</x-ui.table.th>
                <x-ui.table.th width="w-[10%]" sub="Kelola Data">Aksi</x-ui.table.th>
            </tr>
        </thead>
        <tbody>
            @forelse ($students as $r)
            @php
            $nik = $r->vault->nik_encrypted ?? '-';
            $tempatLahir = $r->vault->pob_encrypted ?? '-';
            $rawDob = $r->vault->dob_encrypted ?? null;
            $tanggalLahir = ($rawDob && $rawDob !== '-') ? $rawDob : null;
            $nisn = $r->vault->nisn_encrypted ?? '-';

            $tanggalLahirFormatted = '-';
            if (!empty($tanggalLahir) && $tanggalLahir !== '-') {
            try {
            $tanggalLahirFormatted = \Carbon\Carbon::parse($tanggalLahir)->translatedFormat('d F Y');
            } catch (\Throwable $e) {
            $tanggalLahirFormatted = '-';
            }
            }
            @endphp

            <tr id="row-student-{{ $r->id }}" class="border-b border-border hover:bg-muted/50 transition-colors">
                <x-ui.table.td>
                    <div class="flex items-center gap-3">
                        <x-ui.avatar :name="$r->name" :gender="$r->gender" :index="$loop->index" />
                        <div class="min-w-0 flex-1">
                            <x-ui.table.text :text="$r->name" class="font-semibold text-foreground text-sm" />
                            <x-ui.table.text :text="$nik" class="text-xs text-secondary" />
                        </div>
                    </div>
                </x-ui.table.td>

                <x-ui.table.td class="text-sm">
                    <x-ui.table.text :text="$tempatLahir" class="font-semibold text-foreground" />
                    <div class="text-xs text-secondary mt-0.5 flex items-center gap-1.5">
                        <i data-lucide="calendar" class="size-3.5 shrink-0"></i>
                        <span class="truncate">{{ $tanggalLahirFormatted }}</span>
                    </div>
                </x-ui.table.td>

                <x-ui.table.td>
                    <div class="flex items-center gap-2">
                        <span class="inline-block w-24 shrink-0 text-center px-3 py-1.5 rounded-md bg-teal-500/10 text-teal-700 text-xs font-bold whitespace-nowrap">{{ $r->nis ?? '-' }}</span>
                        <span class="px-3 py-1.5 rounded-md bg-warning/10 text-warning-dark text-xs font-bold whitespace-nowrap">{{ $nisn }}</span>
                    </div>
                </x-ui.table.td>

                {{-- Dropdown fixed + drop-up otomatis, tidak terpotong overflow-hidden --}}
                <x-ui.table.td>
                    <x-ui.table.actions :actions="$buildActions($r)" />
                </x-ui.table.td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-5 py-10 text-center text-sm text-secondary">Belum ada data siswa.</td>
            </tr>
            @endforelse
        </tbody>
    </x-ui.table>

    {{-- ============ 2. MOBILE CARDS ============ --}}
    <div class="lg:hidden divide-y divide-border border-y border-border bg-white -mx-5 mb-5 mt-2">
        @forelse ($students as $r)
        @php
        $nik = $r->vault->nik_encrypted ?? '-';
        $tempatLahir = $r->vault->pob_encrypted ?? '-';
        $rawDob = $r->vault->dob_encrypted ?? null;
        $tanggalLahir = ($rawDob && $rawDob !== '-') ? $rawDob : null;
        $nisn = $r->vault->nisn_encrypted ?? '-';

        $tanggalLahirFormatted = '-';
        if (!empty($tanggalLahir) && $tanggalLahir !== '-') {
        try {
        $tanggalLahirFormatted = \Carbon\Carbon::parse($tanggalLahir)->translatedFormat('d F Y');
        } catch (\Throwable $e) {
        $tanggalLahirFormatted = '-';
        }
        }
        @endphp

        <div id="card-student-{{ $r->id }}" class="px-5 py-4 border-border hover:bg-muted/40 active:bg-muted/60 transition-colors">

            <div class="flex items-start gap-3">
                <x-ui.avatar :name="$r->name" :gender="$r->gender" :index="$loop->index" />

                <div class="min-w-0 flex-1">
                    {{-- Bagian Atas: Nama & NIK --}}
                    <div class="min-w-0">
                        <p class="font-semibold text-foreground text-sm truncate uppercase">
                            {{ $r->name }}
                        </p>
                        <p class="text-xs text-secondary mt-0.5 truncate" title="NIK">
                            {{ $nik }}
                        </p>
                    </div>

                    {{-- Bagian Tengah: Detail --}}
                    <div class="mt-3 border-t border-b border-border divide-y divide-border text-xs">
                        <div class="flex items-center justify-between gap-3 py-2.5">
                            <p class="text-secondary flex items-center gap-1.5 shrink-0">
                                <i data-lucide="hash" class="size-3 text-slate-400"></i>
                                NIS / NISN
                            </p>
                            <div class="flex items-center gap-1.5 justify-end flex-wrap">
                                @if(!empty($r->nis))
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-teal-500/10 text-teal-700 whitespace-nowrap">{{ $r->nis }}</span>
                                @endif
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-warning/10 text-warning-dark whitespace-nowrap">{{ $nisn }}</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-3 py-2.5">
                            <p class="text-secondary flex items-center gap-1.5 shrink-0">
                                <i data-lucide="calendar" class="size-3 text-slate-400"></i>
                                Kelahiran
                            </p>
                            <div class="text-right truncate">
                                <span class="font-medium text-foreground">{{ $tempatLahir }}</span>
                                <span class="text-secondary/70">, {{ $tanggalLahirFormatted }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bagian Bawah: Aksi (komponen yang sama dengan desktop, tombol berlabel) --}}
            <div class="mt-3 flex justify-end">
                <x-ui.table.actions :actions="$buildActions($r)" :labeled="true" />
            </div>

        </div>
        @empty
        <div class="px-4 py-16 text-center text-secondary">
            <div class="flex flex-col items-center gap-3">
                <i data-lucide="users" class="size-10 text-border"></i>
                <p class="font-medium text-sm">Belum ada data siswa di rombel ini.</p>
            </div>
        </div>
        @endforelse
    </div>

    <x-ui.pagination :paginator="$students" hxTarget="#students-container" />

    <script>
        (function() {
            // Sorot & scroll otomatis ke siswa yang dituju dari hasil pencarian topbar (?highlight=ID)
            const params = new URLSearchParams(window.location.search);
            const highlightId = params.get('highlight');
            if (!highlightId) return;

            const row = document.getElementById('row-student-' + highlightId);
            const card = document.getElementById('card-student-' + highlightId);
            const target = row || card;
            if (!target) return;

            target.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

            const highlightClasses = row ? ['bg-primary/10'] : ['ring-2', 'ring-primary', 'rounded-xl', 'bg-primary/5'];

            target.classList.add(...highlightClasses, 'transition-colors', 'duration-700');

            setTimeout(() => {
                target.classList.remove(...highlightClasses);
            }, 2500);

            // Bersihkan param 'highlight' dari URL supaya tidak menyala lagi saat refresh/paging
            params.delete('highlight');
            const query = params.toString();
            window.history.replaceState({}, '', window.location.pathname + (query ? '?' + query : ''));
        })();

        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    </script>
</div>