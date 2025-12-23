<?php
require '../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $intent = $_POST['intent'];
  $response = $_POST['response'];
  $kategori = $_POST['kategori'];
  $aktif = isset($_POST['aktif']) ? 1 : 0;

  $stmt = $conn->prepare("INSERT INTO intents (intent, response, kategori, aktif) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("sssi", $intent, $response, $kategori, $aktif);
  $stmt->execute();
  header("Location: index.php");
  exit;
}
?>

<h2>Tambah Intent Baru</h2>
<form method="POST">
  Intent: <input name="intent" required><br>
  Kategori: <input name="kategori"><br>
  Jawaban: <br><textarea name="response" rows="5" cols="50" required></textarea><br>
  Aktif: <input type="checkbox" name="aktif" checked><br>
  <button type="submit">Simpan</button>
</form>
<a href="index.php">Kembali</a>

