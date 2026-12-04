<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masjid Besar Nashruddin - Kedungkandang Kota Malang</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- AOS Animation CSS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
    <style>
        .text-reveal { overflow: hidden; }
        
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.65), rgba(0, 0, 0, 0.65)), 
                        url('assets/img/masjid nashruddin.webp');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        
        .glass-nav {
            background: #ffffff !important; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .admin-tab-btn.active {
            background-color: #059669 !important;
            color: white !important;
        }

        /* Pengaman jika AOS Gagal Memuat: Agar halaman tidak transparan selamanya */
        [data-aos] {
            pointer-events: none;
        }
        .aos-animate {
            pointer-events: auto;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-900 overflow-x-hidden">

    <!-- Navigasi -->
    <nav class="fixed top-0 w-full z-50 glass-nav border-b border-slate-200" data-aos="fade-down" data-aos-duration="1000">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center gap-3">
                    <div class="bg-emerald-600 text-white p-2.5 rounded-xl shadow-lg shadow-emerald-200">
                        <i class="fas fa-mosque fa-lg"></i>
                    </div>
                    <div>
                        <span class="block font-extrabold text-xl text-emerald-900 leading-none uppercase tracking-tighter">MASJID BESAR NASHRUDDIN</span>
                    </div>
                </div>

                <div class="hidden md:flex space-x-10 font-bold text-sm text-slate-600 uppercase tracking-widest">
                    <a href="#beranda" class="hover:text-emerald-600 transition-colors">Beranda</a>
                    <a href="#profil" class="hover:text-emerald-600 transition-colors">Profil</a>
                    <a href="#galeri" class="hover:text-emerald-600 transition-colors">Galeri</a>
                    <a href="#jadwal" class="hover:text-emerald-600 transition-colors">Jadwal</a>
                    <a href="#program" class="hover:text-emerald-600 transition-colors">Program</a>
                    <a href="#donasi" class="hover:text-emerald-600 transition-colors">Donasi</a>
                </div>

                <div class="flex items-center gap-4">
                    <button class="btn-donasi bg-emerald-600 text-white px-5 py-2.5 rounded-xl font-bold text-sm shadow-xl shadow-emerald-100 hover:bg-emerald-700 transition-all">
                        DONASI
                    </button>
                    <button id="btn-admin-view" class="bg-slate-900 text-white px-5 py-2.5 rounded-xl font-bold text-sm shadow-xl shadow-slate-100 hover:bg-slate-800 transition-all">
                        ADMIN
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- VIEW: PUBLIC (DILIHAT UMUM) -->
    <main id="public-view" class="block">
        <!-- Hero Section -->
        <header id="beranda" class="hero-section h-[70vh] flex items-center pt-20">
            <div class="max-w-7xl mx-auto px-4 w-full text-white">
                <div class="max-w-3xl">
                    <h1 class="text-5xl md:text-7xl font-extrabold leading-tight mb-4" data-aos="fade-right" data-aos-duration="1200">
                        Pusat Dakwah & <br><span class="text-emerald-400">Pemberdayaan Umat</span>
                    </h1>
                    <p class="text-xl text-slate-200 max-w-2xl mb-8" data-aos="fade-up" data-aos-delay="300" data-aos-duration="1200">
                        Selamat datang ke Masjid Besar Nashruddin Kedungkandang. Wadah silaturahmi yang menyejukkan, telus, dan berkhidmat untuk jemaah.
                    </p>
                    <div class="flex gap-4" data-aos="fade-up" data-aos-delay="500">
                        <a href="#program" class="bg-emerald-600 text-white px-8 py-4 rounded-2xl font-extrabold hover:bg-emerald-700 transition-all inline-block shadow-lg shadow-emerald-900/20">
                            AGENDA KEGIATAN 
                        </a>
                        <a href="#profil" class="bg-white text-emerald-900 border border-white px-8 py-4 rounded-2xl font-extrabold hover:bg-slate-100 transition-all inline-block shadow-lg">
                            PROFIL MASJID
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Profil Section -->
        <section id="profil" class="py-24 bg-white relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    <div class="relative" data-aos="fade-right" data-aos-duration="1200">
                        <div class="aspect-[4/3] rounded-[3rem] overflow-hidden shadow-2xl border-8 border-slate-50">
                            <img src="assets/img/masjid2.webp" class="w-full h-full object-cover">
                        </div>
                        <div class="absolute -bottom-6 -right-6 bg-emerald-600 text-white p-8 rounded-3xl shadow-xl hidden lg:block" data-aos="zoom-in" data-aos-delay="600">
                            <p class="text-xs font-bold opacity-80 mt-1 uppercase tracking-widest">Kedungkandang - Malang</p>
                        </div>
                    </div>
                    <div class="space-y-8">
                        <div data-aos="fade-left" data-aos-duration="1000">
                            <span class="text-emerald-600 font-black uppercase tracking-[0.3em] text-xs">Mengenai Kami</span>
                            <h2 class="text-4xl font-extrabold text-slate-900 mt-4 leading-tight">Masjid Besar Nashruddin Kedungkandang</h2>
                        </div>
                        <p class="text-slate-600 text-lg leading-relaxed" data-aos="fade-left" data-aos-delay="200" data-aos-duration="1000">
                            Terletak di wilayah Kedungkandang, Kota Malang, Masjid Besar Nashruddin bukan sekadar tempat ibadah, malah pusat peradaban yang komited dalam pemerkasaan ekonomi, sosial, dan dakwah kreatif bagi seluruh lapisan masyarakat.
                        </p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
                            <div class="p-6 bg-slate-50 rounded-3xl border border-slate-100 group hover:border-emerald-300 transition-colors" data-aos="zoom-in" data-aos-delay="400">
                                <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center mb-4 group-hover:bg-emerald-600 group-hover:text-white transition-all">
                                    <i class="fas fa-eye text-xl"></i>
                                </div>
                                <h4 class="font-bold text-slate-800 uppercase text-xs tracking-widest mb-2">Visi</h4>
                                <p class="text-sm text-slate-500 leading-relaxed">Menjadi masjid yang mandiri, moden, dan menjadi pusat solusi keumatan yang menyejahterakan jemaah.</p>
                            </div>
                            <div class="p-6 bg-slate-50 rounded-3xl border border-slate-100 group hover:border-emerald-300 transition-colors" data-aos="zoom-in" data-aos-delay="600">
                                <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center mb-4 group-hover:bg-emerald-600 group-hover:text-white transition-all">
                                    <i class="fas fa-bullseye text-xl"></i>
                                </div>
                                <h4 class="font-bold text-slate-800 uppercase text-xs tracking-widest mb-2">Misi</h4>
                                <p class="text-sm text-slate-500 leading-relaxed">Membina ekosistem dakwah berasaskan teknologi, mengoptimumkan dana umat, dan melahirkan generasi Qurani.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Galeri Section -->
        <section id="galeri" class="py-24 bg-slate-50 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4">
                <div class="text-center mb-16" data-aos="fade-up">
                    <span class="text-emerald-600 font-black uppercase tracking-[0.3em] text-xs">Dokumentasi</span>
                    <h2 class="text-4xl font-extrabold text-slate-900 mt-4 uppercase">Galeri Masjid Nashruddin</h2>
                    <p class="text-slate-500 mt-4 max-w-2xl mx-auto font-medium">Kumpulan momen kebersamaan jemaah dan keindahan seni bina Masjid Besar Nashruddin Kedungkandang.</p>
                </div>
                <div id="gallery-public-list" class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                    <div class="col-span-full text-center py-10">
                        <p class="text-slate-400 animate-pulse italic">Memuat galeri...</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Jadwal Salat -->
        <section id="jadwal" class="py-24 bg-white">
            <div class="max-w-7xl mx-auto px-4 text-center">
                <h2 class="text-3xl font-extrabold text-slate-900 mb-2 tracking-tight uppercase" data-aos="fade-up">Jadwal Salat Hari Ini</h2>
                <p class="text-slate-500 font-medium mb-12" id="current-date-display" data-aos="fade-up" data-aos-delay="200"></p>
                <div id="prayer-cards-container" class="grid grid-cols-2 md:grid-cols-5 gap-6" data-aos="fade-up" data-aos-delay="400"></div>
            </div>
        </section>

        <!-- Donasi Section -->
        <section id="donasi" class="py-24 bg-emerald-900 text-white relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    <div data-aos="fade-right">
                        <h2 class="text-4xl font-extrabold mb-6 uppercase">Pelaburan Akhirat <br>Melalui Infaq & Sedekah</h2>
                        <p class="text-emerald-100 text-lg mb-8 leading-relaxed">Bantu operasi dan pembangunan kemudahan Masjid Besar Nashruddin. Setiap sumbangan anda adalah amal jariah yang tidak terputus.</p>
                        <div class="bg-emerald-800 border border-emerald-700 p-8 rounded-[2.5rem] shadow-xl">
                            <div class="flex items-center justify-between mb-4">
                                <img src="assets/img/Logo BRI.png" alt="BRI" class="h-6 bg-white px-2 py-1 rounded">
                                <span class="text-xs font-bold uppercase tracking-widest text-emerald-300">Rekening Bank</span>
                            </div>
                            <p class="text-sm text-emerald-200 mb-1 font-medium">Nomor Akun (BRI):</p>
                            <div class="flex items-center justify-between">
                                <h4 class="text-2xl font-mono font-bold tracking-wider">0123 4567 8910 532</h4>
                                <button onclick="window.app.copyAccountNumber()" class="bg-emerald-500 hover:bg-emerald-400 p-2 rounded-lg transition" title="Salin Rekening">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </div>
                            <p class="text-sm mt-4 font-medium uppercase tracking-widest opacity-60">a.n. Bendahara Masjid Besar Nashruddin</p>
                        </div>
                    </div>
                    <div class="bg-white p-10 rounded-[3rem] text-slate-900 text-center shadow-2xl" data-aos="fade-left" data-aos-delay="300">
                        <span class="bg-emerald-100 text-emerald-700 px-4 py-1 rounded-full text-[10px] font-black uppercase tracking-widest mb-4 inline-block">QRIS MASJID</span>
                        <h3 class="text-2xl font-bold mb-6 uppercase tracking-tighter">SCAN QRIS UNTUK DONASI</h3>
                        <div class="bg-slate-50 p-6 rounded-3xl border-2 border-dashed border-slate-200 inline-block mb-6">
                            <div class="w-48 h-48 flex items-center justify-center bg-white rounded-xl shadow-inner">
                                <i class="fas fa-qrcode text-7xl text-emerald-600 opacity-80"></i>
                            </div>
                        </div>
                        <div class="flex justify-center gap-4 opacity-50 grayscale">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/a2/Logo_QRIS.svg/1200px-Logo_QRIS.svg.png" alt="QRIS" class="h-4">
                        </div>
                        <p class="mt-6 text-[10px] text-slate-400 leading-tight font-bold uppercase tracking-widest">Aman • Transparan • Berkah</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Program Section -->
        <section id="program" class="py-24 bg-slate-50">
            <div class="max-w-7xl mx-auto px-4">
                <h2 class="text-3xl font-extrabold text-slate-900 mb-12 uppercase tracking-tight" data-aos="fade-down">Agenda & Program Rutin</h2>
                <div id="activity-public-list" class="grid grid-cols-1 md:grid-cols-3 gap-8" data-aos="fade-up"></div>
            </div>
        </section>
    </main>

    <!-- PAPARAN: PANEL ADMIN (Khusus Pengurus) -->
    <section id="admin-view" class="hidden py-32 bg-slate-100 min-h-screen">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-12 gap-6">
                <div>
                    <h2 class="text-3xl font-black text-slate-800 tracking-tight uppercase">Panel Pengurus</h2>
                    <div class="flex gap-4 mt-4">
                        <button id="tab-activity-btn" class="admin-tab-btn active px-4 py-2 font-bold uppercase text-xs tracking-widest transition-all">Kelola Aktiviti</button>
                        <button id="tab-gallery-btn" class="admin-tab-btn px-4 py-2 font-bold uppercase text-xs tracking-widest text-slate-400 transition-all">Kelola Galeri</button>
                    </div>
                </div>
                <button id="btn-public-view" class="bg-white border border-slate-200 px-6 py-2.5 rounded-xl font-bold text-sm shadow-sm hover:bg-slate-50 transition-all">
                    ← KEMBALI KE WEB
                </button>
            </div>

            <!-- Tab Kelola Aktiviti -->
            <div id="admin-activity-section" class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                <div class="bg-white p-8 rounded-[2.5rem] shadow-xl border border-slate-200 lg:col-span-1 h-fit">
                    <h3 class="font-bold text-lg mb-6 text-slate-700 uppercase">Post Aktiviti</h3>
                    <form id="admin-post-form" enctype="multipart/form-data" class="space-y-6">
                        <div id="drop-zone" class="relative group cursor-pointer aspect-[3/4] rounded-3xl border-4 border-dashed border-slate-100 bg-slate-50 flex flex-col items-center justify-center overflow-hidden transition-all hover:border-emerald-400">
                            <img id="img-preview" class="absolute inset-0 w-full h-full object-cover hidden">
                            <div id="upload-placeholder" class="text-center p-6 transition-all group-hover:scale-110">
                                <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-camera text-2xl"></i>
                                </div>
                                <p class="text-sm font-black text-slate-800 uppercase tracking-widest">Tambah Poster</p>
                            </div>
                            <input type="file" name="poster" id="file-input" accept="image/*" class="hidden">
                        </div>
                        <div class="space-y-4">
                            <input name="title" class="w-full p-4 bg-slate-50 border-none rounded-2xl text-sm font-bold focus:ring-2 focus:ring-emerald-500 outline-none" placeholder="Tajuk Aktiviti" required>
                            <select name="category" class="w-full p-4 bg-slate-50 border-none rounded-2xl text-sm font-bold outline-none">
                                <option value="Kajian">Kajian</option>
                                <option value="Sosial">Sosial</option>
                                <option value="Pendidikan">Pendidikan</option>
                            </select>
                            <input name="speaker" class="w-full p-4 bg-slate-50 border-none rounded-2xl text-sm font-bold focus:ring-2 focus:ring-emerald-500 outline-none" placeholder="Nama Penceramah" required>
                            <input name="schedule" class="w-full p-4 bg-slate-50 border-none rounded-2xl text-sm font-bold focus:ring-2 focus:ring-emerald-500 outline-none" placeholder="Waktu Pelaksanaan" required>
                            <textarea name="description" class="w-full p-4 bg-slate-50 border-none rounded-2xl text-sm font-bold focus:ring-2 focus:ring-emerald-500 outline-none" placeholder="Deskripsi Ringkas" rows="3"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-emerald-600 text-white py-5 rounded-2xl font-black shadow-lg hover:bg-emerald-700 transition-all uppercase tracking-widest">POSTING SEKARANG</button>
                    </form>
                </div>
                <div class="lg:col-span-2 bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-200">
                    <h3 class="font-bold text-xl mb-8 tracking-tight uppercase">Senarai Postingan</h3>
                    <div id="admin-activity-table" class="space-y-4"></div>
                </div>
            </div>

            <!-- Tab Kelola Galeri -->
            <div id="admin-gallery-section" class="hidden grid grid-cols-1 lg:grid-cols-3 gap-10">
                <div class="bg-white p-8 rounded-[2.5rem] shadow-xl border border-slate-200 lg:col-span-1 h-fit">
                    <h3 class="font-bold text-lg mb-6 text-slate-700 uppercase">Upload Galeri</h3>
                    <form id="admin-gallery-form" enctype="multipart/form-data" class="space-y-6">
                        <div id="gallery-drop-zone" class="relative group cursor-pointer aspect-square rounded-3xl border-4 border-dashed border-slate-100 bg-slate-50 flex flex-col items-center justify-center overflow-hidden transition-all hover:border-emerald-400">
                            <img id="gallery-img-preview" class="absolute inset-0 w-full h-full object-cover hidden">
                            <div id="gallery-upload-placeholder" class="text-center p-6 transition-all group-hover:scale-110">
                                <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-images text-2xl"></i>
                                </div>
                                <p class="text-sm font-black text-slate-800 uppercase tracking-widest">Pilih Foto</p>
                            </div>
                            <input type="file" name="gallery_image" id="gallery-file-input" accept="image/*" class="hidden" required>
                        </div>
                        <input name="caption" class="w-full p-4 bg-slate-50 border-none rounded-2xl text-sm font-bold focus:ring-2 focus:ring-emerald-500 outline-none" placeholder="Kapsyen Foto">
                        <button type="submit" class="w-full bg-emerald-600 text-white py-5 rounded-2xl font-black shadow-lg hover:bg-emerald-700 transition-all uppercase tracking-widest">UPLOAD KE GALERI</button>
                    </form>
                </div>
                <div class="lg:col-span-2 bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-200">
                    <h3 class="font-bold text-xl mb-8 tracking-tight uppercase text-slate-700">Manajemen Galeri</h3>
                    <div id="admin-gallery-list" class="grid grid-cols-2 sm:grid-cols-3 gap-4"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal Autentikasi (LOGIN & REGISTER) -->
    <div id="auth-modal" class="fixed inset-0 z-[100] hidden bg-slate-900/90 items-center justify-center p-4">
        <div class="bg-white w-full max-w-sm rounded-[2.5rem] p-8 shadow-2xl relative">
            <button onclick="window.app.closeAuthModal()" class="absolute top-6 right-6 text-slate-400 hover:text-slate-600">
                <i class="fas fa-times"></i>
            </button>

            <!-- Tab Login -->
            <div id="login-section">
                <div class="text-center mb-8">
                    <h3 class="text-2xl font-black text-slate-800 uppercase tracking-tighter">Admin Login</h3>
                    <p class="text-slate-400 text-sm font-medium">Akses khusus pengurus masjid</p>
                </div>
                <form id="login-form" class="space-y-4">
                    <input type="text" name="username" placeholder="Username" required class="w-full p-4 bg-slate-50 rounded-2xl outline-none focus:ring-2 focus:ring-emerald-500 font-bold text-sm">
                    <input type="password" name="password" placeholder="Password" required class="w-full p-4 bg-slate-50 rounded-2xl outline-none focus:ring-2 focus:ring-emerald-500 font-bold text-sm">
                    <button type="submit" class="w-full bg-slate-900 text-white py-4 rounded-2xl font-black shadow-lg uppercase tracking-widest">MASUK</button>
                </form>
                <p class="text-center mt-6 text-xs text-slate-500">
                    Belum punya akun? <button onclick="window.app.toggleAuthMode('register')" class="text-emerald-600 font-bold hover:underline">Daftar Sekarang</button>
                </p>
            </div>

            <!-- Tab Register -->
            <div id="register-section" class="hidden">
                <div class="text-center mb-8">
                    <h3 class="text-2xl font-black text-slate-800 uppercase tracking-tighter">Buat Akun</h3>
                    <p class="text-slate-400 text-sm font-medium">Daftarkan pengurus baru</p>
                </div>
                <form id="register-form" class="space-y-4">
                    <input type="text" name="full_name" placeholder="Nama Lengkap" required class="w-full p-4 bg-slate-50 rounded-2xl outline-none focus:ring-2 focus:ring-emerald-500 font-bold text-sm">
                    <input type="text" name="username" placeholder="Username" required class="w-full p-4 bg-slate-50 rounded-2xl outline-none focus:ring-2 focus:ring-emerald-500 font-bold text-sm">
                    <input type="password" name="password" placeholder="Password" required class="w-full p-4 bg-slate-50 rounded-2xl outline-none focus:ring-2 focus:ring-emerald-500 font-bold text-sm">
                    <button type="submit" class="w-full bg-emerald-600 text-white py-4 rounded-2xl font-black shadow-lg uppercase tracking-widest">BUAT AKUN</button>
                </form>
                <p class="text-center mt-6 text-xs text-slate-500">
                    Sudah punya akun? <button onclick="window.app.toggleAuthMode('login')" class="text-slate-900 font-bold hover:underline">Login Saja</button>
                </p>
            </div>
        </div>
    </div>

    <!-- LIGHTBOX MODAL (POP-UP GAMBAR) -->
    <div id="image-modal" class="fixed inset-0 z-[100] hidden bg-black items-center justify-center p-4 md:p-10 opacity-0 pointer-events-none transition-opacity duration-300">
        <button onclick="window.app.closeImageModal()" class="close-modal-btn">
            <i class="fas fa-times"></i>
        </button>
        <img id="modal-img" src="" class="max-w-full max-h-full rounded-xl shadow-2xl scale-90 transition-transform duration-300 pointer-events-auto">
    </div>

    <!-- AOS Animation Script -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        // Memastikan elemen terlihat jika script AOS gagal memuat dari CDN
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof AOS === 'undefined') {
                const aosElements = document.querySelectorAll('[data-aos]');
                aosElements.forEach(el => {
                    el.style.opacity = "1";
                    el.style.transform = "none";
                    el.style.visibility = "visible";
                });
            } else {
                AOS.init({ offset: 120, delay: 0, duration: 800, easing: 'ease-in-out', once: true, mirror: false, anchorPlacement: 'top-bottom' });
            }
        });
    </script>

    <!-- Skrip Modular JS (Pastikan file ini ada di folder js Anda) -->
    <script src="js/services/ActivityService.js"></script>
    <script src="js/controllers/UIController.js"></script>
    <script src="js/controllers/AdminController.js"></script>
    <script src="js/App.js"></script>
</body>
</html>