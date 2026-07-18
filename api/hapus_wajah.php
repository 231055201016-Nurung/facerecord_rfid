<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan.");
}

$id = (int)$_GET['id'];

/*
=====================================
Ambil nama foto lama
=====================================
*/

$query = mysqli_query($conn, "
SELECT foto
FROM mahasiswa
WHERE id='$id'
");

if(mysqli_num_rows($query)==0){
    die("Data tidak ditemukan.");
}

$data = mysqli_fetch_assoc($query);

/*
=====================================
Hapus file foto
=====================================
*/

if(!empty($data['foto'])){

    $file = "uploads/wajah/".$data['foto'];

    if(file_exists($file)){
        unlink($file);
    }

}

/*
=====================================
Kosongkan foto pada tabel mahasiswa
=====================================
*/

/* Hapus descriptor terlebih dahulu */
mysqli_query($conn,"
DELETE FROM descriptor_wajah
WHERE mahasiswa_id='$id'
");

/* Hapus data mahasiswa */
mysqli_query($conn,"
DELETE FROM mahasiswa
WHERE id='$id'
");

echo "<script>
alert('Data mahasiswa berhasil dihapus.');
location='data_wajah.php';
</script>";