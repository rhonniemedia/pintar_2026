import Alpine from 'alpinejs'
import collapse from '@alpinejs/collapse'
import htmx from 'htmx.org'

// Lucide
import { createIcons, icons } from 'lucide'

// Simpan referensi agar bisa dipanggil ulang dari mana saja (misal dari x-init Alpine)
window.renderIcons = () => createIcons({ icons })

// htmx harus global karena dipanggil dari Blade, mis. htmx.ajax() pada tombol Hapus
window.htmx = htmx

// Kirim token CSRF di setiap request htmx (termasuk DELETE)
document.addEventListener('htmx:configRequest', (event) => {
    const token = document.querySelector('meta[name="csrf-token"]')?.content
    if (token) event.detail.headers['X-CSRF-TOKEN'] = token
})

// Alpine
window.Alpine = Alpine
Alpine.plugin(collapse)

// PWA Install Button Component
Alpine.data('pwaInstall', () => ({
    deferredPrompt: null,
    canInstall: false,
    installing: false,

    init() {
        // Sembunyikan jika sudah dibuka sebagai aplikasi PWA (standalone)
        if (window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone) {
            this.canInstall = false
            return
        }

        // Tangkap prompt instalasi dari browser (Chrome / Edge / Android)
        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault()
            this.deferredPrompt = e
            this.canInstall = true

            // Pastikan ikon Lucide dirender saat tombol muncul
            this.$nextTick(() => {
                if (window.renderIcons) window.renderIcons()
            })
        })

        // Sembunyikan tombol setelah aplikasi berhasil di-install
        window.addEventListener('appinstalled', () => {
            this.canInstall = false
            this.deferredPrompt = null
        })
    },

    async install() {
        if (!this.deferredPrompt) return

        this.installing = true
        this.deferredPrompt.prompt()

        const { outcome } = await this.deferredPrompt.userChoice
        if (outcome === 'accepted') {
            this.canInstall = false
        }

        this.deferredPrompt = null
        this.installing = false
    },
}))

Alpine.start()

// 1. Jalankan sekali saat DOM siap (initial page load)
document.addEventListener('DOMContentLoaded', () => {
    createIcons({ icons })
})

// 2. Jalankan ulang setiap kali htmx selesai menukar konten
//    (misal: search/filter tabel, buka modal via hx-get, dsb)
document.addEventListener('htmx:afterSwap', () => {
    createIcons({ icons })
})

// 3. Jalankan ulang setelah htmx selesai "settle"
//    (menjaga-jaga untuk kasus swap ke innerHTML seperti #modal-container)
document.addEventListener('htmx:afterSettle', () => {
    createIcons({ icons })
})

// 4. Jalankan ulang setiap ada perubahan DOM oob-swap (out of band)
//    berguna kalau ada bagian lain di luar target utama yang ikut berubah
document.addEventListener('htmx:oobAfterSwap', () => {
    createIcons({ icons })
})