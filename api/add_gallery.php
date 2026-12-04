<?php
header('Content-Type: application/json');
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $caption = $_POST['caption'] ?? '';
    
    if (isset($_FILES['gallery_image']) && $_FILES['gallery_image']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "../uploads/gallery/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $ext = pathinfo($_FILES['gallery_image']['name'], PATHINFO_EXTENSION);
        $fileName = time() . '_' . uniqid() . '.' . $ext;
        
        if (move_uploaded_file($_FILES['gallery_image']['tmp_name'], $targetDir . $fileName)) {
            try {
                $stmt = $pdo->prepare("INSERT INTO galeri (image_path, caption) VALUES (?, ?)");
                $stmt->execute([$fileName, $caption]);
                echo json_encode(['success' => true]);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'error' => $e->getMessage()]);
            }
        } else {
            echo json_encode(['success' => false, 'error' => 'Gagal memindahkan file.']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'File tidak ditemukan.']);
    }
}
?>