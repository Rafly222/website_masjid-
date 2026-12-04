/**
 * MasjidApp
 * Entry point utama aplikasi.
 * Menangani navigasi antar halaman (Public & Admin) serta inisialisasi controller.
 */
class MasjidApp {
    constructor() {
        this.service = new ActivityService();
        this.ui = new UIController(this.service);
        this.admin = new AdminController(this.service, this.ui);
        this.isLoggedIn = false;
    }

    init() {
        // Expose instance ke window agar bisa dipanggil dari HTML (window.app.admin...)
        window.app = this;

        this.ui.init();
        this.admin.init();

        // 1. Navigasi Tampilan (Admin vs Publik)
        document.getElementById('btn-admin-view')?.addEventListener('click', () => this.handleAdminAccess());
        document.getElementById('btn-public-view')?.addEventListener('click', () => this.toggleView('public'));
        
        // 2. Navigasi Tab di dalam Panel Admin
        document.getElementById('tab-activity-btn')?.addEventListener('click', () => this.toggleAdminTab('activity'));
        document.getElementById('tab-gallery-btn')?.addEventListener('click', () => this.toggleAdminTab('gallery'));

        // 3. Penanganan Autentikasi
        document.getElementById('login-form')?.addEventListener('submit', (e) => this.handleLogin(e));
        document.getElementById('register-form')?.addEventListener('submit', (e) => this.handleRegister(e));

        // 4. Inisialisasi Smooth Scroll untuk Donasi
        this.setupDonationListeners();

        console.log("Aplikasi Masjid Besar Nashruddin Berjalan...");
    }

    /**
     * Mengelola tombol donasi agar melakukan smooth scroll ke section donasi
     * dan memastikan hash URL berubah menjadi #donasi.
     */
    setupDonationListeners() {
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('.btn-donasi, .btn-infaq');
            
            if (btn) {
                e.preventDefault();

                // Jika sedang di admin, balik ke publik dulu
                const adminView = document.getElementById('admin-view');
                if (adminView && !adminView.classList.contains('hidden')) {
                    this.toggleView('public');
                }

                // Update URL dan scroll
                window.location.hash = 'donasi';
                const section = document.getElementById('donasi');
                if (section) {
                    section.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        });
    }

    handleAdminAccess() {
        if (this.isLoggedIn) {
            this.toggleView('admin');
        } else {
            const modal = document.getElementById('auth-modal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                this.toggleAuthMode('login');
            }
        }
    }

    closeAuthModal() {
        const modal = document.getElementById('auth-modal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }

    toggleAuthMode(mode) {
        const loginSec = document.getElementById('login-section');
        const regSec = document.getElementById('register-section');
        if (mode === 'register') {
            loginSec?.classList.add('hidden');
            regSec?.classList.remove('hidden');
        } else {
            regSec?.classList.add('hidden');
            loginSec?.classList.remove('hidden');
        }
    }

    async handleLogin(e) {
        e.preventDefault();
        const formData = new FormData(e.target);
        try {
            const response = await fetch('api/login.php', { method: 'POST', body: formData });
            const res = await response.json();
            if (res.success) {
                this.isLoggedIn = true;
                this.closeAuthModal();
                this.toggleView('admin');
            } else {
                alert("Gagal: " + (res.error || "Cek kembali username/password Anda"));
            }
        } catch (err) {
            alert("Gagal terhubung ke server.");
        }
    }

    async handleRegister(e) {
        e.preventDefault();
        const formData = new FormData(e.target);
        try {
            const response = await fetch('api/register.php', { method: 'POST', body: formData });
            const res = await response.json();
            if (res.success) {
                alert("Akun berhasil dibuat! Silakan login.");
                this.toggleAuthMode('login');
            } else {
                alert(res.error);
            }
        } catch (err) {
            alert("Gagal mendaftarkan akun.");
        }
    }

    toggleView(view) {
        const publicEl = document.getElementById('public-view');
        const adminEl = document.getElementById('admin-view');
        if (view === 'admin') {
            publicEl?.classList.add('hidden');
            adminEl?.classList.remove('hidden');
            this.toggleAdminTab('activity');
        } else {
            adminEl?.classList.add('hidden');
            publicEl?.classList.remove('hidden');
            this.ui.init(); 
        }
        window.scrollTo(0, 0);
    }

    toggleAdminTab(tab) {
        const actSec = document.getElementById('admin-activity-section');
        const galSec = document.getElementById('admin-gallery-section');
        const actBtn = document.getElementById('tab-activity-btn');
        const galBtn = document.getElementById('tab-gallery-btn');

        if (tab === 'gallery') {
            actSec?.classList.add('hidden');
            galSec?.classList.remove('hidden');
            actBtn?.classList.remove('active');
            galBtn?.classList.add('active');
            this.admin.renderGalleryList();
        } else {
            galSec?.classList.add('hidden');
            actSec?.classList.remove('hidden');
            galBtn?.classList.remove('active');
            actBtn?.classList.add('active');
            this.admin.renderTable();
        }
    }

    openImageModal(src) {
        const modal = document.getElementById('image-modal');
        const modalImg = document.getElementById('modal-img');
        if (!modal || !modalImg) return;
        modalImg.src = src;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => modal.classList.add('active'), 10);
        document.body.style.overflow = 'hidden';
    }

    closeImageModal() {
        const modal = document.getElementById('image-modal');
        if (!modal) return;
        modal.classList.remove('active');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }, 300);
    }

    copyAccountNumber() {
        const acc = "012345678910532";
        navigator.clipboard.writeText(acc).then(() => {
            alert("Nomor rekening disalin ke clipboard!");
        }).catch(() => {
            const input = document.createElement('input');
            document.body.appendChild(input);
            input.value = acc;
            input.select();
            document.execCommand('copy');
            document.body.removeChild(input);
            alert("Nomor rekening disalin!");
        });
    }
}

// Jalankan aplikasi saat DOM siap
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => new MasjidApp().init());
} else {
    new MasjidApp().init();
}