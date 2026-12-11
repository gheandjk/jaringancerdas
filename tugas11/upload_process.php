<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: upload.php");
    exit;
}

$title       = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');

if ($title === '') {
    header("Location: upload.php?status=error");
    exit;
}

$targetDir = "uploads/";
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0777, true);
}

if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    header("Location: upload.php?status=error");
    exit;
}

$safeName       = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['file']['name']));
$targetFilePath = $targetDir . time() . "_" . $safeName;
$fileType       = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

if (move_uploaded_file($_FILES['file']['tmp_name'], $targetFilePath)) {
    $stmt = $conn->prepare("INSERT INTO multimedia (title, description, file_path, file_type) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $title, $description, $targetFilePath, $fileType);
    if ($stmt->execute()) {
        $stmt->close();
        header("Location: list.php?msg=uploaded");
        exit;
    }
    $stmt->close();
    if (file_exists($targetFilePath)) {
        @unlink($targetFilePath);
    }
}

header("Location: upload.php?status=failed");
exit;
?>
