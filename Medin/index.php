<?php
session_start();
// Jika sudah terlanjur memilih sesi sebelumnya, langsung lempar ke dashboard
if (isset($_SESSION['role'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - Arsip Dokumentasi BEM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fadeIn 0.5s ease-out forwards; }
    </style>
</head>
<body class="bg-[#0b0f19] text-gray-200 min-h-screen flex flex-col items-center justify-center relative overflow-hidden px-4 selection:bg-blue-500/30">

    <!-- Watermark Background -->
    <div class="fixed inset-0 z-0 flex items-center justify-center pointer-events-none opacity-[0.04] select-none">
        <img src="assets/img/logo-background.png" alt="Watermark" class="w-[80vw] max-w-3xl object-contain">
    </div>

    <!-- Container Utama -->
    <div class="relative z-10 max-w-md w-full bg-gray-900/80 backdrop-blur-2xl border border-gray-800 p-8 rounded-3xl shadow-2xl text-center space-y-8 animate-fade-in">
        
        <!-- Logo & Title -->
        <div class="space-y-4">
            <div class="relative inline-block">
                <div class="absolute inset-0 bg-blue-500/20 blur-2xl rounded-full"></div>
                <img src="assets/img/logo-background.png" alt="Logo" class="relative w-24 h-24 object-contain mx-auto drop-shadow-xl">
            </div>
            <div>
                <h1 class="text-2xl font-extrabold text-white tracking-wide">Arsip Dokumentasi BEM</h1>
                <p class="text-xs text-gray-400 mt-1">Silakan pilih akses masuk untuk melanjutkan</p>
            </div>
        </div>

        <!-- Tombol Pilihan Peran -->
        <div class="space-y-3">
            <!-- Tombol Masuk sebagai Guest -->
            <a href="dashboard.php?role=guest" class="w-full flex items-center justify-center gap-2 bg-gray-800/80 hover:bg-gray-800 border border-gray-700/80 text-white font-medium py-3.5 px-6 rounded-xl transition duration-200 shadow-md group">
                <svg class="w-5 h-5 text-gray-400 group-hover:text-blue-400 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                Masuk sebagai Tamu (Guest)
            </a>

            <!-- Tombol Masuk sebagai Admin -->
            <a href="login.php" class="w-full flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-500 text-white font-semibold py-3.5 px-6 rounded-xl transition duration-200 shadow-[0_0_20px_rgba(37,99,235,0.3)]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                Login sebagai Admin
            </a>
        </div>

        <div class="text-[11px] text-gray-500">
            Sistem Arsip Terpadu &bull; BEM FTI
        </div>
    </div>
</body>
</html>