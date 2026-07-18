<?php
session_start();

if(isset($_SESSION['admin'])){
    header("location:dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - Face Attend AI</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #091e42 0%, #112240 100%);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-4 text-slate-100 relative overflow-hidden">

    <div class="absolute top-1/4 left-1/4 w-80 h-80 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-1/4 right-1/4 w-80 h-80 bg-indigo-600/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="glass-card w-full max-w-md p-8 rounded-3xl shadow-2xl relative z-10">
        
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-blue-600/10 border border-blue-500/30 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-blue-500/5">
                <i class="fa-solid fa-user-shield text-blue-400 text-2xl"></i>
            </div>
            <h3 class="text-2xl font-bold tracking-tight text-white">Login Admin</h3>
            <p class="text-xs text-slate-400 mt-1">Sistem Presensi Biometrik Face Attend AI</p>
        </div>

        <?php if(isset($_GET['pesan']) && $_GET['pesan'] == "gagal"): ?>
            <div class="mb-5 flex items-center gap-2.5 p-3.5 bg-rose-500/10 border border-rose-500/20 text-rose-400 rounded-xl text-xs transition-all">
                <i class="fa-solid fa-triangle-exclamation text-sm"></i>
                <span>Username atau Password tidak sesuai!</span>
            </div>
        <?php endif; ?>

        <form action="proses_login.php" method="POST" class="space-y-5">
            
            <div>
                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Username</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
                        <i class="fa-solid fa-user text-xs"></i>
                    </span>
                    <input 
                        type="text" 
                        name="username" 
                        class="w-full bg-slate-950/40 border border-white/10 rounded-xl pl-10 pr-4 py-3 text-sm text-white focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all duration-200" 
                        placeholder="Masukkan username Anda" 
                        required>
                </div>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
                        <i class="fa-solid fa-key text-xs"></i>
                    </span>
                    <input 
                        type="password" 
                        name="password" 
                        id="passwordInput"
                        class="w-full bg-slate-950/40 border border-white/10 rounded-xl pl-10 pr-10 py-3 text-sm text-white focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all duration-200" 
                        placeholder="Masukkan password Anda" 
                        required>
                    <button 
                        type="button" 
                        onclick="togglePassword()" 
                        class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-200 transition-colors">
                        <i id="eyeIcon" class="fa-solid fa-eye-slash text-xs"></i>
                    </button>
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full inline-flex justify-center items-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-bold text-sm px-4 py-3.5 rounded-xl transition-all duration-200 shadow-lg shadow-blue-500/10 hover:-translate-y-0.5 active:scale-95">
                    <i class="fa-solid fa-right-to-bracket"></i> Masuk Sebagai Admin
                </button>
            </div>

            <div class="relative flex py-2 items-center">
                <div class="flex-grow border-t border-white/5"></div>
                <span class="flex-shrink mx-4 text-[10px] text-slate-500 uppercase tracking-widest font-bold">Portal Utama</span>
                <div class="flex-grow border-t border-white/5"></div>
            </div>

            <div>
                <a href="pilih_absen.php" class="w-full inline-flex justify-center items-center gap-2 bg-emerald-500/10 hover:bg-emerald-500/15 text-emerald-400 border border-emerald-500/20 font-semibold text-xs px-4 py-3 rounded-xl transition-all duration-200 hover:-translate-y-0.5 active:scale-95 text-center">
                    <i class="fa-solid fa-qrcode"></i> Absen Mahasiswa
                </a>
            </div>

        </form>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById("passwordInput");
            const eyeIcon = document.getElementById("eyeIcon");
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                eyeIcon.classList.remove("fa-eye-slash");
                eyeIcon.classList.add("fa-eye");
            } else {
                passwordInput.type = "password";
                eyeIcon.classList.remove("fa-eye");
                eyeIcon.classList.add("fa-eye-slash");
            }
        }
    </script>
</body>

</html>