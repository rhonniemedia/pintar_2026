@php
$v = $student->vault;
$t = fn ($x) => filled($x) ? $x : '-';
$date = fn ($d) => $d ? \Carbon\Carbon::parse($d)->translatedFormat('d F Y') : '-';

$tabs = [
['key' => 'personal', 'label' => 'Identitas', 'icon' => 'user', 'sections' => [
['title' => 'Data pribadi', 'icon' => 'user', 'items' => [
['Nama lengkap', $t($student->name)],
['Nama panggilan', $t($student->nick_name)],
['Jenis kelamin', $t($student->gender?->label())],
['Tempat lahir', $t($v?->pob_encrypted)],
['Tanggal lahir', $date($v?->dob_encrypted)],
['Agama', $t($v?->religion?->label())],
['NIK', $t($v?->nik_encrypted)],
['Anak ke', $t($student->child_order)],
['Jumlah saudara', $t($student->number_of_siblings)],
]],
]],
['key' => 'academic', 'label' => 'Akademik', 'icon' => 'graduation-cap', 'sections' => [
['title' => 'Akademik', 'icon' => 'graduation-cap', 'items' => [
['Rombel saat ini', optional($student->activeClassGroup->first())->name ?? 'Belum memiliki rombel'],
['Jurusan', $t($student->concentration?->name)],
['Tanggal masuk', $date($student->entry_date)],
['Jenis pendaftaran', $t($student->registration_type?->label())],
['Tingkat masuk', $t($student->entry_grade_level)],
]],
['title' => 'Riwayat sekolah asal', 'icon' => 'school', 'items' => [
['Sekolah asal', $t($student->previous_school)],
['NPSN sekolah asal', $t($student->previous_school_npsn)],
['Kota asal', $t($student->previous_school_city)],
['Provinsi asal', $t($student->previous_school_province)],
['Nomor ijazah', $t($student->graduation_certificate_number)],
['Tahun ijazah', $t($student->graduation_year)],
]],
]],
['key' => 'contact', 'label' => 'Alamat', 'icon' => 'map-pin', 'sections' => [
['title' => 'Kontak', 'icon' => 'phone', 'items' => [
['Telepon / WhatsApp', $t($v?->phone_number_encrypted)],
['Email', $t($v?->email_encrypted)],
]],
['title' => 'Alamat', 'icon' => 'map-pin', 'items' => [
['Alamat', $t($v?->address_encrypted)],
['RT / RW', $t($v?->rt_encrypted) . ' / ' . $t($v?->rw_encrypted)],
['Desa / kelurahan', $t($v?->village_encrypted)],
['Kecamatan', $t($v?->district_encrypted)],
['Kabupaten / kota', $t($v?->regency_encrypted)],
['Provinsi', $t($v?->province_encrypted)],
['Kode pos', $t($v?->postal_code_encrypted)],
]],
['title' => 'Tempat tinggal', 'icon' => 'home', 'items' => [
['Jenis tempat tinggal', $t($student->residence_type?->label())],
['Transportasi', $t($student->transportation?->label())],
['Jarak ke sekolah', $t($student->distance_to_school?->label())],
]],
]],
['key' => 'health', 'label' => 'Kesehatan', 'icon' => 'activity', 'sections' => [
['title' => 'Kesehatan', 'icon' => 'activity', 'items' => [
['Tinggi badan', $student->height ? $student->height . ' cm' : '-'],
['Berat badan', $student->weight ? $student->weight . ' kg' : '-'],
['Golongan darah', $t($student->blood_type)],
['Kondisi khusus', $student->is_special_condition === 'yes' ? ($student->special_condition_type?->label() ?? 'Ada kondisi khusus') : 'Tidak ada (normal)', $student->is_special_condition === 'yes' ? $student->condition_description : null],
['Riwayat penyakit', $t($student->medical_history)],
]],
['title' => 'Minat dan bakat', 'icon' => 'star', 'items' => [
['Minat seni', $t($student->interest_art)],
['Minat olahraga', $t($student->interest_sport)],
['Minat organisasi', $t($student->interest_organization)],
['Ekstrakurikuler', $t($student->extracurricular_choice)],
]],
]],
];
@endphp
<div id="modal-container"
    x-data="{ 
        open: false,
        tab: 'personal',
        closeModal() {
            this.open = false;
            setTimeout(() => document.getElementById('modal-container').outerHTML = '<div id=\'modal-container\'></div>', 300);
        }
    }"
    x-init="setTimeout(() => open = true, 50)">

    <x-ui.modal show="open" maxWidth="2xl">
        {{-- Modal Header --}}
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
                        <span class="px-2 py-0.5 rounded-md bg-cyan-50 border border-cyan-100 text-cyan-600 font-semibold text-[10px] sm:text-[11px]">
                            NIS. {{ $student->nis ?? '-' }}
                        </span>
                        <span class="px-2 py-0.5 rounded-md bg-orange-50 border border-orange-100 text-orange-600 font-semibold text-[10px] sm:text-[11px]">
                            NISN. {{ $student->vault->nisn_encrypted ?? '-' }}
                        </span>
                    </div>
                </div>
            </div>
            <button type="button" @click="closeModal()"
                class="size-8 sm:size-9 flex items-center justify-center rounded-lg border border-border bg-white text-secondary hover:bg-error/10 hover:text-error hover:border-error/30 transition-colors cursor-pointer shrink-0">
                <i data-lucide="x" class="size-4 pointer-events-none"></i>
            </button>
        </div>

        <x-ui.detail-tabs :tabs="$tabs" />

        {{-- Footer Modal --}}
        <div class="px-4 sm:px-6 py-3.5 sm:py-4 border-t border-border bg-slate-50/50 flex items-center justify-end shrink-0">
            <button type="button" @click="closeModal()"
                class="w-full sm:w-auto px-5 py-2.5 rounded-xl border border-border bg-white text-secondary text-sm font-semibold hover:bg-muted hover:border-gray-300 transition-all cursor-pointer">
                Tutup
            </button>
        </div>
    </x-ui.modal>

    {{-- Re-initialize Lucide Icons di dalam DOM modal yang baru di-load HTMX --}}
    <script>
        if (typeof lucide !== 'undefined') lucide.createIcons();
    </script>
</div>