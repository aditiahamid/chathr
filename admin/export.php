<?php
require '../db.php';

$data = [];
$result = $conn->query("SELECT intent, response FROM intents WHERE aktif = 1");

while ($row = $result->fetch_assoc()) {
    $data[$row['intent']] = $row['response'];
}

file_put_contents('../responses.json', json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo "✅ File `responses.json` berhasil diexport!<br>";
echo '<a href="index.php">⬅️ Kembali ke Admin</a>';
