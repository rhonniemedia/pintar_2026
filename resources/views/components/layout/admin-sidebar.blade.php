@php
// Hanya superadmin yang melihat menu "Daftar Pengguna".
$roleAplikasiSekarang = auth()->check()
? auth()->user()->roles()->wherePivot('app_id', config('app.core_id'))->first()
: null;
$isSuperAdmin = $roleAplikasiSekarang && $roleAplikasiSekarang->name === 'superadmin';
// User baca-saja tidak melihat Data Master dan Persuratan.
$isReadOnly = auth()->user()?->isReadOnly() ?? true;

/*
| Definisi menu. Tambah / ubah menu cukup di sini.
| 'match' = pola nama route (routeIs) untuk menandai item aktif
| 'path' = pola URL (request()->is), string atau array; dicek bersama 'match'
| 'open' = paksa grup terbuka saat pertama dimuat
| 'can' = (opsional) tampilkan item hanya jika true
| Grup terbuka otomatis bila salah satu itemnya aktif; grup tanpa item otomatis tidak tampil.
*/
$menus = [
[
'label' => 'Dashboard',
'items' => [
['label' => 'Beranda', 'icon' => 'square-dashed-mouse-pointer', 'href' => url('/admin/home'), 'path' => 'admin/home'],
],
],
[
'label' => 'Data Master',
'items' => [
['label' => 'Data Sekolah', 'icon' => 'landmark', 'href' => route('admin.master-data.school.index'), 'match' => 'admin.master-data.school.*', 'can' => ! $isReadOnly],
['label' => 'Akademik', 'icon' => 'notepad-text', 'href' => route('admin.master-data.academic'), 'match' => 'admin.master-data.academic', 'can' => ! $isReadOnly],
],
],
[
'label' => 'Peserta Didik',
'items' => [
['label' => 'Data Peserta Didik', 'icon' => 'users', 'href' => route('admin.students.data.index'), 'match' => 'admin.students.data.*', 'path' => ['admin/students/floating', 'admin/students/floating/*']],
['label' => 'Rombongan Belajar', 'icon' => 'component', 'href' => route('admin.students.group.index'), 'match' => 'admin.students.group.*'],
['label' => 'Mutasi Peserta Didik', 'icon' => 'shuffle', 'href' => route('admin.students.transfer.in.index'), 'match' => 'admin.students.transfer.*'],
['label' => 'Data Kelulusan', 'icon' => 'graduation-cap', 'href' => route('admin.students.graduates.index'), 'match' => 'admin.students.graduates.*'],
['label' => 'Riwayat Peserta Didik', 'icon' => 'history', 'href' => route('admin.students.history.index'), 'match' => 'admin.students.history.*'],
['label' => 'Persuratan', 'icon' => 'mail', 'href' => route('admin.students.letters.index'), 'match' => 'admin.students.letters.*', 'can' => ! $isReadOnly],
],
],
[
'label' => 'Pengguna',
'items' => [
['label' => 'Daftar Pengguna', 'icon' => 'users-round', 'href' => route('admin.users.index'), 'match' => 'admin.users.*', 'can' => $isSuperAdmin],
['label' => 'Profil Saya', 'icon' => 'user-cog', 'href' => route('admin.profile.index'), 'match' => 'admin.profile.*'],
],
],
];

