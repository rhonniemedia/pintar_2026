<div id="modal-container"
    x-data="{ open: false }"
    x-init="
        setTimeout(() => open = true, 50);
        $watch('open', value => { if (!value) setTimeout(() => document.getElementById('modal-container').outerHTML = '<div id=\'modal-container\'></div>', 300) })
    "
    @close-modal.window="open = false">

    <x-ui.modal
        show="open"
        maxWidth="2xl"
        title="Generate NIS Siswa"
        subtitle="Mencetak NIS berurutan untuk siswa di rombel aktif"
        icon="hat-glasses"
        :form="['hx-post' => route('admin.students.data.generate-nis'), 'hx-swap' => 'none']"
        :buttons="[
            ['type' => 'cancel', 'attrs' => [':disabled' => 'saving']],
            ['type' => 'submit', 'label' => 'Generate NIS', 'icon' => 'sparkles', 'show' => $eligibleStudents->isNotEmpty()],
        ]">

        @if($eligibleStudents->isEmpty())
        <div class="text-center p-8 text-sm font-medium text-secondary bg-white rounded-xl border border-dashed border-border flex flex-col items-center gap-3">
            <div class="p-3 bg-white rounded-full shadow-sm border border-border/50">
                <i data-lucide="check-circle-2" class="size-6 text-emerald-500"></i>
            </div>
            <p>Belum ada data siswa yang perlu di-generate NIS-nya.<br>Semua siswa di rombel aktif saat ini sudah memiliki NIS.</p>
        </div>
        @else
        {{-- Kelompokkan siswa berdasarkan jurusan --}}
        @php
        $groupedStudents = $eligibleStudents->groupBy(function($student) {
        return $student->concentration ? $student->concentration->name : 'Tanpa Jurusan';
        });
        @endphp

        <div class="mb-4">
            <p class="text-sm text-secondary">Sistem akan men-generate NIS secara otomatis dengan format: <strong>Kode Jurusan + Tahun Aktif + Nomor Urut</strong>.</p>
        </div>

        {{-- Kontainer Utama --}}
        <div class="bg-white border border-border rounded-xl overflow-hidden shadow-sm">

            {{-- Header Tabel/List --}}
            <div class="bg-slate-50/80 px-4 py-4 border-b border-border flex justify-between items-center">
                <span class="font-bold text-sm text-foreground uppercase tracking-wider">Daftar Antrean Generate</span>
                <span class="bg-purple-100 text-purple-700 text-xs font-bold px-3 py-1 rounded-md">Total: {{ $eligibleStudents->count() }} Siswa</span>
            </div>

            {{-- List --}}
            <div class="divide-y divide-border">
                @foreach($groupedStudents as $jurusan => $students)
                @php
                $lakiLaki = $students->where('gender', 'L')->count();
                $perempuan = $students->where('gender', 'P')->count();
                $total = $students->count();
                @endphp

                <div class="p-4 flex items-center justify-between gap-4 hover:bg-slate-50/50 transition-colors">
                    <div class="flex-1 min-w-0">
                        <h4 class="text-[15px] font-semibold text-foreground leading-snug">{{ $jurusan }}</h4>
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-1.5 text-xs text-secondary">
                            <span class="flex items-center gap-1.5">
                                <i data-lucide="mars" class="size-3.5 text-blue-500"></i> {{ $lakiLaki }} Laki-laki
                            </span>
                            <span class="flex items-center gap-1.5">
                                <i data-lucide="venus" class="size-3.5 text-pink-500"></i> {{ $perempuan }} Perempuan
                            </span>
                        </div>
                    </div>

                    {{-- Bagian Kanan (Jumlah Siswa per Jurusan) --}}
                    <div class="flex flex-col items-center justify-center shrink-0 pl-3 w-[70px]">
                        <div>
                            <span class="text-xl font-black text-foreground leading-none">{{ $total }}</span>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-widest mt-1.5 text-secondary">Siswa</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </x-ui.modal>
</div>