<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";

if (!isset($_GET['id'])) {
    die("ID Mahasiswa tidak ditemukan.");
}

$id = (int)$_GET['id'];

$query = mysqli_query($conn, "
    SELECT *
    FROM mahasiswa
    WHERE id='$id'
");

if (mysqli_num_rows($query) == 0) {
    die("Data mahasiswa tidak ditemukan.");
}

$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Descriptor - Face Attend</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.26/webcam.min.js"></script>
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
        #camera video {
            border-radius: 12px;
            object-fit: cover;
        }
        #results img {
            width: 300px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3);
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
                <a href="data_wajah.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-white bg-blue-600 shadow-lg shadow-blue-600/20 font-medium transition-all duration-200">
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
                    <i class="fa-solid fa-arrows-rotate text-blue-500 text-2xl"></i> Update Descriptor Wajah
                </h1>
                <p class="text-sm text-gray-400 mt-1">Perbarui sampel enkripsi AI wajah mahasiswa untuk akurasi presensi scanner.</p>
            </div>
            <div>
                <a href="data_wajah.php" class="inline-flex items-center gap-2 bg-white/5 hover:bg-white/10 active:bg-white/20 text-gray-300 font-medium px-4 py-2 rounded-xl transition-all border border-white/10 text-sm">
                    <i class="fa-solid fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            
            <div class="lg:col-span-5 space-y-6">
                
                <div class="glass-card rounded-2xl p-6 shadow-2xl">
                    <h3 class="text-md font-bold text-white mb-4 flex items-center gap-2 border-b border-white/5 pb-3">
                        <i class="fa-solid fa-id-card text-blue-400"></i> Profil Mahasiswa
                    </h3>
                    <div class="space-y-3.5 text-sm">
                        <div class="flex">
                            <span class="w-24 text-gray-400 shrink-0">NIM</span>
                            <span class="font-mono text-gray-200">: <?= htmlspecialchars($data['nim']) ?></span>
                        </div>
                        <div class="flex">
                            <span class="w-24 text-gray-400 shrink-0">Nama</span>
                            <span class="text-white font-semibold">: <?= htmlspecialchars($data['nama']) ?></span>
                        </div>
                        <div class="flex">
                            <span class="w-24 text-gray-400 shrink-0">Prodi</span>
                            <span class="text-gray-300">: <?= htmlspecialchars($data['prodi']) ?></span>
                        </div>
                        <div class="flex">
                            <span class="w-24 text-gray-400 shrink-0">Kelas</span>
                            <span class="text-gray-300">: <?= htmlspecialchars($data['kelas']) ?></span>
                        </div>
                        <div class="flex">
                            <span class="w-24 text-gray-400 shrink-0">UID RFID</span>
                            <span class="font-mono text-blue-400 flex items-center gap-1">: 
                                <?php if (!empty($data['rfid_uid'])): ?>
                                    <?= htmlspecialchars($data['rfid_uid']) ?>
                                <?php else: ?>
                                    <span class="text-xs text-slate-500 italic">Belum Set</span>
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>
                </div>

                <?php if(!empty($data['foto'])){ ?>
                <div class="glass-card rounded-2xl p-6 shadow-2xl text-center">
                    <h4 class="text-xs font-semibold uppercase text-gray-400 tracking-wider mb-3">Foto Master Wajah Saat Ini</h4>
                    <div class="relative inline-block w-40 h-40 rounded-2xl overflow-hidden border border-white/10 shadow-lg">
                        <img src="uploads/wajah/<?= $data['foto'] ?>" class="w-full h-full object-cover">
                    </div>
                </div>
                <?php } ?>

            </div>

            <div class="lg:col-span-7">
                <div class="glass-card rounded-2xl p-6 shadow-2xl flex flex-col items-center">
                    
                    <div class="relative w-[400px] h-[300px] bg-black/40 rounded-xl overflow-hidden border border-white/5 shadow-inner mb-4 flex items-center justify-center">
                        <div id="camera" class="w-full h-full rounded-xl"></div>
                    </div>

                    <button type="button" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-500 active:bg-blue-700 text-white font-medium px-5 py-2.5 rounded-full transition-all duration-300 shadow-lg shadow-blue-600/20 transform hover:-translate-y-0.5 text-sm" onclick="take_snapshot()">
                        <i class="fa-solid fa-camera"></i> Ambil Foto & Ekstrak Descriptor
                    </button>

                    <div id="results" class="mt-5 min-h-[10px] flex justify-center"></div>

                    <form method="POST" action="proses_update_descriptor.php" class="w-full mt-6">
                        <input type="hidden" name="id" value="<?= $data['id'] ?>">
                        <input type="hidden" name="image" class="image-tag">
                        <input type="hidden" name="descriptor" id="descriptor">

                        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-500 active:bg-emerald-700 text-white font-bold py-3.5 rounded-xl transition-all duration-300 shadow-lg shadow-emerald-600/20 transform hover:-translate-y-0.5">
                            <i class="fa-solid fa-floppy-disk text-sm"></i> Simpan & Update Descriptor Wajah
                        </button>
                    </form>

                </div>
            </div>

        </div>

    </div>

    <script>
        Webcam.set({
            width: 400,
            height: 300,
            image_format: 'jpeg',
            jpeg_quality: 90
        });

        Webcam.attach('#camera');

        function take_snapshot(){
            if (typeof descriptors !== 'undefined') {
                descriptors = [];
            }

            Webcam.snap(function(data_uri){
                document.querySelector(".image-tag").value = data_uri;
                document.getElementById("results").innerHTML = '<img src="' + data_uri + '" class="animate-fade-in">';
            });
        }
    </script>

    <script src="js/face-api.min.js"></script>
    <script src="js/update_descriptor.js"></script>

</body>
</html>