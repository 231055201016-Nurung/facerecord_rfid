<?php
error_reporting(E_ALL);
ini_set('display_errors',1);

include 'koneksi.php';

$id = $_POST['id'];
$uid = trim($_POST['uid']);

// ====================================================================
// 1. KUNCI ZONA WAKTU (Tambahan wajib agar jam akurat sesuai waktu lokal)
// ====================================================================
date_default_timezone_set('Asia/Jakarta'); 

// =========================
// AMBIL PENGATURAN JAM KERJA
// =========================
$qJam = mysqli_query($conn, "
    SELECT *
    FROM pengaturan_jam
    WHERE id=1
");

$setting = mysqli_fetch_assoc($qJam);

if (!$setting) {
    echo "PENGATURAN_JAM_BELUM_ADA";
    exit;
}

$jamMasuk = $setting['jam_masuk'];
$batasTelat = $setting['batas_telat'];
$jamPulang = $setting['jam_pulang'];

// =========================
// DATA ABSENSI
// =========================
// 2. AMANKAN VARIABEL ID (Gunakan typecasting (int) untuk mencegah SQL Injection)
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$tanggal = date("Y-m-d");
$jam = date("H:i:s");

if ($id <= 0) {
    echo "ID_TIDAK_VALID";
    exit;
}
// =========================
// VALIDASI RFID
// =========================
$qMahasiswa = mysqli_query($conn, "
SELECT id, nama, rfid_uid
FROM mahasiswa
WHERE id='$id'
");

if(mysqli_num_rows($qMahasiswa)==0){
    echo "MAHASISWA_TIDAK_DITEMUKAN";
    exit;
}

$mhs = mysqli_fetch_assoc($qMahasiswa);

// jika UID mahasiswa sudah terdaftar
if(!empty($mhs['rfid_uid'])){

    if(trim($mhs['rfid_uid']) != trim($uid)){

        echo "RFID_SALAH";
        exit;

    }

}
// =========================
// CEK STATUS TERLAMBAT
// =========================
$status = ($jam <= $batasTelat) ? "Hadir" : "Terlambat";

// =========================
// CEK ABSENSI HARI INI
// =========================
// Menggunakan variabel $id yang sudah aman
$cek = mysqli_query($conn, "
    SELECT *
    FROM absensi
    WHERE mahasiswa_id='$id'
    AND tanggal='$tanggal'
");

// =========================
// BELUM ABSEN (CHECK IN)
// =========================
if (mysqli_num_rows($cek) == 0) {
    mysqli_query($conn, "
        INSERT INTO absensi(
            mahasiswa_id,
            tanggal,
            jam_masuk,
            status,
            liveness_status
        )
        VALUES(
            '$id',
            '$tanggal',
            '$jam',
            '$status',
            'Valid'
        )
    ");

    echo "CHECKIN";
    exit;
}

// =========================
// SUDAH ABSEN
// =========================
$data = mysqli_fetch_assoc($cek);

// Kalau belum checkout (Ditambahkan toleransi jika nilai default database berupa '00:00:00')
if ($data['jam_keluar'] == NULL || $data['jam_keluar'] == '00:00:00') {

    // Cek jam pulang dari database
    if ($jam < $jamPulang) {
        echo "BELUM_WAKTUNYA_PULANG";
        exit;
    }

    // Update jam keluar
    mysqli_query($conn, "
        UPDATE absensi
        SET jam_keluar='$jam'
        WHERE id='" . $data['id'] . "'
    ");

    echo "CHECKOUT";
    exit;
}

// Sudah check out
echo "SUDAH_PULANG";
?>