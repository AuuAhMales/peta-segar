<?php
include __DIR__ . '/../koneksi.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) die("Invalid ID");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name_stand'] ?? '';
  $cat = $_POST['category'] ?? '';
  $phone = $_POST['phone'] ?? '';
  $lat = $_POST['latitude'] ?? '';
  $lng = $_POST['longitude'] ?? '';

  $stmt = $koneksi->prepare("UPDATE titik SET name_stand=?, category=?, phone=?, latitude=?, longitude=? WHERE id=?");
  $stmt->bind_param("sssssi", $name, $cat, $phone, $lat, $lng, $id);
  $stmt->execute();
  header('Location: admin.php');
  exit;
}

$res = $koneksi->query("SELECT * FROM titik WHERE id=$id");
$row = $res->fetch_assoc();
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Edit Stand</title>
<style>
body{font-family:Arial;background:#f4f7f6;padding:20px;}
form{background:#fff;padding:20px;border-radius:8px;max-width:480px;margin:auto;}
input{width:100%;padding:8px;margin:8px 0;border:1px solid #ccc;border-radius:6px;}
button{background:#0f766e;color:#fff;border:0;padding:10px 14px;border-radius:6px;}
</style>
</head>
<body>
<h2>Edit Stand #<?= $id; ?></h2>
<form method="post">
  <input type="text" name="name_stand" value="<?= htmlspecialchars($row['name_stand']); ?>" required>
  <input type="text" name="category" value="<?= htmlspecialchars($row['category']); ?>" required>
  <input type="text" name="phone" value="<?= htmlspecialchars($row['phone']); ?>">
  <input type="text" name="latitude" value="<?= htmlspecialchars($row['latitude']); ?>">
  <input type="text" name="longitude" value="<?= htmlspecialchars($row['longitude']); ?>">
  <button type="submit">Simpan Perubahan</button>
</form>
</body>
</html>
