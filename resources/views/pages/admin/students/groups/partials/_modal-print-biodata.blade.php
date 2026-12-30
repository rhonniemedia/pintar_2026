<div x-data="{ open: false }"
    x-init="setTimeout(() => open = true, 10)"
    @keydown.escape.window="open = false">

    <x-ui.modal
        show="open"
        maxWidth="md"
        title="Cetak Biodata Peserta Didik"
        :subtitle="$student->name"
        icon="printer"
        :form="[
            'action' => route('admin.students.data.print.biodata', $student->id),
            'method' => 'GET',
            'target' => '_blank',
            'data-no-loader' => 'true',
            '@submit' => 'setTimeout(() => open = false, 100)',
        ]"
        :buttons="[
            ['type' => 'cancel', 'label' => 'Batal'],
            ['type' => 'submit', 'label' => 'Cetak PDF', 'icon' => 'printer'],
        ]">

        {{-- Info Dokumen --}}
        <div class="bg-blue-50/50 border border-blue-100 text-blue-700 text-xs sm:text-sm rounded-xl px-4 py-3 flex items-start gap-3">
            <i data-lucide="info" class="size-4 sm:size-5 shrink-0 mt-0.5"></i>
            <span class="leading-relaxed">Dokumen ini berisi rekap lengkap biodata peserta didik: identitas, alamat, riwayat sekolah asal, kesehatan/minat, serta data orang tua/wali.</span>
        </div>

        {{-- Pilih Penanda Tangan (Wali) --}}
        <div>
            <label class="block text-[11px] sm:text-xs font-bold text-secondary uppercase tracking-wider mb-2">
                Penanda Tangan (Orang Tua/Wali) <span class="text-error">*</span>
            </label>

            @if($student->guardians->isEmpty())
            <div class="text-sm text-secondary italic bg-slate-50 border border-border rounded-xl px-3.5 py-2.5">
                Belum ada data orang tua/wali untuk siswa ini.
            </div>
            @else
            <select name="guardian_id" required
                class="w-full bg-white border border-border rounded-xl px-3.5 py-2.5 text-sm text-foreground focus:outline-none focus:border-primary transition-colors">
                <option value="">Pilih Penanda Tangan</option>
                @foreach($student->guardians as $guardian)
                <option value="{{ $guardian->id }}">{{ $guardian->relationship->label() }} - {{ $guardian->name }}</option>
                @endforeach
            </select>
            @endif
        </div>

        {{-- Input Tanggal Cetak --}}
        <div>
            <label class="block text-[11px] sm:text-xs font-bold text-secondary uppercase tracking-wider mb-2">
                Tanggal Penulisan Dokumen <span class="text-error">*</span>
            </label>
            <input type="date" name="print_date" value="{{ date('Y-m-d') }}" required
                class="w-full bg-white border border-border rounded-xl px-3.5 py-2.5 text-sm text-foreground focus:outline-none focus:border-primary transition-colors">
        </div>

    </x-ui.modal>

    <script>
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    </script>
</div>