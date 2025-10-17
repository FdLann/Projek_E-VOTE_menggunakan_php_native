<?php
session_start();
include 'config/db.php';

// Ambil semua ruangan dengan statistik
$ruangan_query = mysqli_query($conn, "
    SELECT r.*, 
           COUNT(DISTINCT s.id) as total_suara,
           COUNT(DISTINCT p.id) as total_paslon
    FROM ruangan r
    LEFT JOIN paslon p ON r.id = p.ruangan_id
    LEFT JOIN suara s ON r.id = s.ruangan_id
    GROUP BY r.id
    ORDER BY r.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Voting - E-Vote</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap');
        
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 0;
        }

        .page-header {
            background: white;
            border-radius: 25px;
            padding: 40px;
            margin-bottom: 40px;
            box-shadow: 0 15px 50px rgba(0,0,0,0.15);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            border-radius: 50%;
        }

        .page-header::after {
            content: '';
            position: absolute;
            bottom: -50%;
            left: -10%;
            width: 300px;
            height: 300px;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            border-radius: 50%;
        }

        .page-header h1 {
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
            position: relative;
            z-index: 2;
        }

        .page-header p {
            color: #718096;
            font-size: 1.2rem;
            margin: 0;
            position: relative;
            z-index: 2;
        }

        .back-button {
            position: relative;
            z-index: 2;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 600;
            margin-top: 20px;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .back-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .room-card {
            background: white;
            border-radius: 20px;
            padding: 0;
            margin-bottom: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            overflow: hidden;
            border: 3px solid transparent;
            text-decoration: none;
            display: block;
            height: 100%;
        }

        .room-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 60px rgba(102, 126, 234, 0.3);
            border-color: #667eea;
        }

        .room-card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 30px;
            position: relative;
            overflow: hidden;
        }

        .room-card-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 200px;
            height: 200px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }

        .room-icon {
            width: 80px;
            height: 80px;
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 2rem;
            color: white;
            position: relative;
            z-index: 2;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }

        .room-card-header h3 {
            color: white;
            font-weight: 700;
            font-size: 1.5rem;
            margin: 0;
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .room-card-body {
            padding: 30px;
        }

        .room-description {
            color: #718096;
            font-size: 0.95rem;
            line-height: 1.7;
            margin-bottom: 25px;
            min-height: 60px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }

        .stat-item {
            background: #f7fafc;
            padding: 15px;
            border-radius: 12px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .stat-item:hover {
            background: #edf2f7;
            transform: scale(1.05);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: block;
        }

        .stat-label {
            color: #718096;
            font-size: 0.85rem;
            font-weight: 600;
            margin-top: 5px;
        }

        .view-button {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .view-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .live-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: #ff3333;
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 5px;
            z-index: 3;
            animation: pulse-badge 2s infinite;
            box-shadow: 0 4px 15px rgba(255, 51, 51, 0.4);
        }

        .live-dot {
            width: 8px;
            height: 8px;
            background: white;
            border-radius: 50%;
            animation: blink 1s infinite;
        }

        @keyframes blink {
            0%, 50%, 100% { opacity: 1; }
            25%, 75% { opacity: 0.3; }
        }

        @keyframes pulse-badge {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .empty-state {
            background: white;
            border-radius: 20px;
            padding: 60px 40px;
            text-align: center;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }

        .empty-state i {
            font-size: 5rem;
            color: #e2e8f0;
            margin-bottom: 20px;
        }

        .empty-state h3 {
            color: #2d3748;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #718096;
        }

        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 2rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .room-card-header h3 {
                font-size: 1.2rem;
            }
        }

        /* Loading Animation */
        .loading-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            transition: opacity 0.5s ease;
        }

        .loading-animation.hide {
            opacity: 0;
            pointer-events: none;
        }

        .spinner {
            width: 60px;
            height: 60px;
            border: 5px solid rgba(255,255,255,0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>

<!-- Loading Animation -->
<div class="loading-animation" id="loading">
    <div class="spinner"></div>
</div>

<div class="container">
    <!-- Page Header -->
    <div class="page-header">
        <h1><i class="fas fa-chart-bar"></i> Hasil Voting</h1>
        <p>Pilih ruangan untuk melihat hasil voting secara real-time</p>
        <a href="index.php" class="back-button">
            <i class="fas fa-home"></i> Kembali ke Beranda
        </a>
    </div>

    <!-- Room Cards -->
    <div class="row">
        <?php if (mysqli_num_rows($ruangan_query) > 0): ?>
            <?php while ($ruangan = mysqli_fetch_assoc($ruangan_query)): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <a href="hasil_detail.php?id=<?= $ruangan['id'] ?>" class="room-card">
                        <div class="room-card-header">
                            <span class="live-badge">
                                <span class="live-dot"></span>
                                LIVE
                            </span>
                            <div class="room-icon">
                                <i class="fas fa-building"></i>
                            </div>
                            <h3><?= htmlspecialchars($ruangan['nama_ruangan']) ?></h3>
                        </div>
                        <div class="room-card-body">
                            <p class="room-description">
                                <?= htmlspecialchars($ruangan['deskripsi'] ?: 'Lihat hasil voting real-time untuk ruangan ini') ?>
                            </p>
                            
                            <div class="stats-grid">
                                <div class="stat-item">
                                    <span class="stat-number"><?= $ruangan['total_paslon'] ?></span>
                                    <div class="stat-label">
                                        <i class="fas fa-users"></i> Kandidat
                                    </div>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-number"><?= $ruangan['total_suara'] ?></span>
                                    <div class="stat-label">
                                        <i class="fas fa-vote-yea"></i> Suara
                                    </div>
                                </div>
                            </div>

                            <button class="view-button">
                                <i class="fas fa-chart-line"></i>
                                Lihat Detail Hasil
                            </button>
                        </div>
                    </a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h3>Belum Ada Ruangan</h3>
                    <p>Tidak ada ruangan voting yang tersedia saat ini. Hubungi admin untuk informasi lebih lanjut.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Hide loading animation when page loads
window.addEventListener('load', function() {
    setTimeout(() => {
        document.getElementById('loading').classList.add('hide');
    }, 500);
});

// Add entrance animation to cards
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.room-card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        setTimeout(() => {
            card.style.transition = 'all 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, 100 * index);
    });
});
</script>

</body>
</html>