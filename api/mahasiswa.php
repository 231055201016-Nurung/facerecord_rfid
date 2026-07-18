<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("location:login.php");
    exit;
}

include 'koneksi.php';

// Query diperbarui untuk mengambil kolom rfid_uid
$data = mysqli_query($conn, "
    SELECT
        mahasiswa.id,
        mahasiswa.nama,
        mahasiswa.nim,
        mahasiswa.rfid_uid,
        mahasiswa.foto,
        COUNT(descriptor_wajah.id) AS jumlah_wajah
    FROM mahasiswa
    LEFT JOIN descriptor_wajah ON mahasiswa.id = descriptor_wajah.mahasiswa_id
    GROUP BY mahasiswa.id
    ORDER BY mahasiswa.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa - Face Attend</title>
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
        
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold tracking-tight flex items-center gap-3">
                    <i class="fa-solid fa-users text-blue-500 text-2xl"></i> Data Mahasiswa
                </h1>
                <p class="text-sm text-gray-400 mt-1">Kelola informasi data diri, foto sampel wajah, dan status registrasi mahasiswa.</p>
            </div>
            <div>
                <a href="register.php" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-500 active:bg-emerald-700 text-white font-medium px-5 py-2.5 rounded-full transition-all duration-300 shadow-lg shadow-emerald-600/20 transform hover:-translate-y-0.5">
                    <i class="fa-solid fa-user-plus text-sm"></i> Tambah Mahasiswa
                </a>
            </div>
        </div>

        <div class="glass-card rounded-2xl shadow-2xl overflow-hidden">
            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-white/[0.02] border-b border-white/5 text-xs font-semibold uppercase tracking-wider text-gray-400">
                            <th class="py-4 px-6 text-center w-16">No</th>
                            <th class="py-4 px-6">Foto</th>
                            <th class="py-4 px-6">Nama</th>
                            <th class="py-4 px-6">NIM</th>
                            <th class="py-4 px-6">UID RFID</th> <th class="py-4 px-6">Data Wajah</th>
                            <th class="py-4 px-6">Status</th>
                            <th class="py-4 px-6 text-center w-40">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-sm text-gray-300">
                        <?php
                        $no = 1;
                        while($k = mysqli_fetch_assoc($data)){
                        ?>
                        <tr class="hover:bg-white/[0.02] transition-colors duration-150">
                            <td class="py-4 px-6 text-center font-medium text-gray-400">
                                <?= $no++ ?>
                            </td>
                            
                            <td class="py-4 px-6">
                                <?php if (!empty($k['foto']) && file_exists("uploads/wajah/".$k['foto'])) { ?>
                                    <div class="relative w-12 h-12 rounded-xl overflow-hidden border border-white/10 shadow-md">
                                        <img src="uploads/wajah/<?= htmlspecialchars($k['foto']) ?>" class="w-full h-full object-cover">
                                    </div>
                                <?php } else { ?>
                                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-rose-400 bg-rose-500/10 px-2.5 py-1 rounded-md border border-rose-500/20">
                                        <i class="fa-solid fa-image-slash text-[10px]"></i> Kosong
                                    </span>
                                <?php } ?>
                            </td>

                            <td class="py-4 px-6 font-semibold text-white">
                                <?= htmlspecialchars($k['nama']) ?>
                            </td>

                            <td class="py-4 px-6 font-mono text-gray-400 tracking-wide">
                                <?= htmlspecialchars($k['nim']) ?>
                            </td>

                            <td class="py-4 px-6 font-mono text-blue-400 tracking-wider">
                                <?php if (!empty($k['rfid_uid'])): ?>
                                    <span class="flex items-center gap-1.5">
                                        <i class="fa-solid fa-rss text-xs text-blue-500/70"></i>
                                        <?= htmlspecialchars($k['rfid_uid']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-xs text-slate-500 italic">Belum Set</span>
                                <?php endif; ?>
                            </td>

                            <td class="py-4 px-6">
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-fingerprint text-blue-400/80"></i>
                                    <span><?= $k['jumlah_wajah'] ?> <span class="text-xs text-gray-500">Descriptor</span></span>
                                </div>
                            </td>

                            <td class="py-4 px-6">
                                <?php if($k['jumlah_wajah'] > 0){ ?>
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-400 bg-emerald-500/10 px-3 py-1 rounded-full border border-emerald-500/20">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> Terdaftar
                                    </span>
                                <?php } else { ?>
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-amber-400 bg-amber-500/10 px-3 py-1 rounded-full border border-amber-500/20">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span> Belum Ada
                                    </span>
                                <?php } ?>
                            </td>

                            <td class="py-4 px-6 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="edit_mahasiswa.php?id=<?= $k['id']?>" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-amber-400 bg-amber-500/10 hover:bg-amber-500 hover:text-slate-900 border border-amber-500/20 transition-all duration-200" title="Edit Data">
                                        <i class="fa-solid fa-pen text-xs"></i>
                                    </a>
                                    <a href="hapus_mahasiswa.php?id=<?= $k['id']?>" onclick="return confirm('Hapus mahasiswa ini?')" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-rose-400 bg-rose-500/10 hover:bg-rose-500 hover:text-white border border-rose-500/20 transition-all duration-200" title="Hapus Data">
                                        <i class="fa-solid fa-trash-can text-xs"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            
            <?php if(mysqli_num_rows($data) == 0){ ?>
                <div class="text-center py-12 text-gray-500 flex flex-col items-center justify-center gap-3">
                    <i class="fa-solid fa-folder-open text-4xl opacity-40"></i>
                    <p>Belum ada data mahasiswa terdaftar.</p>
                </div>
            <?php } ?>
        </div>

    </div>

</body>
</html>