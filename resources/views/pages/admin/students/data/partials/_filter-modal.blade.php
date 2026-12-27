<x-ui.modal
    show="filterModalOpen"
    maxWidth="lg"
    id="student-filter-form"
    title="Filter Data Siswa"
    subtitle="Persempit daftar berdasarkan kriteria berikut"
    icon="sliders-horizontal"
    :buttons="[
        ['type' => 'reset', 'label' => 'Reset'],
        ['type' => 'apply', 'label' => 'Terapkan', 'url' => $filterRoute ?? route('admin.students.data.index'), 'target' => '#students-container', 'include' => '[name=search]'],
    ]">

    {{-- Persiapan Data Opsi untuk Komponen x-ui.select --}}
    @php
    $gradeOptions = [
    ['value' => '10', 'label' => 'Kelas 10'],
    ['value' => '11', 'label' => 'Kelas 11'],
    ['value' => '12', 'label' => 'Kelas 12'],
    ];

    $concOptions = [];
    if(isset($concentrationOptions)) {
    foreach ($concentrationOptions as $id => $name) {
    $concOptions[] = ['value' => $id, 'label' => $name];
    }
    }

    $genderOptions = [
    ['value' => 'L', 'label' => 'Laki-laki'],
    ['value' => 'P', 'label' => 'Perempuan'],
    ];

    $relOptions = [];
    if(isset($religionOptions)) {
    foreach ($religionOptions as $religion) {
    $relOptions[] = ['value' => $religion->value, 'label' => $religion->label()];
    }
    }

    $specialNeedsOptions = [
    ['value' => 'yes', 'label' => 'Berkebutuhan Khusus'],
    ['value' => 'no', 'label' => 'Reguler'],
    ];

    $foodAllergyOptions = [
    ['value' => 'yes', 'label' => 'Punya Alergi'],
    ['value' => 'no', 'label' => 'Tidak Ada Alergi'],
    ];

    $orphanOptions = [
    ['value' => 'yatim', 'label' => 'Yatim (Ayah Meninggal)'],
    ['value' => 'piatu', 'label' => 'Piatu (Ibu Meninggal)'],
    ['value' => 'yatim_piatu', 'label' => 'Yatim Piatu (Ayah & Ibu Meninggal)'],
    ];

    $labelClass = 'block text-xs font-semibold text-secondary mb-1.5';

    // Satu isian yang sendirian di barisnya dibuat selebar kartu
    $gradeVisible = $showGradeFilter ?? true;
    $religionVisible = $showReligionFilter ?? true;
    $specialVisible = $showSpecialNeedsFilter ?? true;
    $allergyVisible = $showFoodAllergyFilter ?? false;
    @endphp

    <section class="rounded-2xl border border-border bg-white p-4 space-y-3">
        <h4 class="flex items-center gap-2 text-sm font-bold text-foreground">
            <i data-lucide="graduation-cap" class="size-4 text-primary"></i> Akademik
        </h4>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            @if($gradeVisible)
            <div>
                <label class="{{ $labelClass }}">Kelas</label>
                <x-ui.select name="filter_grade" :options="$gradeOptions" value="{{ $filterGrade ?? '' }}" placeholder="Semua Kelas" />
            </div>
            @endif

            <div class="{{ $gradeVisible ? '' : 'sm:col-span-2' }}">
                <label class="{{ $labelClass }}">Jurusan</label>
                <x-ui.select name="filter_concentration" :options="$concOptions" value="{{ $filterConcentration ?? '' }}" placeholder="Semua Jurusan" />
            </div>
        </div>
    </section>

    <section class="rounded-2xl border border-border bg-white p-4 space-y-3">
        <h4 class="flex items-center gap-2 text-sm font-bold text-foreground">
            <i data-lucide="users" class="size-4 text-primary"></i> Demografi
        </h4>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div class="{{ $religionVisible ? '' : 'sm:col-span-2' }}">
                <label class="{{ $labelClass }}">Jenis Kelamin</label>
                <x-ui.select name="filter_gender" :options="$genderOptions" value="{{ $filterGender ?? '' }}" placeholder="Semua Gender" />
            </div>

            @if($religionVisible)
            <div>
                <label class="{{ $labelClass }}">Agama</label>
                <x-ui.select name="filter_religion" :options="$relOptions" value="{{ $filterReligion ?? '' }}" placeholder="Semua Agama" />
            </div>
            @endif
        </div>

        @if($showAgeFilter ?? true)
        <div class="pt-3 border-t border-border/70">
            <div class="grid grid-cols-[5.5rem_minmax(0,1fr)] gap-3">
                <div>
                    <label class="{{ $labelClass }}">Usia (thn)</label>
                    <input type="number" name="filter_age" min="0" inputmode="numeric" value="{{ $filterAge ?? '' }}" placeholder="0"
                        class="h-11 w-full bg-white border border-border rounded-xl px-3 text-sm text-center focus:outline-none focus:border-primary transition-colors">
                </div>
                <div class="min-w-0">
                    <div class="flex items-center justify-between gap-2">
                        <label class="{{ $labelClass }}">Per tanggal</label>
                        <button type="button" class="mb-1.5 text-xs font-semibold text-primary cursor-pointer"
                            onclick="document.querySelector('[name=filter_age_date]').value = new Date().toLocaleDateString('en-CA')">
                            Hari ini
                        </button>
                    </div>
                    <input type="date" name="filter_age_date" value="{{ $filterAgeDate ?? now()->toDateString() }}"
                        class="h-11 w-full min-w-0 appearance-none bg-white border border-border rounded-xl px-3 text-sm focus:outline-none focus:border-primary transition-colors">
                </div>
            </div>
            <p class="text-xs text-secondary mt-2">Kosongkan usia jika tidak ingin memfilter umur.</p>
        </div>
        @endif
    </section>

    @if($specialVisible || $allergyVisible || ($showOrphanStatusFilter ?? true))
    <section class="rounded-2xl border border-border bg-white p-4 space-y-3">
        <h4 class="flex items-center gap-2 text-sm font-bold text-foreground">
            <i data-lucide="heart-pulse" class="size-4 text-primary"></i> Lainnya
        </h4>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            @if($specialVisible)
            <div class="{{ $allergyVisible ? '' : 'sm:col-span-2' }}">
                <label class="{{ $labelClass }}">Kebutuhan Khusus</label>
                <x-ui.select name="filter_special_needs" :options="$specialNeedsOptions" value="{{ $filterSpecialNeeds ?? '' }}" placeholder="Semua Kondisi" />
            </div>
            @endif

            @if($allergyVisible)
            <div class="{{ $specialVisible ? '' : 'sm:col-span-2' }}">
                <label class="{{ $labelClass }}">Alergi Makanan</label>
                <x-ui.select name="filter_food_allergy" :options="$foodAllergyOptions" value="{{ $filterFoodAllergy ?? '' }}" placeholder="Semua Siswa" />
            </div>
            @endif

            @if($showOrphanStatusFilter ?? true)
            <div class="sm:col-span-2">
                <label class="{{ $labelClass }}">Status Yatim/Piatu</label>
                <x-ui.select name="filter_orphan_status" :options="$orphanOptions" value="{{ $filterOrphanStatus ?? '' }}" placeholder="Semua Siswa" />
            </div>
            @endif
        </div>
    </section>
    @endif

</x-ui.modal>