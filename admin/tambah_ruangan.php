<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$admin_id = $_SESSION['admin_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_ruangan']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    // Tambahkan created_by
    mysqli_query($conn, "INSERT INTO ruangan (nama_ruangan, deskripsi, created_by) VALUES ('$nama', '$deskripsi', $admin_id)");
    header("Location: ruangan.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Ruangan - E-Vote</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3>Tambah Ruangan</h3>
    <form method="post">
        <div class="mb-3">
            <label>Nama Ruangan</label>
            <input type="text" name="nama_ruangan" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="ruangan.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>
