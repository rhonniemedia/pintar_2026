@php
$classOptions = $classGroups->map(fn($g) => [
'value' => $g->id,
'label' => $g->name ?? 'Tingkat ' . $g->grade_level . ' - ' . $g->group_number,
])->values()->all();
@endphp
<div x-data="{ open: false }"
    x-init="
        const root = $el;
        setTimeout(() => open = true, 10);
        $watch('open', value => { if (!value) setTimeout(() => root.remove(), 200) });
    "
    @placement-done.window="open = false">
    <x-ui.modal show="open" maxWidth="lg">

        <div class="flex items-center justify-between gap-3 px-4 sm:px-6 py-4 border-b border-border bg-slate-50/50 shrink-0">
            <div class="flex items-center gap-3 min-w-0">
                <div class="size-11 rounded-full bg-primary/10 text-primary flex items-center justify-center shrink-0">
                    <i data-lucide="user-plus" class="size-5"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="font-bold text-foreground text-base sm:text-lg truncate">Tempatkan ke Rombel</h3>
                    <p class="text-xs sm:text-sm text-secondary truncate">{{ $semester?->label ?? '-' }}</p>
                </div>
            </div>
            <button type="button" @click="open = false"
                class="size-8 flex items-center justify-center rounded-lg border border-border bg-white text-secondary hover:bg-error/10 hover:text-error cursor-pointer shrink-0">
                <i data-lucide="x" class="size-4 pointer-events-none"></i>
            </button>
        </div>

        <form hx-post="{{ route('admin.students.floating.place.store') }}" hx-swap="none"
            x-data="{ saving: false }"
            @htmx:before-request="saving = true"
            @htmx:after-request="saving = false"
            class="flex flex-col flex-1 overflow-hidden">
            @csrf
            @foreach ($students as $s)
            <input type="hidden" name="student_ids[]" value="{{ $s->id }}">
            @endforeach

            <div class="flex-1 overflow-y-auto p-4 sm:p-6 space-y-4 bg-slate-50/30">
                <ul class="divide-y divide-border border-y border-border text-sm max-h-48 overflow-y-auto">
                    @forelse ($students as $s)
                    @php
                    $last = $s->classGroups
                    ->filter(fn($g) => $semester && $g->semester->start_date < $semester->start_date && ! $g->pivot->exit_reason)
                        ->sortByDesc(fn($g) => $g->semester->start_date)
                        ->first();
                        @endphp
                        <li class="flex justify-between gap-3 py-2">
                            <span class="font-medium text-foreground">{{ $s->name }}</span>
                            <span class="text-secondary text-xs">{{ $last ? 'Terakhir: ' . $last->name : 'Belum pernah punya rombel' }}</span>
                        </li>
                        @empty
                        <li class="py-2 text-secondary">Tidak ada siswa aktif yang dipilih.</li>
                        @endforelse
                </ul>

                @if ($mixed)
                <p class="text-sm text-error">Siswa berasal dari jurusan berbeda. Pilih siswa dari satu jurusan saja.</p>
                @elseif ($classGroups->isEmpty())
                <p class="text-sm text-error">Belum ada rombel jurusan ini di semester tersebut.</p>
                @else
                <div>
                    <label class="block text-[10px] font-semibold text-secondary uppercase tracking-wider mb-2">Rombel Tujuan</label>
                    <x-ui.select name="class_group_id" :options="$classOptions" placeholder="-- Pilih Rombel --" />
                </div>
                <label class="flex items-start gap-2 text-xs text-secondary cursor-pointer">
                    <input type="checkbox" name="konfirmasi_tinggal" value="1" class="mt-0.5 size-4 rounded border-border text-primary">
                    <span>Saya mengonfirmasi siswa yang ditempatkan di tingkat yang sama pada tahun ajaran baru memang <strong>tinggal kelas</strong>.</span>
                </label>
                @endif
            </div>

            <div class="px-4 sm:px-6 py-3.5 border-t border-border bg-slate-50/50 flex justify-end gap-2 shrink-0">
                <button type="button" @click="open = false" :disabled="saving"
                    class="px-5 py-2.5 rounded-xl border border-border bg-white text-secondary text-sm font-semibold hover:bg-muted cursor-pointer disabled:opacity-50">Batal</button>
                @if ($classGroups->isNotEmpty())
                <button type="submit" :disabled="saving"
                    class="px-5 py-2.5 rounded-xl bg-primary text-white text-sm font-semibold cursor-pointer disabled:opacity-70">
                    <span x-text="saving ? 'Menyimpan...' : 'Tempatkan'">Tempatkan</span>
                </button>
                @endif
            </div>
        </form>
    </x-ui.modal>

    <script>
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    </script>
</div>