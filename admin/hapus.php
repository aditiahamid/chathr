<?php
require '../db.php';
$id = $_GET['id'];
$conn->query("DELETE FROM intents WHERE id = $id");
header("Location: index.php");
exit;
