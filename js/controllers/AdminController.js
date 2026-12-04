/**
 * AdminController
 * Mengelola logika interaksi di Panel Admin (Aktivitas & Galeri).
 * Perbaikan: Menjamin fitur explorer, drag-n-drop, dan update galeri berfungsi 100%.
 */
class AdminController {
    constructor(activityService, uiController) {
        this.service = activityService;
        this.ui = uiController;
        
        this.editMode = { activity: false, gallery: false };
        this.editId = { activity: null, gallery: null };

        // Elemen Form Aktivitas
        this.form = document.getElementById('admin-post-form');
        this.dropZone = document.getElementById('drop-zone');
        this.fileInput = document.getElementById('file-input');
        this.imgPreview = document.getElementById('img-preview');
        this.placeholder = document.getElementById('upload-placeholder');
        this.table = document.getElementById('admin-activity-table');

        // Elemen Form Galeri
        this.galleryForm = document.getElementById('admin-gallery-form');
        this.galleryDropZone = document.getElementById('gallery-drop-zone');
        this.galleryFileInput = document.getElementById('gallery-file-input');
        this.galleryImgPreview = document.getElementById('gallery-img-preview');
        this.galleryPlaceholder = document.getElementById('gallery-upload-placeholder');
        this.galleryListContainer = document.getElementById('admin-gallery-list');
    }

    init() {
        this.setupEventListeners();
        this.renderTable();
        this.renderGalleryList();
    }

    setupEventListeners() {
        // --- Event Aktivitas (Sudah Jalan) ---
        if (this.dropZone && this.fileInput) {
            this.dropZone.addEventListener('click', () => this.fileInput.click());
            this.fileInput.addEventListener('change', (e) => {
                if (e.target.files.length > 0) this.handleFilePreview(e.target.files[0], 'activity');
            });
            this.initDragDrop(this.dropZone, this.fileInput, 'activity');
        }
        this.form?.addEventListener('submit', (e) => this.handleActivitySubmit(e));

        // --- Event Galeri (DIPERBAIKI) ---
        if (this.galleryDropZone && this.galleryFileInput) {
            this.galleryDropZone.addEventListener('click', (e) => {
                // Trigger file explorer
                this.galleryFileInput.click();
            });

            this.galleryFileInput.addEventListener('change', (e) => {
                if (e.target.files.length > 0) {
                    this.handleFilePreview(e.target.files[0], 'gallery');
                }
            });

            // Aktifkan Drag n Drop Galeri
            this.initDragDrop(this.galleryDropZone, this.galleryFileInput, 'gallery');
        }
        
        this.galleryForm?.addEventListener('submit', (e) => this.handleGallerySubmit(e));
    }

    initDragDrop(zone, input, type) {
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(name => {
            zone.addEventListener(name, (e) => {
                e.preventDefault();
                e.stopPropagation();
            });
        });
        zone.addEventListener('dragover', () => zone.classList.add('border-emerald-500', 'bg-emerald-50'));
        zone.addEventListener('dragleave', () => zone.classList.remove('border-emerald-500', 'bg-emerald-50'));
        zone.addEventListener('drop', (e) => {
            zone.classList.remove('border-emerald-500', 'bg-emerald-50');
            const file = e.dataTransfer.files[0];
            if (file) {
                // Transfer file dari drop ke input
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(file);
                input.files = dataTransfer.files;
                this.handleFilePreview(file, type);
            }
        });
    }

    handleFilePreview(file, type) {
        if (!file || !file.type.startsWith('image/')) return;
        const reader = new FileReader();
        reader.onload = (e) => {
            const preview = type === 'activity' ? this.imgPreview : this.galleryImgPreview;
            const place = type === 'activity' ? this.placeholder : this.galleryPlaceholder;
            if (preview) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
            }
            place?.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }

    // --- LOGIKA AKTIVITAS ---
    async handleEditActivity(id) {
        const data = await this.service.fetchAll();
        const item = data.find(a => a.id == id);
        if (!item) return;

        this.editMode.activity = true;
        this.editId.activity = id;

        this.form.title.value = item.title;
        this.form.category.value = item.category;
        this.form.speaker.value = item.speaker || '';
        this.form.schedule.value = item.schedule;
        this.form.description.value = item.description || '';

        if (item.image_path) {
            this.imgPreview.src = `uploads/${item.image_path}`;
            this.imgPreview.classList.remove('hidden');
            this.placeholder.classList.add('hidden');
        }

        const btn = this.form.querySelector('button[type="submit"]');
        btn.innerText = "SIMPAN PERUBAHAN";
        btn.classList.replace('bg-emerald-600', 'bg-blue-600');
        window.scrollTo({ top: this.form.offsetTop - 100, behavior: 'smooth' });
    }

    async handleActivitySubmit(e) {
        e.preventDefault();
        const btn = e.target.querySelector('button[type="submit"]');
        btn.disabled = true;
        const formData = new FormData(this.form);

        try {
            let res;
            if (this.editMode.activity) {
                formData.append('id', this.editId.activity);
                res = await this.service.update(formData);
            } else {
                res = await this.service.add(formData);
            }

            if (res.success) {
                alert("Data aktivitas berhasil disimpan!");
                this.resetForm('activity');
                this.renderTable();
                if (this.ui) this.ui.renderActivities();
            } else {
                alert("Gagal: " + res.error);
            }
        } catch (err) {
            alert("Terjadi kesalahan koneksi.");
        } finally { btn.disabled = false; }
    }

