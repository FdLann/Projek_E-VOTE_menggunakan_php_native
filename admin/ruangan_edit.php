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

// Ambil data ruangan
if ($role == 'superadmin') {
    $query = mysqli_query($conn, "SELECT * FROM ruangan WHERE id=$id");
} else {
    // Admin biasa hanya bisa edit ruangan miliknya
    $query = mysqli_query($conn, "SELECT * FROM ruangan WHERE id=$id AND created_by=$admin_id");
}
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Ruangan tidak ditemukan atau Anda tidak memiliki izin untuk mengedit.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_ruangan']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    mysqli_query($conn, "UPDATE ruangan SET nama_ruangan='$nama', deskripsi='$deskripsi' WHERE id=$id");
    header("Location: ruangan.php");
    exit;
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Ruangan - E-Vote</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3>Edit Ruangan</h3>
    <form method="post">
        <div class="mb-3">
            <label>Nama Ruangan</label>
            <input type="text" name="nama_ruangan" class="form-control" value="<?= $data['nama_ruangan']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control"><?= $data['deskripsi']; ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="ruangan.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>
