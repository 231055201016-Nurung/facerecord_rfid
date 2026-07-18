<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("location:login.php");
    exit;
}

include 'koneksi.php';

// Pastikan zona waktu sesuai agar tanggal tidak meleset dari database
date_default_timezone_set('Asia/Jakarta');
$today = date("Y-m-d");

// Total Mahasiswa
$q1 = mysqli_query($conn, "SELECT COUNT(*) total FROM mahasiswa");
$totalMahasiswa = mysqli_fetch_assoc($q1)['total'];

// Hadir hari ini (Semua yang melakukan absensi masuk & bukan izin/sakit/cuti/alpha)
$q2 = mysqli_query($conn,"
    SELECT COUNT(*) total
    FROM absensi
    WHERE tanggal='$today'
    AND status NOT IN ('Izin','Sakit','Cuti','Alpha')
");
$hadir = mysqli_fetch_assoc($q2)['total'];

// Terlambat
$q3 = mysqli_query($conn, "SELECT COUNT(*) total FROM absensi WHERE tanggal='$today' AND status='Terlambat'");
$terlambat = mysqli_fetch_assoc($q3)['total'];

// Izin
$qIzin = mysqli_query($conn, "SELECT COUNT(*) total FROM absensi WHERE tanggal='$today' AND status='Izin'");
$izin = mysqli_fetch_assoc($qIzin)['total'];

// Sakit
$qSakit = mysqli_query($conn, "SELECT COUNT(*) total FROM absensi WHERE tanggal='$today' AND status='Sakit'");
$sakit = mysqli_fetch_assoc($qSakit)['total'];

// Cuti
$qCuti = mysqli_query($conn, "SELECT COUNT(*) total FROM absensi WHERE tanggal='$today' AND status='Cuti'");
$cuti = mysqli_fetch_assoc($qCuti)['total'];

// Alpha (Mahasiswa yang tidak ada rekam absensinya sama sekali hari ini)
$qAlpha = mysqli_query($conn,"
    SELECT COUNT(*) total
    FROM mahasiswa
    WHERE id NOT IN (
        SELECT mahasiswa_id
        FROM absensi
        WHERE tanggal='$today'
    )
");
$alpha = mysqli_fetch_assoc($qAlpha)['total'];

// Sudah pulang
$q4 = mysqli_query($conn, "SELECT COUNT(*) total FROM absensi WHERE tanggal='$today' AND jam_keluar IS NOT NULL");
$pulang = mysqli_fetch_assoc($q4)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Face Attend</title>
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

    <div class="fixed w-64 h-screen bg-[#07142b] border-r border-white/5 p-5 flex flex-col justify-between hidden md:flex z-50">
        <div class="space-y-6">
            <div class="flex items-center gap-3 px-2 py-3">
                <div class="w-9 h-9 bg-blue-600 rounded-lg flex items-center justify-center shadow-lg shadow-blue-600/30">
                    <i class="fa-solid fa-camera text-white text-sm"></i>
                </div>
                <span class="text-lg font-bold tracking-wider bg-gradient-to-r from-white to-blue-200 bg-clip-text text-transparent">Face Attend</span>
            </div>
            
            <hr class="border-white/5">

            <nav class="space-y-1">
                <a href="dashboard.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-white bg-blue-600 shadow-lg shadow-blue-600/20 font-medium transition-all duration-200">
                    <i class="fa-solid fa-chart-pie w-5 text-center"></i> Dashboard
                </a>
                <a href="mahasiswa.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all duration-200">
                    <i class="fa-solid fa-users w-5 text-center"></i> Mahasiswa
                </a>
                <a href="data_wajah.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all duration-200">
                    <i class="fa-solid fa-face-smile w-5 text-center"></i> Data Wajah
                </a>
                <a href="kelola_perizinan.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all duration-200">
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
        
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 mb-8">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold tracking-tight">Dashboard Absensi</h1>
                <p class="text-sm text-gray-400 mt-1">
                    Selamat datang, <span class="text-blue-400 font-semibold"><?= isset($_SESSION['nama_admin']) ? htmlspecialchars($_SESSION['nama_admin']) : 'Admin'; ?></span> | Monitoring Kehadiran Mahasiswa
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="register.php" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-500 active:bg-emerald-700 text-white font-semibold text-sm px-4 py-2.5 rounded-xl transition-all duration-200 shadow-lg shadow-emerald-600/15">
                    <i class="fa-solid fa-user-plus text-xs"></i> Registrasi Mahasiswa
                </a>

                <a href="absen.php" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-500 active:bg-blue-700 text-white font-semibold text-sm px-4 py-2.5 rounded-xl transition-all duration-200 shadow-lg shadow-blue-600/15">
                    <i class="fa-solid fa-camera text-xs"></i> Absen Mahasiswa
                </a>

                <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-2 rounded-xl text-blue-400 bg-blue-500/10 border border-blue-500/20">
                    <i class="fa-solid fa-user-shield text-[10px]"></i> Admin
                </span>

                <div class="glass-card px-4 py-2 rounded-xl flex flex-col items-end min-w-[180px] shadow-md border border-white/5">
                    <span id="tanggal" class="text-[10px] text-gray-400 font-medium"></span>
                    <span id="jam" class="text-sm font-bold text-blue-400 tracking-wider"></span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 lg:gap-6 mb-8">
            <div class="glass-card p-5 rounded-2xl border-l-4 border-indigo-500 hover:scale-[1.02] hover:bg-white/[0.04] transition-all duration-200 flex items-center justify-between">
                <div>
                    <h6 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Total Mahasiswa</h6>
                    <h2 class="text-2xl lg:text-3xl font-extrabold text-white"><?= $totalMahasiswa ?></h2>
                </div>
                <div class="w-10 h-10 rounded-xl bg-indigo-500/10 flex items-center justify-center text-indigo-400">
                    <i class="fa-solid fa-graduation-cap text-lg"></i>
                </div>
            </div>

            <div class="glass-card p-5 rounded-2xl border-l-4 border-emerald-500 hover:scale-[1.02] hover:bg-white/[0.04] transition-all duration-200 flex items-center justify-between">
                <div>
                    <h6 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Hadir</h6>
                    <h2 class="text-2xl lg:text-3xl font-extrabold text-white"><?= $hadir ?></h2>
                </div>
                <div class="w-10 h-10 rounded-xl bg-emerald-500/10 flex items-center justify-center text-emerald-400">
                    <i class="fa-solid fa-circle-check text-lg"></i>
                </div>
            </div>

            <div class="glass-card p-5 rounded-2xl border-l-4 border-amber-500 hover:scale-[1.02] hover:bg-white/[0.04] transition-all duration-200 flex items-center justify-between">
                <div>
                    <h6 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Terlambat</h6>
                    <h2 class="text-2xl lg:text-3xl font-extrabold text-white"><?= $terlambat ?></h2>
                </div>
                <div class="w-10 h-10 rounded-xl bg-amber-500/10 flex items-center justify-center text-amber-400">
                    <i class="fa-solid fa-clock-rotate-left text-lg"></i>
                </div>
            </div>

            <div class="glass-card p-5 rounded-2xl border-l-4 border-cyan-500 hover:scale-[1.02] hover:bg-white/[0.04] transition-all duration-200 flex items-center justify-between">
                <div>
                    <h6 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Izin</h6>
                    <h2 class="text-2xl lg:text-3xl font-extrabold text-white"><?= $izin ?></h2>
                </div>
                <div class="w-10 h-10 rounded-xl bg-cyan-500/10 flex items-center justify-center text-cyan-400">
                    <i class="fa-solid fa-envelope-open-text text-lg"></i>
                </div>
            </div>

            <div class="glass-card p-5 rounded-2xl border-l-4 border-purple-500 hover:scale-[1.02] hover:bg-white/[0.04] transition-all duration-200 flex items-center justify-between">
                <div>
                    <h6 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Sakit</h6>
                    <h2 class="text-2xl lg:text-3xl font-extrabold text-white"><?= $sakit ?></h2>
                </div>
                <div class="w-10 h-10 rounded-xl bg-purple-500/10 flex items-center justify-center text-purple-400">
                    <i class="fa-solid fa-file-medical text-lg"></i>
                </div>
            </div>

            <div class="glass-card p-5 rounded-2xl border-l-4 border-slate-500 hover:scale-[1.02] hover:bg-white/[0.04] transition-all duration-200 flex items-center justify-between">
                <div>
                    <h6 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Cuti</h6>
                    <h2 class="text-2xl lg:text-3xl font-extrabold text-white"><?= $cuti ?></h2>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-500/10 flex items-center justify-center text-slate-400">
                    <i class="fa-solid fa-calendar-minus text-lg"></i>
                </div>
            </div>

            <div class="glass-card p-5 rounded-2xl border-l-4 border-rose-500 hover:scale-[1.02] hover:bg-white/[0.04] transition-all duration-200 flex items-center justify-between">
                <div>
                    <h6 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Alpha / Belum Absen</h6>
                    <h2 class="text-2xl lg:text-3xl font-extrabold text-white"><?= $alpha ?></h2>
                </div>
                <div class="w-10 h-10 rounded-xl bg-rose-500/10 flex items-center justify-center text-rose-400">
                    <i class="fa-solid fa-user-slash text-lg"></i>
                </div>
            </div>

            <div class="glass-card p-5 rounded-2xl border-l-4 border-teal-500 hover:scale-[1.02] hover:bg-white/[0.04] transition-all duration-200 flex items-center justify-between">
                <div>
                    <h6 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Sudah Pulang</h6>
                    <h2 class="text-2xl lg:text-3xl font-extrabold text-white"><?= $pulang ?></h2>
                </div>
                <div class="w-10 h-10 rounded-xl bg-teal-500/10 flex items-center justify-center text-teal-400">
                    <i class="fa-solid fa-door-open text-lg"></i>
                </div>
            </div>
        </div>

        <div class="glass-card rounded-2xl shadow-xl overflow-hidden mt-6">
            <div class="p-6 border-b border-white/5 bg-white/[0.01]">
                <h5 class="text-base font-semibold text-gray-200 flex items-center gap-2">
                    <i class="fa-solid fa-list-check text-blue-400 text-sm"></i> Riwayat Absensi Hari Ini
                </h5>
            </div>

            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-white/[0.02] border-b border-white/5 text-xs font-semibold uppercase tracking-wider text-gray-400">
                            <th class="py-4 px-6 text-center w-16">No</th>
                            <th class="py-4 px-6">Nama</th>
                            <th class="py-4 px-6 text-center">NIM</th>
                            <th class="py-4 px-6 text-center">Jam Masuk</th>
                            <th class="py-4 px-6 text-center">Jam Keluar</th>
                            <th class="py-4 px-6 text-center w-28">Status</th>
                            <th class="py-4 px-6 text-center">Liveness</th>
                            <th class="py-4 px-6 text-center w-20">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-sm text-gray-300">
                        <?php
                        $no = 1;
                        $data = mysqli_query($conn, "
                            SELECT a.id, k.nama, k.nim, a.jam_masuk, a.jam_keluar, a.status, a.liveness_status
                            FROM absensi a
                            JOIN mahasiswa k ON a.mahasiswa_id = k.id
                            WHERE a.tanggal = '$today'
                            ORDER BY a.jam_masuk ASC
                        ");

                        if(mysqli_num_rows($data) > 0){
                            while($d = mysqli_fetch_assoc($data)){
                                // Set badge warna dinamis sesuai status
                                $badge_color = "text-emerald-400 bg-emerald-500/10 border border-emerald-500/20"; 
                                $icon = "fa-circle-check";

                                if ($d['status'] == "Terlambat") {
                                    $badge_color = "text-amber-400 bg-amber-500/10 border border-amber-500/20";
                                    $icon = "fa-clock-rotate-left";
                                } elseif ($d['status'] == "Izin") {
                                    $badge_color = "text-cyan-400 bg-cyan-500/10 border border-cyan-500/20";
                                    $icon = "fa-envelope-open-text";
                                } elseif ($d['status'] == "Sakit") {
                                    $badge_color = "text-purple-400 bg-purple-500/10 border border-purple-500/20";
                                    $icon = "fa-file-medical";
                                } elseif ($d['status'] == "Cuti") {
                                    $badge_color = "text-slate-400 bg-slate-500/10 border border-slate-500/20";
                                    $icon = "fa-calendar-minus";
                                } elseif ($d['status'] == "Alpha") {
                                    $badge_color = "text-rose-400 bg-rose-500/10 border border-rose-500/20";
                                    $icon = "fa-circle-xmark";
                                }
                        ?>
                            <tr class="hover:bg-white/[0.02] transition-colors duration-150">
                                <td class="py-4 px-6 text-center font-medium text-gray-400"><?= $no++ ?></td>
                                
                                <td class="py-4 px-6 font-semibold text-white"><?= htmlspecialchars($d['nama']) ?></td>
                                
                                <td class="py-4 px-6 text-center text-gray-400 font-mono text-xs"><?= htmlspecialchars($d['nim']) ?></td>
                                
                                <td class="py-4 px-6 text-center font-mono text-xs text-gray-300"><?= $d['jam_masuk'] ?></td>
                                
                                <td class="py-4 px-6 text-center font-mono text-xs text-gray-300"><?= $d['jam_keluar'] ?: '-' ?></td>
                                
                                <td class="py-4 px-6 text-center">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-2.5 py-0.5 rounded-full <?= $badge_color ?>">
                                        <i class="fa-solid <?= $icon ?> text-[10px]"></i> <?= $d['status'] ?>
                                    </span>
                                </td>
                                
                                <td class="py-4 px-6 text-center">
                                    <span class="inline-flex items-center gap-1 text-xs text-gray-400">
                                        <i class="fa-solid fa-eye text-[10px] text-emerald-500"></i> <?= htmlspecialchars($d['liveness_status']) ?>
                                    </span>
                                </td>
                                
                                <td class="py-4 px-6 text-center">
                                    <a href="edit_absensi.php?id=<?= (int)$d['id']; ?>" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-amber-500/10 hover:bg-amber-500 text-amber-400 hover:text-dark border border-amber-500/20 transition-all duration-200 text-xs font-semibold">
                                        <i class="fa-solid fa-pen text-[10px]"></i> Edit
                                    </a>
                                </td>
                            </tr>
                        <?php
                            }
                        } else {
                        ?>
                            <tr>
                                <td colspan="8" class="text-center py-12 text-gray-500">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <i class="fa-solid fa-folder-open text-3xl opacity-30"></i>
                                        <p class="text-sm">Belum ada data absensi masuk untuk hari ini.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script>
        function updateWaktu(){
            const sekarang = new Date();

            const hari = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
            const bulan = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];

            let tanggal = hari[sekarang.getDay()] + ", " + sekarang.getDate() + " " + bulan[sekarang.getMonth()] + " " + sekarang.getFullYear();
            let jam = String(sekarang.getHours()).padStart(2,'0') + ":" + String(sekarang.getMinutes()).padStart(2,'0') + ":" + String(sekarang.getSeconds()).padStart(2,'0');

            document.getElementById("tanggal").innerHTML = tanggal;
            document.getElementById("jam").innerHTML = "⏰ " + jam;
        }

        setInterval(updateWaktu, 1000);
        updateWaktu();
    </script>
</body>
</html>