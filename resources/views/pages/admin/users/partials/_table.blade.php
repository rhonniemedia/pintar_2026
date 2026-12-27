@php
// Aksi per pengguna, dipakai tabel desktop dan kartu mobile
$rowActions = fn ($user) => [
['label' => 'Ubah Hak Akses', 'icon' => 'shield-check', 'group' => 'Hak Akses', 'attrs' => [
'hx-get' => route('admin.users.edit-role', $user->id),
'hx-target' => '#modal-form-container',
'hx-swap' => 'innerHTML',
]],
['label' => 'Reset Kata Sandi', 'icon' => 'key-round', 'group' => 'Keamanan', 'attrs' => [
'hx-get' => route('admin.users.edit-password', $user->id),
'hx-target' => '#modal-form-container',
'hx-swap' => 'innerHTML',
]],
];
@endphp

<x-ui.list id="user-list-container" :paginator="$data"
    empty-title="Belum Ada Pengguna"
    empty-text="Belum ada pengguna yang terdaftar."
    empty-icon="users-round"
    :columns="[
        ['label' => 'Pengguna', 'sub' => 'Nama | Username', 'width' => 'w-[30%]'],
        ['label' => 'Kontak', 'sub' => 'Telepon | Email', 'width' => 'w-[30%]'],
        ['label' => 'Status', 'sub' => 'Status | Role', 'width' => 'w-[30%]'],
        ['label' => 'Aksi', 'sub' => 'Kelola Data', 'width' => 'w-[10%]'],
    ]">

    {{-- ============ DESKTOP ============ --}}
    <x-slot:rows>
        @foreach ($data as $user)
        @php
        $staff = $user->staff;
        $displayName = $staff->name ?? $user->username;
        $email = $staff->vault->email ?? null;
        $phone = $staff->vault->phone_number ?? null;
        $isActive = $user->status === 'active';
        @endphp
        <tr id="row-user-{{ $user->id }}" class="border-b border-border hover:bg-slate-50/80 transition-colors group">
            <x-ui.table.td>
                <div class="flex items-center gap-3">
                    <x-ui.avatar :name="$displayName" :gender="optional($staff)->gender" :index="$loop->index" />
                    <div class="min-w-0">
                        <x-ui.table.text :text="$displayName" class="font-semibold text-foreground text-sm group-hover:text-primary transition-colors" />
                        <x-ui.table.text :text="$user->username" class="text-xs text-secondary mt-0.5" />
                    </div>
                </div>
            </x-ui.table.td>

            <x-ui.table.td>
                <x-ui.table.text :text="$phone ?? '-'" class="text-sm font-medium text-foreground" />
                <div class="flex items-center gap-1.5 text-xs text-secondary mt-0.5">
                    <i data-lucide="mail" class="size-3.5 shrink-0"></i>
                    <x-ui.table.text :text="$email ?? '-'" class="min-w-0" />
                </div>
            </x-ui.table.td>

            <x-ui.table.td>
                <div class="flex flex-wrap items-center gap-1.5">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-semibold rounded-full {{ $isActive ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">
                        <span class="size-1.5 rounded-full {{ $isActive ? 'bg-emerald-500' : 'bg-gray-400' }}"></span>
                        {{ $isActive ? 'Aktif' : 'Nonaktif' }}
                    </span>
                    @forelse ($user->roles ?? [] as $role)
                    <span class="px-2 py-1 text-[11px] font-semibold rounded-full bg-primary/10 text-primary capitalize">{{ $role->name }}</span>
                    @empty
                    <span class="text-[11px] text-secondary">Belum ada role</span>
                    @endforelse
                </div>
            </x-ui.table.td>

            <x-ui.table.td>
                <x-ui.table.actions :actions="$rowActions($user)" :max="1" />
            </x-ui.table.td>
        </tr>
        @endforeach
    </x-slot:rows>

    {{-- ============ MOBILE ============ --}}
    <x-slot:cards>
        @foreach ($data as $user)
        @php
        $staff = $user->staff;
        $displayName = $staff->name ?? $user->username;
        $isActive = $user->status === 'active';
        $roleNames = collect($user->roles ?? [])->pluck('name')->map(fn ($n) => ucwords($n))->implode(', ');
        @endphp

        <x-ui.data-card
            id="card-user-{{ $user->id }}"
            class="[&_p.truncate]:uppercase"
            :title="$displayName"
            :meta="$user->username"
            :badge="$isActive ? 'Aktif' : 'Nonaktif'"
            :tone="$isActive ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-500'"
            :rows="[
                ['label' => 'Akses Role', 'value' => $roleNames ?: 'Belum ada role'],
                ['label' => 'Telepon', 'value' => $staff->vault->phone_number ?? '-'],
                ['label' => 'Email', 'value' => $staff->vault->email ?? '-', 'class' => 'break-all font-medium text-foreground'],
            ]">
            <x-slot:media>
                <x-ui.avatar :name="$displayName" :gender="optional($staff)->gender" :index="$loop->index" />
            </x-slot:media>
            <x-slot:actions>
                <x-ui.table.actions :actions="$rowActions($user)" :max="1" labeled />
            </x-slot:actions>
        </x-ui.data-card>
        @endforeach
    </x-slot:cards>
</x-ui.list>