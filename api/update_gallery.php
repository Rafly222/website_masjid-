<?php
header('Content-Type: application/json');
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id      = $_POST['id'] ?? null;
    $caption = $_POST['caption'] ?? '';

    if (!$id) {
        echo json_encode(['success' => false, 'error' => 'ID tidak ditemukan']);
        exit;
    }

    $imageName = null;
    if (isset($_FILES['gallery_image']) && $_FILES['gallery_image']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "../uploads/gallery/";
        $ext = pathinfo($_FILES['gallery_image']['name'], PATHINFO_EXTENSION);
        $imageName = time() . '_' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['gallery_image']['tmp_name'], $targetDir . $imageName);
    }

    try {
        if ($imageName) {
            $sql = "UPDATE galeri SET image_path=?, caption=? WHERE id=?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$imageName, $caption, $id]);
        } else {
            $sql = "UPDATE galeri SET caption=? WHERE id=?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$caption, $id]);
        }
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}
?>