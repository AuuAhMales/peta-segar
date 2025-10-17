<?php
include __DIR__ . '/../koneksi.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) exit;

$stmt = $koneksi->prepare("DELETE FROM titik WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
