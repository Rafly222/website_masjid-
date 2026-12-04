<?php
/**
 * API Update Activity - Perbaikan Lengkap
 * Memastikan Deskripsi dan Penceramah diperbarui di database.
 */
header('Content-Type: application/json');
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id          = $_POST['id'] ?? null;
    $title       = $_POST['title'] ?? '';
    $category    = $_POST['category'] ?? '';
    $speaker     = $_POST['speaker'] ?? '';
    $schedule    = $_POST['schedule'] ?? '';
    $description = $_POST['description'] ?? '';

    if (!$id) {
        echo json_encode(['success' => false, 'error' => 'ID tidak ditemukan']);
        exit;
    }

    $imageName = null;
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "../uploads/";
        $ext = pathinfo($_FILES['poster']['name'], PATHINFO_EXTENSION);
        $imageName = time() . '_' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['poster']['tmp_name'], $targetDir . $imageName);
    }

    try {
        if ($imageName) {
            // Update jika ada gambar baru
            $sql = "UPDATE kegiatan SET title=?, category=?, speaker=?, schedule=?, description=?, image_path=? WHERE id=?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$title, $category, $speaker, $schedule, $description, $imageName, $id]);
        } else {
            // Update tanpa mengganti gambar lama
            $sql = "UPDATE kegiatan SET title=?, category=?, speaker=?, schedule=?, description=? WHERE id=?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$title, $category, $speaker, $schedule, $description, $id]);
        }
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}
?>