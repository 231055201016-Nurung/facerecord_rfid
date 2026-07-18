<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$query = mysqli_query($conn,"
SELECT *
FROM pengaturan_jam
WHERE id=1
");

$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Jam Kerja - Face Attend</title>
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
        /* Custom styling untuk input time agar serasi dengan tema gelap di beberapa browser */
        input[type="time"]::-webkit-calendar-picker-indicator {
            filter: invert(1);
            opacity: 0.6;
            cursor: pointer;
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
                <a href="kelola_perizinan.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all duration-200">
                    <i class="fa-solid fa-envelope-open-text w-5 text-center"></i> Kelola Perizinan
                </a>
                <a href="laporan.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all duration-200">
                    <i class="fa-solid fa-file-invoice w-5 text-center"></i> Laporan
                </a>
                <a href="pengaturan_jam.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-white bg-blue-600 shadow-lg shadow-blue-600/20 font-medium transition-all duration-200">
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
                <i class="fa-solid fa-gear text-blue-500 text-2xl"></i> Pengaturan Jam Kerja
            </h1>
            <p class="text-sm text-gray-400 mt-1">Konfigurasi standar parameter waktu presensi absensi berbasis deteksi wajah mahasiswa.</p>
        </div>

        <div class="max-w-4xl glass-card rounded-2xl shadow-xl overflow-hidden">
            <div class="p-6 border-b border-white/5 bg-white/[0.01]">
                <h5 class="text-base font-semibold text-gray-200 flex items-center gap-2">
                    <i class="fa-solid fa-clock text-blue-400 text-sm"></i> Konfigurasi Batas Waktu Absensi
                </h5>
            </div>

            <div class="p-6 lg:p-8">
                <form action="update_jam.php" method="POST" class="space-y-6">
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        
                        <div class="space-y-2">
                            <label class="block text-xs font-medium text-gray-400 uppercase tracking-wider">
                                <i class="fa-solid fa-right-to-bracket text-emerald-400 mr-1.5"></i> Jam Masuk
                            </label>
                            <input 
                                type="time"
                                class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-base text-white focus:outline-none focus:border-blue-500 transition-colors font-mono tracking-wide"
                                name="jam_masuk"
                                value="<?= $data['jam_masuk'] ?>"
                            >
                            <p class="text-[11px] text-gray-500">Waktu mulai diperbolehkan melakukan absen masuk.</p>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-xs font-medium text-gray-400 uppercase tracking-wider">
                                <i class="fa-solid fa-hourglass-half text-amber-400 mr-1.5"></i> Batas Terlambat
                            </label>
                            <input 
                                type="time"
                                class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-base text-white focus:outline-none focus:border-blue-500 transition-colors font-mono tracking-wide"
                                name="batas_telat"
                                value="<?= $data['batas_telat'] ?>"
                            >
                            <p class="text-[11px] text-gray-500">Toleransi waktu sebelum status berubah menjadi terlambat.</p>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-xs font-medium text-gray-400 uppercase tracking-wider">
                                <i class="fa-solid fa-right-from-bracket text-rose-400 mr-1.5"></i> Jam Pulang
                            </label>
                            <input 
                                type="time"
                                class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-base text-white focus:outline-none focus:border-blue-500 transition-colors font-mono tracking-wide"
                                name="jam_pulang"
                                value="<?= $data['jam_pulang'] ?>"
                            >
                            <p class="text-[11px] text-gray-500">Waktu minimal untuk diperbolehkan absen pulang.</p>
                        </div>

                    </div>

                    <div class="flex items-center gap-3 pt-4 border-t border-white/5">
                        <button type="submit" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-500 active:bg-blue-700 text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition-all duration-200 shadow-md shadow-blue-600/10">
                            <i class="fa-solid fa-floppy-disk text-xs"></i> Simpan Perubahan
                        </button>
                        
                        <a href="dashboard.php" class="inline-flex items-center gap-2 bg-white/5 hover:bg-white/10 active:bg-white/20 text-gray-300 hover:text-white font-medium text-sm px-5 py-2.5 rounded-xl transition-all duration-200 border border-white/5">
                            <i class="fa-solid fa-arrow-left text-xs"></i> Kembali ke Dashboard
                        </a>
                    </div>

                </form>
            </div>
        </div>

    </div>

</body>
</html>