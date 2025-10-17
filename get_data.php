<?php
$koneksi = new mysqli("localhost", "root", "", "peta_segar");

if ($koneksi->connect_error) {
  die("Koneksi gagal: " . $koneksi->connect_error);
}

$sql = "SELECT id, nama_stall, kategori, deskripsi, latitude, longitude, photo_stand, photo_menu FROM stall_st";
$result = $koneksi->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
  // Tambahkan path absolut agar Leaflet bisa akses
  $row['photo_stand'] = 'img/' . basename($row['photo_stand']);
  $row['photo_menu'] = 'img/' . basename($row['photo_menu']);
  $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode($data);
?>
