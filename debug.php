<?php
// debug_images.php
include 'koneksi.php';
header('Content-Type: text/html; charset=utf-8');

function http_status($url){
    $headers = @get_headers($url);
    if (!$headers) return 'NO RESPONSE';
    return $headers[0];
}

echo "<h2>Debug images — server-side check + HTTP check</h2>";
echo "<p>Pastikan URL base: <b>http://localhost/peta_segar/</b></p>";
echo "<table border=1 cellpadding=6 cellspacing=0 style='border-collapse:collapse'>";
echo "<tr style='background:#eee'><th>ID</th><th>DB photo_stand</th><th>exists (server)</th><th>HTTP status</th><th>Preview</th></tr>";

$res = mysqli_query($koneksi, "SELECT id, photo_stand, photo_menu FROM titik ORDER BY id");
$base = (isset($_SERVER['HTTP_HOST']) ? "http://".$_SERVER['HTTP_HOST'] : "http://localhost") . dirname($_SERVER['SCRIPT_NAME']) . '/';
$base = rtrim($base, '/') . '/';

while ($r = mysqli_fetch_assoc($res)) {
    $id = $r['id'];
    $stand = $r['photo_stand'];
    $menu  = $r['photo_menu'];

    // choose to test stand first
    $path = $stand ?: $menu ?: '';
    $path = trim($path);
    $server_path = __DIR__ . '/' . $path;
    $exists = file_exists($server_path) ? 'YES' : 'NO';
    $http = $path ? http_status($base . $path) : '-';

    $preview = '';
    if ($exists) {
        $preview = "<img src='".htmlspecialchars($base . $path)."' style='max-width:160px; height:auto; border:1px solid #ccc' />";
    } else if ($path) {
        $preview = "Try open <a href='".htmlspecialchars($base . $path)."' target='_blank'>".$base.$path."</a>";
    } else $preview = '-';

    echo "<tr>";
    echo "<td>{$id}</td>";
    echo "<td style='font-family:monospace'>{$path}</td>";
    echo "<td style='background:".($exists==='YES'?'#d4ffd4':'#ffd6d6')."'>{$exists}</td>";
    echo "<td style='font-family:monospace'>{$http}</td>";
    echo "<td>{$preview}</td>";
    echo "</tr>";
}

echo "</table>";
echo "<p>Jika server-side = NO tapi file memang ada di explorer, periksa: (1) path persis (spasi/ekstensi), (2) hak akses, (3) apakah file ada di folder lain seperti img\\photo_stand (bukan img root).</p>";
?>
