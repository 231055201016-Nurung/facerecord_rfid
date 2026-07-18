<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - Face Attend Portal</title>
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
        .pulse-glow {
            box-shadow: 0 0 20px rgba(37, 99, 235, 0.2);
            animation: pulse-animation 2s infinite;
        }
        @keyframes pulse-animation {
            0% { box-shadow: 0 0 0 0px rgba(37, 99, 235, 0.4); }
            100% { box-shadow: 0 0 0 20px rgba(37, 99, 235, 0); }
        }
    </style>
</head>
<body class="min-h-screen text-slate-100 flex flex-col justify-between p-6 overflow-x-hidden">

    <!-- Top Space / Spacer -->
    <div></div>

    <!-- Main Content Container -->
    <div class="max-w-4xl w-full mx-auto flex flex-col items-center my-12">
        
        <!-- Hero Section -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-blue-600 rounded-3xl pulse-glow mb-6">
                <i class="fa-solid fa-camera-retro text-white text-3xl"></i>
            </div>
            <h1 class="text-4xl md:text-5xl font-extrabold tracking-widest bg-gradient-to-r from-white via-slate-200 to-blue-400 bg-clip-text text-transparent uppercase">
                Face Attend
            </h1>
            <p class="text-gray-400 text-base md:text-lg mt-3 max-w-xl mx-auto font-light">
                Sistem Presensi Pintar Mahasiswa Berbasis Teknologi <span class="text-blue-400 font-medium">Face Recognition</span>. Silakan pilih gerbang login Anda.
            </p>
            
            <!-- Widget Waktu Terintegrasi -->
            <div class="mt-6 inline-flex items-center gap-4 bg-white/[0.02] border border-white/5 px-5 py-2 rounded-2xl backdrop-blur-sm">
                <span id="txt-tanggal" class="text-xs font-medium text-gray-400 border-r border-white/10 pr-4 uppercase tracking-wider">Memuat Hari...</span>
                <span id="txt-jam" class="text-sm font-bold text-blue-400 tracking-widest font-mono">00:00:00</span>
            </div>
        </div>

        <!-- Portal Router (Pilihan Arah Login) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 w-full px-4 max-w-3xl">
            
            <!-- JALUR LOGIN MAHASISWA -->
            <!-- Catatan: Jika Anda menyatukan halaman login mahasiswa ke pilih_absen.php atau login khusus, sesuaikan link href-nya -->
            <a href="pilih_absen.php" class="glass-card group hover:bg-blue-600/10 hover:border-blue-500/40 p-8 rounded-3xl transition-all duration-300 transform hover:-translate-y-2 hover:shadow-2xl hover:shadow-blue-500/5 flex flex-col justify-between">
                <div>
                    <div class="w-14 h-14 bg-blue-500/10 text-blue-400 group-hover:bg-blue-600 group-hover:text-white rounded-2xl flex items-center justify-center text-2xl transition-all duration-300">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-white mt-6 group-hover:text-blue-300 transition-colors">Login Mahasiswa</h3>
                    <p class="text-gray-400 text-sm mt-2 leading-relaxed">
                        Masuk ke portal presensi mahasiswa untuk melakukan <b>Absen Masuk</b> atau <b>Absen Pulang</b> menggunakan kamera pemindai wajah.
                    </p>
                </div>
                <div class="mt-8 flex items-center justify-between text-xs font-semibold text-blue-400 group-hover:text-blue-300">
                    <span>Menuju Portal Absensi</span>
                    <i class="fa-solid fa-arrow-right-long transform group-hover:translate-x-2 transition-transform"></i>
                </div>
            </a>

            <!-- JALUR LOGIN ADMIN -->
            <a href="login.php" class="glass-card group hover:bg-slate-700/20 hover:border-slate-500/40 p-8 rounded-3xl transition-all duration-300 transform hover:-translate-y-2 hover:shadow-2xl flex flex-col justify-between">
                <div>
                    <div class="w-14 h-14 bg-slate-500/10 text-slate-400 group-hover:bg-slate-500 group-hover:text-white rounded-2xl flex items-center justify-center text-2xl transition-all duration-300">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-white mt-6 group-hover:text-slate-300 transition-colors">Login Admin / Dosen</h3>
                    <p class="text-gray-400 text-sm mt-2 leading-relaxed">
                        Masuk ke Dashboard Sistem Manajemen untuk mengelola data mahasiswa, rekapitulasi perizinan, jam kerja, dan laporan absensi.
                    </p>
                </div>
                <div class="mt-8 flex items-center justify-between text-xs font-semibold text-slate-400 group-hover:text-slate-300">
                    <span>Masuk ke Ruang Admin</span>
                    <i class="fa-solid fa-arrow-right-long transform group-hover:translate-x-2 transition-transform"></i>
                </div>
            </a>

        </div>

        <!-- Info Keamanan & Fitur Sistem -->
        <div class="mt-12 w-full max-w-3xl px-4">
            <div class="glass-card rounded-2xl p-4 flex flex-wrap items-center justify-around gap-4 text-center text-xs text-gray-400">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-shield-halved text-emerald-500"></i> Anti-Spoofing Secured
                </div>
                <div class="hidden sm:block text-white/10">|</div>
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-bolt text-amber-500"></i> Real-time Verification
                </div>
                <div class="hidden sm:block text-white/10">|</div>
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-chart-simple text-cyan-500"></i> Integrated Dashboard
                </div>
            </div>
        </div>

    </div>

    <!-- Footer Sistem -->
    <div class="text-center text-xs text-gray-500 border-t border-white/5 pt-4 w-full">
        &copy; 2026 Face Attend System. All rights reserved.
    </div>

    <!-- SCRIPT JAM & TANGGAL REALTIME -->
    <script>
        function SinkronWaktu() {
            const sekarang = new Date();
            
            // Format Jam (HH:MM:SS)
            let jam = String(sekarang.getHours()).padStart(2, '0');
            let menit = String(sekarang.getMinutes()).padStart(2, '0');
            let detik = String(sekarang.getSeconds()).padStart(2, '0');
            document.getElementById('txt-jam').textContent = `${jam}:${menit}:${detik}`;
            
            // Format Tanggal Lokal Indonesia
            const parameterLokal = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            const tanggalFormat = sekarang.toLocaleDateString('id-ID', parameterLokal);
            document.getElementById('txt-tanggal').textContent = tanggalFormat;
        }
        
        setInterval(SinkronWaktu, 1000);
        SinkronWaktu(); // Pemicu awal agar tidak ada delay kosong saat halaman pertama dimuat
    </script>
</body>
</html>