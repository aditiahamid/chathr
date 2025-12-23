<?php
require '../db.php';

$id = $_GET['id'];
$aksi = $_GET['set'] == '1' ? 1 : 0;

$stmt = $conn->prepare("UPDATE intents SET aktif=? WHERE id=?");
$stmt->bind_param("ii", $aksi, $id);
$stmt->execute();

header("Location: index.php");
exit;
