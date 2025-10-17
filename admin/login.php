<?php
// admin/login.php
session_start();
if (!empty($_SESSION['admin_logged'])) {
    header('Location: admin.php');
    exit;
}
$msg = '';
if (isset($_GET['err'])) $msg = 'Username / Password salah.';
if (isset($_GET['msg']) && $_GET['msg'] === 'loggedout') $msg = 'Anda berhasil logout.';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Login Admin - Peta Segar</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    :root {
      --bg: #0a1413;
      --card: #0e1f1d;
      --text: #f6faf8;
      --brand: #0f766e;
      --brand-light: #15a39b;
      --danger: #dc2626;
    }

    body {
      font-family: 'Poppins', Arial, sans-serif;
      background: var(--bg);
      color: var(--text);
      margin: 0;
      padding: 28px;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
    }

    .box {
      width: 100%;
      max-width: 420px;
      background: var(--card);
      border-radius: 14px;
      padding: 28px;
      box-shadow: 0 12px 30px rgba(0,0,0,0.4);
    }

    h2 {
      margin: 0 0 14px;
      color: var(--brand-light);
      text-align: center;
    }

    label {
      display: block;
      margin-top: 14px;
      font-size: 14px;
      color: #e7f5f2;
    }

    input {
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #1b3d39;
      background: #182725;
      color: #fff;
      margin-top: 6px;
      font-size: 14px;
    }

    input:focus {
      outline: none;
      border-color: var(--brand-light);
      box-shadow: 0 0 6px rgba(21,163,155,0.4);
    }

    button {
      width: 100%;
      margin-top: 20px;
      padding: 10px;
      border: 0;
      border-radius: 10px;
      background: var(--brand);
      color: #fff;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.25s ease;
    }

    button:hover {
      background: var(--brand-light);
    }

    .hint {
      font-size: 13px;
      color: #b8cbc8;
      margin-top: 16px;
      text-align: center;
    }

    .hint a {
      color: var(--brand-light);
      text-decoration: none;
    }

    .msg {
      margin-top: 12px;
      padding: 10px;
      border-radius: 8px;
      font-size: 14px;
      text-align: center;
    }

    .err {
      background: rgba(220,38,38,0.15);
      color: #ffb3b3;
      border: 1px solid rgba(220,38,38,0.3);
    }

    .ok {
      background: rgba(21,163,155,0.15);
      color: #9ef5e7;
      border: 1px solid rgba(21,163,155,0.3);
    }
  </style>
</head>
<body>
  <div class="box" role="main" aria-label="Login admin">
    <h2>Login Admin — Peta Segar</h2>

    <?php if($msg): ?>
      <div class="msg <?php echo isset($_GET['err']) ? 'err' : 'ok'; ?>">
        <?php echo htmlspecialchars($msg); ?>
      </div>
    <?php endif; ?>

    <form action="login_action.php" method="post" autocomplete="off">
      <label for="username">Username</label>
      <input id="username" name="username" type="text" required autofocus>

      <label for="password">Password</label>
      <input id="password" name="password" type="password" required>

      <button type="submit">Masuk ke Dashboard</button>
    </form>

    <p class="hint">Kembali ke <a href="../index.html">Halaman Utama</a></p>
  </div>
</body>
</html>
