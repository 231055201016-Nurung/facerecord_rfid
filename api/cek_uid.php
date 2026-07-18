<?php
header("Content-Type: application/json");

include "koneksi.php";

if (!isset($_POST['uid'])) {
    echo json_encode([
        "status" => "gagal",
        "pesan" => "UID tidak dikirim"
    ]);
    exit;
}

$uid = trim($_POST['uid']);

$query = mysqli_query($conn,"
SELECT id,nama,rfid_uid
FROM mahasiswa
WHERE rfid_uid='$uid'
LIMIT 1
");

if(mysqli_num_rows($query)>0){

    $data = mysqli_fetch_assoc($query);

    echo json_encode([
        "status"=>"ok",
        "id"=>$data["id"],
        "nama"=>$data["nama"],
        "uid"=>$data["rfid_uid"]
    ]);

}else{

    echo json_encode([
        "status"=>"gagal",
        "pesan"=>"UID tidak ditemukan"
    ]);

}