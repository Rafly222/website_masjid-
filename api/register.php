<?php
/**
 * API Registrasi Admin
 * File ini menangani pendaftaran akun pengurus baru.
 * Password akan di-hash secara otomatis menggunakan BCRYPT demi keamanan.
 */

// Mengatur agar respon selalu dalam format JSON
header('Content-Type: application/json');

// Memanggil koneksi database (pastikan jalur file benar)
require_once '../config/db.php';

// Memastikan request menggunakan metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Mengambil data dari form
    $username  = $_POST['username'] ?? '';
    $password  = $_POST['password'] ?? '';
    $full_name = $_POST['full_name'] ?? '';

    // 1. Validasi Input: Cek apakah ada kolom yang kosong
    if (empty($username) || empty($password) || empty($full_name)) {
        echo json_encode([
            'success' => false, 
            'error' => 'Gagal: Nama Lengkap, Username, dan Password tidak boleh kosong!'
        ]);
        exit;
    }

    // 2. Keamanan: Enkripsi Password (Hashing)
    // PASSWORD_DEFAULT menggunakan algoritma BCRYPT yang sangat kuat dan direkomendasikan
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    try {
        // 3. Cek Duplikasi: Pastikan Username belum pernah terdaftar sebelumnya
        $checkStmt = $pdo->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
        $checkStmt->execute([$username]);
        
        if ($checkStmt->fetch()) {
            echo json_encode([
                'success' => false, 
                'error' => 'Maaf, Username ini sudah digunakan. Silakan pilih username lain.'
            ]);
            exit;
        }

        // 4. Proses Simpan Data ke Tabel Users
        $sql = "INSERT INTO users (username, password, full_name) VALUES (:user, :pass, :name)";
        $stmt = $pdo->prepare($sql);
        
        $result = $stmt->execute([
            ':user' => $username,
            ':pass' => $hashedPassword,
            ':name' => $full_name
        ]);

        if ($result) {
            echo json_encode([
                'success' => true, 
                'message' => 'Alhamdulillah, akun pengurus berhasil dibuat! Silakan login.'
            ]);
        } else {
            echo json_encode([
                'success' => false, 
                'error' => 'Terjadi kendala saat menyimpan data ke database.'
            ]);
        }

    } catch (PDOException $e) {
        // Tangani jika terjadi error pada SQL/Koneksi
        http_response_code(500);
        echo json_encode([
            'success' => false, 
            'error' => 'Error Database: ' . $e->getMessage()
        ]);
    }

} else {
    // Jika diakses langsung via URL (bukan POST)
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Metode akses tidak diizinkan.']);
}
?>