    // --- LOGIKA GALERI (DIPERBAIKI) ---
    async handleEditGallery(id) {
        const data = await this.service.fetchGallery();
        const item = data.find(g => g.id == id);
        if (!item) return;

        this.editMode.gallery = true;
        this.editId.gallery = id;

        // Hilangkan atribut 'required' agar bisa update caption tanpa ganti foto
        this.galleryFileInput.removeAttribute('required');

        this.galleryForm.caption.value = item.caption || '';
        if (item.image_path) {
            this.galleryImgPreview.src = `uploads/gallery/${item.image_path}`;
            this.galleryImgPreview.classList.remove('hidden');
            this.galleryPlaceholder.classList.add('hidden');
        }

        const btn = this.galleryForm.querySelector('button[type="submit"]');
        btn.innerText = "PERBARUI FOTO";
        btn.classList.replace('bg-emerald-600', 'bg-blue-600');
        window.scrollTo({ top: this.galleryForm.offsetTop - 100, behavior: 'smooth' });
    }

    async handleGallerySubmit(e) {
        e.preventDefault();
        const btn = e.target.querySelector('button[type="submit"]');
        btn.disabled = true;
        const formData = new FormData(this.galleryForm);

        try {
            let res;
            if (this.editMode.gallery) {
                formData.append('id', this.editId.gallery);
                res = await this.service.updateGallery(formData);
            } else {
                res = await this.service.addGallery(formData);
            }

            if (res.success) {
                alert("Galeri berhasil diperbarui!");
                this.resetForm('gallery');
                this.renderGalleryList();
                if (this.ui) this.ui.renderGallery();
            } else {
                alert("Gagal: " + res.error);
            }
        } catch (err) {
            alert("Gagal terhubung ke server.");
        } finally { btn.disabled = false; }
    }

    resetForm(type) {
        if (type === 'activity') {
            this.form.reset();
            this.editMode.activity = false;
            this.editId.activity = null;
            this.imgPreview?.classList.add('hidden');
            this.placeholder?.classList.remove('hidden');
            const btn = this.form.querySelector('button[type="submit"]');
            btn.innerText = "POSTING SEKARANG";
            btn.classList.replace('bg-blue-600', 'bg-emerald-600');
        } else {
            this.galleryForm.reset();
            this.editMode.gallery = false;
            this.editId.gallery = null;
            // Kembalikan required setelah reset
            this.galleryFileInput.setAttribute('required', 'true');
            this.galleryImgPreview?.classList.add('hidden');
            this.galleryPlaceholder?.classList.remove('hidden');
            const btn = this.galleryForm.querySelector('button[type="submit"]');
            btn.innerText = "MUAT NAIK KE GALERI";
            btn.classList.replace('bg-blue-600', 'bg-emerald-600');
        }
    }

    async renderTable() {
        if (!this.table) return;
        const data = await this.service.fetchAll();
        this.table.innerHTML = data.map(item => `
            <div class="flex items-center justify-between p-4 bg-white rounded-2xl border border-slate-100 mb-2 shadow-sm">
                <div class="flex items-center gap-3">
                    <img src="uploads/${item.image_path}" class="w-10 h-10 object-cover rounded-lg border" onerror="this.src='https://via.placeholder.com/150'">
                    <div>
                        <p class="font-bold text-xs text-slate-800">${item.title}</p>
                        <p class="text-[10px] text-emerald-600 font-bold uppercase">${item.category}</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button onclick="window.app.admin.handleEditActivity(${item.id})" class="text-blue-500 hover:bg-blue-50 p-2 rounded-full transition">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button onclick="window.app.admin.handleDelete(${item.id})" class="text-rose-500 hover:bg-rose-50 p-2 rounded-full transition">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `).join('');
    }

    async renderGalleryList() {
        if (!this.galleryListContainer) return;
        const data = await this.service.fetchGallery();
        this.galleryListContainer.innerHTML = data.map(item => `
            <div class="relative group aspect-square rounded-xl overflow-hidden border shadow-sm bg-slate-100">
                <img src="uploads/gallery/${item.image_path}" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                    <button onclick="window.app.admin.handleEditGallery(${item.id})" class="bg-blue-500 text-white w-8 h-8 rounded-full hover:scale-110 transition">
                        <i class="fas fa-edit text-xs"></i>
                    </button>
                    <button onclick="window.app.admin.handleDeleteGallery(${item.id})" class="bg-rose-500 text-white w-8 h-8 rounded-full hover:scale-110 transition">
                        <i class="fas fa-trash-alt text-xs"></i>
                    </button>
                </div>
            </div>
        `).join('');
    }

    async handleDelete(id) {
        if (confirm("Hapus agenda ini?")) {
            const res = await this.service.delete(id);
            if (res.success) this.renderTable();
        }
    }

    async handleDeleteGallery(id) {
        if (confirm("Hapus foto dari galeri?")) {
            const res = await this.service.deleteGallery(id);
            if (res.success) this.renderGalleryList();
        }
    }
}