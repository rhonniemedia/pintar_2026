@php
$v = $student->vault;
$fmt = fn ($x) => $x instanceof \BackedEnum
? (method_exists($x, 'label') ? $x->label() : $x->value)
: (filled($x) ? $x : '-');
$date = fn ($d) => $d ? \Carbon\Carbon::parse($d)->locale('id')->isoFormat('D MMMM Y') : '-';
$join = fn (array $parts, string $glue = ', ') => collect($parts)->filter(fn ($p) => filled($p))->implode($glue) ?: '-';
$classGroup = $mutation->classGroup;
$isTransferOut = $mutation->status === \App\Enums\Student\MutationStatus::TRANSFER_OUT;
$isTransferIn = $mutation->status === \App\Enums\Student\MutationStatus::TRANSFER_IN;

$guardianSections = $student->guardians->map(function ($g) use ($fmt) {
$relation = $g->relationship instanceof \BackedEnum ? $g->relationship->value : $g->relationship;
$title = ['father' => 'Data ayah', 'mother' => 'Data ibu'][$relation] ?? 'Data wali';

return ['title' => $title, 'icon' => 'user', 'items' => [
['Nama', $fmt($g->name)],
['NIK', $fmt($g->vault?->nik_encrypted)],
['Status', $fmt($g->living_status)],
['Tahun lahir', $fmt($g->birth_year)],
['Pendidikan', $fmt($g->education)],
['Pekerjaan', $fmt($g->occupation)],
['Penghasilan', $fmt($g->income_range)],
['Nomor telepon', $fmt($g->vault?->phone_number_encrypted)],
['Alamat', $fmt($g->vault?->address_encrypted)],
]];
})->all();

$tabs = [
['key' => 'personal', 'label' => 'Identitas', 'icon' => 'user', 'sections' => [
['title' => 'Data pribadi', 'icon' => 'user', 'items' => [
['Nama lengkap', $fmt($student->name)],
['Nama panggilan', $fmt($student->nick_name)],
['Jenis kelamin', $fmt($student->gender)],
['NIK', $fmt($v?->nik_encrypted)],
['Tempat lahir', $fmt($v?->pob_encrypted)],
['Tanggal lahir', $date($v?->dob_encrypted)],
['Agama', $fmt($v?->religion)],
['Anak ke', $fmt($student->child_order)],
['Jumlah saudara', $fmt($student->number_of_siblings)],
]],
['title' => 'Kontak dan Alamat', 'icon' => 'map-pin', 'items' => [
['Nomor telepon', $fmt($v?->phone_number_encrypted)],
['Email', $fmt($v?->email_encrypted)],
['Alamat', $join([
$v?->address_encrypted,
$v?->rt_encrypted ? 'RT ' . $v->rt_encrypted : null,
$v?->rw_encrypted ? 'RW ' . $v->rw_encrypted : null,
])],
['Desa / kelurahan', $fmt($v?->village_encrypted)],
['Kecamatan', $fmt($v?->district_encrypted)],
['Kabupaten / kota', $fmt($v?->regency_encrypted)],
['Provinsi', $fmt($v?->province_encrypted)],
['Kode pos', $fmt($v?->postal_code_encrypted)],
['Tempat tinggal', $fmt($student->residence_type)],
['Transportasi', $fmt($student->transportation)],
['Jarak ke sekolah', $fmt($student->distance_to_school)],
]],
['title' => 'Kesehatan dan Minat', 'icon' => 'activity', 'items' => [
['Tinggi badan', $student->height ? $student->height . ' cm' : '-'],
['Berat badan', $student->weight ? $student->weight . ' kg' : '-'],
['Golongan darah', $fmt($student->blood_type)],
['Kondisi khusus', $student->is_special_condition === 'yes' ? $fmt($student->special_condition_type) : 'Tidak ada', $student->condition_description],
['Riwayat penyakit', $fmt($student->medical_history)],
['Minat seni', $fmt($student->interest_art)],
['Minat olahraga', $fmt($student->interest_sport)],
['Minat organisasi', $fmt($student->interest_organization)],
['Ekstrakurikuler', $fmt($student->extracurricular_choice)],
]],
]],
['key' => 'academic', 'label' => 'Akademik', 'icon' => 'graduation-cap', 'sections' => [
$isTransferIn ? ['title' => 'Mutasi Masuk', 'icon' => 'log-in', 'items' => [
['Tanggal masuk', $date($mutation->mutation_date)],
['Sekolah asal', $fmt($mutation->origin_school)],
['NPSN sekolah asal', $fmt($mutation->origin_school_npsn)],
['Kota / provinsi asal', $join([$mutation->origin_school_city, $mutation->origin_school_province])],
['Rombel saat masuk', $fmt($classGroup?->name)],
['Tahun ajaran', $fmt($classGroup?->semester?->academicYear?->name)],
['Jurusan', $fmt($student->concentration?->name)],
['Catatan', $fmt($mutation->notes)],
]] : ['title' => 'Mutasi Keluar', 'icon' => 'log-out', 'items' => [
['Tanggal keluar', $date($mutation->mutation_date)],
['Sekolah tujuan', $isTransferOut ? $fmt($mutation->destination_school) : '-'],
['Alasan', $mutation->status->label()],
['Kelas yang ditinggalkan', $fmt($classGroup?->name)],
['Tahun ajaran', $fmt($classGroup?->semester?->academicYear?->name)],
['Jurusan', $fmt($student->concentration?->name)],
['Catatan', $fmt($mutation->notes)],
]],
['title' => 'Pendaftaran dan Sekolah Asal', 'icon' => 'school', 'items' => [
['Tanggal masuk', $date($student->entry_date)],
['Jenis pendaftaran', $fmt($student->registration_type)],
['Sekolah asal', $fmt($student->previous_school)],
['NPSN sekolah asal', $fmt($student->previous_school_npsn)],
['Kota / provinsi asal', $join([$student->previous_school_city, $student->previous_school_province])],
['Nomor ijazah SMP', $fmt($student->graduation_certificate_number)],
]],
['title' => 'Riwayat Pendidikan', 'icon' => 'history', 'items' => $history->map(fn ($row) => [
$row->classGroup->semester->label,
$row->classGroup->name ?? 'Tingkat ' . $row->classGroup->grade_level,
$row->exit_reason ? 'Pindah kelas' : (! $isTransferIn && $row->class_group_id === $mutation->class_group_id ? 'Mutasi keluar' : null),
])->all()],
]],
['key' => 'guardian', 'label' => 'Orang Tua', 'icon' => 'users', 'sections' => $guardianSections],
];
@endphp

