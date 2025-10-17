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

// Ambil data admin
$result = mysqli_query($conn, "SELECT * FROM admin WHERE id=$admin_id");
$admin = mysqli_fetch_assoc($result);
if (!$admin) die("Admin tidak ditemukan.");

// Superadmin tidak bisa edit role dirinya sendiri
$self_edit = ($_SESSION['admin_id'] == $admin_id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = htmlspecialchars(trim($_POST['username']));
    $password = $_POST['password']; // kosong jika tidak ganti
    $role = $_POST['role'];

    // Cek username unik kecuali untuk admin ini
    $check = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username' AND id != $admin_id");
    if(mysqli_num_rows($check) > 0){
        $error = "Username sudah terpakai!";
    } else {
        if (!empty($password)) {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            mysqli_query($conn, "UPDATE admin SET username='$username', password='$password_hash', role='$role' WHERE id=$admin_id");
        } else {
            mysqli_query($conn, "UPDATE admin SET username='$username', role='$role' WHERE id=$admin_id");
        }
        $success = "Admin berhasil diperbarui!";
        // Refresh data
        $result = mysqli_query($conn, "SELECT * FROM admin WHERE id=$admin_id");
        $admin = mysqli_fetch_assoc($result);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Admin - E-Vote</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3>Edit Admin</h3>
    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= $error; ?></div>
    <?php elseif(isset($success)): ?>
        <div class="alert alert-success"><?= $success; ?></div>
    <?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($admin['username']); ?>" required>
        </div>
        <div class="mb-3">
            <label>Password (Kosong jika tidak ingin diganti)</label>
            <input type="password" name="password" class="form-control">
        </div>
        <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-control" <?= $self_edit ? "disabled" : "" ?>>
                <option value="admin" <?= $admin['role']=='admin' ? 'selected' : '' ?>>Admin</option>
                <option value="superadmin" <?= $admin['role']=='superadmin' ? 'selected' : '' ?>>Superadmin</option>
            </select>
            <?php if($self_edit): ?>
                <input type="hidden" name="role" value="superadmin">
                <small class="text-muted">Anda tidak bisa mengubah role sendiri</small>
            <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
        <a href="admin_list.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>
