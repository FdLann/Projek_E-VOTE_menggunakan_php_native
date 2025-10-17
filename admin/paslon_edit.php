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

// --- Cegah admin biasa mengedit data admin lain (opsional untuk keamanan) ---
if ($admin_role !== 'superadmin') {
    $cek_ruangan = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT r.created_by 
        FROM ruangan r
        JOIN paslon p ON p.ruangan_id = r.id
        WHERE p.id = '$id'
    "));
    if ($cek_ruangan && $cek_ruangan['created_by'] != $admin_id) {
        die("<h4 style='color:red;text-align:center;'>❌ Akses ditolak! Anda tidak dapat mengedit paslon milik admin lain.</h4>");
    }
}


// --- Ambil daftar ruangan ---
$ruangan = mysqli_query($conn, "SELECT * FROM ruangan ORDER BY nama_ruangan ASC");

// --- Proses update ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_paslon = mysqli_real_escape_string($conn, $_POST['nama_paslon']);
    $visi_misi = mysqli_real_escape_string($conn, $_POST['visi_misi']);
    $ruangan_id = intval($_POST['ruangan_id']);
    $foto_lama = $data['foto'];
    $foto_baru = $foto_lama;

    // Upload foto baru jika ada
    if (!empty($_FILES['foto']['name'])) {
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($ext, $allowed_ext)) {
            $foto_baru = "paslon_" . time() . "." . $ext;
            $target_path = "../uploads/" . $foto_baru;

            // Hapus foto lama jika ada
            if ($foto_lama && file_exists("../uploads/" . $foto_lama)) {
                unlink("../uploads/" . $foto_lama);
            }

            move_uploaded_file($_FILES['foto']['tmp_name'], $target_path);
        }
    }

    // Update data
    $query = "
        UPDATE paslon 
        SET nama_paslon='$nama_paslon', visi_misi='$visi_misi', 
            ruangan_id='$ruangan_id', foto='$foto_baru'
        WHERE id='$id'
    ";
    mysqli_query($conn, $query);

    header("Location: paslon.php?update=success");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Paslon - E-Vote</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 mb-5 p-4 bg-white shadow-sm rounded">
    <h3 class="mb-4">Edit Pasangan Calon</h3>
    
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Nama Paslon</label>
            <input type="text" name="nama_paslon" class="form-control" 
                   value="<?= htmlspecialchars($data['nama_paslon']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Pilih Ruangan</label>
            <select name="ruangan_id" class="form-select" required>
                <?php while ($r = mysqli_fetch_assoc($ruangan)): ?>
                    <option value="<?= $r['id']; ?>" 
                        <?= $r['id'] == $data['ruangan_id'] ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($r['nama_ruangan']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Foto</label><br>
            <?php if ($data['foto']): ?>
                <img src="../uploads/<?= htmlspecialchars($data['foto']); ?>" 
                     width="100" class="mb-2 rounded border">
            <?php endif; ?>
            <input type="file" name="foto" accept="image/*" class="form-control">
            <small class="text-muted">Biarkan kosong jika tidak ingin mengubah foto.</small>
        </div>

        <div class="mb-3">
            <label class="form-label">Visi & Misi</label>
            <textarea name="visi_misi" class="form-control" rows="5"><?= htmlspecialchars($data['visi_misi']); ?></textarea>
        </div>

        <div class="d-flex justify-content-between">
            <a href="paslon.php" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Update Data</button>
        </div>
    </form>
</div>
</body>
</html>
