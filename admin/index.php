<?php
require '../db.php';
$result = $conn->query("SELECT * FROM intents ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel - Intents</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f9f9f9;
    }
    .container {
      margin-top: 40px;
    }
    .table th, .table td {
      vertical-align: middle;
    }
    .badge-aktif {
      font-size: 12px;
      padding: 5px 10px;
    }
    .btn-action {
      font-size: 14px
      margin-right: 5px;
    }
  </style>
</head>
<body>

<div class="container">
  <h3 class="mb-4">🧠 Admin Panel - Manajemen Intent</h3>

  <div class="mb-3">
    <a href="tambah.php" class="btn btn-success btn-sm">+ Tambah Intent Baru</a>
    <a href="log.php" class="btn btn-secondary btn-sm">🕒 Log Chat</a>
    <a href="export.php" class="btn btn-primary btn-sm">📤 Export ke JSON</a>
  </div>

  <table class="table table-bordered table-striped align-middle">
    <thead class="table-success">
      <tr>
        <th>ID</th>
        <th>Intent</th>
        <th>Kategori</th>
        <th>Status</th>
        <th width="240">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['intent']) ?></td>
          <td><?= htmlspecialchars($row['kategori']) ?></td>
          <td>
            <span class="badge <?= $row['aktif'] ? 'bg-success' : 'bg-secondary' ?>">
              <?= $row['aktif'] ? 'Aktif' : 'Nonaktif' ?>
            </span>
          </td>
          <td>
            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary btn-action">✏️ Edit</a>
            <a href="hapus.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus?')" class="btn btn-sm btn-outline-danger btn-action">🗑 Hapus</a>
            <a href="toggle.php?id=<?= $row['id'] ?>&set=<?= $row['aktif'] ? '0' : '1' ?>"
               class="btn btn-sm btn-outline-<?= $row['aktif'] ? 'warning' : 'success' ?> btn-action">
              <?= $row['aktif'] ? '🛑 Nonaktifkan' : '✅ Aktifkan' ?>
            </a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

</body>
</html>
