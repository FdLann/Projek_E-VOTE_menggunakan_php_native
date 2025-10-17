<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$id = intval($_GET['id']);
$admin_id = $_SESSION['admin_id'];
$role = $_SESSION['role'];

// Hanya superadmin bisa hapus semua, admin biasa hanya ruangan miliknya
if ($role == 'superadmin') {
    mysqli_query($conn, "DELETE FROM ruangan WHERE id=$id");
} else {
    mysqli_query($conn, "DELETE FROM ruangan WHERE id=$id AND created_by=$admin_id");
}

header("Location: ruangan.php");
exit;
?>