<div x-data="{
        open: false,
        tab: 'personal',
        close() {
            const root = this.$root;
            this.open = false;
            setTimeout(() => root.remove(), 200);
        },
    }"
    x-init="
        const root = $el;
        setTimeout(() => open = true, 10);
        $watch('open', value => { if (!value) setTimeout(() => root.remove(), 200) });
    "
    @keydown.escape.window="if (open) close()">

    <x-ui.modal show="open" maxWidth="2xl" :buttons="[['type' => 'close']]">

        {{-- HEADER --}}
        <div class="flex items-start sm:items-center justify-between gap-3 px-4 sm:px-6 pt-5 pb-3 bg-white shrink-0">
            <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                @php
                $initials = strtoupper(substr($student->name, 0, 2));
                $colors = ['bg-blue-100 text-blue-700', 'bg-emerald-100 text-emerald-700', 'bg-purple-100 text-purple-700', 'bg-orange-100 text-orange-700'];
                $avatarColor = $colors[crc32($student->id) % 4];
                @endphp
                <div class="size-11 sm:size-12 rounded-full {{ $avatarColor }} flex items-center justify-center font-bold text-base sm:text-lg shrink-0 shadow-sm">
                    {{ $initials }}
                </div>
                <div class="min-w-0">
                    <h3 class="font-bold text-foreground text-base sm:text-lg uppercase leading-tight truncate">{{ $student->name }}</h3>
                    <div class="flex items-center flex-wrap gap-1.5 mt-1.5">
                        <span class="px-2 py-0.5 rounded-md bg-cyan-50 border border-cyan-100 text-cyan-600 font-semibold text-[10px] sm:text-[11px]">NIS. {{ $student->nis ?? '-' }}</span>
                        <span class="px-2 py-0.5 rounded-md bg-orange-50 border border-orange-100 text-orange-600 font-semibold text-[10px] sm:text-[11px]">NISN. {{ $v?->nisn_encrypted ?? '-' }}</span>
                    </div>
                </div>
            </div>
            <button type="button" @click="close()" title="Tutup" aria-label="Tutup"
                class="size-8 sm:size-9 flex items-center justify-center rounded-lg border border-border bg-white text-secondary hover:bg-error/10 hover:text-error hover:border-error/30 transition-colors cursor-pointer shrink-0">
                <i data-lucide="x" class="size-4 pointer-events-none"></i>
            </button>
        </div>

        <x-ui.detail-tabs :tabs="$tabs" />

    </x-ui.modal>

    <script>
        if (typeof lucide !== 'undefined') lucide.createIcons();
    </script>
</div>