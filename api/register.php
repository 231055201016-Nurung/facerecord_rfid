<?php 
include 'koneksi.php'; 

$sukses_msg = "";
if(isset($_POST['nama'])){
    $nama = $_POST['nama'];
    $nim  = $_POST['nim'];
    $img  = $_POST['image'];
    $prodi = $_POST['prodi'];
    $kelas = $_POST['kelas'];
    $rfid_uid = $_POST['rfid_uid'];

    $img = str_replace(
        'data:image/jpeg;base64,',
        '',
        $img
    );

    $data = base64_decode($img);
    $namaFile = time().".jpg";

    // Pastikan folder uploads/wajah/ sudah dibuat
    if (!file_exists('uploads/wajah')) {
        mkdir('uploads/wajah', 0777, true);
    }

    file_put_contents(
        "uploads/wajah/".$namaFile,
        $data
    );

    $descriptor = json_decode($_POST['descriptor'], true);

    // Cek apakah NIM sudah ada
    $cek = mysqli_query(
        $conn,
        "SELECT *
         FROM mahasiswa
         WHERE nim='$nim'
         OR rfid_uid='$rfid_uid'"
    );

    if(mysqli_num_rows($cek) > 0){
        echo "<script>
        alert('NIM atau UID RFID sudah terdaftar!');
        window.location='register.php';
        </script>";
        exit;
    }

    // Simpan data mahasiswa
    mysqli_query(
        $conn,
        "INSERT INTO mahasiswa
        (
            nim,
            nama,
            prodi,
            kelas,
            rfid_uid,
            foto
        )
        VALUES
        (
            '$nim',
            '$nama',
            '$prodi',
            '$kelas',
            '$rfid_uid',
            '$namaFile'
        )"
    );

    $mahasiswa_id = mysqli_insert_id($conn);

    // Simpan setiap descriptor menjadi satu baris
    foreach($descriptor as $d){
        mysqli_query(
            $conn,
            "INSERT INTO descriptor_wajah
            (mahasiswa_id, descriptor)
            VALUES
            (
                '$mahasiswa_id',
                '".mysqli_real_escape_string($conn, json_encode($d))."'
            )"
        );
    }

    $sukses_msg = "Registrasi Berhasil!";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrasi Mahasiswa - Face Attend AI</title>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.26/webcam.min.js"></script>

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
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .glass-nav {
            background: rgba(7, 20, 43, 0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        /* Kotak Kamera & Viewport */
        .camera-box-custom {
            background: #020617;
            padding: 12px;
            border-radius: 24px;
            border: 2px solid #2563eb;
            box-shadow: 0 0 25px rgba(37, 99, 235, 0.2);
            display: inline-block;
            margin-bottom: 20px;
            max-width: 100%;
        }

        #camera {
            border-radius: 16px;
            overflow: hidden;
            display: block;
        }

        #camera video {
            border-radius: 16px;
        }

        /* Preview Hasil Foto */
        .preview-wrapper {
            margin-top: 20px;
            display: inline-block;
            background: rgba(15, 23, 42, 0.5);
            padding: 12px;
            border-radius: 20px;
            border: 1px dashed rgba(255, 255, 255, 0.15);
        }

        .preview img {
            border-radius: 12px;
            border: 2px solid #10b981;
            box-shadow: 0 0 15px rgba(16, 185, 129, 0.25);
        }
    </style>
</head>

<body class="min-h-screen text-slate-100 pb-16">

    <nav class="glass-nav sticky top-0 z-50 py-4 px-6 mb-8">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <a href="mahasiswa.php" class="flex items-center gap-3">
                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center shadow-md">
                    <i class="fa-solid fa-camera text-white text-xs"></i>
                </div>
                <span class="font-bold tracking-wider text-white">Face Attend AI</span>
            </a>
            <a href="mahasiswa.php" class="inline-flex items-center gap-2 bg-white/5 hover:bg-white/10 text-slate-200 border border-white/10 text-xs font-semibold px-4 py-2.5 rounded-xl transition-all duration-200 hover:-translate-x-0.5">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto px-4">
        
        <?php if(!empty($sukses_msg)): ?>
            <div class="mb-6 flex items-center justify-between p-4 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 rounded-2xl shadow-lg transition-all duration-300" role="alert">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-circle-check text-xl"></i>
                    <div>
                        <strong class="font-bold">Registrasi Berhasil!</strong> Mahasiswa baru telah terdaftar di sistem.
                    </div>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-400 hover:text-emerald-200 transition-colors">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        <?php endif; ?>

        <div class="glass-card rounded-3xl p-6 md:p-10 shadow-2xl relative overflow-hidden">
            
            <div class="absolute -top-24 -left-24 w-48 h-48 bg-blue-500/5 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -right-24 w-48 h-48 bg-emerald-500/5 rounded-full blur-3xl pointer-events-none"></div>

            <form method="POST" class="relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

                    <div class="lg:col-span-5 flex flex-col justify-between space-y-6">
                        <div>
                            <div class="mb-6">
                                <span class="inline-flex items-center gap-1.5 text-[10px] font-bold tracking-widest uppercase bg-blue-500/10 border border-blue-500/20 text-blue-400 px-3 py-1.5 rounded-full mb-3">
                                    STEP 1: DETAILS
                                </span>
                                <h4 class="text-xl md:text-2xl font-bold text-white mb-1">Data Mahasiswa</h4>
                                <p class="text-xs text-gray-400">Masukkan data diri asli mahasiswa dengan lengkap</p>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2">Nama Lengkap</label>
                                    <input type="text" name="nama" class="w-full bg-slate-950/40 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all duration-200" placeholder="Masukkan nama lengkap" required>
                                </div>

                                <div>
                                    <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2">NIM (Nomor Induk Mahasiswa)</label>
                                    <input type="text" name="nim" class="w-full bg-slate-950/40 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all duration-200" placeholder="Masukkan NIM" required>
                                </div>

                                <div>
                                    <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2">Program Studi</label>
                                    <input type="text" name="prodi" class="w-full bg-slate-950/40 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all duration-200" placeholder="Contoh: Teknik Informatika" required>
                                </div>

                                <div>
                                    <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2">Kelas</label>
                                    <input type="text" name="kelas" class="w-full bg-slate-950/40 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all duration-200" placeholder="Contoh: TI-6A" required>
                                </div>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-white/5">
                            <h5 class="text-sm font-bold text-blue-400 flex items-center gap-2 mb-3">
                                <i class="fa-solid fa-id-card"></i> Registrasi Kartu RFID
                            </h5>

                            <div class="bg-blue-950/30 border border-blue-500/20 p-4 rounded-xl text-[11px] text-blue-300 space-y-1 mb-4 leading-relaxed">
                                <strong class="block text-white mb-1"><i class="fa-solid fa-circle-info"></i> Alur Pindai Kartu RFID:</strong>
                                <p>1. Klik tombol scan atau langsung klik di kolom input UID.</p>
                                <p>2. Tempelkan kartu RFID ke mesin reader fisik Anda.</p>
                                <p>3. Kode unik (UID) kartu akan terisi secara otomatis.</p>
                            </div>

                            <div class="space-y-3">
                                <button type="button" onclick="scanRFID()" class="w-full inline-flex justify-center items-center gap-2 bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition-all duration-200 shadow-md shadow-blue-600/10 active:scale-95">
                                    <i class="fa-solid fa-rss"></i> Aktifkan Scanner RFID
                                </button>
                                
                                <div>
                                    <input type="text" name="rfid_uid" id="rfid_uid" class="w-full bg-slate-950/40 border border-white/10 rounded-xl px-4 py-3 text-center font-mono text-sm tracking-widest text-emerald-400 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all duration-200" placeholder="Klik di sini lalu tempelkan kartu RFID" autocomplete="off" required>
                                </div>
                                <p class="text-[10px] text-yellow-500/80 italic leading-relaxed">
                                    <i class="fa-solid fa-triangle-exclamation"></i> Jika mahasiswa tidak membawa kartu RFID, admin dipersilakan memasukkan UID secara manual.
                                </p>
                            </div>
                        </div>

                        <div class="bg-slate-950/50 border border-white/5 p-4 rounded-2xl text-[11px] text-gray-400 space-y-1.5">
                            <h6 class="font-bold text-blue-400 mb-1"><i class="fa-regular fa-lightbulb"></i> Aturan Pengambilan Gambar:</h6>
                            <p>✅ Pastikan wajah berada di tengah bingkai kamera</p>
                            <p>✅ Cari ruangan dengan pencahayaan terang dan stabil</p>
                            <p>✅ Lepaskan masker, kacamata hitam, atau topi</p>
                        </div>
                    </div>

                    <div class="lg:col-span-7 flex flex-col items-center justify-start text-center">
                        <div class="mb-6">
                            <span class="inline-flex items-center gap-1.5 text-[10px] font-bold tracking-widest uppercase bg-blue-500/10 border border-blue-500/20 text-blue-400 px-3 py-1.5 rounded-full mb-3">
                                STEP 2: BIOMETRIC SCAN
                            </span>
                            <h4 class="text-xl md:text-2xl font-bold text-white mb-1">Perekaman Wajah</h4>
                            <p class="text-xs text-gray-400">Ambil potret wajah untuk diekstrak fiturnya oleh modul AI</p>
                        </div>

                        <div class="camera-box-custom">
                            <div id="camera"></div>
                        </div>

                        <div class="mb-4">
                            <button type="button" onclick="take_snapshot()" class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white text-xs font-bold px-6 py-3 rounded-xl transition-all duration-200 shadow-lg shadow-blue-500/10 hover:-translate-y-0.5 active:scale-95">
                                <i class="fa-solid fa-camera"></i> Ambil Foto Wajah
                            </button>
                        </div>

                        <input type="hidden" name="image" class="image-tag">
                        <input type="hidden" name="descriptor" id="descriptor">

                        <div id="results" class="preview"></div>
                    </div>

                </div>

                <div class="pt-8 mt-10 border-t border-white/5 text-center">
                    <button type="submit" class="inline-flex items-center gap-2 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-sm px-8 py-4 rounded-2xl transition-all duration-200 shadow-xl shadow-emerald-600/10 hover:-translate-y-0.5 active:scale-95">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Data & Daftarkan Mahasiswa
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Validasi form sebelum submit (Memastikan deskriptor wajah terisi)
        document.querySelector("form").addEventListener("submit", function(e){
            if(document.getElementById("descriptor").value == ""){
                e.preventDefault();
                alert("Silakan ambil foto terlebih dahulu sampai wajah berhasil terdeteksi & diproses oleh sistem AI.");
            }
        });

        // Setup Webcam JS
        Webcam.set({
            width: 400,
            height: 300,
            image_format: 'jpeg',
            jpeg_quality: 90
        });

        Webcam.attach('#camera');

        // Fungsi ambil foto wajah
        function take_snapshot(){
            Webcam.snap(function(data_uri){
                document.querySelector('.image-tag').value = data_uri;

                // Memuat pratinjau foto dengan UI yang modern
                document.getElementById('results').innerHTML =
                '<div class="preview-wrapper"><h6 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2"><i class="fa-regular fa-image"></i> Pratinjau Hasil Tangkapan:</h6><img src="'+data_uri+'" width="300"></div>';
            });
        }

        // Fungsi pembantu ketika menekan tombol RFID Scan
        function scanRFID() {
            const rfidInput = document.getElementById("rfid_uid");
            rfidInput.value = ""; // Bersihkan nilai lama
            rfidInput.focus(); // Fokuskan kursor
            rfidInput.placeholder = "🔴 Menunggu scan kartu RFID...";
            
            // Berikan indikator visual glow merah saat menunggu input
            rfidInput.classList.add("border-rose-500", "ring-1", "ring-rose-500");

            // Event listener untuk mengembalikan ke gaya normal saat input terisi
            const resetRFIDInputState = () => {
                rfidInput.placeholder = "Klik di sini lalu tempelkan kartu RFID";
                rfidInput.classList.remove("border-rose-500", "ring-1", "ring-rose-500");
            };

            rfidInput.addEventListener("input", resetRFIDInputState, { once: true });
            rfidInput.addEventListener("blur", resetRFIDInputState, { once: true });
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="js/face-api.min.js"></script>
    <script src="js/register.js"></script>

</body>
</html>