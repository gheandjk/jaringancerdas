<?php
include 'db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = $conn->prepare("SELECT file_path FROM multimedia WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($data) {
        if (!empty($data['file_path']) && file_exists($data['file_path'])) {
            @unlink($data['file_path']);
        }
        $del = $conn->prepare("DELETE FROM multimedia WHERE id = ?");
        $del->bind_param("i", $id);
        $del->execute();
        $del->close();
    }
}

header("Location: list.php?msg=deleted");
exit;
?>
