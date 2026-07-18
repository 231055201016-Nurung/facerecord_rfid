<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("location:login.php");
    exit;
}

include 'koneksi.php';
$pesan = "";

// 1. PROSES SIMPAN DATA (Jika tombol Simpan ditekan)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan_perizinan'])) {
    $mahasiswa_id = $_POST['mahasiswa_id'];
    $tanggal     = $_POST['tanggal'];
    $status      = $_POST['status'];
    $keterangan  = mysqli_real_escape_string($conn, $_POST['keterangan']);

    // Cek apakah hari itu sudah ada datanya
    $cek = mysqli_query($conn, "SELECT * FROM absensi WHERE mahasiswa_id = '$mahasiswa_id' AND tanggal = '$tanggal'");
    
    if (mysqli_num_rows($cek) > 0) {
        $query = "UPDATE absensi SET status = '$status', keterangan = '$keterangan' WHERE mahasiswa_id = '$mahasiswa_id' AND tanggal = '$tanggal'";
    } else {
        $query = "INSERT INTO absensi (mahasiswa_id, tanggal, status, keterangan) VALUES ('$mahasiswa_id', '$tanggal', '$status', '$keterangan')";
    }

    if (mysqli_query($conn, $query)) {
        $pesan = "<div class='mb-6 p-4 rounded-xl border border-emerald-500/20 bg-emerald-500/10 text-emerald-400 flex items-center gap-3 shadow-lg'>
                    <i class='fa-solid fa-circle-check text-lg'></i>
                    <div class='text-sm font-medium'>Data perizinan berhasil disimpan!</div>
                  </div>";
    } else {
        $pesan = "<div class='mb-6 p-4 rounded-xl border border-rose-500/20 bg-rose-500/10 text-rose-400 flex items-center gap-3 shadow-lg'>
                    <i class='fa-solid fa-circle-xmark text-lg'></i>
                    <div class='text-sm font-medium'>Gagal menyimpan: " . mysqli_error($conn) . "</div>
                  </div>";
    }
}

