<?php
session_start();
include '../config/db.php';

// Cek superadmin
if (!isset($_SESSION['admin_id']) || $_SESSION['role'] != 'superadmin') {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("ID admin tidak ditemukan.");
}

$admin_id = intval($_GET['id']);

// Superadmin tidak bisa hapus diri sendiri
if ($_SESSION['admin_id'] == $admin_id) {
    die("Anda tidak bisa menghapus akun superadmin sendiri!");
}

// Hapus admin
mysqli_query($conn, "DELETE FROM admin WHERE id=$admin_id");

header("Location: admin_list.php");
exit;
?>