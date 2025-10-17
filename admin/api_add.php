<?php
include __DIR__ . '/../koneksi.php';

$name = $_POST['name_stand'] ?? '';
$cat = $_POST['category'] ?? '';
$phone = $_POST['phone'] ?? '';
$lat = $_POST['latitude'] ?? '';
$lng = $_POST['longitude'] ?? '';
$photo_stand = '';
$photo_menu = '';

$targetDir = __DIR__ . '/../img/';

if (!empty($_FILES['photo_stand']['name'])) {
  $fn = time().'_'.basename($_FILES['photo_stand']['name']);
  move_uploaded_file($_FILES['photo_stand']['tmp_name'], $targetDir.$fn);
  $photo_stand = $fn;
}

if (!empty($_FILES['photo_menu']['name'])) {
  $fn = time().'_'.basename($_FILES['photo_menu']['name']);
  move_uploaded_file($_FILES['photo_menu']['tmp_name'], $targetDir.$fn);
  $photo_menu = $fn;
}

$stmt = $koneksi->prepare("
  INSERT INTO titik (name_stand, category, phone, latitude, longitude, photo_stand, photo_menu)
  VALUES (?, ?, ?, ?, ?, ?, ?)
");
$stmt->bind_param("sssssss", $name, $cat, $phone, $lat, $lng, $photo_stand, $photo_menu);
$stmt->execute();

header('Location: admin.php');
exit;
