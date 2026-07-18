<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";

/*
====================================
Filter Bulan & Tahun
====================================
*/
$bulan = isset($_GET['bulan']) ? (int)$_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? (int)$_GET['tahun'] : date('Y');
$filter = $_GET['filter'] ?? "bulanan";
$tanggal = $_GET['tanggal'] ?? date('Y-m-d');
$minggu = $_GET['minggu'] ?? date('W');
$mahasiswa = $_GET['mahasiswa'] ?? "";

/*
====================================
Ambil Data Mahasiswa
====================================
*/
$listMahasiswa = mysqli_query($conn, "
SELECT 
    id, 
    nama 
FROM mahasiswa 
ORDER BY nama ASC
");

/*
====================================
Ambil Data Absensi
====================================
*/
$where = "";

if ($filter == "harian") {
    $where = "DATE(a.tanggal)='$tanggal'";
} elseif ($filter == "mingguan") {
    $where = "WEEK(a.tanggal,1)='$minggu' AND YEAR(a.tanggal)='$tahun'";
} else {
    $where = "MONTH(a.tanggal)='$bulan' AND YEAR(a.tanggal)='$tahun'";
}

if ($mahasiswa != "") {
    $where .= " AND a.mahasiswa_id='$mahasiswa'";
}

// Menambahkan a.id AS id_absen agar aksi hapus/detail memiliki ID referensi yang jelas
$query = mysqli_query($conn, "
SELECT 
    a.id AS id_absen,
    a.tanggal, 
    a.jam_masuk, 
    a.jam_keluar, 
    a.status, 
    a.liveness_status, 
    k.nim, 
    k.nama 
FROM absensi a
JOIN mahasiswa k ON a.mahasiswa_id = k.id
WHERE $where
ORDER BY a.tanggal DESC, a.jam_masuk DESC
");

/* ===========================
   STATISTIK LAPORAN
=========================== */
// Total Hadir
$qHadir = mysqli_query($conn, "SELECT COUNT(*) AS total FROM absensi a WHERE $where");
$totalHadir = mysqli_fetch_assoc($qHadir)['total'];

// Total Terlambat
$qTerlambat = mysqli_query($conn, "SELECT COUNT(*) AS total FROM absensi a WHERE $where AND status='Terlambat'");
$totalTerlambat = mysqli_fetch_assoc($qTerlambat)['total'];

// Sudah Pulang
$qPulang = mysqli_query($conn, "SELECT COUNT(*) AS total FROM absensi a WHERE $where AND jam_keluar IS NOT NULL");
$totalPulang = mysqli_fetch_assoc($qPulang)['total'];

// Belum Pulang
$qBelumPulang = mysqli_query($conn, "SELECT COUNT(*) AS total FROM absensi a WHERE $where AND jam_keluar IS NULL");
$totalBelumPulang = mysqli_fetch_assoc($qBelumPulang)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Absensi - Face Attend</title>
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

    <!-- SIDEBAR -->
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
                <a href="laporan.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-white bg-blue-600 shadow-lg shadow-blue-600/20 font-medium transition-all duration-200">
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

    <!-- MAIN CONTENT -->
    <div class="flex-1 md:ml-64 p-6 lg:p-10 transition-all duration-300 w-full overflow-hidden">
        
        <div class="mb-8">
            <h1 class="text-2xl md:text-3xl font-bold tracking-tight flex items-center gap-3">
                <i class="fa-solid fa-file-invoice text-blue-500 text-2xl"></i> Laporan Absensi
            </h1>
            <p class="text-sm text-gray-400 mt-1">Pantau rekapan riwayat kehadiran, status ketepatan waktu, dan validitas liveness detection.</p>
        </div>

        <!-- FILTER -->
        <div class="glass-card rounded-2xl p-6 mb-6 shadow-xl">
            <h5 class="text-base font-semibold mb-4 text-blue-300 flex items-center gap-2">
                <i class="fa-solid fa-sliders text-sm"></i> Filter Laporan
            </h5>
            
            <form method="GET">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
                    <div class="lg:col-span-3">
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Jenis Laporan</label>
                        <select name="filter" class="w-full bg-[#0d1e3d] border border-white/10 rounded-xl px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500 transition-colors" onchange="this.form.submit()">
                            <option value="bulanan" <?= ($filter == "bulanan") ? "selected" : "" ?>>Bulanan</option>
                            <option value="mingguan" <?= ($filter == "mingguan") ? "selected" : "" ?>>Mingguan</option>
                            <option value="harian" <?= ($filter == "harian") ? "selected" : "" ?>>Harian</option>
                        </select>
                    </div>

                    <?php if ($filter != "harian") { ?>
                        <div class="lg:col-span-2">
                            <label class="block text-xs font-medium text-gray-400 mb-1.5">Bulan</label>
                            <select name="bulan" class="w-full bg-[#0d1e3d] border border-white/10 rounded-xl px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500 transition-colors">
                                <?php
                                $namaBulan = [
                                    1=>"Januari", 2=>"Februari", 3=>"Maret", 4=>"April", 5=>"Mei", 6=>"Juni",
                                    7=>"Juli", 8=>"Agustus", 9=>"September", 10=>"Oktober", 11=>"November", 12=>"Desember"
                                ];
                                foreach ($namaBulan as $angka => $nama) {
                                    $selected = ($angka == $bulan) ? "selected" : "";
                                    echo "<option value='$angka' $selected>$nama</option>";
                                }
                                ?>
                            </select>
                        </div>
                    <?php } ?>

                    <div class="lg:col-span-2">
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Tahun</label>
                        <select name="tahun" class="w-full bg-[#0d1e3d] border border-white/10 rounded-xl px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500 transition-colors">
                            <?php
                            for ($i = date("Y"); $i >= 2023; $i--) {
                                $selected = ($i == $tahun) ? "selected" : "";
                                echo "<option value='$i' $selected>$i</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="lg:col-span-3">
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Mahasiswa</label>
                        <select name="mahasiswa" class="w-full bg-[#0d1e3d] border border-white/10 rounded-xl px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500 transition-colors">
                            <option value="">Semua Mahasiswa</option>
                            <?php
                            mysqli_data_seek($listMahasiswa, 0);
                            while ($k = mysqli_fetch_assoc($listMahasiswa)) {
                                $selected = ($mahasiswa == $k['id']) ? "selected" : "";
                                echo "<option value='" . $k['id'] . "' $selected>" . htmlspecialchars($k['nama']) . "</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <?php if ($filter == "harian") { ?>
                        <div class="lg:col-span-2">
                            <label class="block text-xs font-medium text-gray-400 mb-1.5">Tanggal</label>
                            <input type="date" name="tanggal" class="w-full bg-[#0d1e3d] border border-white/10 rounded-xl px-3 py-1.5 text-sm text-white focus:outline-none focus:border-blue-500 transition-colors" value="<?= $tanggal ?>">
                        </div>
                    <?php } ?>

                    <?php if ($filter == "mingguan") { ?>
                        <div class="lg:col-span-2">
                            <label class="block text-xs font-medium text-gray-400 mb-1.5">Minggu ke-</label>
                            <input type="number" name="minggu" class="w-full bg-[#0d1e3d] border border-white/10 rounded-xl px-3 py-1.5 text-sm text-white focus:outline-none focus:border-blue-500 transition-colors" min="1" max="53" value="<?= $minggu ?>">
                        </div>
                    <?php } ?>

                    <div class="lg:col-span-2">
                        <button class="w-full bg-blue-600 hover:bg-blue-500 active:bg-blue-700 text-white font-medium text-sm px-4 py-2 rounded-xl transition-all duration-200 shadow-md shadow-blue-600/10" type="submit">
                            <i class="fa-solid fa-magnifying-glass text-xs mr-1"></i> Cari
                        </button>
                    </div>
                </div>
            </form>

            <hr class="border-white/5 my-5">

            <div class="flex flex-wrap gap-3">
                <a href="export_excel.php?filter=<?= $filter ?>&bulan=<?= $bulan ?>&tahun=<?= $tahun ?>&tanggal=<?= $tanggal ?>&minggu=<?= $minggu ?>&mahasiswa=<?= $mahasiswa ?>" class="inline-flex items-center gap-2 bg-emerald-600/10 hover:bg-emerald-600 text-emerald-400 hover:text-white font-medium text-xs px-4 py-2.5 rounded-full border border-emerald-500/20 transition-all duration-200">
                    <i class="fa-solid fa-file-excel"></i> Export Excel
                </a>
                <a href="export_pdf.php?filter=<?= $filter ?>&bulan=<?= $bulan ?>&tahun=<?= $tahun ?>&tanggal=<?= $tanggal ?>&minggu=<?= $minggu ?>&mahasiswa=<?= $mahasiswa ?>" class="inline-flex items-center gap-2 bg-rose-500/10 hover:bg-rose-500 text-rose-400 hover:text-white font-medium text-xs px-4 py-2.5 rounded-full border border-rose-500/20 transition-all duration-200">
                    <i class="fa-solid fa-file-pdf"></i> Export PDF
                </a>
            </div>
        </div>

        <!-- STATS CARDS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="glass-card rounded-2xl p-5 flex items-center justify-between border-l-4 border-l-emerald-500">
                <div>
                    <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">Total Hadir</p>
                    <h2 class="text-2xl font-bold text-white mt-1"><?= $totalHadir ?></h2>
                </div>
                <div class="w-10 h-10 bg-emerald-500/10 text-emerald-400 rounded-xl flex items-center justify-center">
                    <i class="fa-solid fa-calendar-check text-lg"></i>
                </div>
            </div>

            <div class="glass-card rounded-2xl p-5 flex items-center justify-between border-l-4 border-l-amber-500">
                <div>
                    <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">Terlambat</p>
                    <h2 class="text-2xl font-bold text-white mt-1"><?= $totalTerlambat ?></h2>
                </div>
                <div class="w-10 h-10 bg-amber-500/10 text-amber-400 rounded-xl flex items-center justify-center">
                    <i class="fa-solid fa-user-clock text-lg"></i>
                </div>
            </div>

            <div class="glass-card rounded-2xl p-5 flex items-center justify-between border-l-4 border-l-sky-500">
                <div>
                    <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">Sudah Pulang</p>
                    <h2 class="text-2xl font-bold text-white mt-1"><?= $totalPulang ?></h2>
                </div>
                <div class="w-10 h-10 bg-sky-500/10 text-sky-400 rounded-xl flex items-center justify-center">
                    <i class="fa-solid fa-door-open text-lg"></i>
                </div>
            </div>

            <div class="glass-card rounded-2xl p-5 flex items-center justify-between border-l-4 border-l-rose-500">
                <div>
                    <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">Belum Pulang</p>
                    <h2 class="text-2xl font-bold text-white mt-1"><?= $totalBelumPulang ?></h2>
                </div>
                <div class="w-10 h-10 bg-rose-500/10 text-rose-400 rounded-xl flex items-center justify-center">
                    <i class="fa-solid fa-user-slash text-lg"></i>
                </div>
            </div>
        </div>

        <!-- TABEL LAPORAN -->
        <div class="glass-card rounded-2xl shadow-2xl overflow-hidden">
            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-white/[0.02] border-b border-white/5 text-xs font-semibold uppercase tracking-wider text-gray-400">
                            <th class="py-4 px-6 text-center w-16">No</th>
                            <th class="py-4 px-6">Nama</th>
                            <th class="py-4 px-6">NIM</th>
                            <th class="py-4 px-6">Tanggal</th>
                            <th class="py-4 px-6 text-center">Jam Masuk</th>
                            <th class="py-4 px-6 text-center">Jam Keluar</th>
                            <th class="py-4 px-6 text-center">Status</th>
                            <th class="py-4 px-6 text-center">Liveness</th>
                            <th class="py-4 px-6 text-center w-24">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        <?php
                        if (mysqli_num_rows($query) > 0) {
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($query)) {
                                
                                // === LOGIKA BARU UNTUK BADGE STATUS ===
                                $dbStatus = trim($row['status'] ?? '');
                                
                                // Jika ada 'jam_masuk', berarti mahasiswa ini hadir
                                if (!empty($row['jam_masuk'])) {
                                    if (strtolower($dbStatus) == 'terlambat') {
                                        $statusText = "Hadir (Terlambat)";
                                        $statusClass = "bg-rose-500/10 text-rose-400 border border-rose-500/20";
                                    } else {
                                        $statusText = "Hadir";
                                        $statusClass = "bg-emerald-500/10 text-emerald-400 border border-emerald-500/20";
                                    }
                                } else {
                                    // Jika tidak ada 'jam_masuk' (Sakit, Izin, atau Alpha)
                                    $statusText = !empty($dbStatus) ? $dbStatus : "Alpha";
                                    
                                    if (strtolower($statusText) == 'sakit' || strtolower($statusText) == 'izin') {
                                        $statusClass = "bg-amber-500/10 text-amber-400 border border-amber-500/20";
                                    } else {
                                        $statusClass = "bg-rose-500/10 text-rose-400 border border-rose-500/20"; // Alpha
                                    }
                                }

                                // Formatting Badge Liveness
                                $livenessText = htmlspecialchars($row['liveness_status'] ?? 'Passed');
                                $livenessClass = "bg-[#1d4ed8]/10 text-blue-400 border border-blue-500/20";
                                if (strtolower($livenessText) == 'failed' || strtolower($livenessText) == 'fail') {
                                    $livenessClass = "bg-rose-500/10 text-rose-400 border border-rose-500/20";
                                }

                                // Formatting Jam Keluar
                                $jamKeluar = $row['jam_keluar'];
                                if (empty($jamKeluar) || $jamKeluar == '00:00:00') {
                                    $jamKeluarHTML = '<span class="text-amber-400/70 italic text-xs">Belum Pulang</span>';
                                } else {
                                    $jamKeluarHTML = '<span class="text-amber-400 font-medium">' . date('H:i:s', strtotime($jamKeluar)) . '</span>';
                                }
                        ?>
                                <tr class="hover:bg-white/[0.01] transition-colors duration-150 text-sm">
                                    <td class="py-4 px-6 text-center text-gray-400 font-medium"><?= $no++ ?></td>
                                    <td class="py-4 px-6 font-semibold text-white"><?= htmlspecialchars($row['nama']) ?></td>
                                    <td class="py-4 px-6 text-gray-300"><?= htmlspecialchars($row['nim']) ?></td>
                                    <td class="py-4 px-6 text-gray-300"><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
                                    <td class="py-4 px-6 text-center text-emerald-400 font-medium">
                                        <?= !empty($row['jam_masuk']) ? date('H:i:s', strtotime($row['jam_masuk'])) : '-' ?>
                                    </td>
                                    <td class="py-4 px-6 text-center">
                                        <?= $jamKeluarHTML ?>
                                    </td>
                                    <td class="py-4 px-6 text-center">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold <?= $statusClass ?>">
                                            <?= $statusText ?>
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 text-center">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold <?= $livenessClass ?>">
                                            <?= $livenessText ?>
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 text-center">
                                        <!-- Tombol Aksi Hapus -->
                                        <a href="hapus_absen.php?id=<?= $row['id_absen'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data absensi ini?')" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-rose-500/10 text-rose-400 hover:bg-rose-500 hover:text-white transition-all duration-200" title="Hapus Absen">
                                            <i class="fa-solid fa-trash text-xs"></i>
                                        </a>
                                    </td>
                                </tr>
                        <?php
                            }
                        } else {
                        ?>
                            <!-- Tampilan jika filter tidak menghasilkan data -->
                            <tr>
                                <td colspan="9" class="py-12 text-center text-gray-400">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <i class="fa-regular fa-folder-open text-3xl opacity-40 mb-2"></i>
                                        <p class="font-medium text-base">Tidak ada data absensi ditemukan</p>
                                        <p class="text-xs opacity-65">Silakan sesuaikan filter pencarian di atas.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</body>
</html>