// 1) Saring item per 'can', 2) tandai item & grup aktif, 3) buang grup yang kosong.
foreach ($menus as $k => $m) {
$items = array_values(array_filter($m['items'], fn ($i) => $i['can'] ?? true));
foreach ($items as $j => $i) {
$items[$j]['on'] = (isset($i['match']) && request()->routeIs($i['match']))
|| (isset($i['path']) && request()->is($i['path']));
}
$menus[$k]['items'] = $items;
$menus[$k]['active'] = collect($items)->contains('on', true);
}
$menus = array_values(array_filter($menus, fn ($m) => ! empty($m['items'])));
@endphp
<!-- ══ SIDEBAR ══ -->
<aside
    class="fixed inset-y-0 left-0 z-50 flex h-screen w-[280px] shrink-0 flex-col overflow-hidden border-r border-border bg-stone-50 transition-transform duration-300 ease-in-out"
    :class="sidebarOpen ? 'translate-x-0 shadow-2xl' : '-translate-x-full lg:translate-x-0 lg:shadow-none'">

    <!-- Logo -->
    <div class="flex items-center justify-between border-b border-border h-[90px] px-5 gap-3">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 shrink-0 rounded-xl flex items-center justify-center bg-gradient-to-br from-red-500 to-purple-700 shadow-sm">
                <i data-lucide="graduation-cap" class="size-5 text-white"></i>
            </div>
            <div>
                <h1 class="font-bold text-base text-foreground leading-tight">PINTAR</h1>
                <p class="text-xs text-secondary">SMK Negeri 1 Rejang Lebong</p>
            </div>
        </div>

        <!-- Tombol Close (X) ditambahkan @click -->
        <button @click="sidebarOpen = false" class="lg:hidden size-11 flex shrink-0 bg-white rounded-xl p-[10px] items-center justify-center ring-1 ring-border hover:ring-primary transition-all duration-300 cursor-pointer">
            <i data-lucide="x" class="size-6 text-secondary"></i>
        </button>
    </div>

    <!-- Nav -->
    <nav class="flex flex-1 flex-col overflow-y-auto px-5 pb-28 pt-2 scrollbar-hide">
        @foreach ($menus as $menu)
        <div x-data="{ open: {{ ($menu['open'] ?? false) || $menu['active'] ? 'true' : 'false' }} }" class="flex flex-col py-3 {{ $loop->first ? '' : 'border-t border-border/80' }}">
            <button @click="open = !open" type="button" class="group/head flex w-full cursor-pointer items-center gap-3 py-1 text-left focus:outline-none">
                <span class="w-5 text-[11px] font-medium tabular-nums {{ $menu['active'] ? 'text-primary' : 'text-secondary/60' }}">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                <span class="flex-1 text-sm font-semibold tracking-tight transition-colors {{ $menu['active'] ? 'text-foreground' : 'text-foreground/80 group-hover/head:text-foreground' }}">{{ $menu['label'] }}</span>
                <i data-lucide="plus" class="size-4 text-secondary transition-transform duration-300" :class="open ? 'rotate-45' : ''"></i>
            </button>
            <div x-show="open" x-collapse>
                <div class="flex flex-col pt-2">
                    @foreach ($menu['items'] as $item)
                    @php $on = $item['on']; @endphp
                    <a href="{{ $item['href'] }}" class="group flex cursor-pointer items-center gap-3 py-2 pl-8">
                        <i data-lucide="{{ $item['icon'] }}" class="size-[18px] shrink-0 transition-colors duration-300 {{ $on ? 'text-primary' : 'text-secondary/70 group-hover:text-foreground' }}"></i>
                        <span class="flex-1 truncate text-sm transition-colors duration-300 {{ $on ? 'font-semibold text-primary' : 'font-medium text-secondary group-hover:text-foreground' }}">{{ $item['label'] }}</span>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
        @endforeach
    </nav>

    <!-- Footer -->
    <div class="absolute bottom-0 left-0 w-[280px]">
        <div class="flex items-center justify-between border-t bg-white border-border p-5 gap-3">
            <div class="min-w-0">
                {{-- Mengambil nama dari relasi staff(), menggunakan accessor name_with_title --}}
                <p class="font-semibold text-foreground text-sm truncate" title="{{ auth()->user()->staff?->name_with_title ?? 'Admin' }}">
                    {{ auth()->user()->staff?->name_with_title ?? 'Admin' }}
                </p>
                {{-- Mengambil email dari relasi vault(), fallback ke username jika email kosong --}}
                <p class="text-xs text-secondary mt-0.5 truncate" title="{{ auth()->user()->staff?->vault?->email ?? auth()->user()->username ?? 'Pintar 2026' }}">
                    {{ auth()->user()->staff?->vault?->email ?? auth()->user()->username ?? 'Pintar 2026' }}
                </p>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="m-0 p-0">
                @csrf
                <button type="submit"
                    class="size-11 bg-primary/10 rounded-xl flex items-center justify-center flex-shrink-0 hover:bg-primary/20 transition-all duration-300 cursor-pointer border-none outline-none"
                    title="Sign Out">
                    <i data-lucide="circle-power" class="size-6 text-primary"></i>
                </button>
            </form>
        </div>
    </div>

</aside>