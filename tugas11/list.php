<?php
include 'db.php';

$result = $conn->query("SELECT * FROM multimedia ORDER BY uploaded_at DESC");
$rows = [];
if ($result) {
    while ($r = $result->fetch_assoc()) {
        $rows[] = $r;
    }
}

$msgMap = [
    'uploaded' => 'File multimedia berhasil diunggah.',
    'updated'  => 'Data multimedia berhasil diperbarui.',
    'deleted'  => 'File multimedia berhasil dihapus.'
];
$flash = isset($_GET['msg'], $msgMap[$_GET['msg']]) ? $msgMap[$_GET['msg']] : '';

$audioMimeMap = [
    'mp3' => 'audio/mpeg',
    'wav' => 'audio/wav',
    'ogg' => 'audio/ogg',
    'm4a' => 'audio/mp4'
];
$videoMimeMap = [
    'mp4'  => 'video/mp4',
    'webm' => 'video/webm',
    'ogg'  => 'video/ogg'
];
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Library Multimedia — Ghina Agriani</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="shell">
    <header class="topbar">
      <div class="brand">
        <span class="brand-icon" aria-hidden="true">▶</span>
        <div>
          <span class="eyebrow">MANAJEMEN ASET MULTIMEDIA</span>
          <h1>Library Multimedia</h1>
          <p class="lead">Unggah, kelola, dan pratinjau seluruh file gambar, video, dan audio dalam satu tempat.</p>
        </div>
      </div>

      <div class="top-actions">
        <a href="upload.php" class="btn btn-primary">+ Upload Baru</a>
        <button type="button" class="btn btn-icon" id="themeToggle" aria-label="Ganti tema terang atau gelap" title="Ganti tema">☀️</button>
      </div>
    </header>

    <?php if ($flash !== ''): ?>
      <div class="alert alert-success" role="status"><?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <section class="toolbar" aria-label="Pencarian dan filter">
      <input type="search" id="searchInput" class="search-input" placeholder="Cari judul atau deskripsi..." autocomplete="off">
      <div class="filter-group" role="group" aria-label="Filter tipe file">
        <button type="button" class="chip active" data-type="all">Semua (<?= count($rows) ?>)</button>
        <button type="button" class="chip" data-type="image">Gambar</button>
        <button type="button" class="chip" data-type="video">Video</button>
        <button type="button" class="chip" data-type="audio">Audio</button>
        <button type="button" class="chip" data-type="other">Lainnya</button>
      </div>
    </section>

    <main>
      <?php if (empty($rows)): ?>
        <div class="empty-card">
          <strong>Belum ada file multimedia.</strong>
          <p>Klik tombol <b>+ Upload Baru</b> di pojok kanan atas untuk mulai menambahkan file.</p>
        </div>
      <?php else: ?>
        <div class="media-grid" id="mediaGrid">
          <?php foreach ($rows as $row):
            $ext = strtolower($row['file_type'] ?? '');
            $kind = 'other';
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
                $kind = 'image';
            } elseif (in_array($ext, ['mp4', 'webm'], true)) {
                $kind = 'video';
            } elseif (in_array($ext, ['mp3', 'wav', 'ogg', 'm4a'], true)) {
                $kind = 'audio';
            }
            $path  = htmlspecialchars($row['file_path'], ENT_QUOTES, 'UTF-8');
            $title = htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8');
            $desc  = htmlspecialchars($row['description'] ?? '', ENT_QUOTES, 'UTF-8');
            $date  = htmlspecialchars($row['uploaded_at'] ?? '', ENT_QUOTES, 'UTF-8');
            $searchAttr = htmlspecialchars(strtolower(($row['title'] ?? '') . ' ' . ($row['description'] ?? '') . ' ' . $ext), ENT_QUOTES, 'UTF-8');
          ?>
            <article class="media-card" data-kind="<?= $kind ?>" data-search="<?= $searchAttr ?>">
              <div class="media-preview">
                <?php if ($kind === 'image'): ?>
                  <img src="<?= $path ?>" alt="<?= $title ?>" loading="lazy">
                <?php elseif ($kind === 'video'): ?>
                  <video controls preload="metadata">
                    <source src="<?= $path ?>" type="<?= htmlspecialchars($videoMimeMap[$ext] ?? ('video/' . $ext), ENT_QUOTES, 'UTF-8') ?>">
                  </video>
                <?php elseif ($kind === 'audio'): ?>
                  <div class="audio-wrap">
                    <span class="audio-disc" aria-hidden="true">♫</span>
                    <audio controls preload="metadata">
                      <source src="<?= $path ?>" type="<?= htmlspecialchars($audioMimeMap[$ext] ?? ('audio/' . $ext), ENT_QUOTES, 'UTF-8') ?>">
                    </audio>
                  </div>
                <?php else: ?>
                  <a href="<?= $path ?>" target="_blank" class="btn btn-soft">⬇ Download File</a>
                <?php endif; ?>
                <span class="type-badge"><?= strtoupper(htmlspecialchars($ext ?: 'FILE', ENT_QUOTES, 'UTF-8')) ?></span>
              </div>

              <div class="media-body">
                <h3><?= $title ?></h3>
                <p><?= $desc !== '' ? $desc : 'Tanpa deskripsi.' ?></p>
                <div class="media-meta">Upload: <?= $date ?></div>
                <div class="media-actions">
                  <a href="edit.php?id=<?= (int)$row['id'] ?>" class="btn btn-soft btn-sm">Edit</a>
                  <a href="delete.php?id=<?= (int)$row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus file ini?')">Delete</a>
                  <a href="<?= $path ?>" target="_blank" class="btn btn-soft btn-sm">Buka ↗</a>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
        <div class="empty-card hidden" id="noMatchState">
          <strong>Tidak ada file yang cocok.</strong>
          <p>Coba kata kunci lain atau pilih kategori Semua.</p>
        </div>
      <?php endif; ?>
    </main>

    <footer class="watermark">Ghina Agriani - 2390343049 · Tugas 11 Library Multimedia</footer>
  </div>
  <script src="ui.js"></script>
</body>
</html>
