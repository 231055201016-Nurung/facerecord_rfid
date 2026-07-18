<?php
session_start();

// 1. Keamanan: Pastikan hanya admin yang bisa mengakses proses hapus
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";

// 2. Periksa apakah parameter 'id' dikirim melalui URL
if (isset($_GET['id'])) {
    // Ambil ID dan paksa menjadi tipe data Integer (untuk mencegah SQL Injection)
    $id_absen = (int)$_GET['id'];

    // 3. Eksekusi query hapus
    // Catatan: Pastikan kolom Primary Key di tabel 'absensi' Anda memang bernama 'id'
    $query = "DELETE FROM absensi WHERE id = $id_absen";

    if (mysqli_query($conn, $query)) {
        // Jika berhasil, arahkan kembali ke laporan.php dengan parameter status sukses
        header("Location: laporan.php?status=sukses_hapus");
        exit;
    } else {
        // Jika gagal karena error database, tampilkan pesannya
        die("Gagal menghapus data: " . mysqli_error($conn));
    }
} else {
    // Jika file ini diakses langsung tanpa membawa ID, kembalikan ke laporan.php
    header("Location: laporan.php");
    exit;
}
?>