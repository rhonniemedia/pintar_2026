@php
$inputClass = 'w-full bg-white border border-border rounded-xl px-3.5 py-2.5 text-sm text-foreground focus:outline-none focus:border-primary transition-colors';
$labelClass = 'block text-[10px] font-semibold text-secondary uppercase tracking-wider mb-1.5';
$errorClass = 'border-error ring-1 ring-error/30';

$form = [
'id' => 'edit-school-form',
'hx-post' => route('admin.master-data.school.update'),
'hx-target' => '#modal-form-container',
'hx-swap' => 'innerHTML',
'hx-encoding' => 'multipart/form-data',
];

$buttons = [
['type' => 'cancel', 'label' => 'Batal'],
['type' => 'submit', 'label' => 'Simpan Data', 'icon' => 'save'],
];
@endphp

<div x-data="{ open: false }"
    x-init="setTimeout(() => open = true, 10)"
    @keydown.escape.window="open = false">

    <x-ui.modal
        show="open"
        maxWidth="2xl"
        title="Edit Data Sekolah"
        subtitle="Perbarui identitas dan profil sekolah."
        icon="school"
        :form="$form"
        :buttons="$buttons">

        @csrf
        @method('PUT')

        {{-- Logo --}}
        <div>
            <label class="{{ $labelClass }}">Logo Sekolah</label>
            <input type="file" name="logo" accept="image/png, image/jpeg, image/jpg"
                class="{{ $inputClass }} @error('logo') {{ $errorClass }} @enderror">
            @error('logo') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
        </div>

        <hr class="border-border">

        {{-- Data Umum --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}">Nama Sekolah <span class="text-error">*</span></label>
                <input type="text" name="name" value="{{ old('name', $school->name) }}"
                    class="{{ $inputClass }} @error('name') {{ $errorClass }} @enderror" required>
                @error('name') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="{{ $labelClass }}">Status Sekolah <span class="text-error">*</span></label>
                <select name="status" class="{{ $inputClass }} @error('status') {{ $errorClass }} @enderror" required>
                    <option value="">-- Pilih Status --</option>
                    <option value="negeri" @selected(old('status', $school->status) === 'negeri')>Negeri</option>
                    <option value="swasta" @selected(old('status', $school->status) === 'swasta')>Swasta</option>
                </select>
                @error('status') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="{{ $labelClass }}">NPSN <span class="text-error">*</span></label>
                <input type="text" name="npsn" value="{{ old('npsn', $school->npsn) }}" maxlength="8" placeholder="8 digit angka"
                    class="{{ $inputClass }} @error('npsn') {{ $errorClass }} @enderror" required>
                @error('npsn') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="{{ $labelClass }}">NSS</label>
                <input type="text" name="nss" value="{{ old('nss', $school->nss) }}"
                    class="{{ $inputClass }} @error('nss') {{ $errorClass }} @enderror">
                @error('nss') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="{{ $labelClass }}">No. SK Pendirian</label>
                <input type="text" name="establishment_decree_number" value="{{ old('establishment_decree_number', $school->establishment_decree_number) }}"
                    class="{{ $inputClass }} @error('establishment_decree_number') {{ $errorClass }} @enderror">
                @error('establishment_decree_number') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="{{ $labelClass }}">Tanggal Pendirian</label>
                <input type="date" name="establishment_date" value="{{ old('establishment_date', optional($school->establishment_date)->format('Y-m-d')) }}"
                    class="{{ $inputClass }} @error('establishment_date') {{ $errorClass }} @enderror">
                @error('establishment_date') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="{{ $labelClass }}">Status Naungan Dinas</label>
                <input type="text" name="supervising_office_status" value="{{ old('supervising_office_status', $school->supervising_office_status) }}"
                    class="{{ $inputClass }} @error('supervising_office_status') {{ $errorClass }} @enderror">
                @error('supervising_office_status') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}">Instansi Induk</label>
                <input type="text" name="parent_institution" value="{{ old('parent_institution', $school->parent_institution) }}"
                    class="{{ $inputClass }} @error('parent_institution') {{ $errorClass }} @enderror">
                @error('parent_institution') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>

        <hr class="border-border">

        {{-- Alamat --}}
        <div class="space-y-4">
            <div>
                <label class="{{ $labelClass }}">Alamat Sekolah <span class="text-error">*</span></label>
                <textarea name="address" rows="2"
                    class="{{ $inputClass }} @error('address') {{ $errorClass }} @enderror" required>{{ old('address', $school->address) }}</textarea>
                @error('address') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
            </div>

            {{-- RT 1/4, RW 1/4, Kelurahan 1/2 --}}
            <div class="grid grid-cols-4 gap-4">
                <div>
                    <label class="{{ $labelClass }}">RT</label>
                    <input type="text" name="rt" value="{{ old('rt', $school->rt) }}"
                        class="{{ $inputClass }} @error('rt') {{ $errorClass }} @enderror">
                    @error('rt') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">RW</label>
                    <input type="text" name="rw" value="{{ old('rw', $school->rw) }}"
                        class="{{ $inputClass }} @error('rw') {{ $errorClass }} @enderror">
                    @error('rw') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="col-span-2">
                    <label class="{{ $labelClass }}">Kelurahan/Desa <span class="text-error">*</span></label>
                    <input type="text" name="village" value="{{ old('village', $school->village) }}"
                        class="{{ $inputClass }} @error('village') {{ $errorClass }} @enderror" required>
                    @error('village') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            {{-- Kecamatan, Kabupaten/Kota --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="{{ $labelClass }}">Kecamatan <span class="text-error">*</span></label>
                    <input type="text" name="district" value="{{ old('district', $school->district) }}"
                        class="{{ $inputClass }} @error('district') {{ $errorClass }} @enderror" required>
                    @error('district') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">Kabupaten/Kota <span class="text-error">*</span></label>
                    <input type="text" name="regency" value="{{ old('regency', $school->regency) }}"
                        class="{{ $inputClass }} @error('regency') {{ $errorClass }} @enderror" required>
                    @error('regency') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            {{-- Provinsi, Kode Pos --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="{{ $labelClass }}">Provinsi <span class="text-error">*</span></label>
                    <input type="text" name="province" value="{{ old('province', $school->province) }}"
                        class="{{ $inputClass }} @error('province') {{ $errorClass }} @enderror" required>
                    @error('province') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">Kode Pos</label>
                    <input type="text" name="postal_code" value="{{ old('postal_code', $school->postal_code) }}"
                        class="{{ $inputClass }} @error('postal_code') {{ $errorClass }} @enderror">
                    @error('postal_code') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <hr class="border-border">

        {{-- Kontak --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="{{ $labelClass }}">Telepon <span class="text-error">*</span></label>
                <input type="text" name="phone" value="{{ old('phone', $school->phone) }}"
                    class="{{ $inputClass }} @error('phone') {{ $errorClass }} @enderror" required>
                @error('phone') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="{{ $labelClass }}">Email <span class="text-error">*</span></label>
                <input type="email" name="email" value="{{ old('email', $school->email) }}"
                    class="{{ $inputClass }} @error('email') {{ $errorClass }} @enderror" required>
                @error('email') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}">Website</label>
                <input type="text" name="website" value="{{ old('website', $school->website) }}" placeholder="https://..."
                    class="{{ $inputClass }} @error('website') {{ $errorClass }} @enderror">
                @error('website') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>

        <hr class="border-border">

        {{-- Pejabat Sekolah --}}
        <div>
            <p class="text-[11px] font-semibold text-foreground mb-3">Pejabat Sekolah <span class="text-secondary font-normal">(dipakai otomatis untuk tanda tangan surat)</span></p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="{{ $labelClass }}">Kepala Sekolah</label>
                    <x-ui.searchable-select
                        name="headmaster_staff_id"
                        :options="$staffOptions"
                        :value="old('headmaster_staff_id', $school->headmaster_staff_id)"
                        placeholder="-- Cari dan Pilih Staf --" />
                    @error('headmaster_staff_id') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
                    @include('pages.admin.settings.school.partials._status-pejabat', ['name' => 'headmaster_status', 'current' => $school->headmaster_status])
                </div>

                <div>
                    <label class="{{ $labelClass }}">Wakil Bid. Kesiswaan</label>
                    <x-ui.searchable-select
                        name="student_affairs_deputy_staff_id"
                        :options="$staffOptions"
                        :value="old('student_affairs_deputy_staff_id', $school->student_affairs_deputy_staff_id)"
                        placeholder="-- Cari dan Pilih Staf --" />
                    @error('student_affairs_deputy_staff_id') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
                    @include('pages.admin.settings.school.partials._status-pejabat', ['name' => 'student_affairs_deputy_status', 'current' => $school->student_affairs_deputy_status])
                </div>

                <div>
                    <label class="{{ $labelClass }}">Koordinator Tata Usaha</label>
                    <x-ui.searchable-select
                        name="administration_coordinator_staff_id"
                        :options="$staffOptions"
                        :value="old('administration_coordinator_staff_id', $school->administration_coordinator_staff_id)"
                        placeholder="-- Cari dan Pilih Staf --" />
                    @error('administration_coordinator_staff_id') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
                    @include('pages.admin.settings.school.partials._status-pejabat', ['name' => 'administration_coordinator_status', 'current' => $school->administration_coordinator_status])
                </div>

                <div class="sm:col-span-2">
                    <label class="{{ $labelClass }}">Sebutan Jabatan Tata Usaha</label>
                    <input type="text" name="administration_coordinator_title" maxlength="100" required
                        value="{{ old('administration_coordinator_title', $school->administration_coordinator_title ?? 'Koordinator Tata Usaha') }}"
                        class="{{ $inputClass }}">
                    <span class="text-secondary text-[10px] mt-1 block">Tanpa Plt./Plh., contoh: Kasubbag TU</span>
                </div>
            </div>
        </div>

    </x-ui.modal>

    <script>
        if (typeof lucide !== 'undefined') lucide.createIcons();
    </script>
</div>