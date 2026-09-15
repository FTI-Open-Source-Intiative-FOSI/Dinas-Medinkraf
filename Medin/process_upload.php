<?php
require_once __DIR__ . '/config/database.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

if ($action === 'upload') {
    $judul = trim($_POST['judul'] ?? '');
    $dinas = trim($_POST['dinas'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if (empty($judul) || empty($dinas) || !isset($_FILES['file_dokumen'])) {
        echo json_encode(['success' => false, 'message' => 'Lengkapi semua field yang wajib diisi.']);
        exit;
    }

    $file = $_FILES['file_dokumen'];
    $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];

    if (!in_array($file['type'], $allowed_types)) {
        echo json_encode(['success' => false, 'message' => 'Format file harus berupa gambar (JPG, PNG, WEBP).']);
        exit;
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $new_filename = time() . '_' . uniqid() . '.' . $ext;
    $target_dir = __DIR__ . '/uploads/';

    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    if (move_uploaded_file($file['tmp_name'], $target_dir . $new_filename)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO dokumentasi (judul, dinas, deskripsi, nama_file, created_at) VALUES (?, ?, ?, ?, NOW())");
        mysqli_stmt_bind_param($stmt, "ssss", $judul, $dinas, $deskripsi, $new_filename);

        if (mysqli_stmt_execute($stmt)) {
            $insert_id = mysqli_insert_id($conn);
            echo json_encode([
                'success' => true,
                'message' => 'Dokumentasi berhasil diunggah!',
                'data' => [
                    'id' => $insert_id,
                    'judul' => htmlspecialchars($judul),
                    'dinas' => htmlspecialchars($dinas),
                    'deskripsi' => htmlspecialchars($deskripsi),
                    'nama_file' => $new_filename,
                    'created_at' => date('d M Y, H:i')
                ]
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menyimpan data ke database.']);
        }
        mysqli_stmt_close($stmt);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal mengunggah file gambar.']);
    }
    exit;
}

if ($action === 'delete') {
    $id = intval($_POST['id'] ?? 0);

    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID data tidak valid.']);
        exit;
    }

    // Cari file yang akan dihapus
    $stmt = mysqli_prepare($conn, "SELECT nama_file FROM dokumentasi WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($row) {
        $file_path = __DIR__ . '/uploads/' . $row['nama_file'];

        // Hapus dari database
        $del_stmt = mysqli_prepare($conn, "DELETE FROM dokumentasi WHERE id = ?");
        mysqli_stmt_bind_param($del_stmt, "i", $id);

        if (mysqli_stmt_execute($del_stmt)) {
            // Hapus file fisik jika ada
            if (file_exists($file_path)) {
                unlink($file_path);
            }
            echo json_encode(['success' => true, 'message' => 'Dokumentasi berhasil dihapus.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menghapus data dari database.']);
        }
        mysqli_stmt_close($del_stmt);
    } else {
        echo json_encode(['success' => false, 'message' => 'Data tidak ditemukan.']);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Aksi tidak dikenali.']);
exit;