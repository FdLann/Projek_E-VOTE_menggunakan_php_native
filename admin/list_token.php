<?php
session_start();
include '../config/db.php';

// Cek login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$admin_id = $_SESSION['admin_id'];
$admin_role = $_SESSION['role'] ?? 'admin';

// Validasi ID ruangan
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Ruangan tidak ditemukan!");
}
$ruangan_id = intval($_GET['id']);

// Ambil data ruangan
$ruangan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM ruangan WHERE id = $ruangan_id"));
if (!$ruangan) {
    die("Data ruangan tidak ditemukan!");
}

// 🔒 Jika admin biasa, pastikan hanya bisa mengelola ruangan miliknya
if ($admin_role !== 'superadmin') {
    $cek_ruangan = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT created_by FROM ruangan WHERE id = $ruangan_id
    "));
    if ($cek_ruangan && $cek_ruangan['created_by'] != $admin_id) {
        die("<h4 style='color:red;text-align:center;'>❌ Akses ditolak! Anda tidak berhak melihat token ruangan ini.</h4>");
    }
}

// 🧹 Hapus semua token yang sudah digunakan
if (isset($_GET['hapus_digunakan'])) {
    mysqli_query($conn, "DELETE FROM token WHERE ruangan_id = $ruangan_id AND status = 'sudah digunakan'");
    echo "<script>alert('🗑 Semua token yang sudah digunakan berhasil dihapus!'); window.location.href='list_token.php?id=$ruangan_id';</script>";
    exit;
}

// 🔍 Pencarian token / pengguna
$search = "";
if (isset($_GET['cari']) && !empty($_GET['cari'])) {
    $search = mysqli_real_escape_string($conn, $_GET['cari']);
    $data_token = mysqli_query($conn, "
        SELECT * FROM token 
        WHERE ruangan_id = $ruangan_id 
        AND (kode LIKE '%$search%' OR digunakan_oleh LIKE '%$search%')
        ORDER BY id DESC
    ");
} else {
    $data_token = mysqli_query($conn, "
        SELECT * FROM token 
        WHERE ruangan_id = $ruangan_id 
        ORDER BY id DESC
    ");
}

// ➕ Generate token baru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate'])) {
    $jumlah = intval($_POST['jumlah']);

    // Fungsi generate kode token unik
    function generateKode($length = 8) {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $kode = '';
        for ($i = 0; $i < $length; $i++) {
            $kode .= $chars[rand(0, strlen($chars) - 1)];
        }
        return $kode;
    }

    $sukses = 0;
    for ($i = 0; $i < $jumlah; $i++) {
        $kode = generateKode();
        $cek = mysqli_query($conn, "SELECT id FROM token WHERE kode='$kode'");
        if (mysqli_num_rows($cek) == 0) {
            $query = "
                INSERT INTO token (kode, ruangan_id, status, created_by)
                VALUES ('$kode', '$ruangan_id', 'belum digunakan', '$admin_id')
            ";
            if (mysqli_query($conn, $query)) $sukses++;
        } else {
            $i--; // ulang jika duplikat
        }
    }

    echo "<script>alert('✅ Berhasil generate $sukses token baru!'); window.location.href='list_token.php?id=$ruangan_id';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Token Ruangan <?= htmlspecialchars($ruangan['nama_ruangan']); ?> - E-Vote</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .token-box {
            font-family: monospace;
            background: #f9f9f9;
            border-radius: 8px;
            padding: 6px 10px;
            display: inline-block;
            font-size: 15px;
        }
        .table td, .table th {
            vertical-align: middle;
        }
    </style>
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center flex-wrap">
            <h4>Token - <?= htmlspecialchars($ruangan['nama_ruangan']); ?></h4>
            <a href="ruangan.php" class="btn btn-light btn-sm">⬅ Kembali</a>
        </div>

        <div class="card-body">
            <!-- 🔍 Search Bar -->
            <form method="GET" class="mb-3 d-flex align-items-center gap-2 flex-wrap">
                <input type="hidden" name="id" value="<?= $ruangan_id; ?>">
                <input type="text" name="cari" class="form-control w-auto" placeholder="Cari token atau pengguna..."
                       value="<?= htmlspecialchars($search); ?>">
                <button type="submit" class="btn btn-primary">Cari</button>
                <a href="list_token.php?id=<?= $ruangan_id; ?>" class="btn btn-secondary">Reset</a>
            </form>

            <!-- Form Generate Token -->
            <form method="POST" class="mb-4 d-flex align-items-center gap-2 flex-wrap">
                <input type="number" name="jumlah" class="form-control w-auto" placeholder="Jumlah token" min="1" required>
                <button type="submit" name="generate" class="btn btn-success">+ Generate Token</button>
                <button type="button" class="btn btn-secondary" onclick="copyAll()">📋 Salin Semua</button>
                <a href="list_token.php?id=<?= $ruangan_id; ?>&hapus_digunakan=1" 
                   class="btn btn-danger"
                   onclick="return confirm('Yakin ingin menghapus semua token yang sudah digunakan?')">
                   🗑 Hapus Token Digunakan
                </a>
            </form>

            <!-- Table Token -->
            <table class="table table-bordered table-hover">
                <thead class="table-dark text-center">
                    <tr>
                        <th>No</th>
                        <th>Kode Token</th>
                        <th>Status</th>
                        <th>Digunakan Oleh</th>
                        <th>Waktu Gunakan</th>
                        <th>Dibuat Oleh</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($data_token) == 0): ?>
                        <tr><td colspan="6" class="text-center text-muted">Belum ada token ditemukan.</td></tr>
                    <?php else: $no = 1; while ($t = mysqli_fetch_assoc($data_token)) : 
                        $creator = mysqli_fetch_assoc(mysqli_query($conn, "SELECT username FROM admin WHERE id = '{$t['created_by']}'"));
                    ?>
                        <tr class="text-center">
                            <td><?= $no++; ?></td>
                            <td><span class="token-box"><?= htmlspecialchars($t['kode']); ?></span></td>
                            <td>
                                <?php if ($t['status'] == 'sudah digunakan'): ?>
                                    <span class="badge bg-danger">Sudah digunakan</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Belum digunakan</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($t['digunakan_oleh'] ?: '-'); ?></td>
                            <td><?= $t['waktu_gunakan'] ?: '-'; ?></td>
                            <td><?= htmlspecialchars($creator['username'] ?? 'Tidak diketahui'); ?></td>
                        </tr>
                    <?php endwhile; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function copyAll() {
    const tokens = Array.from(document.querySelectorAll('.token-box')).map(el => el.textContent).join('\n');
    navigator.clipboard.writeText(tokens);
    alert('✅ Semua token berhasil disalin ke clipboard!');
}
</script>
</body>
</html>
