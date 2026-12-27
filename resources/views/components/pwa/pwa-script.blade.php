<!-- PWA Service Worker & Install -->
<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js')
                .catch((err) => console.error('SW gagal didaftarkan:', err));
        });
    }

    // Simpan event install dari browser
    window.deferredPrompt = null;

    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        window.deferredPrompt = e;
        window.dispatchEvent(new CustomEvent('pwa-ready'));
    });

    window.pwaInstall = function() {
        return {
            canInstall: false,
            installing: false,

            init() {
                this.canInstall = !!window.deferredPrompt;
                window.addEventListener('pwa-ready', () => this.canInstall = true);
                window.addEventListener('appinstalled', () => this.canInstall = false);
            },

            async install() {
                const prompt = window.deferredPrompt;
                if (!prompt) return;

                this.installing = true;
                await prompt.prompt();
                await prompt.userChoice;

                window.deferredPrompt = null;
                this.installing = false;
                this.canInstall = false;
            },
        };
    };
</script>