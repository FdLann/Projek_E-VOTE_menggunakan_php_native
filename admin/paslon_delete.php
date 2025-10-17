<?php
session_start();
include '../config/db.php';

// --- Cek login ---
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$admin_id = $_SESSION['admin_id'];
$admin_role = $_SESSION['role'] ?? 'admin';

// --- Validasi ID paslon ---
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: paslon.php");
    exit;
}
$id = intval($_GET['id']);

// --- Ambil data paslon ---
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM paslon WHERE id='$id'"));
if (!$data) {
    header("Location: paslon.php");
    exit;
}

// --- Jika admin biasa, pastikan hanya bisa hapus paslon di ruangan miliknya ---
if ($admin_role !== 'superadmin') {
    $cek_ruangan = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT r.admin_id 
        FROM ruangan r
        JOIN paslon p ON p.ruangan_id = r.id
        WHERE p.id = '$id'
    "));
    if ($cek_ruangan && $cek_ruangan['admin_id'] != $admin_id) {
        die("<h4 style='color:red;text-align:center;'>❌ Akses ditolak! Anda tidak dapat menghapus paslon milik admin lain.</h4>");
    }
}

// --- Hapus foto jika ada ---
if (!empty($data['foto']) && file_exists("../uploads/" . $data['foto'])) {
    unlink("../uploads/" . $data['foto']);
}

// --- Hapus data paslon ---
mysqli_query($conn, "DELETE FROM paslon WHERE id='$id'");

// --- Redirect kembali ---
header("Location: paslon.php?delete=success");
exit;
?>
