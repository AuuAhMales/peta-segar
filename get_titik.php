<?php
header('Content-Type: application/json; charset=utf-8');

$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = ''; // ubah jika pakai password MySQL
$DB_NAME = 'peta_segar';

$mysqli = @new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
    echo json_encode([
        ["name_stand"=>"Demo Es Teh","latitude"=>-0.9005,"longitude"=>119.8695,"category"=>"Es Teh","photo_stand"=>""],
        ["name_stand"=>"Demo Kopi","latitude"=>-0.8985,"longitude"=>119.8720,"category"=>"Kopi","photo_stand"=>""]
    ], JSON_UNESCAPED_UNICODE);
    exit;
}
$mysqli->set_charset("utf8mb4");

// coba table umum
$tables = ['stall_st','stalls','titik','points','stands','stall'];
$found = null;
foreach($tables as $t){
    $res = $mysqli->query("SHOW TABLES LIKE '{$t}'");
    if($res && $res->num_rows>0){ $found = $t; break; }
}

if(!$found){
    echo json_encode([["name_stand"=>"Demo Es Teh","latitude"=>-0.9005,"longitude"=>119.8695,"category"=>"Es Teh","photo_stand"=>""]], JSON_UNESCAPED_UNICODE);
    exit;
}

$sql = "SELECT * FROM `{$found}` LIMIT 5000";
$result = $mysqli->query($sql);
$out = [];
if($result){
    while($r = $result->fetch_assoc()){
        // normalisasi kolom
        if(isset($r['lat'])) $r['latitude'] = $r['lat'];
        if(isset($r['lng'])) $r['longitude'] = $r['lng'];
        if(isset($r['lon'])) $r['longitude'] = $r['lon'];
        if(isset($r['name'])) $r['name_stand'] = $r['name'];
        if(isset($r['nama'])) $r['name_stand'] = $r['nama'];
        // photo normalization: possible column names
        if(isset($r['foto_stand'])) $r['photo_stand'] = $r['foto_stand'];
        if(isset($r['photo_stand'])) $r['photo_stand'] = $r['photo_stand'];
        if(isset($r['photo_menu'])) $r['photo_menu'] = $r['photo_menu'];
        if(isset($r['foto_menu'])) $r['photo_menu'] = $r['foto_menu'];
        $out[] = $r;
    }
}

echo json_encode($out, JSON_UNESCAPED_UNICODE);
$mysqli->close();
