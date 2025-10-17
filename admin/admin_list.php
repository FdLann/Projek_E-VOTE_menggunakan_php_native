<?php
session_start();
include '../config/db.php';

// Cek login superadmin
if (!isset($_SESSION['admin_id']) || $_SESSION['role'] != 'superadmin') {
    header("Location: login.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM admin ORDER BY id DESC");
$total_admin = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Admin - E-Vote System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 30px 0;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
            animation: float 15s ease-in-out infinite;
            z-index: 0;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .container {
            position: relative;
            z-index: 1;
        }

        .page-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            padding: 30px 35px;
            margin-bottom: 30px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.5);
            animation: slideDown 0.6s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .page-title {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 8px;
        }

        .page-title i {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
        }

        .page-title h2 {
            font-weight: 800;
            font-size: 2rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin: 0;
        }

        .page-subtitle {
            color: #718096;
            font-size: 0.95rem;
            margin-left: 65px;
            font-weight: 500;
        }

        .stats-card {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.15) 0%, rgba(118, 75, 162, 0.15) 100%);
            border-radius: 15px;
            padding: 15px 20px;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin-top: 15px;
            border-left: 4px solid #667eea;
        }

        .stats-card i {
            font-size: 24px;
            color: #667eea;
        }

        .stats-card .stats-info {
            display: flex;
            flex-direction: column;
        }

        .stats-card .stats-label {
            font-size: 0.8rem;
            color: #718096;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stats-card .stats-value {
            font-size: 1.5rem;
            font-weight: 800;
            color: #2d3748;
        }

        .action-bar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 20px 25px;
            margin-bottom: 25px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.5);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            animation: slideUp 0.6s ease-out 0.1s both;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .search-box {
            flex: 1;
            max-width: 400px;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 12px 45px 12px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 15px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .search-box input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .search-box i {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #cbd5e0;
            font-size: 1.1rem;
        }

        .btn-add {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 28px;
            border-radius: 15px;
            font-weight: 700;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-add:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.5);
            color: white;
        }

        .table-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 0;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.5);
            overflow: hidden;
            animation: slideUp 0.6s ease-out 0.2s both;
        }

        .table {
            margin: 0;
        }

        .table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .table thead th {
            color: white;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            padding: 18px 20px;
            border: none;
        }

        .table tbody tr {
            border-bottom: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
            transform: scale(1.01);
        }

        .table tbody td {
            padding: 18px 20px;
            vertical-align: middle;
            font-weight: 500;
            color: #2d3748;
        }

        .badge-role {
            padding: 6px 16px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .badge-superadmin {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(245, 87, 108, 0.3);
        }

        .badge-admin {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(79, 172, 254, 0.3);
        }

        .btn-action {
            padding: 8px 16px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.85rem;
            border: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            margin: 0 3px;
        }

        .btn-edit {
            background: linear-gradient(135deg, #ffd89b 0%, #19547b 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(255, 216, 155, 0.3);
        }

        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 216, 155, 0.4);
            color: white;
        }

        .btn-delete {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
        }

        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 107, 107, 0.4);
        }

        .btn-back {
            background: rgba(255, 255, 255, 0.95);
            color: #667eea;
            border: 2px solid #667eea;
            padding: 12px 28px;
            border-radius: 15px;
            font-weight: 700;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            text-decoration: none;
            margin-top: 25px;
        }

        .btn-back:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transform: translateX(-5px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .no-data {
            text-align: center;
            padding: 60px 20px;
            color: #718096;
        }

        .no-data i {
            font-size: 64px;
            color: #cbd5e0;
            margin-bottom: 20px;
        }

        .no-data h4 {
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 10px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1rem;
        }

        .date-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #718096;
            font-size: 0.9rem;
        }

        .date-badge i {
            color: #cbd5e0;
        }

        @media (max-width: 768px) {
            .page-header {
                padding: 25px 20px;
            }

            .page-title {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .page-title h2 {
                font-size: 1.6rem;
            }

            .page-subtitle {
                margin-left: 0;
            }

            .action-bar {
                flex-direction: column;
                padding: 20px;
            }

            .search-box {
                max-width: 100%;
            }

            .btn-add, .btn-back {
                width: 100%;
                justify-content: center;
            }

            .table-container {
                overflow-x: auto;
            }

            .table {
                min-width: 700px;
            }

            .stats-card {
                width: 100%;
            }
        }

        @media (max-width: 576px) {
            body {
                padding: 20px 0;
            }

            .page-title h2 {
                font-size: 1.4rem;
            }

            .page-title i {
                width: 45px;
                height: 45px;
                font-size: 20px;
            }

            .table thead th,
            .table tbody td {
                padding: 12px 10px;
                font-size: 0.85rem;
            }

            .btn-action {
                padding: 6px 12px;
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <div class="page-title">
                <i class="fas fa-users-cog"></i>
                <h2>Manajemen Admin</h2>
            </div>
            <p class="page-subtitle">Kelola akses dan hak administrator sistem E-Vote</p>
            
            <div class="stats-card">
                <i class="fas fa-user-shield"></i>
                <div class="stats-info">
                    <span class="stats-label">Total Admin</span>
                    <span class="stats-value"><?= $total_admin ?></span>
                </div>
            </div>
        </div>

        <!-- Action Bar -->
        <div class="action-bar">
            <div class="search-box">
                <input type="text" id="searchInput" placeholder="Cari admin berdasarkan username atau role...">
                <i class="fas fa-search"></i>
            </div>
            <a href="admin_create.php" class="btn-add">
                <i class="fas fa-plus-circle"></i>
                <span>Tambah Admin Baru</span>
            </a>
        </div>

        <!-- Table Container -->
        <div class="table-container">
            <table class="table" id="adminTable">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Username</th>
                        <th style="width: 150px;">Role</th>
                        <th style="width: 200px;">Tanggal Dibuat</th>
                        <th style="width: 180px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1; 
                    if(mysqli_num_rows($result) > 0):
                        while($row = mysqli_fetch_assoc($result)): 
                    ?>
                    <tr>
                        <td><strong>#<?= $no++; ?></strong></td>
                        <td>
                            <div class="user-info">
                                <div class="user-avatar">
                                    <?= strtoupper(substr($row['username'], 0, 1)); ?>
                                </div>
                                <strong><?= htmlspecialchars($row['username']); ?></strong>
                            </div>
                        </td>
                        <td>
                            <?php if($row['role'] == 'superadmin'): ?>
                                <span class="badge-role badge-superadmin">
                                    <i class="fas fa-crown"></i>
                                    Superadmin
                                </span>
                            <?php else: ?>
                                <span class="badge-role badge-admin">
                                    <i class="fas fa-user-tie"></i>
                                    Admin
                                </span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="date-badge">
                                <i class="far fa-calendar-alt"></i>
                                <?= date('d M Y, H:i', strtotime($row['created_at'])); ?>
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <a href="admin_edit.php?id=<?= $row['id']; ?>" class="btn-action btn-edit" title="Edit Admin">
                                <i class="fas fa-edit"></i>
                                Edit
                            </a>
                            <a href="admin_delete.php?id=<?= $row['id']; ?>" 
                               class="btn-action btn-delete" 
                               onclick="return confirm('⚠️ Apakah Anda yakin ingin menghapus admin ini?\n\nAdmin: <?= htmlspecialchars($row['username']); ?>\nRole: <?= $row['role']; ?>\n\nTindakan ini tidak dapat dibatalkan!')" 
                               title="Hapus Admin">
                                <i class="fas fa-trash-alt"></i>
                                Hapus
                            </a>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    else:
                    ?>
                    <tr>
                        <td colspan="5">
                            <div class="no-data">
                                <i class="fas fa-inbox"></i>
                                <h4>Belum Ada Data Admin</h4>
                                <p>Klik tombol "Tambah Admin Baru" untuk menambahkan admin pertama</p>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Back Button -->
        <a href="index.php" class="btn-back">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali ke Dashboard</span>
        </a>
    </div>

    <script>
        // Search functionality
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const searchValue = this.value.toLowerCase();
            const tableRows = document.querySelectorAll('#adminTable tbody tr');
            
            tableRows.forEach(row => {
                const username = row.cells[1]?.textContent.toLowerCase() || '';
                const role = row.cells[2]?.textContent.toLowerCase() || '';
                
                if(username.includes(searchValue) || role.includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Add animation on hover for action buttons
        document.querySelectorAll('.btn-action').forEach(btn => {
            btn.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px) scale(1.05)';
            });
            
            btn.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });

        // Smooth scroll to top on page load
        window.scrollTo({ top: 0, behavior: 'smooth' });

        // Add loading animation for links
        document.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function(e) {
                if(this.href && !this.onclick) {
                    this.style.opacity = '0.7';
                    this.style.pointerEvents = 'none';
                }
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>