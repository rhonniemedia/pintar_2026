<div id="modal-container"
    x-data="{ open: false }"
    x-init="
        setTimeout(() => open = true, 50);
        $watch('open', value => { if (!value) setTimeout(() => document.getElementById('modal-container').outerHTML = '<div id=\'modal-container\'></div>', 300) })
    "
    @close-modal.window="open = false">

{{-- Persiapan Data Opsi untuk Komponen x-ui.select --}}
@php
$inputClass = 'w-full bg-white border border-border rounded-xl px-3.5 py-2.5 text-sm text-foreground focus:outline-none focus:border-primary transition-colors placeholder:text-muted-foreground';
$labelClass = 'block text-[10px] font-semibold text-secondary uppercase tracking-wider mb-1.5';
$errorClass = 'border-error ring-1 ring-error/30';

$genderOptions = [];
foreach(\App\Enums\Student\Gender::cases() as $option) {
$genderOptions[] = ['value' => $option->value, 'label' => $option->label()];
}

$religionOptions = [];
foreach(\App\Enums\Student\Religion::cases() as $option) {
$religionOptions[] = ['value' => $option->value, 'label' => $option->label()];
}

$concOptions = [];
if(isset($concentrations)) {
foreach ($concentrations as $concentration) {
$concOptions[] = ['value' => $concentration->id, 'label' => $concentration->name];
}
}

$gradeOptions = [
['value' => '10', 'label' => 'Kelas 10'],
['value' => '11', 'label' => 'Kelas 11'],
['value' => '12', 'label' => 'Kelas 12'],
];

$registrationTypeOptions = [
['value' => 'new', 'label' => 'Siswa Baru'],
['value' => 'transfer', 'label' => 'Siswa Pindahan'],
];
@endphp

    {{-- novalidate dimatikan agar atribut required tetap diperiksa browser --}}
    <x-ui.modal
        show="open"
        maxWidth="2xl"
        title="Tambah Peserta Didik Baru"
        subtitle="Masukkan data utama siswa. Data lainnya dapat dilengkapi nanti."
        icon="user-plus"
        :form="[
            'novalidate' => false,
            'hx-post' => route('admin.students.data.store'),
            'hx-target' => '#create-modal-content',
            'hx-select' => '#create-modal-content',
            'hx-swap' => 'outerHTML',
            '@htmx:validation:halted' => 'saving = false',
            '@htmx:after-request' => 'saving = false; if ($event.detail.successful) { open = false; htmx.trigger(document.body, \'refreshStudentData\') }',
        ]"
        :buttons="[
            ['type' => 'cancel'],
            ['type' => 'submit', 'label' => 'Simpan Data'],
        ]">

        {{-- Hanya bagian ini yang diganti saat server mengembalikan error --}}
        <div id="create-modal-content">
            {{-- SEKSI 1: IDENTITAS PRIBADI --}}
            <h4 class="text-sm font-bold text-foreground flex items-center gap-2 mb-3">
                <i data-lucide="contact" class="size-4 text-primary"></i> Identitas Pribadi
            </h4>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6 p-4 bg-white border border-border rounded-2xl">

                <div class="sm:col-span-2">
                    <label class="{{ $labelClass }}">Nama Lengkap <span class="text-error">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap siswa" required class="{{ $inputClass }} @error('name') {{ $errorClass }} @enderror">
                    @error('name') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">NISN <span class="text-error">*</span></label>
                    <input type="text" name="nisn" inputmode="numeric" maxlength="10" value="{{ old('nisn') }}" placeholder="10 Digit NISN" required class="{{ $inputClass }} @error('nisn') {{ $errorClass }} @enderror">
                    @error('nisn') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">NIK</label>
                    <input type="text" name="nik" inputmode="numeric" maxlength="16" value="{{ old('nik') }}" placeholder="16 Digit NIK (Opsional)" class="{{ $inputClass }} @error('nik') {{ $errorClass }} @enderror">
                    @error('nik') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">Jenis Kelamin <span class="text-error">*</span></label>
                    <x-ui.select
                        name="gender"
                        :options="$genderOptions"
                        value="{{ old('gender') }}"
                        placeholder="— Pilih Gender —" />
                    @error('gender') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">Agama</label>
                    <x-ui.select
                        name="religion"
                        :options="$religionOptions"
                        value="{{ old('religion') }}"
                        placeholder="— Pilih Agama —" />
                    @error('religion') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            {{-- SEKSI 2: DATA AKADEMIK AWAL --}}
            <h4 class="text-sm font-bold text-foreground flex items-center gap-2 mb-3">
                <i data-lucide="graduation-cap" class="size-4 text-primary"></i> Data Akademik Awal
            </h4>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 bg-white border border-border rounded-2xl">

                <div>
                    <label class="{{ $labelClass }}">Tanggal Diterima <span class="text-error">*</span></label>
                    <input type="date" name="entry_date" value="{{ old('entry_date', date('Y-m-d')) }}" required class="{{ $inputClass }} @error('entry_date') {{ $errorClass }} @enderror">
                    @error('entry_date') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">Diterima di Kelas <span class="text-error">*</span></label>
                    <x-ui.select
                        name="entry_grade_level"
                        :options="$gradeOptions"
                        value="{{ old('entry_grade_level') }}"
                        placeholder="— Pilih Kelas —" />
                    @error('entry_grade_level') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">Program Keahlian <span class="text-error">*</span></label>
                    <x-ui.select
                        name="concentration_id"
                        :options="$concOptions"
                        value="{{ old('concentration_id') }}"
                        placeholder="— Pilih Jurusan —" />
                    @error('concentration_id') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">Jenis Pendaftaran <span class="text-error">*</span></label>
                    <x-ui.select
                        name="registration_type"
                        :options="$registrationTypeOptions"
                        value="{{ old('registration_type', 'new') }}"
                        placeholder="— Pilih Status —" />
                    @error('registration_type') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
                </div>

            </div>

            <script>
                if (typeof lucide !== 'undefined') lucide.createIcons();
            </script>
        </div>
    </x-ui.modal>
</div>