<div x-data="{ open: false }"
    x-init="
        setTimeout(() => open = true, 10);
        $watch('open', value => { if (!value) setTimeout(() => document.getElementById('modal-form-container').innerHTML = '', 200) })
    "
    @close-modal.window="open = false">

    <x-ui.modal show="open" maxWidth="md"
        title="Ubah Hak Akses"
        :subtitle="$user->staff->name ?? $user->username"
        icon="shield-check"
        :form="['hx-put' => route('admin.users.edit-role.update', $user->id), 'hx-target' => '#modal-form-container', 'hx-swap' => 'innerHTML']"
        :buttons="[['type' => 'cancel'], ['type' => 'submit']]">

        <div class="space-y-2">
            <p class="text-[10px] font-semibold text-secondary uppercase tracking-wider">Pilih Role</p>

            @forelse ($roles as $role)
            <label class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl border border-border bg-white cursor-pointer hover:border-primary/40 transition-colors">
                <input type="radio" name="role_id" value="{{ $role->id }}" @checked($role->id === $selectedRoleId)
                class="size-4 border-border text-primary focus:ring-primary/30">
                <span class="text-sm font-medium text-foreground capitalize">{{ $role->name }}</span>
            </label>
            @empty
            <p class="text-sm text-secondary">Belum ada role yang tersedia.</p>
            @endforelse

            @error('role_id') <span class="text-error text-[10px] mt-1 block">{{ $message }}</span> @enderror
        </div>
    </x-ui.modal>
</div>