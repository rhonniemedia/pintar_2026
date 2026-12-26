{{-- Modal bersama untuk semua surat. Data: $title, $icon, $action --}}
@php
$studentOptions = $students->map(fn ($s) => [
'value' => $s->id,
'label' => $s->name . ($s->nis ? ' (' . $s->nis . ')' : ''),
])->values()->all();
@endphp

<div x-data="{ open: false }"
    x-init="
        setTimeout(() => open = true, 10);
        $watch('open', value => { if (!value) setTimeout(() => document.getElementById('modal-form-container').innerHTML = '', 200) })
    "
    @close-modal.window="open = false">

    <x-ui.modal show="open" maxWidth="md"
        :title="$title"
        :icon="$icon"
        subtitle="Isi data untuk menerbitkan surat"
        :form="['hx-post' => $action, 'hx-target' => '#modal-form-container', 'hx-swap' => 'innerHTML']"
        :fields="[
            ['label' => 'Peserta Didik', 'name' => 'student_id', 'type' => 'searchable', 'options' => $studentOptions, 'placeholder' => '-- Cari dan Pilih Peserta Didik --', 'required' => true],
            ['label' => 'Nomor Surat', 'name' => 'letter_number', 'type' => 'text', 'placeholder' => '421.5/045/O/SMKN1RL/' . now()->year, 'required' => true],
            ['label' => 'Tanggal Surat', 'name' => 'letter_date', 'type' => 'date', 'value' => now()->format('Y-m-d'), 'required' => true],
        ]"
        :buttons="[
            ['type' => 'cancel'],
            ['type' => 'submit', 'label' => 'Terbitkan Surat', 'icon' => 'file-check-2'],
        ]" />
</div>