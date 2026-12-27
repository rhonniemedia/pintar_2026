<div id="modal-container"
    x-data="{
        open: false,
        closeModal() {
            this.open = false;
            setTimeout(() => {
                document.getElementById('modal-container').outerHTML = '<div id=\'modal-container\'></div>';
            }, 300);
        }
    }"
    x-init="setTimeout(() => open = true, 50)"
    @close-modal.window="closeModal()">

    <x-ui.modal show="open" maxWidth="md"
        title="Cetak Laporan Mutasi"
        subtitle="Filter periode dan unduh laporan PDF"
        icon="arrow-right-left"
        :form="[
            'action' => route('admin.students.reports.mutation'),
            'method' => 'GET',
            'hx-get' => false, // tidak dirender, hanya agar komponen tidak menambahkan @csrf
            'target' => '_blank',
            '@submit' => 'setTimeout(() => closeModal(), 200)',
        ]"
        :fields="[
            ['label' => 'Tanggal Mulai', 'name' => 'tgl_mulai', 'type' => 'date', 'value' => now()->startOfMonth()->format('Y-m-d'), 'required' => true],
            ['label' => 'Tanggal Akhir', 'name' => 'tgl_selesai', 'type' => 'date', 'value' => now()->endOfMonth()->format('Y-m-d'), 'required' => true],
            ['label' => 'Tanggal Validasi (Surat)', 'name' => 'tgl_validasi', 'type' => 'date', 'value' => now()->format('Y-m-d'), 'required' => true],
        ]"
        :buttons="[
            ['type' => 'cancel'],
            ['type' => 'submit', 'label' => 'Cetak PDF', 'icon' => 'printer'],
        ]" />
</div>