<?php
/**
 * API Login Admin - Versi Stabil
 * Memverifikasi username dan password (hash) untuk akses panel admin.
 */

// Pastikan tidak ada spasi atau baris kosong sebelum tag <?php
// karena akan merusak respon JSON.

session_start();
header('Content-Type: application/json');

// Mengatur pelaporan error agar tidak tampil sebagai teks mentah di browser
error_reporting(0); 

try {
    require_once '../config/db.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            echo json_encode(['success' => false, 'error' => 'Username dan Password wajib diisi!']);
            exit;
        }

        // Cari user di database
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // Cek kecocokan password dengan hash yang tersimpan (BCRYPT)
        if ($user && password_verify($password, $user['password'])) {
            // Set session jika berhasil
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_name'] = $user['full_name'];

            echo json_encode([
                'success' => true,
                'user' => [
                    'name' => $user['full_name'],
                    'username' => $user['username']
                ]
            ]);
        } else {
            // Berikan pesan yang sama untuk keamanan
            echo json_encode(['success' => false, 'error' => 'Username atau Password salah!']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Metode permintaan tidak valid.']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Kesalahan Sistem: ' . $e->getMessage()]);
}
?>