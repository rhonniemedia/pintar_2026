<div id="graduates-container"
    hx-trigger="refreshTable from:body"
    hx-get="{{ route('admin.students.graduates.index') }}{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}"
    hx-target="#graduates-container"
    hx-swap="outerHTML">

    {{-- ============ DESKTOP TABLE (lg ke atas) ============ --}}
    <x-ui.table>
        <thead>
            <tr class="border-b border-border bg-gray-50/30">
                <x-ui.table.th width="w-[30%]" sub="Nama | NIS & NISN">Peserta Didik</x-ui.table.th>
                <x-ui.table.th width="w-[30%]" sub="Tempat & Tanggal Lahir">Identitas Diri</x-ui.table.th>
                <x-ui.table.th width="w-[30%]" sub="Tahun Kelulusan | Nomor Ijazah">Data Kelulusan</x-ui.table.th>
                <x-ui.table.th width="w-[10%]" sub="Kelola Data">Aksi</x-ui.table.th>
            </tr>
        </thead>
        <tbody>
            @forelse ($graduates as $student)
            @php
            $pob = optional($student->vault)->pob_encrypted ?? '-';
            $dob = optional($student->vault)->dob_encrypted;

            // Tahun kelulusan diambil dari exit_date TERAKHIR di riwayat
            // rombel siswa (acd_class_group_students), bukan kolom tersendiri.
            $graduationYear = $student->latest_exit_date
            ? \Carbon\Carbon::parse($student->latest_exit_date)->year
            : null;

            $actions = [
            ['label' => 'Detail Profil Alumni', 'icon' => 'user-search', 'tag' => 'a', 'attrs' => ['href' => '#']],
            ];
            @endphp
            <tr class="border-b border-border hover:bg-muted/50 transition-colors">

                {{-- Kolom Peserta Didik --}}
                <x-ui.table.td>
                    <div class="flex items-center gap-3 group">
                        {{-- Memanggil komponen Avatar --}}
                        <x-ui.avatar :name="$student->name" :gender="$student->gender" :index="$loop->index" />

                        <div class="min-w-0 flex-1">
                            <x-ui.table.text :text="$student->name ?? '-'" class="font-semibold text-foreground text-sm group-hover:text-primary transition-colors" />
                            {{-- Menampilkan NIK (Menggantikan NIS & NISN) --}}
                            <x-ui.table.text :text="optional($student->vault)->nik_encrypted ?? '-'" class="text-xs text-secondary mt-0.5" />
                        </div>
                    </div>
                </x-ui.table.td>

                {{-- Kolom Identitas (TTL dari vault) --}}
                <x-ui.table.td class="text-sm">
                    <x-ui.table.text :text="$pob" class="text-foreground" />
                    <div class="flex items-center gap-1.5 text-xs text-secondary mt-0.5">
                        <i data-lucide="calendar" class="size-3.5 shrink-0 text-slate-400"></i>
                        <span class="truncate">{{ $dob ? \Carbon\Carbon::parse($dob)->translatedFormat('d F Y') : '-' }}</span>
                    </div>
                </x-ui.table.td>

                {{-- Kolom Kelulusan --}}
                <x-ui.table.td class="text-sm">
                    <div class="flex items-center gap-2 mb-1.5">
                        <span class="inline-block max-w-full truncate px-2 py-1 rounded-md text-[10px] font-bold bg-success/10 text-success">
                            Lulusan Tahun {{ $graduationYear ?? '-' }}
                        </span>
                    </div>
                    <div class="flex items-center gap-1.5 text-xs text-secondary">
                        <i data-lucide="file-badge" class="size-3.5 shrink-0 text-slate-400"></i>
                        <span class="truncate font-mono" title="No. Ijazah">
                            {{ $student->graduation_certificate_number ?? 'Ijazah belum diinput' }}
                        </span>
                    </div>
                </x-ui.table.td>

                {{-- Kolom Aksi --}}
                <x-ui.table.td>
                    <x-ui.table.actions :actions="$actions" />
                </x-ui.table.td>

            </tr>
            @empty
            <tr>
                {{-- td mentah: py-16 bentrok dengan py-4 bawaan komponen td --}}
                <td colspan="4" class="px-4 py-16 text-center text-secondary">
                    <div class="flex flex-col items-center gap-3">
                        <i data-lucide="graduation-cap" class="size-10 text-border"></i>
                        <p class="font-medium text-sm">Belum ada data alumni yang terdaftar.</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </x-ui.table>

    {{-- ============ MOBILE CARDS (di bawah lg) ============ --}}
    {{-- Negative margin membatalkan padding box card (p-5) supaya list mepet ke garis tepi card,
         tanpa menembus keluar dari card (otomatis nonaktif di lg via lg:hidden).
         PENTING: jangan tambahkan border-l/border kiri-kanan pada kartu di sini — border vertikal
         kiri-kanan card sudah disediakan oleh box pembungkus (border-border) di index.blade.php.
         Menambah border lagi di sini akan menumpuk 2 garis di titik piksel yang sama sehingga
         terlihat lebih tebal dibanding bagian header/pagination. --}}
    <div class="lg:hidden divide-y divide-border border-y border-border bg-white -mx-5 mb-5 mt-2">
        @forelse ($graduates as $student)
        @php
        $pob = optional($student->vault)->pob_encrypted ?? '-';
        $dob = optional($student->vault)->dob_encrypted;
        $dobLabel = $dob ? \Carbon\Carbon::parse($dob)->translatedFormat('d M Y') : '-';

        $actions = [
        ['label' => 'Detail Profil Alumni', 'icon' => 'user-search', 'tag' => 'a', 'attrs' => ['href' => '#']],
        ];

        // Tahun kelulusan diambil dari exit_date TERAKHIR di riwayat
        // rombel siswa (acd_class_group_students), bukan kolom tersendiri.
        $graduationYear = $student->latest_exit_date
        ? \Carbon\Carbon::parse($student->latest_exit_date)->year
        : null;
        @endphp

        <div title="Detail Profil Alumni"
            class="px-5 py-4 border-border hover:bg-muted/40 active:bg-muted/60 transition-colors">

            <div class="flex items-start gap-3">
                <x-ui.avatar :name="$student->name" :gender="$student->gender" :index="$loop->index" />

                <div class="min-w-0 flex-1">
                    {{-- Nama + NIK + badge tahun lulus --}}
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="font-semibold text-foreground text-sm truncate">
                                {{ $student->name ?? '-' }}
                            </p>
                            <p class="text-xs text-secondary mt-0.5 truncate" title="NIK">
                                {{ optional($student->vault)->nik_encrypted ?? '-' }}
                            </p>
                        </div>
                        <span class="shrink-0 inline-flex px-2 py-1 rounded-md text-[10px] font-bold bg-success/10 text-success">
                            {{ $graduationYear ?? '-' }}
                        </span>
                    </div>

                    {{-- Identitas & data kelulusan, satu baris per item supaya tidak mepet --}}
                    <div class="mt-3 border-t border-b border-border divide-y divide-border text-xs">
                        <div class="flex items-center justify-between gap-3 py-2.5">
                            <p class="text-secondary flex items-center gap-1.5 shrink-0">
                                <i data-lucide="calendar" class="size-3 text-slate-400"></i>
                                Tempat, Tgl Lahir
                            </p>
                            <p class="text-foreground text-right truncate">{{ $pob }}, {{ $dobLabel }}</p>
                        </div>
                        <div class="flex items-center justify-between gap-3 py-2.5">
                            <p class="text-secondary flex items-center gap-1.5 shrink-0">
                                <i data-lucide="file-badge" class="size-3 text-slate-400"></i>
                                No. Ijazah
                            </p>
                            <p class="text-foreground text-right truncate font-mono" title="No. Ijazah">
                                {{ $student->graduation_certificate_number ?? 'Belum diinput' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Footer: tombol detail rata kanan-bawah --}}
            <div class="mt-3 flex justify-end">
                <x-ui.table.actions :actions="$actions" />
            </div>
        </div>
        @empty
        <div class="px-4 py-16 text-center text-secondary">
            <div class="flex flex-col items-center gap-3">
                <i data-lucide="graduation-cap" class="size-10 text-border"></i>
                <p class="font-medium text-sm">Belum ada data alumni yang terdaftar.</p>
            </div>
        </div>
        @endforelse
    </div>

    {{-- Memanggil komponen pagination --}}
    <x-ui.pagination :paginator="$graduates" hxTarget="#graduates-container" />

    <script>
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    </script>
</div>