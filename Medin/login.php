<?php
require_once __DIR__ . '/config/database.php';
session_start();

$error = '';

// username:admin password:12345
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = mysqli_prepare($conn, "SELECT * FROM admin WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['role'] = 'admin';
            $_SESSION['admin_username'] = $row['username'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Arsip BEM</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0b0f19] text-gray-200 min-h-screen flex items-center justify-center p-4">
    <div class="bg-gray-900/80 backdrop-blur-xl border border-gray-800 p-8 rounded-3xl max-w-md w-full shadow-2xl space-y-6">
        <div class="text-center space-y-2">
            <h1 class="text-2xl font-bold text-white">Login Admin</h1>
            <p class="text-xs text-gray-400">Masukkan kredensial admin untuk mengelola arsip</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="bg-red-500/10 border border-red-500/20 text-red-400 text-sm p-3 rounded-xl text-center">
                <?= $error; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Username</label>
                <input type="text" name="username" required placeholder="Contoh: admin" class="w-full p-3 bg-gray-950/80 border border-gray-700 rounded-xl text-white outline-none focus:border-blue-500 transition">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Password</label>
                <input type="password" name="password" required placeholder="••••••••" class="w-full p-3 bg-gray-950/80 border border-gray-700 rounded-xl text-white outline-none focus:border-blue-500 transition">
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-semibold py-3 rounded-xl transition shadow-[0_0_15px_rgba(37,99,235,0.3)]">
                Masuk Sistem
            </button>
        </form>
        <div class="text-center">
            <a href="index.php" class="text-xs text-gray-500 hover:text-gray-300 transition">← Kembali ke Pilihan Peran</a>
        </div>
    </div>
</body>
</html>