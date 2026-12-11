<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Upload File Multimedia — Ghina Agriani</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="shell narrow">
    <header class="topbar">
      <div>
        <span class="eyebrow">TAMBAH ASET BARU</span>
        <h1>Upload File Multimedia</h1>
      </div>
      <div class="top-actions">
        <a href="list.php" class="btn btn-soft">← Kembali</a>
        <button type="button" class="btn btn-icon" id="themeToggle" aria-label="Ganti tema" title="Ganti tema">☀️</button>
      </div>
    </header>

    <?php if (isset($_GET['status'])): ?>
      <div class="alert alert-error">Gagal mengunggah file. Pastikan judul dan file valid lalu coba lagi.</div>
    <?php endif; ?>

    <section class="form-card">
      <form action="upload_process.php" method="post" enctype="multipart/form-data" class="form-grid">
        <div>
          <label for="title">Judul</label>
          <input type="text" id="title" name="title" placeholder="Contoh: Poster Acara / Video Demo" required>
        </div>
        <div>
          <label for="description">Deskripsi</label>
          <textarea id="description" name="description" placeholder="Tuliskan keterangan singkat tentang file ini..."></textarea>
        </div>
        <div>
          <label for="file">Pilih File (Gambar / Video / Audio / Dokumen)</label>
          <input type="file" id="file" name="file" required>
          <div id="filePreview" class="upload-preview hidden"></div>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn btn-primary">⬆ Upload File</button>
          <a href="list.php" class="btn btn-soft">Batal</a>
        </div>
      </form>
    </section>

    <footer class="watermark">Ghina Agriani - 2390343049 · Tugas 11 Library Multimedia</footer>
  </div>
  <script src="ui.js"></script>
</body>
</html>
