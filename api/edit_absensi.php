<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("location:login.php");
    exit;
}

include 'koneksi.php';

// 1. JIKA TOMBOL SIMPAN DIKLIK
if(isset($_POST['simpan_perubahan'])){
    $id_absensi = (int)$_POST['id_absensi'];
    $jam_masuk = mysqli_real_escape_string($conn, $_POST['jam_masuk']);
    $jam_keluar = mysqli_real_escape_string($conn, $_POST['jam_keluar']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    // Update data absensi di database
    $query_update = mysqli_query($conn, "
        UPDATE absensi 
        SET jam_masuk = '$jam_masuk', 
            jam_keluar = " . ($jam_keluar == '' ? "NULL" : "'$jam_keluar'") . ", 
            status = '$status'
        WHERE id = '$id_absensi'
    ");

    if($query_update){
        echo "<script>alert('Data absensi berhasil dikoreksi secara manual!'); window.location='dashboard.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data: " . mysqli_error($conn) . "');</script>";
    }
}

// 2. AMBIL DATA AWAL UNTUK FORM EDIT
if(isset($_GET['id'])){
    $id_absensi = (int)$_GET['id'];
    $q = mysqli_query($conn, "
        SELECT a.*, k.nama, k.nim 
        FROM absensi a 
        JOIN mahasiswa k ON a.mahasiswa_id = k.id 
        WHERE a.id = '$id_absensi'
    ");
    $data = mysqli_fetch_assoc($q);
    
    if(!$data){
        die("Data absensi tidak ditemukan.");
    }
} else {
    header("location:dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Koreksi Absensi Manual</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow" style="max-width: 600px; margin: auto;">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">⚙️ Koreksi Absensi Manual (Kondisi Darurat)</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-3">
                    <tr><td><strong>Nama Mahasiswa</strong></td><td>: <?= htmlspecialchars($data['nama']) ?></td></tr>
                    <tr><td><strong>NIM</strong></td><td>: <?= htmlspecialchars($data['nim']) ?></td></tr>
                    <tr><td><strong>Tanggal Absen</strong></td><td>: <?= $data['tanggal'] ?></td></tr>
                </table>

                <form method="POST" action="">
                    <input type="hidden" name="id_absensi" value="<?= $data['id'] ?>">

                    <div class="mb-3">
                        <label class="form-label">Jam Masuk (Check-In)</label>
                        <input type="time" name="jam_masuk" class="form-control" value="<?= $data['jam_masuk'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jam Keluar (Check-Out)</label>
                        <input type="time" name="jam_keluar" class="form-control" value="<?= $data['jam_keluar'] ?>">
                        <small class="text-muted">*Kosongkan jika belum absen pulang</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status Kehadiran</label>
                        <select name="status" class="form-select" required>
                            <option value="Hadir" <?= $data['status'] == 'Hadir' ? 'selected' : '' ?>>Hadir</option>
                            <option value="Terlambat" <?= $data['status'] == 'Terlambat' ? 'selected' : '' ?>>Terlambat</option>
                            <option value="Izin" <?= $data['status'] == 'Izin' ? 'selected' : '' ?>>Izin</option>
                            <option value="Sakit" <?= $data['status'] == 'Sakit' ? 'selected' : '' ?>>Sakit</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
                        <button type="submit" name="simpan_perubahan" class="btn btn-success">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>