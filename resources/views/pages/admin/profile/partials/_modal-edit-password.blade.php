@php
$isGoogleUser = ! empty($user->is_google_user);

$form = [
'id' => 'edit-password-form',
'hx-put' => route('admin.profile.update-password'),
'hx-target' => '#modal-form-container',
'hx-swap' => 'innerHTML',
'novalidate' => false, // validasi "required" bawaan browser tetap aktif
];

$buttons = [
['type' => 'cancel'],
['type' => 'submit', 'label' => 'Perbarui Sandi', 'icon' => 'check-circle',
'attrs' => ['class' => '!bg-amber-500 hover:!bg-amber-600 !shadow-amber-500/30']],
];
@endphp

{{-- Class [&_.size-11] hanya mewarnai ikon header menjadi amber --}}
<div class="[&_.size-11]:!bg-amber-100 [&_.size-11]:!text-amber-600"
    x-data="{ open: false }"
    x-init="setTimeout(() => open = true, 10); $watch('open', value => value || setTimeout(() => $el.remove(), 300))">
    <x-ui.modal show="open" maxWidth="md" icon="key-round"
        title="Ubah Kata Sandi"
        subtitle="Pastikan akun Anda menggunakan sandi yang kuat."
        :form="$isGoogleUser ? [] : $form"
        :buttons="$isGoogleUser ? [] : $buttons">

        @if ($isGoogleUser)
        <div class="bg-error/10 border border-error/30 text-error text-sm rounded-xl p-4 flex gap-3">
            <i data-lucide="alert-triangle" class="size-5 shrink-0 mt-0.5"></i>
            <p>Akun Anda terhubung dengan otentikasi pihak ketiga (Google). Kata sandi tidak dapat diubah secara manual melalui form ini.</p>
        </div>
        @else
        <div class="space-y-4" x-data="{ showOld: false, showNew: false, showConfirm: false }">

            {{-- Alert Tips --}}
            <div class="bg-blue-50/70 border border-blue-100 rounded-xl p-3.5 mb-2">
                <p class="text-[11px] font-bold text-blue-800 mb-1 flex items-center gap-1.5 uppercase tracking-wider">
                    <i data-lucide="shield-check" class="size-3.5"></i> Tips Keamanan
                </p>
                <p class="text-xs text-blue-900/80 leading-relaxed">
                    Gunakan minimal 8 karakter dengan kombinasi huruf dan angka. Jangan gunakan informasi pribadi yang mudah ditebak.
                </p>
            </div>

            {{-- PASSWORD LAMA --}}
            <div>
                <label class="block text-[10px] font-bold text-foreground uppercase tracking-widest mb-1.5">
                    Kata Sandi Saat Ini <span class="text-error">*</span>
                </label>
                <div class="relative">
                    <input :type="showOld ? 'text' : 'password'" name="current_password" required placeholder="Masukkan sandi saat ini"
                        class="w-full bg-white border @error('current_password') border-error @else border-border @enderror rounded-xl px-4 py-3 pr-10 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all">
                    <button type="button" @click="showOld = !showOld" class="absolute right-3 top-1/2 -translate-y-1/2 text-secondary hover:text-foreground transition-colors">
                        <i data-lucide="eye" x-show="!showOld" class="size-4"></i>
                        <i data-lucide="eye-off" x-show="showOld" x-cloak class="size-4"></i>
                    </button>
                </div>
                @error('current_password') <span class="text-error text-[10px] mt-1.5 block font-medium">{{ $message }}</span> @enderror
            </div>

            {{-- PASSWORD BARU --}}
            <div>
                <label class="block text-[10px] font-bold text-foreground uppercase tracking-widest mb-1.5">
                    Kata Sandi Baru <span class="text-error">*</span>
                </label>
                <div class="relative">
                    <input :type="showNew ? 'text' : 'password'" name="new_password" required placeholder="Minimal 8 karakter"
                        class="w-full bg-white border @error('new_password') border-error @else border-border @enderror rounded-xl px-4 py-3 pr-10 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all">
                    <button type="button" @click="showNew = !showNew" class="absolute right-3 top-1/2 -translate-y-1/2 text-secondary hover:text-foreground transition-colors">
                        <i data-lucide="eye" x-show="!showNew" class="size-4"></i>
                        <i data-lucide="eye-off" x-show="showNew" x-cloak class="size-4"></i>
                    </button>
                </div>
                @error('new_password') <span class="text-error text-[10px] mt-1.5 block font-medium">{{ $message }}</span> @enderror
            </div>

            {{-- KONFIRMASI PASSWORD BARU --}}
            <div>
                <label class="block text-[10px] font-bold text-foreground uppercase tracking-widest mb-1.5">
                    Konfirmasi Sandi Baru <span class="text-error">*</span>
                </label>
                <div class="relative">
                    <input :type="showConfirm ? 'text' : 'password'" name="new_password_confirmation" required placeholder="Ketik ulang sandi baru"
                        class="w-full bg-white border @error('new_password_confirmation') border-error @else border-border @enderror rounded-xl px-4 py-3 pr-10 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all">
                    <button type="button" @click="showConfirm = !showConfirm" class="absolute right-3 top-1/2 -translate-y-1/2 text-secondary hover:text-foreground transition-colors">
                        <i data-lucide="eye" x-show="!showConfirm" class="size-4"></i>
                        <i data-lucide="eye-off" x-show="showConfirm" x-cloak class="size-4"></i>
                    </button>
                </div>
            </div>

        </div>
        @endif
    </x-ui.modal>
</div>