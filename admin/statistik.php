<?php
session_start();
include '../config/db.php';
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$ruangan = mysqli_query($conn, "SELECT * FROM ruangan ORDER BY nama_ruangan ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistik Suara per Ruangan - E-Vote</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-bottom: 50px;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .navbar .btn {
            border-radius: 20px;
            padding: 8px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .navbar .btn-outline-primary {
            border: 2px solid #667eea;
            color: #667eea;
        }

        .navbar .btn-outline-primary:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-color: transparent;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .navbar .btn-danger {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            border: none;
        }

        .navbar .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(245, 87, 108, 0.4);
        }

        .main-container {
            padding: 40px 0;
        }

        .page-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .page-header h2 {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .page-header p {
            color: #718096;
            margin-bottom: 0;
        }

        .stats-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .stats-card h5 {
            color: #2d3748;
            font-weight: 700;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .stats-card h5 i {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
        }

        .table-container {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 18px 15px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        .table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid #f1f1f1;
        }

        .table tbody tr:hover {
            background: linear-gradient(90deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
            transform: scale(1.01);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .table tbody td {
            padding: 20px 15px;
            vertical-align: middle;
            color: #2d3748;
            font-weight: 500;
        }

        .room-name {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 600;
        }

        .room-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
        }

        .badge-number {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 8px 15px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .btn-view-stats {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 10px 25px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-view-stats:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 60px 30px;
        }

        .empty-state i {
            font-size: 4rem;
            color: #cbd5e0;
            margin-bottom: 20px;
        }

        .empty-state h5 {
            color: #718096;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #a0aec0;
        }

        .info-box {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            border-left: 4px solid #667eea;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .info-box i {
            color: #667eea;
            margin-right: 10px;
        }

        .info-box p {
            margin: 0;
            color: #2d3748;
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .room-name {
                flex-direction: column;
                text-align: center;
            }
            
            .table-responsive {
                border-radius: 15px;
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stats-card {
            animation: fadeInUp 0.6s ease-out;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light sticky-top">
  <div class="container">
    <a class="navbar-brand" href="index.php">
        <i class="fas fa-vote-yea"></i> E-Vote Admin
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <div class="d-flex align-items-center gap-2 flex-wrap">
        <a href="index.php" class="btn btn-outline-primary btn-sm">
            <i class="fas fa-home"></i> Dashboard
        </a>
        <a href="ruangan.php" class="btn btn-outline-primary btn-sm">
            <i class="fas fa-building"></i> Kelola Ruangan
        </a>
        <a href="paslon.php" class="btn btn-outline-primary btn-sm">
            <i class="fas fa-users"></i> Kelola Paslon
        </a>
        <a href="logout.php" class="btn btn-danger btn-sm">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
      </div>
    </div>
  </div>
</nav>

<!-- Main Content -->
<div class="main-container">
    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <h2><i class="fas fa-chart-line"></i> Statistik Suara per Ruangan</h2>
            <p>Monitor dan analisis hasil perhitungan suara di setiap ruangan pemilihan</p>
        </div>

        <!-- Stats Card -->
        <div class="stats-card">
            <h5>
                <i><i class="fas fa-building"></i></i>
                Daftar Ruangan Pemilihan
            </h5>

            <!-- Info Box -->
            <div class="info-box">
                <i class="fas fa-info-circle"></i>
                <strong>Pilih ruangan</strong> untuk melihat detail statistik dan hasil perhitungan suara secara lengkap
            </div>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th width="80" class="text-center">NO</th>
                            <th>NAMA RUANGAN</th>
                            <th width="200" class="text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($ruangan) == 0): ?>
                            <tr>
                                <td colspan="3">
                                    <div class="empty-state">
                                        <i class="fas fa-inbox"></i>
                                        <h5>Belum Ada Ruangan</h5>
                                        <p>Silakan tambahkan ruangan pemilihan terlebih dahulu</p>
                                        <a href="ruangan.php" class="btn btn-view-stats mt-3">
                                            <i class="fas fa-plus"></i> Tambah Ruangan
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php else: 
                            $no = 1; 
                            while ($r = mysqli_fetch_assoc($ruangan)) : 
                        ?>
                            <tr>
                                <td class="text-center">
                                    <span class="badge-number"><?= $no++; ?></span>
                                </td>
                                <td>
                                    <div class="room-name">
                                        <div class="room-icon">
                                            <i class="fas fa-door-open"></i>
                                        </div>
                                        <span><?= htmlspecialchars($r['nama_ruangan']); ?></span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <a href="statistik_detail.php?id=<?= $r['id']; ?>" class="btn btn-view-stats">
                                        <i class="fas fa-chart-pie"></i>
                                        Lihat Statistik
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if (mysqli_num_rows($ruangan) > 0): ?>
            <div class="mt-4 text-center">
                <small class="text-muted">
                    <i class="fas fa-database"></i> 
                    Total <?= mysqli_num_rows($ruangan); ?> ruangan terdaftar dalam sistem
                </small>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>