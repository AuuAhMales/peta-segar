<?php
session_start();
include __DIR__ . '/../koneksi.php';
if (empty($_SESSION['admin_logged'])) {
  header('Location: login.php');
  exit;
}
$res = mysqli_query($koneksi, "SELECT * FROM titik ORDER BY id DESC");
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Dashboard Admin - Peta Segar</title>
  <style>
    body{font-family:Poppins,Arial;background:#0b1413;color:#eaf5f2;margin:0;padding:20px;}
    h2{color:#00bfa6;}
    table{width:100%;border-collapse:collapse;background:#0e1f1d;margin-top:20px;color:#fff;}
    th,td{padding:10px;border:1px solid #0f766e;text-align:left;}
    th{background:#0f766e;color:#fff;}
    tr:nth-child(even){background:#102522;}
    a.btn{background:#0f766e;color:#fff;padding:6px 10px;border-radius:6px;text-decoration:none;margin-right:5px;}
    a.btn-del{background:#dc2626;}
    .top{display:flex;justify-content:space-between;align-items:center;}
    form.add-form{background:#0e1f1d;padding:15px;border-radius:8px;margin-top:20px;box-shadow:0 0 10px rgba(0,0,0,0.3);}
    input,select{padding:8px;width:100%;margin-bottom:10px;border:1px solid #1b3d39;background:#182725;color:#fff;border-radius:6px;}
    button{background:#0f766e;color:#fff;padding:8px 12px;border:0;border-radius:6px;cursor:pointer;}
    button:hover{background:#15a39b;}
  </style>
</head>
<body>
  <div class="top">
    <h2>Dashboard Admin</h2>
    <a class="btn" href="logout.php">Logout</a>
  </div>

  <form class="add-form" action="api_add.php" method="post" enctype="multipart/form-data">
    <h3>Tambah Stand Baru</h3>
    <input type="text" name="name_stand" placeholder="Nama Stand" required>
    <input type="text" name="category" placeholder="Kategori (Es Teh, Kopi, dll)" required>
    <input type="text" name="phone" placeholder="Nomor HP">
    <input type="text" name="latitude" placeholder="Latitude" required>
    <input type="text" name="longitude" placeholder="Longitude" required>
    <label>Foto Stand:</label><input type="file" name="photo_stand" accept="image/*">
    <button type="submit">Tambah</button>
  </form>

  <table>
    <thead><tr><th>ID</th><th>Nama Stand</th><th>Kategori</th><th>Telepon</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php while($r=mysqli_fetch_assoc($res)): ?>
      <tr>
        <td><?= (int)$r['id'] ?></td>
        <td><?= htmlspecialchars($r['name_stand']) ?></td>
        <td><?= htmlspecialchars($r['category']) ?></td>
        <td><?= htmlspecialchars($r['phone']) ?></td>
        <td>
          <a href="api_edit.php?id=<?= $r['id'] ?>" class="btn">Edit</a>
          <a href="api_delete.php?id=<?= $r['id'] ?>" class="btn btn-del">Hapus</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <script>
  document.querySelectorAll('.btn-del').forEach(btn=>{
    btn.addEventListener('click',e=>{
      e.preventDefault();
      if(confirm('Yakin ingin menghapus data ini?')) fetch(btn.href).then(()=>location.reload());
    });
  });
  </script>
</body>
</html>
