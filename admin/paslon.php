<?php
session_start();
include '../config/db.php';
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$admin_id = $_SESSION['admin_id'];
$role = $_SESSION['role'];

// Superadmin melihat semua paslon
if ($role === 'superadmin') {
    $query = "
        SELECT paslon.*, ruangan.nama_ruangan 
        FROM paslon 
        JOIN ruangan ON paslon.ruangan_id = ruangan.id
        ORDER BY paslon.id DESC
    ";
} else {
    // Admin biasa hanya melihat paslon yang dia buat
    // atau yang berasal dari ruangan yang dia buat
    $query = "
        SELECT paslon.*, ruangan.nama_ruangan 
        FROM paslon 
        JOIN ruangan ON paslon.ruangan_id = ruangan.id
        WHERE paslon.created_by = $admin_id
           OR ruangan.created_by = $admin_id
        ORDER BY paslon.id DESC
    ";
}

$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Paslon - E-Vote Admin</title>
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
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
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

        .stat-icon.warning {
            background: linear-gradient(135deg, var(--warning-color), #d97706);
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

        /* Content Section */
        .content-section {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            animation: fadeInUp 0.8s ease;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .section-header h4 {
            color: var(--dark-color);
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Paslon Grid */
        .paslon-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
            margin-top: 25px;
        }

        .paslon-card {
            background: white;
            border: 2px solid var(--border-color);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s ease;
            position: relative;
        }

        .paslon-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
            border-color: var(--primary-color);
        }

        .paslon-header {
            position: relative;
            height: 180px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .paslon-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.2);
        }

        .paslon-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid white;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 1;
        }

        .no-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            border: 5px solid white;
            position: relative;
            z-index: 1;
        }

        .no-photo i {
            font-size: 50px;
            color: white;
        }

        .paslon-body {
            padding: 20px;
        }

        .paslon-name {
            font-size: 18px;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .paslon-room {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.1), rgba(124, 58, 237, 0.1));
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 13px;
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 12px;
        }

        .paslon-visi {
            font-size: 13px;
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 15px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .paslon-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            color: #94a3b8;
            margin-bottom: 15px;
            padding-top: 12px;
            border-top: 1px solid var(--border-color);
        }

        .paslon-actions {
            display: flex;
            gap: 8px;
        }

        .btn-action {
            flex: 1;
            padding: 10px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            border: none;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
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

        /* Footer Actions */
        .footer-actions {
            margin-top: 25px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn-secondary {
            background: linear-gradient(135deg, #64748b, #475569);
            color: white;
            padding: 12px 25px;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(100, 116, 139, 0.3);
            color: white;
        }

        /* Responsive */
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

            .content-section {
                padding: 20px;
            }

            .paslon-grid {
                grid-template-columns: 1fr;
            }

            .section-header {
                flex-direction: column;
                align-items: flex-start;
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

            .paslon-header {
                height: 150px;
            }

            .paslon-photo,
            .no-photo {
                width: 100px;
                height: 100px;
            }

            .no-photo i {
                font-size: 40px;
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
                        <i class="fas fa-users"></i>
                    </div>
                    <div>
                        <h2>Kelola Pasangan Calon</h2>
                        <p>Manajemen data kandidat dan informasi paslon</p>
                    </div>
                </div>
                <a href="tambah_paslon.php" class="btn-add">
                    <i class="fas fa-plus-circle"></i>
                    Tambah Paslon Baru
                </a>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="stats-grid">
            <?php
            // Hitung statistik
            $total_paslon = mysqli_num_rows($result);
            mysqli_data_seek($result, 0);
            
            // Hitung jumlah ruangan unik
            $ruangan_set = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $ruangan_set[$row['ruangan_id']] = true;
            }
            $total_ruangan = count($ruangan_set);
            mysqli_data_seek($result, 0);
            
            // Hitung paslon dengan foto
            $with_photo = 0;
            while ($row = mysqli_fetch_assoc($result)) {
                if (!empty($row['foto'])) $with_photo++;
            }
            mysqli_data_seek($result, 0);
            ?>
            <div class="stat-card">
                <div class="stat-content">
                    <div class="stat-icon primary">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= $total_paslon ?></h3>
                        <p>Total Paslon</p>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-content">
                    <div class="stat-icon success">
                        <i class="fas fa-door-open"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= $total_ruangan ?></h3>
                        <p>Ruangan Aktif</p>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-content">
                    <div class="stat-icon warning">
                        <i class="fas fa-camera"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= $with_photo ?></h3>
                        <p>Paslon dengan Foto</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Section -->
        <div class="content-section">
            <div class="section-header">
                <h4>
                    <i class="fas fa-list"></i>
                    Daftar Pasangan Calon
                </h4>
            </div>

            <?php if ($total_paslon > 0): ?>
            <div class="paslon-grid">
                <?php 
                $no = 1;
                while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="paslon-card">
                        <div class="paslon-header">
                            <?php if ($row['foto']): ?>
                                <img src="../uploads/<?= $row['foto']; ?>" alt="<?= htmlspecialchars($row['nama_paslon']); ?>" class="paslon-photo">
                            <?php else: ?>
                                <div class="no-photo">
                                    <i class="fas fa-user-tie"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="paslon-body">
                            <div class="paslon-name">
                                <i class="fas fa-certificate" style="color: var(--warning-color); font-size: 14px;"></i>
                                <?= htmlspecialchars($row['nama_paslon']); ?>
                            </div>
                            <div class="paslon-room">
                                <i class="fas fa-door-open"></i>
                                <?= htmlspecialchars($row['nama_ruangan']); ?>
                            </div>
                            <div class="paslon-visi">
                                <strong style="color: var(--dark-color);">Visi & Misi:</strong><br>
                                <?= nl2br(htmlspecialchars($row['visi_misi'])); ?>
                            </div>
                            <div class="paslon-meta">
                                <i class="far fa-calendar-alt"></i>
                                <?= date('d M Y', strtotime($row['created_at'])); ?>
                            </div>
                            <div class="paslon-actions">
                                <a href="paslon_edit.php?id=<?= $row['id']; ?>" class="btn-action btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="paslon_delete.php?id=<?= $row['id']; ?>" class="btn-action btn-danger" onclick="return confirm('Yakin hapus paslon ini?')">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-user-friends"></i>
                <h4>Belum Ada Paslon</h4>
                <p>Mulai dengan menambahkan pasangan calon pertama Anda</p>
                <a href="tambah_paslon.php" class="btn-add">
                    <i class="fas fa-plus-circle"></i>
                    Tambah Paslon Sekarang
                </a>
            </div>
            <?php endif; ?>

            <div class="footer-actions">
                <a href="index.php" class="btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Konfirmasi hapus dengan detail
        document.querySelectorAll('.btn-danger').forEach(btn => {
            btn.addEventListener('click', function(e) {
                const paslonCard = this.closest('.paslon-card');
                const paslonName = paslonCard.querySelector('.paslon-name').textContent.trim();
                
                if (!confirm(`Yakin ingin menghapus paslon "${paslonName}"?\n\nData yang dihapus tidak dapat dikembalikan.`)) {
                    e.preventDefault();
                }
            });
        });

        // Animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.paslon-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'all 0.6s ease';
            observer.observe(card);
        });
    </script>
</body>
</html>