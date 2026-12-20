{{-- File: resources/views/pages/admin/students/data/partials/_table.blade.php --}}
<div id="students-container"
    hx-get="{{ request()->fullUrl() }}"
    hx-trigger="refreshStudentData from:body"
    hx-swap="outerHTML">

    {{-- ============ 1. DESKTOP TABLE (lg ke atas) ============ --}}
    <x-ui.table>
        <thead>
            <tr class="border-b border-border">
                <x-ui.table.th width="w-[30%]" sub="Nama | Jenis Kelamin">Peserta Didik</x-ui.table.th>
                <x-ui.table.th width="w-[30%]" sub="NIS | NISN">Nomor Induk Siswa</x-ui.table.th>
                <x-ui.table.th width="w-[30%]" sub="Rombel | Jurusan">Rombongan Belajar</x-ui.table.th>
                <x-ui.table.th width="w-[10%]" sub="Kelola Data">Aksi</x-ui.table.th>
            </tr>
        </thead>
        <tbody>
            @forelse ($students as $r)
            @include('pages.admin.students.data.partials._row-student', ['r' => $r])
            @empty
            <tr>
                {{-- td mentah: py-16 bentrok dengan py-4 bawaan komponen td --}}
                <td colspan="4" class="px-4 py-16 text-center text-secondary">
                    <div class="flex flex-col items-center gap-3">
                        <i data-lucide="inbox" class="size-10 text-border"></i>
                        <p class="font-medium">Tidak ada data siswa ditemukan</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </x-ui.table>

    {{-- ============ 2. MOBILE CARDS (di bawah lg) ============ --}}
    {{-- Margin negatif (-mx-5) menembus padding kotak putih pembungkus di index --}}
    <div class="lg:hidden divide-y divide-border border-y border-border bg-white -mx-5 mb-5 mt-2">
        @forelse ($students as $r)
        @php
        $nisn = $r->vault->nisn_encrypted ?? '-';
        $rombel = optional($r->activeClassGroup->first())->name ?? '-';
        $jurusan = $r->concentration->name ?? '-';
        $alias = $r->concentration->alias ?? '-';
        @endphp

        <div id="card-student-{{ $r->id }}" class="px-5 py-4 border-border hover:bg-muted/40 active:bg-muted/60 transition-colors">

            <div class="flex items-start gap-3">
                <x-ui.avatar :name="$r->name" :gender="$r->gender" :index="$loop->index" />

                <div class="min-w-0 flex-1">
                    {{-- Bagian Atas: Nama, NIK, dan Badge Rombel --}}
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="font-semibold text-foreground text-sm uppercase truncate">
                                {{ $r->name }}
                            </p>
                            <p class="text-xs text-secondary mt-0.5 truncate" title="NIK">
                                {{ $r->vault->nik_encrypted ?? '-' }}
                            </p>
                        </div>

                        {{-- Logika Badge Rombel vs Mengambang disamakan dengan Desktop --}}
                        @if($rombel !== '-')
                        <span class="shrink-0 inline-flex px-2 py-1 rounded-md text-[10px] font-bold bg-primary/10 text-primary">
                            {{ $rombel }}
                        </span>
                        @else
                        <span class="shrink-0 inline-flex px-2 py-1 rounded-md text-[10px] font-bold bg-secondary/10 text-secondary">
                            {{ $alias }}
                        </span>
                        @endif
                    </div>

                    {{-- Bagian Tengah: Detail Akademik (NIS, NISN & Jurusan) --}}
                    <div class="mt-3 border-t border-b border-border divide-y divide-border text-xs">
                        <div class="flex items-center justify-between gap-3 py-2.5">
                            <p class="text-secondary flex items-center gap-1.5 shrink-0">
                                <i data-lucide="hash" class="size-3 text-slate-400"></i>
                                NIS / NISN
                            </p>
                            <div class="flex items-center justify-end gap-1.5 flex-wrap">
                                @if(!empty($r->nis))
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-teal-500/10 text-teal-700 whitespace-nowrap">{{ $r->nis }}</span>
                                @endif
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-warning/10 text-warning-dark whitespace-nowrap">{{ $nisn }}</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-3 py-2.5">
                            <p class="text-secondary flex items-center gap-1.5 shrink-0">
                                <i data-lucide="book-open" class="size-3 text-slate-400"></i>
                                Jurusan
                            </p>
                            <p class="text-foreground text-right truncate">{{ $jurusan }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bagian Bawah: Aksi (komponen yang sama dengan desktop, tombol berlabel) --}}
            <div class="mt-3 flex justify-end">
                @include('pages.admin.students.data.partials._row-actions', ['r' => $r, 'rombel' => $rombel, 'labeled' => true])
            </div>

        </div>
        @empty
        <div class="px-4 py-16 text-center text-secondary">
            <div class="flex flex-col items-center gap-3">
                <i data-lucide="inbox" class="size-10 text-border"></i>
                <p class="font-medium text-sm">Tidak ada data siswa ditemukan</p>
            </div>
        </div>
        @endforelse
    </div>

    {{-- Memanggil komponen pagination --}}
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