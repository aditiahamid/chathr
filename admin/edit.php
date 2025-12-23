<?php
require '../db.php';
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM intents WHERE id = $id");
$data = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $intent = $_POST['intent'];
  $response = $_POST['response'];
  $kategori = $_POST['kategori'];
  $aktif = isset($_POST['aktif']) ? 1 : 0;

  $stmt = $conn->prepare("UPDATE intents SET intent=?, response=?, kategori=?, aktif=? WHERE id=?");
  $stmt->bind_param("sssii", $intent, $response, $kategori, $aktif, $id);
  $stmt->execute();
  header("Location: index.php");
  exit;
}
?>

<h2>Edit Intent</h2>
<form method="POST">
  Intent: <input name="intent" value="<?= $data['intent'] ?>" required><br>
  Kategori: <input name="kategori" value="<?= $data['kategori'] ?>"><br>
  Jawaban: <br><textarea name="response" rows="5" cols="50" required><?= $data['response'] ?></textarea><br>
  Aktif: <input type="checkbox" name="aktif" <?= $data['aktif'] ? 'checked' : '' ?>><br>
  <button type="submit">Update</button>
</form>
<a href="index.php">Kembali</a>
