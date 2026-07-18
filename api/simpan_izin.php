<?php
include 'koneksi.php';

$mahasiswa   = $_POST['mahasiswa_id'];
$tanggal    = $_POST['tanggal'];
$status     = $_POST['status'];
$keterangan = $_POST['keterangan'];

// Cek apakah sudah ada absensi pada tanggal tersebut
$cek = mysqli_query($conn,"
SELECT id
FROM absensi
WHERE mahasiswa_id='$mahasiswa'
AND tanggal='$tanggal'
");

if(mysqli_num_rows($cek)>0){

    echo "<script>
    alert('Mahasiswa sudah memiliki data absensi pada tanggal tersebut');
    history.back();
    </script>";

    exit;
}

mysqli_query($conn,"
INSERT INTO absensi
(
    mahasiswa_id,
    tanggal,
    jam_masuk,
    jam_keluar,
    status,
    keterangan,
    liveness_status
)
VALUES
(
    '$mahasiswa',
    '$tanggal',
    NULL,
    NULL,
    '$status',
    '$keterangan',
    '-'
)
");

echo "<script>
alert('Data berhasil disimpan');
location='izin_cuti.php';
</script>";
?>