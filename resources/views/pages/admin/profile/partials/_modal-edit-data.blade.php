@php
$form = [
'id' => 'edit-profile-form',
'hx-put' => route('admin.profile.update-data'),
'hx-target' => '#modal-form-container',
'hx-swap' => 'innerHTML',
'novalidate' => false, // validasi "required" bawaan browser tetap aktif
];

$buttons = [
['type' => 'cancel'],
['type' => 'submit', 'label' => 'Simpan Data'],
];
@endphp

<div x-data="{ open: false }"
    x-init="setTimeout(() => open = true, 10); $watch('open', value => value || setTimeout(() => $el.remove(), 300))">
    <x-ui.modal show="open" maxWidth="md" icon="user-pen"
        title="Edit Data Profil"
        subtitle="Perbarui nomor telepon yang dapat dihubungi."
        :form="$form" :buttons="$buttons">

        <div class="space-y-4">

            {{-- NAMA LENGKAP (Readonly) --}}
            <div>
                <label class="block text-[10px] font-bold text-secondary uppercase tracking-widest mb-1.5">Nama Lengkap</label>
                <input type="text" value="{{ $user->staff->name ?? $user->name }}" readonly
                    class="w-full bg-slate-50 border border-border text-secondary rounded-xl px-4 py-3 text-sm focus:outline-none cursor-not-allowed select-none">
            </div>

            {{-- EMAIL (Readonly) --}}
            <div>
                <label class="block text-[10px] font-bold text-secondary uppercase tracking-widest mb-1.5">Alamat Email</label>
                <input type="email" value="{{ $user->staff->vault->email ?? $user->email }}" readonly
                    class="w-full bg-slate-50 border border-border text-secondary rounded-xl px-4 py-3 text-sm focus:outline-none cursor-not-allowed select-none">
                <p class="text-[11px] text-secondary mt-1.5 flex items-center gap-1">
                    <i data-lucide="lock" class="size-3"></i> Identitas login utama tidak dapat diubah.
                </p>
            </div>

            {{-- NIP / NIK (Readonly) --}}
            <div>
                <label class="block text-[10px] font-bold text-secondary uppercase tracking-widest mb-1.5">NIP / NIK</label>
                <input type="text" value="{{ $user->staff->vault->nip ?? '-' }}" readonly
                    class="w-full bg-slate-50 border border-border text-secondary rounded-xl px-4 py-3 text-sm focus:outline-none cursor-not-allowed select-none">
            </div>

            <hr class="border-border my-2">

            {{-- TELEPON (Editable) --}}
            <div>
                <label class="block text-[10px] font-bold text-foreground uppercase tracking-widest mb-1.5">
                    Nomor Telepon <span class="text-error">*</span>
                </label>
                <div class="relative">
                    <i data-lucide="phone" class="absolute left-4 top-1/2 -translate-y-1/2 size-4 text-secondary"></i>
                    {{-- Mengambil value lama jika error, atau value dari vault jika pertama kali dibuka --}}
                    <input type="text" name="telephone" required value="{{ old('telephone', $user->staff->vault->phone_number ?? '') }}" placeholder="Contoh: 081234567890"
                        class="w-full bg-white border @error('telephone') border-error @else border-border @enderror rounded-xl pl-11 pr-4 py-3 text-sm font-medium focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all">
                </div>
                @error('telephone') <span class="text-error text-[10px] mt-1.5 block font-medium">{{ $message }}</span> @enderror
            </div>

        </div>
    </x-ui.modal>
</div>