// 2. PROSES HAPUS DATA (Jika tombol Hapus ditekan)
if (isset($_GET['hapus_id'])) {
    $id_absensi = $_GET['hapus_id'];
    mysqli_query($conn, "DELETE FROM absensi WHERE id = '$id_absensi'");
    header("Location: kelola_perizinan.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Perizinan - Face Attend</title>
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
        /* Custom scrollbar untuk tabel */
        .custom-scrollbar::-webkit-scrollbar {
            height: 6px;
            width: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.02);
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.2);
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
                <a href="mahasiswa.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all duration-200">
                    <i class="fa-solid fa-users w-5 text-center"></i> Mahasiswa
                </a>
                <a href="data_wajah.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all duration-200">
                    <i class="fa-solid fa-face-smile w-5 text-center"></i> Data Wajah
                </a>
                <a href="kelola_perizinan.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-white bg-blue-600 shadow-lg shadow-blue-600/20 font-medium transition-all duration-200">
                    <i class="fa-solid fa-envelope-open-text w-5 text-center"></i> Kelola Perizinan
                </a>
                <a href="laporan.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all duration-200">
                    <i class="fa-solid fa-file-invoice w-5 text-center"></i> Laporan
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
        
        <div class="mb-8">
            <h1 class="text-2xl md:text-3xl font-bold tracking-tight flex items-center gap-3">
                <i class="fa-solid fa-envelope-open-text text-blue-500 text-2xl"></i> Pengolahan Izin, Sakit & Alpha
            </h1>
            <p class="text-sm text-gray-400 mt-1">Manajemen pencatatan manual kehadiran alternatif mahasiswa untuk keperluan administrasi kelas.</p>
        </div>

        <?= $pesan; ?>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            
            <div class="lg:col-span-4 glass-card rounded-2xl p-6 shadow-xl">
                <h5 class="text-base font-semibold mb-5 text-blue-300 flex items-center gap-2">
                    <i class="fa-solid fa-pen-to-square text-sm"></i> Form Input Perizinan
                </h5>
                
                <form action="" method="POST" class="space-y-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Mahasiswa</label>
                        <select name="mahasiswa_id" class="w-full bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500 transition-colors" required>
                            <option value="" class="bg-[#0f172a]">Pilih Mahasiswa</option>
                            <?php
                            $mahasiswa = mysqli_query($conn, "SELECT * FROM mahasiswa ORDER BY nama");
                            while($k = mysqli_fetch_assoc($mahasiswa)){
                                echo "<option value='".$k['id']."' class='bg-[#0f172a]'>".$k['nama']."</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Tanggal</label>
                        <input type="date" name="tanggal" class="w-full bg-white/5 border border-white/10 rounded-xl px-3 py-1.5 text-sm text-white focus:outline-none focus:border-blue-500 transition-colors" value="<?= date('Y-m-d') ?>" required>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Jenis Status</label>
                        <select name="status" class="w-full bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500 transition-colors">
                            <option value="Izin" class="bg-[#0f172a]">Izin</option>
                            <option value="Sakit" class="bg-[#0f172a]">Sakit</option>
                            <option value="Alpha" class="bg-[#0f172a]">Alpha</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Keterangan Alasan</label>
                        <textarea name="keterangan" class="w-full bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500 transition-colors" rows="3" placeholder="Tulis alasan perizinan..."></textarea>
                    </div>

                    <button type="submit" name="simpan_perizinan" class="w-full bg-emerald-600 hover:bg-emerald-500 active:bg-emerald-700 text-white font-semibold text-sm px-4 py-2.5 rounded-xl transition-all duration-200 shadow-md shadow-emerald-600/10 mt-2">
                        <i class="fa-solid fa-floppy-disk mr-1.5"></i> Simpan Data
                    </button>
                </form>
            </div>

            <div class="lg:col-span-8 glass-card rounded-2xl shadow-xl overflow-hidden">
                <div class="p-6 border-b border-white/5 bg-white/[0.01]">
                    <h5 class="text-base font-semibold text-gray-200 flex items-center gap-2">
                        <i class="fa-solid fa-clock-rotate-left text-blue-400 text-sm"></i> Riwayat & Laporan Perizinan
                    </h5>
                </div>

                <div class="overflow-x-auto custom-scrollbar">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-white/[0.02] border-b border-white/5 text-xs font-semibold uppercase tracking-wider text-gray-400">
                                <th class="py-4 px-6 text-center w-16">No</th>
                                <th class="py-4 px-6">Tanggal</th>
                                <th class="py-4 px-6">Nama</th>
                                <th class="py-4 px-6 text-center w-28">Status</th>
                                <th class="py-4 px-6">Keterangan</th>
                                <th class="py-4 px-6 text-center w-20">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5 text-sm text-gray-300">
                            <?php
                            $no = 1;
                            $query = mysqli_query($conn, "
                                SELECT a.id, a.tanggal, a.status, a.keterangan, k.nama 
                                FROM absensi a 
                                JOIN mahasiswa k ON a.mahasiswa_id = k.id 
                                WHERE a.status IN ('Izin', 'Sakit', 'Alpha')
                                ORDER BY a.tanggal DESC
                            ");

                            if(mysqli_num_rows($query) > 0){
                                while($row = mysqli_fetch_assoc($query)){
                                    // Normalisasi string status
                                    $db_status = trim(strtolower($row['status']));
                                    
                                    if ($db_status == 'sakit') {
                                        $badge = 'text-amber-400 bg-amber-500/10 border border-amber-500/20';
                                        $icon  = 'fa-circle-plus';
                                    } elseif ($db_status == 'alpha') {
                                        $badge = 'text-rose-400 bg-rose-500/10 border border-rose-500/20';
                                        $icon  = 'fa-circle-xmark';
                                    } else {
                                        $badge = 'text-cyan-400 bg-cyan-500/10 border border-cyan-500/20';
                                        $icon  = 'fa-circle-info';
                                    }
                            ?>
                                <tr class="hover:bg-white/[0.02] transition-colors duration-150">
                                    <td class="py-4 px-6 text-center font-medium text-gray-400"><?= $no++ ?></td>
                                    
                                    <td class="py-4 px-6 text-gray-300 font-mono text-xs tracking-wide">
                                        <?= date('d/m/Y', strtotime($row['tanggal'])) ?>
                                    </td>
                                    
                                    <td class="py-4 px-6 font-semibold text-white"><?= htmlspecialchars($row['nama']) ?></td>
                                    
                                    <td class="py-4 px-6 text-center">
                                        <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-0.5 rounded-full <?= $badge ?>">
                                            <i class="fa-solid <?= $icon ?> text-[10px]"></i> <?= htmlspecialchars($row['status']) ?>
                                        </span>
                                    </td>
                                    
                                    <td class="py-4 px-6 text-gray-400 max-w-xs truncate" title="<?= htmlspecialchars($row['keterangan']) ?>">
                                        <?= htmlspecialchars($row['keterangan']) ?>
                                    </td>
                                    
                                    <td class="py-4 px-6 text-center">
                                        <a href="kelola_perizinan.php?hapus_id=<?= $row['id'] ?>" onclick="return confirm('Hapus izin ini?')" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-rose-500/10 hover:bg-rose-500 text-rose-400 hover:text-white border border-rose-500/20 transition-all duration-200">
                                            <i class="fa-solid fa-trash-can text-xs"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php 
                                } 
                            } else { 
                            ?>
                                <tr>
                                    <td colspan="6" class="text-center py-12 text-gray-500">
                                        <div class="flex flex-col items-center justify-center gap-2">
                                            <i class="fa-solid fa-folder-open text-3xl opacity-30"></i>
                                            <p class="text-sm">Belum ada catatan data perizinan.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

</body>
</html>