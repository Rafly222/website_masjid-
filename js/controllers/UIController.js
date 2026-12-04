/**
 * UIController
 * Menangani manipulasi DOM untuk bagian publik website (Jadwal Salat, Agenda, & Galeri).
 * Perbaikan: Jadwal salat kini otomatis (API) untuk wilayah Malang dan penanganan error galeri.
 */
class UIController {
    constructor(activityService) {
        this.service = activityService;
        this.activityContainer = document.getElementById('activity-public-list');
        this.galleryContainer = document.getElementById('gallery-public-list');
    }

    /**
     * Inisialisasi tampilan publik.
     */
    async init() {
        this.renderDate();
        // Render jadwal salat (sekarang async)
        await this.renderPrayers();
        
        try {
            console.log("UIController: Memulai render konten...");
            // Menjalankan render aktivitas dan galeri
            await this.renderActivities();
            await this.renderGallery();
        } catch (error) {
            console.error("UIController Init Error:", error);
        }
    }

    /**
     * Menampilkan tanggal hari ini.
     */
    renderDate() {
        const el = document.getElementById('current-date-display');
        if (el) {
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            el.innerText = new Date().toLocaleDateString('id-ID', options);
        }
    }

    /**
     * Menampilkan jadwal salat otomatis untuk Kota Malang.
     */
    async renderPrayers() {
        const container = document.getElementById('prayer-cards-container');
        if (!container) return;

        // Tampilkan placeholder loading sementara
        container.innerHTML = `<div class="col-span-full text-center text-slate-400 py-4 animate-pulse">Memperbarui jadwal salat wilayah Malang...</div>`;

        try {
            // Mengambil data dari API Aladhan (Filter: Malang, Indonesia)
            // Method 11 digunakan untuk wilayah yang mendekati standar Kemenag/MUIS
            const response = await fetch('https://api.aladhan.com/v1/timingsByCity?city=Malang&country=Indonesia&method=11');
            const result = await response.json();

            if (result.code === 200) {
                const t = result.data.timings;
                const prayers = [
                    { n: "Subuh", t: t.Fajr }, 
                    { n: "Dzuhur", t: t.Dhuhr },
                    { n: "Ashar", t: t.Asr }, 
                    { n: "Maghrib", t: t.Maghrib }, 
                    { n: "Isya", t: t.Isha }
                ];

                container.innerHTML = prayers.map(p => `
                    <div class="prayer-card p-6 bg-slate-50 border border-slate-100 rounded-[2rem] text-center shadow-sm hover:border-emerald-200 transition-colors">
                        <p class="text-[10px] font-black uppercase tracking-widest mb-2 opacity-60">${p.n}</p>
                        <h4 class="text-2xl font-black text-slate-800">${p.t}</h4>
                    </div>
                `).join('');
            } else {
                throw new Error("API Response Error");
            }
        } catch (error) {
            console.error("Gagal mengambil jadwal salat:", error);
            // Fallback data statis jika API gagal (Estimasi Malang)
            const fallback = [
                { n: "Subuh", t: "03:58" }, { n: "Dzuhur", t: "11:38" },
                { n: "Ashar", t: "15:05" }, { n: "Maghrib", t: "17:53" }, { n: "Isya", t: "19:09" }
            ];
            container.innerHTML = fallback.map(p => `
                <div class="prayer-card p-6 bg-slate-50 border border-slate-100 rounded-[2rem] text-center shadow-sm">
                    <p class="text-[10px] font-black uppercase tracking-widest mb-2 opacity-60">${p.n}</p>
                    <h4 class="text-2xl font-black text-slate-800">${p.t}</h4>
                </div>
            `).join('');
        }
    }

