<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$admin_id = $_SESSION['admin_id'];
$role = $_SESSION['role'];

// Query ruangan
if ($role == 'superadmin') {
    $result = mysqli_query($conn, "SELECT * FROM ruangan ORDER BY id DESC");
} else {
    // Admin biasa hanya melihat ruangan yang dia buat
    $result = mysqli_query($conn, "SELECT * FROM ruangan WHERE created_by = $admin_id ORDER BY id DESC");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Ruangan - E-Vote Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #7c3aed;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
            --info-color: #3b82f6;
            --dark-color: #1e293b;
            --light-gray: #f8fafc;
            --border-color: #e2e8f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }

        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Header Section */
        .header-section {
            background: white;
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            animation: fadeInDown 0.6s ease;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .header-title {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
        }

        .header-icon i {
            font-size: 28px;
            color: white;
        }

        .header-title h2 {
            margin: 0;
            color: var(--dark-color);
            font-size: 28px;
            font-weight: 700;
        }

        .header-title p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
        }

        .btn-add {
            background: linear-gradient(135deg, var(--success-color), #059669);
            border: none;
            padding: 12px 30px;
            border-radius: 12px;
            color: white;
            font-weight: 600;
            font-size: 15px;
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-add:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(16, 185, 129, 0.4);
            color: white;
        }

        /* Stats Section */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            animation: fadeInUp 0.6s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
        }

        .stat-content {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
        }

        .stat-icon.primary {
            background: linear-gradient(135deg, var(--primary-color), var(--info-color));
        }

        .stat-icon.success {
            background: linear-gradient(135deg, var(--success-color), #059669);
        }

        .stat-icon.danger {
            background: linear-gradient(135deg, var(--danger-color), #dc2626);
        }

        .stat-info h3 {
            font-size: 32px;
            font-weight: 700;
            margin: 0;
            color: var(--dark-color);
        }

        .stat-info p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
            font-weight: 500;
        }

        /* Table Section */
        .table-section {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            animation: fadeInUp 0.8s ease;
            overflow-x: auto;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .custom-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 20px;
        }

        .custom-table thead {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        }

        .custom-table thead th {
            color: white;
            font-weight: 600;
            padding: 18px 15px;
            text-align: center;
            font-size: 14px;
            border: none;
        }

        .custom-table thead th:first-child {
            border-radius: 12px 0 0 0;
        }

        .custom-table thead th:last-child {
            border-radius: 0 12px 0 0;
        }

        .custom-table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid var(--border-color);
        }

        .custom-table tbody tr:hover {
            background: #f8fafc;
            transform: scale(1.01);
        }

        .custom-table tbody td {
            padding: 20px 15px;
            vertical-align: middle;
            color: #334155;
            font-size: 14px;
        }

        .badge {
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge.bg-success {
            background: linear-gradient(135deg, var(--success-color), #059669) !important;
        }

        .badge.bg-danger {
            background: linear-gradient(135deg, var(--danger-color), #dc2626) !important;
        }

        /* Voting Control Form */
        .voting-control {
            display: flex;
            gap: 8px;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
        }

        .voting-control .form-control {
            border: 2px solid var(--border-color);
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 13px;
            transition: all 0.3s ease;
        }

        .voting-control .form-control:focus {
            border-color: var(--info-color);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        /* Action Buttons */
        .btn-action {
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            border: none;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-warning {
            background: linear-gradient(135deg, var(--warning-color), #d97706);
            color: white;
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--danger-color), #dc2626);
            color: white;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--info-color));
            color: white;
        }

        .btn-success {
            background: linear-gradient(135deg, var(--success-color), #059669);
            color: white;
        }

        .btn-info {
            background: linear-gradient(135deg, var(--info-color), #2563eb);
            color: white;
        }

        .btn-secondary {
            background: linear-gradient(135deg, #64748b, #475569);
            color: white;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }

        /* Action Group */
        .action-group {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: center;
        }

        /* Footer Actions */
        .footer-actions {
            margin-top: 25px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state i {
            font-size: 80px;
            color: #cbd5e1;
            margin-bottom: 20px;
        }

        .empty-state h4 {
            color: #64748b;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #94a3b8;
            margin-bottom: 25px;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .custom-table {
                font-size: 13px;
            }

            .custom-table thead th,
            .custom-table tbody td {
                padding: 15px 10px;
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 15px;
            }

            .header-section {
                padding: 20px;
            }

            .header-content {
                flex-direction: column;
                align-items: flex-start;
            }

            .header-title h2 {
                font-size: 24px;
            }

            .btn-add {
                width: 100%;
                justify-content: center;
            }

            .table-section {
                padding: 20px;
            }

            .custom-table {
                font-size: 12px;
            }

            .custom-table thead th,
            .custom-table tbody td {
                padding: 12px 8px;
            }

            .voting-control {
                flex-direction: column;
            }

            .voting-control .form-control {
                width: 100%;
            }

            .action-group {
                flex-direction: column;
                width: 100%;
            }

            .btn-action {
                width: 100%;
                justify-content: center;
            }

            .stat-icon {
                width: 50px;
                height: 50px;
                font-size: 20px;
            }

            .stat-info h3 {
                font-size: 24px;
            }
        }

        @media (max-width: 480px) {
            .header-icon {
                width: 50px;
                height: 50px;
            }

            .header-icon i {
                font-size: 24px;
            }

            .header-title h2 {
                font-size: 20px;
            }

            .custom-table thead th,
            .custom-table tbody td {
                padding: 10px 6px;
                font-size: 11px;
            }

            .badge {
                padding: 6px 12px;
                font-size: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Header Section -->
        <div class="header-section">
            <div class="header-content">
                <div class="header-title">
                    <div class="header-icon">
                        <i class="fas fa-door-open"></i>
                    </div>
                    <div>
                        <h2>Kelola Ruangan</h2>
                        <p>Manajemen ruangan voting dan monitoring status</p>
                    </div>
                </div>
                <a href="tambah_ruangan.php" class="btn-add">
                    <i class="fas fa-plus-circle"></i>
                    Tambah Ruangan Baru
                </a>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="stats-grid">
            <?php
            // Hitung statistik
            $total_ruangan = mysqli_num_rows($result);
            mysqli_data_seek($result, 0); // Reset pointer
            
            $aktif = 0;
            $berhenti = 0;
            while ($row = mysqli_fetch_assoc($result)) {
                if ($row['status_voting'] == 'aktif') $aktif++;
                else $berhenti++;
            }
            mysqli_data_seek($result, 0); // Reset lagi untuk tabel
            ?>
            <div class="stat-card">
                <div class="stat-content">
                    <div class="stat-icon primary">
                        <i class="fas fa-door-open"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= $total_ruangan ?></h3>
                        <p>Total Ruangan</p>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-content">
                    <div class="stat-icon success">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= $aktif ?></h3>
                        <p>Voting Aktif</p>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-content">
                    <div class="stat-icon danger">
                        <i class="fas fa-stop-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= $berhenti ?></h3>
                        <p>Voting Berhenti</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table Section -->
        <div class="table-section">
            <h4 style="color: var(--dark-color); font-weight: 700; margin-bottom: 20px;">
                <i class="fas fa-list me-2"></i>Daftar Ruangan
            </h4>
            
            <?php if ($total_ruangan > 0): ?>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Ruangan</th>
                            <th>Deskripsi</th>
                            <th>Dibuat</th>
                            <th>Status</th>
                            <th>Kontrol Voting</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)): 
                            $id_ruangan = $row['id'];

                            // Cek apakah ruangan sudah memiliki paslon
                            $cek_paslon = mysqli_query($conn, "SELECT COUNT(*) AS jml FROM paslon WHERE ruangan_id = $id_ruangan");
                            $has_paslon = mysqli_fetch_assoc($cek_paslon)['jml'] > 0;
                        ?>
                            <tr>
                                <td class="text-center"><strong><?= $no++; ?></strong></td>
                                <td>
                                    <strong style="color: var(--primary-color);">
                                        <?= htmlspecialchars($row['nama_ruangan']); ?>
                                    </strong>
                                </td>
                                <td><?= htmlspecialchars($row['deskripsi']); ?></td>
                                <td>
                                    <small>
                                        <i class="far fa-calendar-alt me-1"></i>
                                        <?= date('d M Y', strtotime($row['created_at'])); ?>
                                    </small>
                                </td>
                                <td class="text-center">
                                    <?= $row['status_voting'] == 'aktif' 
                                        ? '<span class="badge bg-success"><i class="fas fa-play me-1"></i>Aktif</span>' 
                                        : '<span class="badge bg-danger"><i class="fas fa-stop me-1"></i>Berhenti</span>'; ?>
                                </td>
                                <td>
                                    <form method="POST" action="update_voting_status.php" class="voting-control">
                                        <input type="hidden" name="ruangan_id" value="<?= $row['id']; ?>">
                                        
                                        <button type="submit" name="status" value="<?= $row['status_voting'] == 'aktif' ? 'berhenti' : 'aktif' ?>" 
                                                class="btn btn-<?= $row['status_voting'] == 'aktif' ? 'danger' : 'success' ?> btn-sm">
                                            <i class="fas fa-<?= $row['status_voting'] == 'aktif' ? 'stop' : 'play' ?> me-1"></i>
                                            <?= $row['status_voting'] == 'aktif' ? 'Stop' : 'Buka' ?>
                                        </button>

                                        <input type="datetime-local" name="waktu_tutup" class="form-control form-control-sm" 
                                               value="<?= $row['waktu_tutup'] ? date('Y-m-d\TH:i', strtotime($row['waktu_tutup'])) : ''; ?>" 
                                               style="width:160px;">
                                        <button type="submit" name="set_waktu" value="1" class="btn btn-info btn-sm">
                                            <i class="far fa-clock me-1"></i>Set
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <div class="action-group">
                                        <a href="ruangan_edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-action btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="ruangan_hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-action btn-sm" onclick="return confirm('Yakin hapus ruangan ini?')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                        <?php if ($has_paslon): ?>
                                            <a href="list_token.php?id=<?= $row['id']; ?>" class="btn btn-primary btn-action btn-sm">
                                                <i class="fas fa-ticket-alt"></i> Token
                                            </a>
                                        <?php else: ?>
                                            <button class="btn btn-secondary btn-action btn-sm" disabled>
                                                <i class="fas fa-ban"></i> Belum Ada Paslon
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h4>Belum Ada Ruangan</h4>
                <p>Mulai dengan membuat ruangan voting pertama Anda</p>
                <a href="tambah_ruangan.php" class="btn-add">
                    <i class="fas fa-plus-circle"></i>
                    Buat Ruangan Sekarang
                </a>
            </div>
            <?php endif; ?>

            <div class="footer-actions">
                <a href="index.php" class="btn btn-secondary btn-action">
                    <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto submit saat waktu tutup diubah (optional)
        document.querySelectorAll('input[name="waktu_tutup"]').forEach(input => {
            input.addEventListener('change', function() {
                const setButton = this.closest('form').querySelector('button[name="set_waktu"]');
                setButton.style.animation = 'pulse 0.5s ease';
            });
        });

        // Konfirmasi sebelum stop voting
        document.querySelectorAll('button[value="berhenti"]').forEach(btn => {
            btn.addEventListener('click', function(e) {
                if (!confirm('Yakin ingin menghentikan voting di ruangan ini?')) {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>