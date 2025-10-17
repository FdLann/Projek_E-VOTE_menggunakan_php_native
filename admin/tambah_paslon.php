<?php
session_start();
include '../config/db.php';
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$admin_id = $_SESSION['admin_id'];
$role = $_SESSION['role'];

// Superadmin bisa lihat semua ruangan, admin hanya ruangan yang dia buat
if ($role === 'superadmin') {
    $ruangan = mysqli_query($conn, "SELECT * FROM ruangan ORDER BY nama_ruangan ASC");
} else {
    $ruangan = mysqli_query($conn, "SELECT * FROM ruangan WHERE created_by = '$admin_id' ORDER BY nama_ruangan ASC");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_paslon = mysqli_real_escape_string($conn, $_POST['nama_paslon']);
    $visi_misi = mysqli_real_escape_string($conn, $_POST['visi_misi']);
    $ruangan_id = intval($_POST['ruangan_id']);
    $created_by = $admin_id; // Simpan ID pembuat

    // Upload foto jika ada
    $foto_name = "";
    if (!empty($_FILES['foto']['name'])) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto_name = "paslon_" . time() . "." . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], "../uploads/" . $foto_name);
    }

    // Simpan ke database
    $query = "INSERT INTO paslon (nama_paslon, foto, visi_misi, ruangan_id, created_by)
              VALUES ('$nama_paslon', '$foto_name', '$visi_misi', '$ruangan_id', '$created_by')";
    mysqli_query($conn, $query);

    header("Location: paslon.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Paslon - E-Vote</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3>Tambah Pasangan Calon</h3>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Nama Paslon</label>
            <input type="text" name="nama_paslon" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Pilih Ruangan</label>
            <select name="ruangan_id" class="form-control" required>
                <option value="">-- Pilih Ruangan --</option>
                <?php while ($r = mysqli_fetch_assoc($ruangan)): ?>
                    <option value="<?= $r['id']; ?>"><?= htmlspecialchars($r['nama_ruangan']); ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Foto (opsional)</label>
            <input type="file" name="foto" accept="image/*" class="form-control">
        </div>

        <div class="mb-3">
            <label>Visi & Misi</label>
            <textarea name="visi_misi" class="form-control" rows="5"></textarea>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="paslon.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>
