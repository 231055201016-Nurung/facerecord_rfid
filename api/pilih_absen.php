<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Tipe Absensi - Face Attend</title>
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
<body class="min-h-screen text-slate-100 flex flex-col items-center justify-center p-4">

    <!-- Header Logo & Jam -->
    <div class="text-center mb-8 animate-fade-in">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-600 rounded-2xl shadow-xl shadow-blue-600/30 mb-4">
            <i class="fa-solid fa-camera text-white text-2xl animate-pulse"></i>
        </div>
        <h1 class="text-3xl font-extrabold tracking-wider bg-gradient-to-r from-white via-blue-100 to-blue-400 bg-clip-text text-transparent">
            FACE ATTEND
        </h1>
        <p class="text-gray-400 text-sm mt-1">Sistem Absensi Mahasiswa Berbasis Pengenalan Wajah</p>
        
        <!-- Jam Digital Real-time -->
        <div class="mt-6 glass-card px-6 py-3 rounded-2xl inline-block border-blue-500/20">
            <div id="clock" class="text-2xl font-mono font-bold text-blue-400">00:00:00</div>
            <div id="date" class="text-xs text-gray-400 mt-1 uppercase tracking-widest">Hari, Tanggal Bulan Tahun</div>
        </div>
    </div>

    <!-- Pilihan Menu Absen -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-2xl w-full px-4">
        
        <!-- KARTU ABSEN MASUK -->
        <a href="absen.php?tipe=masuk" class="glass-card group hover:bg-emerald-600/10 hover:border-emerald-500/40 p-8 rounded-3xl text-center transition-all duration-300 transform hover:-translate-y-2 hover:shadow-2xl hover:shadow-emerald-500/10 flex flex-col items-center">
            <div class="w-20 h-20 bg-emerald-500/10 text-emerald-400 group-hover:bg-emerald-500 group-hover:text-white rounded-2xl flex items-center justify-center text-3xl transition-all duration-300 shadow-lg shadow-emerald-500/5">
                <i class="fa-solid fa-right-to-bracket"></i>
            </div>
            <h2 class="text-2xl font-bold text-white mt-6 group-hover:text-emerald-300 transition-colors">Absen Masuk</h2>
            <p class="text-gray-400 text-sm mt-2 max-w-xs">Pindai wajah Anda untuk mencatat kehadiran masuk kuliah hari ini.</p>
            <span class="mt-6 inline-flex items-center gap-1.5 text-xs font-semibold px-4 py-2 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 group-hover:bg-emerald-500 group-hover:text-white transition-all duration-300">
                Mulai Scan <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </span>
        </a>

        <!-- KARTU ABSEN PULANG -->
        <a href="absen.php?tipe=pulang" class="glass-card group hover:bg-amber-600/10 hover:border-amber-500/40 p-8 rounded-3xl text-center transition-all duration-300 transform hover:-translate-y-2 hover:shadow-2xl hover:shadow-amber-500/10 flex flex-col items-center">
            <div class="w-20 h-20 bg-amber-500/10 text-amber-400 group-hover:bg-amber-500 group-hover:text-white rounded-2xl flex items-center justify-center text-3xl transition-all duration-300 shadow-lg shadow-amber-500/5">
                <i class="fa-solid fa-right-from-bracket"></i>
            </div>
            <h2 class="text-2xl font-bold text-white mt-6 group-hover:text-amber-300 transition-colors">Absen Pulang</h2>
            <p class="text-gray-400 text-sm mt-2 max-w-xs">Pindai wajah Anda sebelum meninggalkan kelas / selesai perkuliahan.</p>
            <span class="mt-6 inline-flex items-center gap-1.5 text-xs font-semibold px-4 py-2 rounded-full bg-amber-500/10 text-amber-400 border border-amber-500/20 group-hover:bg-amber-500 group-hover:text-white transition-all duration-300">
                Mulai Scan <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </span>
        </a>

    </div>

    <!-- Tombol Kembali ke Login -->
    <div class="mt-8 animate-fade-in">
        <a href="login.php" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white/5 hover:bg-white/10 text-gray-300 hover:text-white border border-white/5 hover:border-white/10 transition-all duration-200 text-sm font-medium shadow-lg backdrop-blur-md">
            <i class="fa-solid fa-arrow-left text-xs text-blue-400"></i> Kembali ke Login Admin
        </a>
    </div>

    <!-- Footer kecil -->
    <div class="mt-12 text-center text-xs text-gray-500">
        &copy; 2026 Face Attend System. All rights reserved.
    </div>

    <!-- SCRIPT JAM REALTIME -->
    <script>
        function updateClock() {
            const now = new Date();
            
            // Format Jam
            let hours = String(now.getHours()).padStart(2, '0');
            let minutes = String(now.getMinutes()).padStart(2, '0');
            let seconds = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('clock').textContent = `${hours}:${minutes}:${seconds}`;
            
            // Format Tanggal Indonesia
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            const formattedDate = now.toLocaleDateString('id-ID', options);
            document.getElementById('date').textContent = formattedDate;
        }
        
        setInterval(updateClock, 1000);
        updateClock(); // jalankan langsung di awal
    </script>
</body>
</html>