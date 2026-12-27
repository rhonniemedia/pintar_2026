{{-- File: resources/views/pages/admin/students/data/partials/_table.blade.php --}}
{{-- Refresh setelah data berubah. Dibuat terpisah (bukan pembungkus) agar atribut hx tidak diwarisi tombol di dalam daftar.
     hx-vals membawa filter, pencarian, dan halaman yang sedang aktif di URL. --}}
<div hx-get="{{ route('admin.students.data.index') }}"
    hx-vals="js:{...Object.fromEntries(new URLSearchParams(window.location.search))}"
    hx-trigger="refreshStudentData from:body"
    hx-target="#students-container"
    hx-select="#students-container"
    hx-swap="outerHTML"
    data-no-loader></div>

<x-ui.list id="students-container" :paginator="$students"
    empty-icon="inbox"
    empty-title="Belum Ada Data"
    empty-text="Tidak ada data siswa ditemukan."
    :columns="[
        ['label' => 'Peserta Didik', 'sub' => 'Nama | Jenis Kelamin', 'width' => 'w-[30%]'],
        ['label' => 'Nomor Induk Siswa', 'sub' => 'NIS | NISN', 'width' => 'w-[30%]'],
        ['label' => 'Rombongan Belajar', 'sub' => 'Rombel | Jurusan', 'width' => 'w-[30%]'],
        ['label' => 'Aksi', 'sub' => 'Kelola Data', 'width' => 'w-[10%]'],
    ]">

    {{-- DESKTOP --}}
    <x-slot:rows>
        @foreach ($students as $r)
        @include('pages.admin.students.data.partials._row-student', ['r' => $r])
        @endforeach
    </x-slot:rows>

    {{-- MOBILE --}}
    <x-slot:cards>
        @foreach ($students as $r)
        @php
        $rombel = optional($r->activeClassGroup->first())->name ?? '-';
        $hasRombel = $rombel !== '-';
        @endphp

        <x-ui.data-card
            id="card-student-{{ $r->id }}"
            :title="mb_strtoupper($r->name)"
            :meta="'NIK ' . ($r->vault->nik_encrypted ?? '-')"
            :badge="$hasRombel ? $rombel : ($r->concentration->alias ?? '-')"
            :tone="$hasRombel ? 'bg-primary/10 text-primary' : 'bg-secondary/10 text-secondary'"
            :rows="[
                ['label' => 'NIS', 'value' => $r->nis ?: '-'],
                ['label' => 'NISN', 'value' => $r->vault->nisn_encrypted ?? '-'],
                ['label' => 'Jurusan', 'value' => $r->concentration->name ?? '-', 'class' => 'font-medium text-foreground'],
            ]">

            <x-slot:media>
                <x-ui.avatar :name="$r->name" :gender="$r->gender" :index="$loop->index" />
            </x-slot:media>

            <x-slot:actions>
                @include('pages.admin.students.data.partials._row-actions', ['r' => $r, 'rombel' => $rombel, 'labeled' => true])
            </x-slot:actions>
        </x-ui.data-card>
        @endforeach
    </x-slot:cards>
</x-ui.list>

<script>
    (function() {
        // Sorot & scroll otomatis ke siswa yang dituju dari hasil pencarian topbar (?highlight=ID)
        const params = new URLSearchParams(window.location.search);
        const highlightId = params.get('highlight');
        if (!highlightId) return;

        const row = document.getElementById('row-student-' + highlightId);
        const card = document.getElementById('card-student-' + highlightId);
        // Baris tabel tersembunyi di mobile, jadi pilih elemen yang terlihat
        const isRow = !!row?.offsetParent;
        const target = isRow ? row : card;
        if (!target) return;

        target.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });

        const highlightClasses = isRow ? ['bg-primary/10'] : ['ring-2', 'ring-primary', 'rounded-xl', 'bg-primary/5'];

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