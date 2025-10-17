<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Cek role admin (super admin atau bukan)
$admin_id = $_SESSION['admin_id'];
$query = mysqli_query($conn, "SELECT role, username FROM admin WHERE id = '$admin_id'");
$admin_data = mysqli_fetch_assoc($query);
$is_superadmin = ($admin_data['role'] === 'superadmin');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - E-Vote</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --success-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --warning-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --danger-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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

        .welcome-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 40px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .welcome-card h2 {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .dashboard-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            height: 100%;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
        }

        .dashboard-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--card-gradient);
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }

        .dashboard-card:hover::before {
            transform: scaleX(1);
        }

        .dashboard-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .card-icon {
            width: 70px;
            height: 70px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            font-size: 2rem;
            background: var(--card-gradient);
            color: white;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .card-primary {
            --card-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .card-success {
            --card-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }

        .card-warning {
            --card-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .dashboard-card h5 {
            color: #2d3748;
            font-weight: 600;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        .display-number {
            font-size: 3rem;
            font-weight: 700;
            background: var(--card-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
        }

        .card-subtitle {
            color: #718096;
            font-size: 0.9rem;
        }

        .quick-actions {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            margin-top: 40px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .quick-actions h4 {
            color: #2d3748;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .action-btn {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 20px;
            background: white;
            border-radius: 15px;
            text-decoration: none;
            color: #2d3748;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            margin-bottom: 15px;
        }

        .action-btn:hover {
            transform: translateX(10px);
            border-color: #667eea;
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.2);
            color: #667eea;
        }

        .action-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-size: 1.3rem;
        }

        footer {
            text-align: center;
            padding: 30px;
            margin-top: 60px;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .welcome-card {
                padding: 25px;
            }
            
            .display-number {
                font-size: 2.5rem;
            }
        }

        /* Animation */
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

        .dashboard-card {
            animation: fadeInUp 0.6s ease-out;
        }

        .dashboard-card:nth-child(1) { animation-delay: 0.1s; }
        .dashboard-card:nth-child(2) { animation-delay: 0.2s; }
        .dashboard-card:nth-child(3) { animation-delay: 0.3s; }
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
        <a href="ruangan.php" class="btn btn-outline-primary btn-sm">
            <i class="fas fa-building"></i> Ruangan
        </a>
        <a href="paslon.php" class="btn btn-outline-primary btn-sm">
            <i class="fas fa-users"></i> Paslon
        </a>
        <a href="statistik.php" class="btn btn-outline-primary btn-sm">
            <i class="fas fa-chart-bar"></i> Statistik
        </a>

        <?php if ($is_superadmin): ?>
          <a href="admin_list.php" class="btn btn-outline-primary btn-sm">
              <i class="fas fa-user-shield"></i> Kelola Admin
          </a>
        <?php endif; ?>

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
        <!-- Welcome Card -->
        <div class="welcome-card text-center">
            <h2>Selamat Datang, <?= htmlspecialchars($admin_data['username']); ?>! 👋</h2>
            <p class="text-muted mb-0">Kelola sistem pemilihan umum dengan mudah dan efisien</p>
        </div>

        <!-- Statistics Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="dashboard-card card-primary">
                    <div class="card-icon">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <h5>Total Pemilih</h5>
                    <div class="display-number">
                        <?php
                        $pemilih = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM suara"));
                        echo $pemilih ? $pemilih['total'] : 0;
                        ?>
                    </div>
                    <p class="card-subtitle">Pemilih terdaftar dalam sistem</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="dashboard-card card-success">
                    <div class="card-icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <h5>Total Ruangan</h5>
                    <div class="display-number">
                        <?php
                        $ruangan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM ruangan"));
                        echo $ruangan ? $ruangan['total'] : 0;
                        ?>
                    </div>
                    <p class="card-subtitle">Ruangan aktif untuk pemilihan</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="dashboard-card card-warning">
                    <div class="card-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h5>Total Paslon</h5>
                    <div class="display-number">
                        <?php
                        $paslon = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM paslon"));
                        echo $paslon ? $paslon['total'] : 0;
                        ?>
                    </div>
                    <p class="card-subtitle">Pasangan calon terdaftar</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <h4><i class="fas fa-bolt"></i> Aksi Cepat</h4>
            <div class="row">
                <div class="col-md-6">
                    <a href="ruangan.php" class="action-btn">
                        <div class="action-icon">
                            <i class="fas fa-plus"></i>
                        </div>
                        <div>
                            <strong>Tambah Ruangan</strong>
                            <p class="mb-0 small text-muted">Buat ruangan pemilihan baru</p>
                        </div>
                    </a>
                </div>
                <div class="col-md-6">
                    <a href="paslon.php" class="action-btn">
                        <div class="action-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div>
                            <strong>Tambah Paslon</strong>
                            <p class="mb-0 small text-muted">Daftarkan pasangan calon baru</p>
                        </div>
                    </a>
                </div>
                <div class="col-md-6">
                    <a href="statistik.php" class="action-btn">
                        <div class="action-icon">
                            <i class="fas fa-chart-pie"></i>
                        </div>
                        <div>
                            <strong>Lihat Hasil Real-time</strong>
                            <p class="mb-0 small text-muted">Monitor hasil pemilihan langsung</p>
                        </div>
                    </a>
                </div>
                <?php if ($is_superadmin): ?>
                <div class="col-md-6">
                    <a href="admin_list.php" class="action-btn">
                        <div class="action-icon">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div>
                            <strong>Kelola Admin</strong>
                            <p class="mb-0 small text-muted">Atur akses administrator</p>
                        </div>
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<footer>
    <p class="mb-0">
        <i class="fas fa-shield-alt"></i> 
        © <?= date('Y'); ?> E-Vote System | Developed with 💜 by Sigma
    </p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>