<?php
session_start();

// Proteksi halaman admin
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

// 1. Amankan parameter ID dari URL dengan typecasting (int)
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    echo "<script>alert('ID Mahasiswa tidak valid!'); window.location='mahasiswa.php';</script>";
    exit;
}

// 2. Ambil data mahasiswa berdasarkan ID
$q = mysqli_query($conn, "
    SELECT *
    FROM mahasiswa
    WHERE id='$id'
");

$data = mysqli_fetch_assoc($q);

if (!$data) {
    echo "<script>alert('Data mahasiswa tidak ditemukan!'); window.location='mahasiswa.php';</script>";
    exit;
}

// 3. Proses Update Data
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $nim = mysqli_real_escape_string($conn, $_POST['nim']);
    $prodi = mysqli_real_escape_string($conn, $_POST['prodi']);
    $kelas = mysqli_real_escape_string($conn, $_POST['kelas']);
    $rfid_uid = mysqli_real_escape_string($conn, $_POST['rfid_uid']);

    // Update semua informasi data mahasiswa
    mysqli_query($conn, "
        UPDATE mahasiswa
        SET nama='$nama', nim='$nim', prodi='$prodi', kelas='$kelas', rfid_uid='$rfid_uid'
        WHERE id='$id'
    ");

    echo "
    <script>
    alert('Data berhasil diperbarui');
    window.location='mahasiswa.php';
    </script>
    ";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa - Face Attend</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #091e42 0%, #112240 100%);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
    </style>
</head>
<body class="min-h-screen text-slate-100 flex">

    <div class="fixed w-64 h-screen bg-[#07142b] border-r border-white/5 p-5 flex flex-col justify-between hidden md:flex">
        <div class="space-y-6">
            <div class="flex items-center gap-3 px-2 py-3">
                <div class="w-9 h-9 bg-blue-600 rounded-lg flex items-center justify-center shadow-lg shadow-blue-600/30">
                    <i class="fa-solid fa-camera text-white text-sm"></i>
                </div>
                <span class="text-lg font-bold tracking-wider bg-gradient-to-r from-white to-blue-200 bg-clip-text text-transparent">Face Attend</span>
            </div>
            
            <hr class="border-white/5">

            <nav class="space-y-1">
                <a href="dashboard.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all duration-200">
                    <i class="fa-solid fa-chart-pie w-5 text-center"></i> Dashboard
                </a>
                <a href="mahasiswa.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-white bg-blue-600 shadow-lg shadow-blue-600/20 font-medium transition-all duration-200">
                    <i class="fa-solid fa-users w-5 text-center"></i> Mahasiswa
                </a>
                <a href="data_wajah.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all duration-200">
                    <i class="fa-solid fa-face-smile w-5 text-center"></i> Data Wajah
                </a>
                <a href="laporan.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all duration-200">
                    <i class="fa-solid fa-file-invoice w-5 text-center"></i> Laporan
                </a>
                <a href="kelola_perizinan.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all duration-200">
                    <i class="fa-solid fa-envelope-open-text w-5 text-center"></i> Kelola Perizinan
                </a>
                <a href="pengaturan_jam.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all duration-200">
                    <i class="fa-solid fa-clock w-5 text-center"></i> Jam Kerja
                </a>
            </nav>
        </div>

        <div>
            <hr class="border-white/5 mb-4">
            <a href="logout.php" onclick="return confirm('Yakin ingin logout?')" class="flex items-center gap-3 px-4 py-3 rounded-xl text-rose-400 hover:bg-rose-500/10 hover:text-rose-300 transition-all duration-200 font-medium">
                <i class="fa-solid fa-right-from-bracket w-5 text-center"></i> Logout
            </a>
        </div>
    </div>

    <div class="flex-1 md:ml-64 p-6 lg:p-10 transition-all duration-300 w-full overflow-hidden">
        
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold tracking-tight flex items-center gap-3">
                    <i class="fa-solid fa-user-pen text-blue-500 text-2xl"></i> Edit Data Mahasiswa
                </h1>
                <p class="text-sm text-gray-400 mt-1">Perbarui informasi profil dan identitas kartu RFID milik mahasiswa.</p>
            </div>
            <div>
                <a href="mahasiswa.php" class="inline-flex items-center gap-2 bg-white/5 hover:bg-white/10 active:bg-white/20 text-gray-300 font-medium px-4 py-2 rounded-xl transition-all border border-white/10 text-sm">
                    <i class="fa-solid fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

        <div class="max-w-3xl glass-card rounded-2xl shadow-2xl p-6 md:p-8">
            <form method="POST" class="space-y-6">
                
                <div>
                    <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Nama Lengkap</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-500">
                            <i class="fa-solid fa-user"></i>
                        </span>
                        <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" class="w-full bg-white/[0.03] border border-white/10 rounded-xl pl-11 pr-4 py-3 text-white focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all font-medium" required>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Nomor Induk Mahasiswa (NIM)</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-500">
                                <i class="fa-solid fa-id-card"></i>
                            </span>
                            <input type="text" name="nim" value="<?= htmlspecialchars($data['nim']) ?>" class="w-full bg-white/[0.03] border border-white/10 rounded-xl pl-11 pr-4 py-3 text-white font-mono tracking-wide focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all" required>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">UID RFID Kartu</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-500">
                                <i class="fa-solid fa-rss"></i>
                            </span>
                            <input type="text" name="rfid_uid" value="<?= htmlspecialchars($data['rfid_uid']) ?>" placeholder="Tempel kartu pada scanner..." class="w-full bg-white/[0.03] border border-white/10 rounded-xl pl-11 pr-4 py-3 text-blue-400 font-mono tracking-wider focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Program Studi</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-500">
                                <i class="fa-solid fa-graduation-cap"></i>
                            </span>
                            <input type="text" name="prodi" value="<?= htmlspecialchars($data['prodi']) ?>" class="w-full bg-white/[0.03] border border-white/10 rounded-xl pl-11 pr-4 py-3 text-white focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all" required>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Kelas</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-500">
                                <i class="fa-solid fa-door-open"></i>
                            </span>
                            <input type="text" name="kelas" value="<?= htmlspecialchars($data['kelas']) ?>" class="w-full bg-white/[0.03] border border-white/10 rounded-xl pl-11 pr-4 py-3 text-white focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all" required>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-white/5">
                    <button type="submit" name="update" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-500 active:bg-blue-700 text-white font-bold px-6 py-3 rounded-xl transition-all duration-300 shadow-lg shadow-blue-600/20 transform hover:-translate-y-0.5">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>

    </div>

</body>
</html>