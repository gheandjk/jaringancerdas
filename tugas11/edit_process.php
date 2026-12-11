<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: list.php");
    exit;
}

$id          = (int)($_POST['id'] ?? 0);
$title       = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');

if ($id <= 0 || $title === '') {
    header("Location: list.php");
    exit;
}

$stmt = $conn->prepare("SELECT file_path, file_type FROM multimedia WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$data) {
    header("Location: list.php");
    exit;
}

$oldFile = $data['file_path'];

if (!empty($_FILES['file']['name']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    $safeName       = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['file']['name']));
    $targetFilePath = $targetDir . time() . "_" . $safeName;
    $fileType       = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

    if (move_uploaded_file($_FILES['file']['tmp_name'], $targetFilePath)) {
        if ($oldFile && file_exists($oldFile)) {
            @unlink($oldFile);
        }
        $upd = $conn->prepare("UPDATE multimedia SET title = ?, description = ?, file_path = ?, file_type = ? WHERE id = ?");
        $upd->bind_param("ssssi", $title, $description, $targetFilePath, $fileType, $id);
        $upd->execute();
        $upd->close();
    }
} else {
    $upd = $conn->prepare("UPDATE multimedia SET title = ?, description = ? WHERE id = ?");
    $upd->bind_param("ssi", $title, $description, $id);
    $upd->execute();
    $upd->close();
}

header("Location: list.php?msg=updated");
exit;
?>
