{{-- ── Siswa Terbaru ── --}}
<x-ui.panel title="Siswa Terbaru" subtitle="Perubahan data siswa terakhir" icon="users">

    <x-slot:filters>
        <form action="#" method="GET" onsubmit="event.preventDefault();"
            class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full lg:w-auto">
            <div class="relative w-full sm:w-auto">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 size-4 text-secondary pointer-events-none"></i>
                <input type="text" name="search" placeholder="Cari siswa / NISN..."
                    class="pl-9 pr-3 h-10 rounded-xl border border-border bg-white text-sm focus:outline-none focus:border-primary w-full sm:w-[220px] transition-all">
            </div>
            <a href="#" class="flex items-center justify-center gap-1.5 px-5 h-10 bg-primary text-white rounded-xl sm:rounded-full font-bold text-xs hover:bg-primary-hover transition-all">
                <i data-lucide="users" class="size-3.5"></i>
                Kelola Siswa
            </a>
        </form>
    </x-slot:filters>

    <div id="latest-students-container">

        {{-- ============ DESKTOP ============ --}}
        <x-ui.table>
            <thead>
                <tr class="border-b border-border bg-slate-50/50">
                    <x-ui.table.th width="w-[35%]" sub="Nama | NISN">Siswa</x-ui.table.th>
                    <x-ui.table.th width="w-[25%]" sub="Tempat, Tanggal Lahir">TTL</x-ui.table.th>
                    <x-ui.table.th width="w-[30%]" sub="Kelas | Jurusan">Rombel</x-ui.table.th>
                    <x-ui.table.th width="w-[10%]">Status</x-ui.table.th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data->students as $s)
                <tr class="border-b border-border hover:bg-slate-50/80 transition-colors group">
                    <x-ui.table.td>
                        <a href="#" class="flex items-center gap-3">
                            <x-ui.avatar :name="$s->name" :index="$loop->index" />
                            <div class="min-w-0">
                                <x-ui.table.text :text="$s->name" class="font-semibold text-foreground text-sm uppercase group-hover:text-primary transition-colors" />
                                <x-ui.table.text :text="$s->nisn ?? '-'" class="text-xs text-secondary mt-0.5" />
                            </div>
                        </a>
                    </x-ui.table.td>

                    <x-ui.table.td>
                        <x-ui.table.text :text="$s->birth_place ?? '-'" class="text-sm font-semibold text-foreground" />
                        <x-ui.table.text :text="$s->birth_date ?? '-'" class="text-xs text-secondary mt-0.5" />
                    </x-ui.table.td>

                    <x-ui.table.td>
                        <x-ui.table.text :text="$s->class_group_name ?? '-'" class="text-sm font-semibold text-foreground" />
                        <div class="flex items-center gap-1.5 text-xs text-secondary mt-0.5">
                            <span class="size-1.5 rounded-full shrink-0" @style(['background-color: ' . $s->concentration_color])></span>
                            <span class="truncate">{{ $s->concentration_alias }}</span>
                        </div>
                    </x-ui.table.td>

                    <x-ui.table.td>
                        <div class="size-8 rounded-full {{ $s->icon_class }} flex items-center justify-center" title="{{ $s->status_label }}">
                            <i data-lucide="{{ $s->icon_name }}" class="size-4"></i>
                        </div>
                    </x-ui.table.td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-4 py-10 text-center text-secondary">
                        <p class="font-medium">Tidak ada data siswa terbaru</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </x-ui.table>

        {{-- ============ MOBILE ============ --}}
        <div class="lg:hidden space-y-3">
            @forelse ($data->students as $s)
            @php
            // e() wajib karena HtmlString tidak di-escape otomatis
            $jurusan = new \Illuminate\Support\HtmlString(
            ' <span class="inline-block size-1.5 rounded-full mr-1.5 align-middle" style="background-color: ' . e($s->concentration_color) . '"></span>'
                            . e($s->concentration_alias ?? '-')
                            );
                            @endphp

                            <x-ui.data-card
                                class="[&_p.truncate]:uppercase"
                                :title="$s->name"
                                :meta="$s->nisn ?? '-'"
                                :badge="$s->status_label"
                                :tone="$s->icon_class"
                                :rows="[
                    ['label' => 'Tempat Lahir', 'value' => $s->birth_place ?? '-'],
                    ['label' => 'Tanggal Lahir', 'value' => $s->birth_date ?? '-'],
                    ['label' => 'Rombel', 'value' => $s->class_group_name ?? '-'],
                    ['label' => 'Jurusan', 'value' => $jurusan],
                ]">
                                <x-slot:media>
                                    <x-ui.avatar :name="$s->name" :index="$loop->index" />
                                </x-slot:media>
                            </x-ui.data-card>
                            @empty
                            <div class="rounded-2xl border border-dashed border-border px-6 py-10 text-center text-secondary">
                                <p class="font-medium text-sm">Tidak ada data siswa terbaru</p>
                            </div>
                            @endforelse
                        </div>
    </div>
</x-ui.panel>

<script>
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>