    /**
     * Render Agenda Kegiatan (Poster).
     */
    async renderActivities() {
        const container = document.getElementById('activity-public-list');
        if (!container) return;

        try {
            const data = await this.service.fetchAll();
            
            if (!data || !Array.isArray(data) || data.length === 0) {
                container.innerHTML = `
                    <div class="col-span-full text-center py-20 bg-white rounded-3xl border border-dashed border-slate-200">
                        <p class="text-slate-400 font-medium italic">Belum ada agenda kegiatan terbaru.</p>
                    </div>`;
                return;
            }

            container.innerHTML = data.map(item => {
                const imageSrc = item.image_path ? `uploads/${item.image_path}` : 'assets/img/masjid2.webp';
                return `
                <div class="bg-white rounded-3xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-500 group text-left" data-aos="fade-up">
                    <div class="h-64 overflow-hidden relative cursor-zoom-in" onclick="window.app.openImageModal('${imageSrc}')">
                        <img src="${imageSrc}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="${item.title}">
                        <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                            <i class="fas fa-search-plus text-white text-2xl"></i>
                        </div>
                    </div>
                    <div class="p-8">
                        <span class="text-[10px] font-black uppercase tracking-widest text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full mb-4 inline-block">${item.category}</span>
                        <h4 class="text-xl font-extrabold text-slate-800 leading-tight line-clamp-2">${item.title}</h4>
                        <!-- Tampilan Penceramah yang lebih bagus -->
                        <div class="flex items-center gap-2 text-emerald-600 mb-4">
                            <div class="w-8 h-8 rounded-full bg-emerald-50 flex items-center justify-center text-xs">
                                <i class="fas fa-microphone"></i>
                            </div>
                            <span class="text-sm font-bold tracking-tight">${item.speaker }</span>
                        </div>

                        <!-- Tampilan Deskripsi sebagai paragraf keterangan -->
                        <p class="text-slate-500 text-sm leading-relaxed line-clamp-3 mb-6">
                            ${item.description}
                        </p>
                        <div class="mt-6 pt-6 border-t border-slate-50 text-xs font-bold text-slate-400 flex items-center">
                            <i class="far fa-clock mr-2 text-emerald-500"></i> ${item.schedule}
                        </div>
                    </div>
                </div>`;
            }).join('');
        } catch (error) {
            console.error("Gagal render aktivitas:", error);
        }
    }

    /**
     * Render Galeri Dokumentasi (Dinamis dari Database).
     */
    async renderGallery() {
        const container = document.getElementById('gallery-public-list');
        if (!container) return;

        try {
            const data = await this.service.fetchGallery();
            console.log("UIController: Data Galeri diterima:", data);

            if (!data || !Array.isArray(data) || data.length === 0) {
                container.innerHTML = `
                    <div class="col-span-full text-center py-20 bg-slate-50 rounded-3xl border border-dashed border-slate-200">
                        <p class="text-slate-400 italic">Belum ada foto dokumentasi di galeri.</p>
                    </div>`;
                return;
            }

            container.innerHTML = data.map(item => {
                const fullPath = `uploads/gallery/${item.image_path}`;
                return `
                <div class="group relative aspect-square rounded-[2rem] overflow-hidden shadow-md cursor-zoom-in bg-slate-200" 
                     onclick="window.app.openImageModal('${fullPath}')" data-aos="zoom-in">
                    <img src="${fullPath}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" 
                         alt="${item.caption || 'Foto Galeri'}"
                         onerror="this.src='https://via.placeholder.com/400x400?text=Gambar+Tidak+Ada'">
                    <div class="absolute inset-0 bg-emerald-900/60 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center p-6 text-center">
                        <i class="fas fa-search-plus text-white text-3xl mb-2"></i>
                        ${item.caption ? `<p class="text-white text-xs font-medium line-clamp-2">${item.caption}</p>` : ''}
                    </div>
                </div>`;
            }).join('');

        } catch (error) {
            console.error("Gagal render galeri:", error);
            container.innerHTML = `
                <div class="col-span-full text-center py-10 text-rose-500">
                    <i class="fas fa-exclamation-circle mb-2 text-2xl"></i>
                    <p>Gagal memuat galeri. Silakan refresh halaman.</p>
                </div>`;
        }
    }
}