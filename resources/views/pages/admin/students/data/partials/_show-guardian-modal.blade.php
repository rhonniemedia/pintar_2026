@php
$relationIcon = fn(?\App\Enums\Student\FamilyRelation $relation) => match ($relation) {
\App\Enums\Student\FamilyRelation::AYAH => 'user',
\App\Enums\Student\FamilyRelation::IBU => 'users',
\App\Enums\Student\FamilyRelation::WALI => 'shield-check',
default => 'shield-check',
};
$firstGuardianId = optional($student->guardians->first())->id;

$tabs = $student->guardians->map(function ($guardian) use ($relationIcon) {
$t = fn ($x) => filled($x) ? $x : '-';
// Status kosong ditampilkan '-', bukan dianggap meninggal.
$status = match ($guardian->living_status?->value) {
null => '-',
'alive' => 'Hidup',
default => 'Meninggal Dunia',
};

return [
'key' => (string) $guardian->id,
'label' => $guardian->relationship?->label() ?? 'Wali',
'icon' => $relationIcon($guardian->relationship),
'sections' => [
['title' => 'Identitas', 'icon' => 'user', 'items' => [
['Nama lengkap', $t($guardian->name)],
['Hubungan', $t($guardian->relationship?->label())],
['Status', $status],
['NIK', $t($guardian->vault?->nik_encrypted)],
['Tahun lahir', $t($guardian->birth_year)],
['Pendidikan terakhir', $t($guardian->education?->label())],
['Pekerjaan', $t($guardian->occupation?->label())],
['Rentang penghasilan', $t($guardian->income_range?->label())],
]],
['title' => 'Kontak dan alamat', 'icon' => 'map-pin', 'items' => [
['Telepon / WhatsApp', $t($guardian->vault?->phone_number_encrypted)],
['Alamat', $guardian->vault?->address_encrypted ?? 'Alamat sama dengan siswa / belum diisi'],
]],
],
];
})->all();
@endphp

<div id="modal-container"
    x-data="{ 
        open: false,
        tab: '{{ $firstGuardianId }}',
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
                <div class="size-11 sm:size-12 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center shrink-0 shadow-sm">
                    <i data-lucide="users" class="size-5 sm:size-6"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="font-bold text-foreground text-base sm:text-lg leading-tight truncate">Data Orang Tua / Wali</h3>
                    <div class="flex items-center flex-wrap gap-1.5 mt-1.5">
                        <span class="px-2 py-0.5 rounded-md bg-cyan-50 border border-cyan-100 text-cyan-600 font-semibold text-[10px] sm:text-[11px] uppercase">
                            {{ $student->name }}
                        </span>
                        <span class="px-2 py-0.5 rounded-md bg-slate-100 border border-slate-200 text-secondary font-semibold text-[10px] sm:text-[11px]">
                            {{ $student->guardians->count() }} data tercatat
                        </span>
                    </div>
                </div>
            </div>
            <button type="button" @click="closeModal()"
                class="size-8 sm:size-9 flex items-center justify-center rounded-lg border border-border bg-white text-secondary hover:bg-error/10 hover:text-error hover:border-error/30 transition-colors cursor-pointer shrink-0">
                <i data-lucide="x" class="size-4 pointer-events-none"></i>
            </button>
        </div>

        @if($student->guardians->isEmpty())
        {{-- Empty State --}}
        <div class="flex-1 flex flex-col items-center justify-center gap-3 p-10 sm:p-14 text-center">
            <div class="size-14 rounded-full bg-slate-100 flex items-center justify-center">
                <i data-lucide="user-x" class="size-6 text-secondary"></i>
            </div>
            <div>
                <p class="text-sm font-semibold text-foreground">Belum ada data orang tua/wali</p>
                <p class="text-xs text-secondary mt-1 max-w-xs">Data ayah, ibu, atau wali untuk siswa ini belum diinput ke sistem.</p>
            </div>
        </div>
        @else
        <x-ui.detail-tabs :tabs="$tabs" />
        @endif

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