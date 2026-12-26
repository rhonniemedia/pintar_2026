    @php
    // Surat mutasi: dot merah dan tidak bisa dihapus dari menu ini
    $isMutation = fn ($letter) => in_array(
    $letter->letter_type instanceof \UnitEnum ? $letter->letter_type->value : $letter->letter_type,
    [
    \App\Enums\Student\LetterType::TRANSFER->value,
    \App\Enums\Student\LetterType::DISMISSED->value,
    \App\Enums\Student\LetterType::RESIGNED->value,
    ]
    );

    // Aksi per surat, dipakai tabel desktop dan card mobile
    $rowActions = function ($letter) use ($isMutation) {
    $isProtected = $isMutation($letter);

    return [
    [
    'label' => 'Lihat',
    'title' => 'Lihat PDF',
    'icon' => 'file-text',
    'tag' => 'a',
    'attrs' => ['href' => route('admin.students.letters.download', $letter->id), 'target' => '_blank'],
    ],
    [
    'label' => 'Hapus',
    'title' => $isProtected ? 'Surat mutasi tidak dapat dihapus melalui menu ini' : 'Hapus Surat',
    'icon' => 'trash-2',
    'variant' => 'danger',
    'disabled' => $isProtected,
    'attrs' => $isProtected ? [] : [
    'hx-delete' => route('admin.students.letters.destroy', $letter->id),
    'hx-trigger' => 'confirmed',
    'hx-target' => '#letter-list-container',
    'hx-swap' => 'none',
    '@click' => "ShowConfirm({ title: 'Hapus Surat?', message: 'Hapus riwayat surat ini? File PDF yang sudah diunduh sebelumnya tidak terpengaruh.', confirmText: 'Ya, Hapus', cancelText: 'Batal' }, () => { \$dispatch('confirmed') })",
    ],
    ],
    ];
    };
    @endphp

    <x-ui.list id="letter-list-container" :paginator="$data"
        empty-title="Belum Ada Surat"
        empty-text="Surat keterangan yang diterbitkan akan muncul di sini."
        :columns="[
        ['label' => 'Peserta Didik', 'sub' => 'Nama | NIS', 'width' => 'w-[30%]'],
        ['label' => 'Surat', 'sub' => 'Jenis | Nomor', 'width' => 'w-[30%]'],
        ['label' => 'Diterbitkan', 'sub' => 'Oleh | Tanggal', 'width' => 'w-[30%]'],
        ['label' => 'Aksi', 'sub' => 'Kelola Data', 'width' => 'w-[10%]'],
    ]">

        {{-- DESKTOP --}}
        <x-slot:rows>
            @foreach ($data as $letter)
            @php
            $student = $letter->student;
            @endphp
            <tr id="row-letter-{{ $letter->id }}" class="border-b border-border hover:bg-slate-50/80 transition-colors group">

                <x-ui.table.td>
                    <div class="flex items-center gap-3">
                        <x-ui.avatar :name="$student->name ?? '-'" :gender="optional($student)->gender" :index="$loop->index" />
                        <div class="min-w-0">
                            <x-ui.table.text :text="$student->name ?? '-'" class="font-semibold text-foreground text-sm group-hover:text-primary transition-colors" />
                            <x-ui.table.text :text="$student->nis ?? '-'" class="text-xs text-secondary mt-0.5" />
                        </div>
                    </div>
                </x-ui.table.td>

                <x-ui.table.td>
                    <span title="{{ $letter->letter_type->label() }}" class="inline-block max-w-full truncate px-2 py-0.5 text-[11px] font-semibold rounded-md bg-primary/10 text-primary mb-1.5 align-middle">
                        {{ $letter->letter_type->label() }}
                    </span>
                    <div class="flex items-center gap-1.5">
                        <span class="size-1.5 shrink-0 rounded-full {{ $isMutation($letter) ? 'bg-red-500' : 'bg-emerald-500' }}"></span>
                        <x-ui.table.text :text="$letter->letter_number ?? '-'" class="min-w-0 text-[11px] text-secondary" />
                    </div>
                </x-ui.table.td>

                <x-ui.table.td>
                    <x-ui.table.text :text="$letter->author->staff->name ?? $letter->author->username ?? '-'" class="text-sm font-semibold text-foreground" />
                    <div class="flex items-center gap-1.5 text-xs mt-0.5 text-secondary">
                        <i data-lucide="calendar" class="size-3.5 shrink-0"></i>
                        <span class="truncate">{{ \Carbon\Carbon::parse($letter->letter_date)->translatedFormat('d F Y') }}</span>
                    </div>
                </x-ui.table.td>

                <x-ui.table.td>
                    <x-ui.table.actions :actions="$rowActions($letter)" />
                </x-ui.table.td>

            </tr>
            @endforeach
        </x-slot:rows>

        {{-- MOBILE --}}
        <x-slot:cards>
            @foreach ($data as $letter)
            @php
            $student = $letter->student;
            $isMutated = $isMutation($letter);
            @endphp

            <x-ui.data-card
                id="card-letter-{{ $letter->id }}"
                :title="$student->name ?? '-'"
                :meta="'NIS ' . ($student->nis ?? '-')"
                :badge="$isMutated ? 'Mutasi' : 'Keterangan'"
                :tone="$isMutated ? 'bg-rose-50 text-rose-700' : 'bg-emerald-50 text-emerald-700'"
                :date="\Carbon\Carbon::parse($letter->letter_date)->translatedFormat('d M Y')"
                :rows="[
                ['label' => 'Jenis', 'value' => $letter->letter_type->label(), 'class' => 'font-semibold ' . ($isMutated ? 'text-rose-700' : 'text-emerald-700')],
                ['label' => 'Nomor', 'value' => $letter->letter_number ?? '-'],
                ['label' => 'Penerbit', 'value' => $letter->author->staff->name ?? $letter->author->username ?? '-', 'class' => 'font-medium text-foreground'],
            ]">

                <x-slot:media>
                    <x-ui.avatar :name="$student->name ?? '-'" :gender="optional($student)->gender" :index="$loop->index" />
                </x-slot:media>

                <x-slot:actions>
                    <x-ui.table.actions :actions="$rowActions($letter)" labeled />
                </x-slot:actions>
            </x-ui.data-card>
            @endforeach
        </x-slot:cards>
    </x-ui.list>