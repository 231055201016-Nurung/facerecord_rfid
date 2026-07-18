<?php
include 'koneksi.php';

// 1. Amankan parameter ID dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    echo "
    <script>
    alert('ID tidak valid!');
    window.location='mahasiswa.php';
    </script>
    ";
    exit;
}

// 2. Ambil data nama foto sebelum data dihapus dari database
$q = mysqli_query($conn, "
    SELECT foto 
    FROM mahasiswa
    WHERE id='$id'
");

$data = mysqli_fetch_assoc($q);

if ($data) {
    // 3. Hapus data descriptor wajah yang berelasi dengan mahasiswa ini terlebih dahulu
    mysqli_query($conn, "
        DELETE FROM descriptor_wajah
        WHERE mahasiswa_id='$id'
    ");

    // 4. Hapus berkas foto fisik dari folder uploads jika ada
    if (!empty($data['foto'])) {
        $file = "uploads/wajah/" . $data['foto'];
        if (file_exists($file)) {
            unlink($file);
        }
    }

    // 5. Hapus data utama mahasiswa dari tabel mahasiswa
    mysqli_query($conn, "
        DELETE FROM mahasiswa
        WHERE id='$id'
    ");
}

echo "
<script>
alert('Data mahasiswa berhasil dihapus');
window.location='mahasiswa.php';
</script>
";
?>