<?php
include 'db.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM multimedia WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$data) {
    header("Location: list.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit File Multimedia — Ghina Agriani</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="shell narrow">
    <header class="topbar">
      <div>
        <span class="eyebrow">PERBARUI DATA</span>
        <h1>Edit File Multimedia</h1>
      </div>
      <div class="top-actions">
        <a href="list.php" class="btn btn-soft">← Kembali</a>
        <button type="button" class="btn btn-icon" id="themeToggle" aria-label="Ganti tema" title="Ganti tema">☀️</button>
      </div>
    </header>

    <section class="form-card">
      <form action="edit_process.php" method="post" enctype="multipart/form-data" class="form-grid">
        <input type="hidden" name="id" value="<?= (int)$data['id'] ?>">

        <div>
          <label for="title">Judul</label>
          <input type="text" id="title" name="title" value="<?= htmlspecialchars($data['title'], ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <div>
          <label for="description">Deskripsi</label>
          <textarea id="description" name="description"><?= htmlspecialchars($data['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div class="old-file-box">
          <span>File saat ini:</span>
          <a href="<?= htmlspecialchars($data['file_path'], ENT_QUOTES, 'UTF-8') ?>" target="_blank"><?= htmlspecialchars($data['file_path'], ENT_QUOTES, 'UTF-8') ?></a>
        </div>

        <div>
          <label for="file">Ganti File (Opsional)</label>
          <input type="file" id="file" name="file">
          <div id="filePreview" class="upload-preview hidden"></div>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
          <a href="list.php" class="btn btn-soft">Batal</a>
        </div>
      </form>
    </section>

    <footer class="watermark">Ghina Agriani - 2390343049 · Tugas 11 Library Multimedia</footer>
  </div>
  <script src="ui.js"></script>
</body>
</html>
