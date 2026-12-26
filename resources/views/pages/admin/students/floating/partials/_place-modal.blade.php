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

    <x-ui.modal
        show="open"
        maxWidth="lg"
        title="Tempatkan ke Rombel"
        :subtitle="$semester?->label ?? '-'"
        icon="user-plus"
        :form="['hx-post' => route('admin.students.floating.place.store'), 'hx-swap' => 'none']"
        :buttons="[
            ['type' => 'cancel', 'attrs' => [':disabled' => 'saving']],
            ['type' => 'submit', 'label' => 'Tempatkan', 'icon' => 'user-plus', 'show' => ! $mixed && $classGroups->isNotEmpty()],
        ]">

        @foreach ($students as $s)
        <input type="hidden" name="student_ids[]" value="{{ $s->id }}">
        @endforeach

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

    </x-ui.modal>
</div>