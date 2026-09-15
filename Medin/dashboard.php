<?php
require_once __DIR__ . '/config/database.php';
session_start();

// Cek apakah parameter role dikirim dari guest
if (isset($_GET['role']) && $_GET['role'] === 'guest') {
    $_SESSION['role'] = 'guest';
}

// Jika belum memiliki role sama sekali, tendang balik ke index.php
if (!isset($_SESSION['role'])) {
    header("Location: index.php");
    exit;
}

$is_admin = ($_SESSION['role'] === 'admin');

// DAFTAR 10 DINAS BEM
$dinas_list = [
    'inti'       => 'Inti',
    'medin'      => 'Medin',
    'internal'   => 'Internal',
    'eksternal'  => 'Eksternal',
    'psdm'       => 'PSDM',
    'kastrat'    => 'Kastrat',
    'audkes'     => 'Audkes',
    'sosmasling' => 'Sosmasling',
    'kso'        => 'KSO',
    'adkesma'    => 'Adkesma'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Arsip Dokumentasi BEM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fadeIn 0.4s ease-out forwards; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #1f2937; }
        ::-webkit-scrollbar-thumb { background: #374151; border-radius: 4px; }
    </style>
</head>
<body class="bg-[#0b0f19] text-gray-200 min-h-screen font-sans selection:bg-blue-500/30 selection:text-blue-200 relative overflow-x-hidden">

    <!-- WATERMARK BACKGROUND -->
    <div class="fixed inset-0 z-0 flex items-center justify-center pointer-events-none opacity-[0.04] select-none">
        <img src="assets/img/logo-background.png" alt="Background Watermark" class="w-[90vw] md:w-[60vw] max-w-4xl object-contain">
    </div>

    <!-- NAVBAR -->
    <nav class="sticky top-0 z-40 bg-[#0b0f19]/80 backdrop-blur-md border-b border-gray-800 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-3">
                    <img src="assets/img/logo-background.png" alt="Logo" class="h-10 w-10 object-contain drop-shadow-[0_0_8px_rgba(147,197,253,0.4)]">
                    <div>
                        <h1 class="font-bold text-lg tracking-wide text-white leading-tight">Dokumentasi BEM</h1>
                        <p class="text-[10px] text-blue-400 uppercase tracking-widest font-semibold">Arsip Digital</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-xs text-gray-400 bg-gray-800/50 px-3 py-1.5 rounded-full border border-gray-700/80 backdrop-blur-sm">
                        Peran: <strong class="text-white uppercase"><?= $_SESSION['role']; ?></strong>
                    </span>
                    <a href="logout.php" class="text-xs text-red-400 hover:text-white bg-red-500/10 hover:bg-red-600 border border-red-500/20 px-3.5 py-1.5 rounded-lg transition font-medium">
                        Keluar / Ganti Peran
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- KONTEN UTAMA -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-10 relative z-10">

        <!-- Dynamic Alert Container -->
        <div id="alert-box" class="hidden p-4 rounded-xl text-sm font-medium transition-all shadow-lg border"></div>

        <!-- Bagian Atas: Form Upload (HANYA MUNCUL JIKA ADMIN) -->
        <?php if ($is_admin): ?>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-5 space-y-4 pt-4">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white leading-tight">
                    Simpan Momen <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-indigo-300">Kegiatan Organisasi</span>
                </h2>
                <p class="text-gray-400 leading-relaxed text-sm sm:text-base">
                    Panel Admin Aktif. Unggah dokumentasi program kerja, kelola arsip, dan pastikan seluruh rekam jejak kegiatan BEM terdata dengan baik.
                </p>
            </div>

            <!-- Form Upload -->
            <section class="lg:col-span-7 bg-gray-900/60 backdrop-blur-xl p-6 sm:p-8 rounded-2xl shadow-2xl border border-gray-800/60 relative overflow-hidden">
                <div class="absolute top-0 right-0 -mr-16 -mt-16 w-32 h-32 bg-blue-500/10 blur-3xl rounded-full pointer-events-none"></div>

                <h3 class="text-lg font-semibold mb-5 text-white flex items-center gap-2 relative z-10">
                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                    Unggah Dokumentasi Baru
                </h3>
                
                <form id="upload-form" class="space-y-5 relative z-10">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Judul Kegiatan</label>
                            <input type="text" name="judul" required placeholder="Contoh: Rapat Koordinasi..." class="w-full p-3 bg-gray-950/80 border border-gray-700 rounded-xl text-white placeholder-gray-600 focus:border-blue-500 outline-none transition">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Dinas / Biro</label>
                            <div class="relative">
                                <select name="dinas" required class="w-full p-3 pr-10 bg-gray-950/80 border border-gray-700 rounded-xl text-white focus:border-blue-500 outline-none transition appearance-none cursor-pointer">
                                    <option value="" disabled selected class="text-gray-500">Pilih Dinas BEM</option>
                                    <?php foreach ($dinas_list as $key => $label): ?>
                                        <option value="<?= $key; ?>" class="bg-gray-900 text-white"><?= $label; ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-3.5 pointer-events-none text-gray-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 15l5 5 5-5M7 9l5-5 5 5"></path></svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Deskripsi Singkat</label>
                        <textarea name="deskripsi" rows="2" placeholder="Tulis rincian kegiatan..." class="w-full p-3 bg-gray-950/80 border border-gray-700 rounded-xl text-white placeholder-gray-600 focus:border-blue-500 outline-none transition resize-none"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Pilih Foto</label>
                        <input type="file" name="file_dokumen" id="file_dokumen" accept="image/*" required class="w-full text-sm text-gray-400 file:mr-4 file:py-2.5 file:px-5 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-600/20 file:text-blue-400 hover:file:bg-blue-600/30 transition cursor-pointer border border-gray-700 border-dashed rounded-xl p-2 bg-gray-950/50">
                    </div>

                    <!-- PREVIEW CONTAINER -->
                    <div id="preview-container" class="hidden mt-4 space-y-2">
                        <div class="flex items-center justify-between">
                            <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Pratinjau Foto:</label>
                            <span id="preview-filename" class="text-xs text-blue-400 font-medium truncate max-w-[200px]"></span>
                        </div>
                        <div class="relative w-full h-72 bg-gray-950/90 rounded-xl border border-gray-700/80 overflow-hidden flex items-center justify-center p-2 shadow-inner">
                            <img id="image-preview" src="#" alt="Preview" class="max-h-full max-w-full object-contain rounded-lg">
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit" id="submit-btn" class="w-full sm:w-auto bg-blue-600 hover:bg-blue-500 text-white font-semibold px-8 py-3 rounded-xl transition shadow-[0_0_15px_rgba(37,99,235,0.3)]">
                            Simpan ke Arsip
                        </button>
                    </div>
                </form>
            </section>
        </div>
        <hr class="border-gray-800">
        <?php else: ?>
        <!-- Notifikasi untuk Tamu -->
        <div class="bg-blue-950/30 border border-blue-500/20 p-4 rounded-2xl flex items-center justify-between text-sm">
            <div class="flex items-center gap-3 text-blue-300">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>Anda masuk sebagai <strong>Tamu (Guest)</strong>. Anda dapat melihat dan memfilter galeri arsip, namun fitur unggah dan hapus dinonaktifkan.</span>
            </div>
        </div>
        <?php endif; ?>

        <!-- Gallery Section -->
        <section class="space-y-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <h2 class="text-2xl font-bold text-white flex items-center gap-2">
                    Galeri <span class="text-gray-500 font-light">Dokumentasi</span>
                </h2>
                
                <div class="flex items-center gap-2 overflow-x-auto pb-2 sm:pb-0 no-scrollbar">
                    <button onclick="filterDinas('all', this)" class="filter-btn active bg-blue-600/20 border border-blue-500/50 text-blue-300 px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition shadow-[0_0_10px_rgba(59,130,246,0.2)]">
                        Semua
                    </button>
                    <?php foreach ($dinas_list as $key => $label): ?>
                        <button onclick="filterDinas('<?= $key; ?>', this)" class="filter-btn bg-gray-900/80 backdrop-blur-sm border border-gray-800 text-gray-400 hover:text-white hover:bg-gray-800 px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition">
                            <?= $label; ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <div id="gallery-container" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 relative z-10">
                <?php
                $query = "SELECT * FROM dokumentasi ORDER BY id DESC";
                $get_data = mysqli_query($conn, $query);

                if (mysqli_num_rows($get_data) > 0) {
                    while ($row = mysqli_fetch_assoc($get_data)) {
                        $dinas_key = htmlspecialchars($row['dinas'] ?? 'inti');
                        $dinas_label = $dinas_list[$dinas_key] ?? strtoupper($dinas_key);
                ?>
                        <div id="card-<?= $row['id']; ?>" data-dinas="<?= $dinas_key; ?>" class="gallery-card bg-gray-900/80 backdrop-blur-md border border-gray-800 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl hover:border-gray-700 transition duration-300 flex flex-col group relative">
                            <div class="h-52 overflow-hidden bg-gray-950 cursor-pointer relative" onclick="openLightboxById(<?= $row['id']; ?>)">
                                <img src="uploads/<?= $row['nama_file']; ?>" alt="<?= htmlspecialchars($row['judul']); ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-500 opacity-90 group-hover:opacity-100">
                                <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-transparent to-transparent opacity-80"></div>
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white">
                                    <svg class="w-10 h-10 drop-shadow-lg" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                </div>
                                <span class="absolute top-3 left-3 bg-blue-900/80 border border-blue-500/30 backdrop-blur-md text-blue-100 text-[10px] font-bold px-2.5 py-1 rounded-lg uppercase tracking-wider shadow-md">
                                    <?= $dinas_label; ?>
                                </span>
                            </div>
                            <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                                <div>
                                    <h3 class="font-bold text-white text-lg leading-snug line-clamp-2"><?= htmlspecialchars($row['judul']); ?></h3>
                                    <p class="text-sm text-gray-400 mt-2 line-clamp-2 leading-relaxed"><?= htmlspecialchars($row['deskripsi']); ?></p>
                                </div>
                                
                                <!-- AREA TOMBOL BAWAH (TERMASUK DOWNLOAD) -->
                                <div class="pt-4 border-t border-gray-800 flex items-center justify-between">
                                    <span class="text-[11px] text-gray-500 font-medium flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        <?= date('d M Y', strtotime($row['created_at'])); ?>
                                    </span>

                                    <div class="flex items-center gap-2">
                                        <!-- TOMBOL DOWNLOAD (TAMPIL UNTUK SEMUA ORANG) -->
                                        <a href="uploads/<?= $row['nama_file']; ?>" download="<?= htmlspecialchars($row['judul']); ?>" class="text-[11px] text-blue-400 hover:text-blue-300 font-bold px-2.5 py-1.5 rounded-lg bg-blue-500/10 border border-blue-500/20 hover:bg-blue-500/20 transition flex items-center gap-1" title="Unduh Foto">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                            Unduh
                                        </a>

                                        <!-- TOMBOL HAPUS (HANYA UNTUK ADMIN) -->
                                        <?php if ($is_admin): ?>
                                        <button onclick="confirmDelete(<?= $row['id']; ?>)" class="text-[11px] text-red-400 hover:text-red-300 font-bold px-2.5 py-1.5 rounded-lg bg-red-500/10 border border-red-500/20 hover:bg-red-500/20 transition flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            Hapus
                                        </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                <?php 
                    }
                } else {
                    echo '<div class="col-span-full flex flex-col items-center justify-center py-16 bg-gray-900/30 rounded-2xl border border-gray-800 border-dashed">
                            <p class="text-gray-400 text-lg font-medium">Belum ada dokumentasi.</p>
                          </div>';
                }
                ?>
            </div>
        </section>
    </div>

    <!-- MODAL DELETE (Hanya dipakai Admin) -->
    <?php if ($is_admin): ?>
    <div id="delete-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 backdrop-blur-sm p-4">
        <div class="bg-gray-900 border border-gray-800 rounded-2xl max-w-sm w-full p-6 text-center space-y-4 shadow-2xl animate-fade-in">
            <div class="w-12 h-12 bg-red-500/10 border border-red-500/20 text-red-400 rounded-full flex items-center justify-center mx-auto">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
            </div>
            <h3 class="text-lg font-bold text-white">Hapus Dokumentasi?</h3>
            <p class="text-sm text-gray-400">Data dan foto kegiatan yang dihapus tidak dapat dikembalikan.</p>
            <div class="flex gap-3 pt-2">
                <button type="button" onclick="closeDeleteModal()" class="flex-1 bg-gray-800 hover:bg-gray-700 text-gray-300 font-medium py-2.5 rounded-xl transition">Batal</button>
                <button type="button" id="confirm-delete-btn" class="flex-1 bg-red-600 hover:bg-red-500 text-white font-medium py-2.5 rounded-xl transition">Ya, Hapus!</button>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- MODAL LIGHTBOX / PREVIEW FOTO -->
    <div id="lightbox-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/95 backdrop-blur-lg p-2 sm:p-6">
        <button onclick="closeLightbox()" class="absolute top-4 right-4 text-gray-300 hover:text-white bg-gray-900/80 hover:bg-red-600/80 p-3 rounded-full transition z-50 shadow-lg border border-gray-700">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
        <button onclick="prevLightboxImage()" class="absolute left-3 sm:left-6 top-1/2 -translate-y-1/2 text-gray-300 hover:text-white bg-gray-900/80 hover:bg-blue-600/80 p-3.5 rounded-full transition z-50 shadow-lg border border-gray-700">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </button>
        <button onclick="nextLightboxImage()" class="absolute right-3 sm:right-6 top-1/2 -translate-y-1/2 text-gray-300 hover:text-white bg-gray-900/80 hover:bg-blue-600/80 p-3.5 rounded-full transition z-50 shadow-lg border border-gray-700">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </button>
        
        <div class="max-w-7xl w-full h-[92vh] bg-gray-950/90 border border-gray-800/80 rounded-2xl overflow-hidden flex flex-col lg:flex-row shadow-2xl">
            <div class="flex-1 bg-black/90 flex items-center justify-center relative p-4 overflow-hidden">
                <img id="lightbox-img" src="" alt="Detail" class="max-h-full max-w-full object-contain rounded-lg drop-shadow-2xl">
            </div>
            <div class="lg:w-96 p-6 bg-gray-900/90 border-t lg:border-t-0 lg:border-l border-gray-800 flex flex-col justify-between space-y-4 shrink-0">
                <div class="space-y-3">
                    <span id="lightbox-dinas" class="inline-block bg-blue-600/20 text-blue-400 border border-blue-500/30 text-xs font-bold px-3 py-1 rounded-lg uppercase tracking-wider">BEM</span>
                    <h3 id="lightbox-title" class="text-xl sm:text-2xl font-extrabold text-white leading-snug">Judul Kegiatan</h3>
                    <p id="lightbox-desc" class="text-sm text-gray-300 leading-relaxed">Deskripsi kegiatan...</p>
                </div>
                <div class="pt-4 border-t border-gray-800/80 flex flex-col gap-2 text-xs text-gray-400">
                    <div class="flex items-center gap-1.5 text-blue-400 font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Tips: Gunakan tombol panah ← / → untuk navigasi foto.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script Utama -->
    <script src="assets/js/main.js?v=9.0"></script>
</body>
</html>