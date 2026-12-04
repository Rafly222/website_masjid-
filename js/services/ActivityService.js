/**
 * ActivityService
 * Menghubungkan Frontend ke API PHP.
 * Versi Stabil: Mendukung penuh Kelola Aktivitas dan Kelola Galeri sesuai index.php.
 */
class ActivityService {
    constructor() {
        // Lokasi folder API (relatif terhadap index.php)
        this.apiBase = 'api';
    }

    // --- FITUR AKTIVITAS (AGENDA) ---

    /**
     * Mengambil semua data aktivitas.
     */
    async fetchAll() {
        try {
            const response = await fetch(`${this.apiBase}/get_activities.php`);
            return response.ok ? await response.json() : [];
        } catch (error) {
            console.error("Gagal mengambil data aktivitas:", error);
            return [];
        }
    }

    /**
     * Menambah aktivitas baru.
     */
    async add(formData) {
        return this._post('add_activity.php', formData);
    }

    /**
     * Memperbarui aktivitas.
     */
    async update(formData) {
        return this._post('update_activity.php', formData);
    }

    /**
     * Menghapus aktivitas.
     */
    async delete(id) {
        const formData = new FormData();
        formData.append('id', id);
        return this._post('delete_activity.php', formData);
    }


    // --- FITUR GALERI (DOKUMENTASI) ---

    /**
     * Mengambil data galeri.
     */
    async fetchGallery() {
        try {
            const response = await fetch(`${this.apiBase}/get_gallery.php`);
            return response.ok ? await response.json() : [];
        } catch (error) {
            console.error("Gagal mengambil data galeri:", error);
            return [];
        }
    }

    /**
     * Menambah foto baru ke galeri.
     */
    async addGallery(formData) {
        return this._post('add_gallery.php', formData);
    }

    /**
     * Memperbarui foto/caption di galeri (Digunakan tombol 'PERBARUI FOTO').
     */
    async updateGallery(formData) {
        return this._post('update_gallery.php', formData);
    }

    /**
     * Menghapus foto dari galeri.
     */
    async deleteGallery(id) {
        const formData = new FormData();
        formData.append('id', id);
        return this._post('delete_gallery.php', formData);
    }


    // --- HELPER INTERNAL ---

    /**
     * Helper utama untuk melakukan request POST.
     * multipart/form-data dikelola otomatis oleh browser melalui FormData.
     */
    async _post(url, formData) {
        try {
            const response = await fetch(`${this.apiBase}/${url}`, {
                method: 'POST',
                body: formData
            });

            // Ambil respon sebagai teks terlebih dahulu untuk menghindari error parsing JSON
            const responseText = await response.text();
            
            try {
                // Coba ubah teks menjadi JSON
                return JSON.parse(responseText);
            } catch (e) {
                console.error(`Respon dari ${url} bukan JSON:`, responseText);
                return { 
                    success: false, 
                    error: "Format respon server tidak valid (Bukan JSON)." 
                };
            }
        } catch (error) {
            console.error(`Kesalahan koneksi pada ${url}:`, error);
            return { 
                success: false, 
                error: "Gagal terhubung ke server. Periksa koneksi internet atau status server." 
            };
        }
    }
}