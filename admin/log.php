<?php
require '../db.php';
$result = $conn->query("SELECT * FROM chat_log ORDER BY waktu DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Log Percakapan ChatBot</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f9f9f9;
    }
    .container {
      margin-top: 40px;
    }
    table {
      background-color: white;
    }
    .badge-time {
      font-size: 12px;
      color: #888;
    }
  </style>
</head>
<body>

<div class="container">
  <h3 class="mb-4">📄 Log Riwayat ChatBot</h3>
  <a href="index.php" class="btn btn-success btn-sm mb-3">⬅️ Kembali ke Chat</a>
  <table class="table table-bordered table-striped">
    <thead class="table-success">
      <tr>
        <th>#</th>
        <th>User</th>
        <th>Bot</th>
        <th>Waktu</th>
      </tr>
    </thead>
    <tbody>
      <?php $no = 1; while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= htmlspecialchars($row['user_message']) ?></td>
          <td><?= htmlspecialchars($row['bot_response']) ?></td>
          <td><span class="badge-time"><?= date('d-m-Y H:i', strtotime($row['waktu'])) ?></span></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

</body>
</html>
