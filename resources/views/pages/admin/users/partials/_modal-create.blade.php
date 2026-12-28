@php
$hasStaff = count($staffOptions) > 0;

$form = [
'id' => 'create-user-form',
'hx-post' => route('admin.users.store'),
'hx-target' => '#modal-form-container',
'hx-swap' => 'innerHTML',
];

$buttons = [
['type' => 'cancel'],
['type' => 'submit', 'label' => 'Buat Akun', 'icon' => 'user-plus', 'show' => $hasStaff],
];
@endphp

<div x-data="{
        open: false,
        staffId: @js((string) old('staff_id')),
        existing: @js($existingAccounts),
        get isExisting() { return !!this.existing[this.staffId]; }
    }"
    x-init="setTimeout(() => open = true, 10)"
    @change="if ($event.target.name === 'staff_id') staffId = $event.target.value"
    @keydown.escape.window="open = false"
    @close-modal.window="open = false; setTimeout(() => $el.closest('#modal-form-container').innerHTML = '', 150)">

    <x-ui.modal
        show="open"
        maxWidth="md"
        title="Tambah Pengguna"
        subtitle="Buat akun atau beri akses Pintar"
        icon="user-plus"
        :buttons="$buttons"
        :form="$form">

        @if (count($staffOptions) === 0)
        <div class="rounded-xl border border-dashed border-border bg-white px-4 py-8 text-center">
            <i data-lucide="users-round" class="size-8 text-border mx-auto"></i>
            <p class="mt-2 text-sm font-medium text-foreground">Tidak ada staf yang bisa dibuatkan akun</p>
            <p class="mt-1 text-xs text-secondary">
                Semua staf aktif sudah memiliki akses Pintar.
            </p>
        </div>
        @else

        {{-- Pilih Staf --}}
        <div>
            <label class="block text-[10px] font-semibold text-secondary uppercase tracking-wider mb-2">
                Staf
            </label>
            <x-ui.searchable-select
                name="staff_id"
                :options="$staffOptions"
                placeholder="Cari nama staf..." />
            <p class="mt-1.5 text-[11px] text-secondary">
                Hanya staf aktif yang belum punya akses Pintar. Staf yang sudah punya akun dari aplikasi lain cukup diberi akses.
            </p>
            @error('staff_id') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
        </div>

        {{-- Username (hanya untuk staf yang belum punya akun) --}}
        <div x-show="!isExisting">
            <label for="create-username" class="block text-[10px] font-semibold text-secondary uppercase tracking-wider mb-2">
                Username
            </label>
            <input id="create-username" type="text" name="username" value="{{ old('username') }}"
                maxlength="50" autocomplete="off" placeholder="contoh: budi.santoso"
                :required="!isExisting" :disabled="isExisting"
                class="w-full bg-white border rounded-xl px-3.5 py-2.5 text-sm text-foreground focus:outline-none focus:border-primary transition-colors {{ $errors->has('username') ? 'border-error ring-1 ring-error/30' : 'border-border' }}">
            <p class="mt-1.5 text-[11px] text-secondary">
                Huruf, angka, titik, garis bawah, atau strip. Tidak boleh seluruhnya angka 10-20 digit.
            </p>
            @error('username') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
        </div>

        {{-- Info akun yang sudah ada --}}
        <div x-show="isExisting" x-cloak class="rounded-xl border border-border bg-white px-3.5 py-3">
            <p class="text-[10px] font-semibold text-secondary uppercase tracking-wider mb-1">Akun Sudah Ada</p>
            <p class="text-sm text-foreground">
                Username: <span class="font-semibold" x-text="existing[staffId]"></span>
            </p>
            <p class="mt-1.5 text-[11px] text-secondary">
                Akun ini hanya diberi akses Pintar. Username dan kata sandinya tidak diubah.
            </p>
        </div>

        {{-- Pilih Role --}}
        <div class="space-y-2">
            <label class="block text-[10px] font-semibold text-secondary uppercase tracking-wider mb-2">
                Role
            </label>

            @forelse ($roles as $role)
            <label class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl border border-border bg-white cursor-pointer hover:border-primary/40 transition-colors">
                <input type="radio" name="role_id" value="{{ $role->id }}"
                    @checked(old('role_id', $defaultRoleId)===$role->id)
                class="size-4 border-border text-primary focus:ring-primary/30">
                <span class="text-sm font-medium text-foreground capitalize">{{ $role->name }}</span>
            </label>
            @empty
            <p class="text-sm text-secondary">Belum ada role yang tersedia.</p>
            @endforelse

            @error('role_id') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
        </div>

        {{-- Info kata sandi awal (tidak ditampilkan di form; muncul sekali setelah akun dibuat) --}}
        <div x-show="staffId && !isExisting" x-cloak class="rounded-xl border border-border bg-white px-3.5 py-3">
            <p class="text-[10px] font-semibold text-secondary uppercase tracking-wider mb-1">Kata Sandi Awal</p>
            <p class="text-[11px] text-secondary">
                Dibuat otomatis dari nomor telepon staf dan ditampilkan satu kali setelah akun dibuat.
                Minta pengguna segera menggantinya setelah masuk.
            </p>
        </div>

        @endif

    </x-ui.modal>
</div>