<?php
session_start();
include "koneksi.php";

if (!isset($_POST['id'])) {
    die("Data tidak lengkap.");
}

$id = (int)$_POST['id'];

$image = $_POST['image'];
$descriptor = json_decode($_POST['descriptor'], true);

if (!$descriptor) {
    die("Descriptor gagal dibuat.");
}

/*
====================================
Simpan Foto Baru
====================================
*/

$image = str_replace('data:image/jpeg;base64,', '', $image);
$image = str_replace(' ', '+', $image);

$data = base64_decode($image);

$namaFile = time().".jpg";

file_put_contents("uploads/wajah/".$namaFile, $data);

/*
====================================
Hapus Foto Lama
====================================
*/

$q = mysqli_query($conn,"
SELECT foto
FROM mahasiswa
WHERE id='$id'
");

$old = mysqli_fetch_assoc($q);

if($old){

    $file="uploads/wajah/".$old['foto'];

    if(file_exists($file)){
        unlink($file);
    }

}

/*
====================================
Update Foto
====================================
*/

mysqli_query($conn,"
UPDATE mahasiswa
SET foto='$namaFile'
WHERE id='$id'
");

/*
====================================
Hapus Descriptor Lama
====================================
*/

mysqli_query($conn,"
DELETE FROM descriptor_wajah
WHERE mahasiswa_id='$id'
");

/*
====================================
Simpan Descriptor Baru
====================================
*/

foreach($descriptor as $d){

    $json = mysqli_real_escape_string(
        $conn,
        json_encode($d)
    );

    mysqli_query($conn,"
    INSERT INTO descriptor_wajah
    (mahasiswa_id, descriptor)
    VALUES
    ('$id','$json')
    ");

}

echo "<script>
alert('Descriptor berhasil diperbarui');
location='data_wajah.php';
</script>";
?>