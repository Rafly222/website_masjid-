<?php
header('Content-Type: application/json');
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = $_POST['title'] ?? '';
    $category = $_POST['category'] ?? '';
    $speaker  = $_POST['speaker'] ?? '';
    $schedule = $_POST['schedule'] ?? '';
    $description = $_POST['description'] ?? '';
    $imageName = null;

    // Proses Upload File
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "../uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $ext = pathinfo($_FILES['poster']['name'], PATHINFO_EXTENSION);
        $imageName = time() . '_' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['poster']['tmp_name'], $targetDir . $imageName);
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO kegiatan (title, category, speaker, schedule, image_path) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$title, $category, $speaker, $schedule, $imageName]);
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
}
?>