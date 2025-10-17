<?php
session_start();
include 'config/db.php';

if (!isset($_GET['id'])) {
    die("Ruangan tidak ditemukan.");
}

$ruangan_id = intval($_GET['id']);

// Ambil data ruangan
$ruangan_query = mysqli_query($conn, "SELECT * FROM ruangan WHERE id=$ruangan_id");
$ruangan = mysqli_fetch_assoc($ruangan_query);
if (!$ruangan) die("Ruangan tidak ditemukan.");

// Ambil hasil voting per paslon
$paslon_query = mysqli_query($conn, "
    SELECT p.*, COUNT(s.id) AS total_suara
    FROM paslon p
    LEFT JOIN suara s ON p.id = s.paslon_id
    WHERE p.ruangan_id=$ruangan_id
    GROUP BY p.id
    ORDER BY total_suara DESC
");

// Hitung total suara
$total_suara_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM suara WHERE ruangan_id=$ruangan_id");
$total_suara = mysqli_fetch_assoc($total_suara_query)['total'];

$labels = [];
$votes = [];
$photos = [];
$visi_misi = [];

while ($p = mysqli_fetch_assoc($paslon_query)) {
    $labels[] = $p['nama_paslon'];
    $votes[] = (int)$p['total_suara'];
    $photos[] = $p['foto'];
    $visi_misi[] = $p['visi_misi'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Live Count - <?= htmlspecialchars($ruangan['nama_ruangan']) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800;900&display=swap');

* {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #7e22ce 100%);
    min-height: 100vh;
    padding: 20px 0;
    position: relative;
    overflow-x: hidden;
}

/* Animated background particles */
body::before {
    content: '';
    position: fixed;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    background-image: 
        radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.05) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.05) 0%, transparent 50%),
        radial-gradient(circle at 40% 20%, rgba(255, 255, 255, 0.03) 0%, transparent 50%);
    animation: float 20s ease-in-out infinite;
    pointer-events: none;
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

.container {
    position: relative;
    z-index: 1;
}

/* Live Indicator */
.live-indicator {
    display: inline-flex;
    align-items: center;
    background: linear-gradient(135deg, #ff3333 0%, #ff6b6b 100%);
    color: white;
    padding: 12px 28px;
    border-radius: 50px;
    font-weight: 700;
    font-size: 15px;
    animation: pulse-glow 2s infinite;
    box-shadow: 0 8px 25px rgba(255, 51, 51, 0.4);
    text-transform: uppercase;
    letter-spacing: 1px;
}

.live-dot {
    width: 12px;
    height: 12px;
    background: white;
    border-radius: 50%;
    margin-right: 10px;
    animation: blink 1.5s infinite;
    box-shadow: 0 0 10px rgba(255, 255, 255, 0.8);
}

@keyframes blink {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.4; transform: scale(0.8); }
}

@keyframes pulse-glow {
    0%, 100% { 
        transform: scale(1);
        box-shadow: 0 8px 25px rgba(255, 51, 51, 0.4);
    }
    50% { 
        transform: scale(1.05);
        box-shadow: 0 12px 35px rgba(255, 51, 51, 0.6);
    }
}

/* Header Section */
.header-section {
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(20px);
    border-radius: 25px;
    padding: 40px;
    margin-bottom: 35px;
    box-shadow: 0 15px 50px rgba(0, 0, 0, 0.2);
    border: 1px solid rgba(255, 255, 255, 0.5);
    position: relative;
    overflow: hidden;
}

.header-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(126, 34, 206, 0.1), transparent);
    animation: shimmer 3s infinite;
}

@keyframes shimmer {
    0% { left: -100%; }
    100% { left: 100%; }
}

.header-section h1 {
    font-weight: 900;
    background: linear-gradient(135deg, #1e3c72 0%, #7e22ce 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 15px;
    font-size: 3rem;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.05);
}

.header-section .subtitle {
    color: #4a5568;
    font-size: 1.3rem;
    font-weight: 600;
}

.room-name-badge {
    display: inline-block;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 15px 35px;
    border-radius: 50px;
    font-weight: 700;
    font-size: 1.1rem;
    margin-top: 15px;
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
}

/* Stats Cards */
.stats-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 20px;
    padding: 30px;
    text-align: center;
    box-shadow: 0 15px 40px rgba(102, 126, 234, 0.4);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.stats-card::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
    animation: rotate 10s linear infinite;
}

@keyframes rotate {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.stats-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 50px rgba(102, 126, 234, 0.5);
}

.stats-card h2 {
    font-size: 3.5rem;
    font-weight: 900;
    margin: 10px 0;
    text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.3);
    position: relative;
    z-index: 1;
}

.stats-card p {
    margin: 0;
    font-size: 1.1rem;
    font-weight: 600;
    opacity: 0.95;
    position: relative;
    z-index: 1;
}

.stats-card i {
    font-size: 1.3rem;
    margin-right: 8px;
}

.stats-card.green {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    box-shadow: 0 15px 40px rgba(17, 153, 142, 0.4);
}

.stats-card.green:hover {
    box-shadow: 0 20px 50px rgba(17, 153, 142, 0.5);
}

.stats-card.red {
    background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
    box-shadow: 0 15px 40px rgba(235, 51, 73, 0.4);
}

.stats-card.red:hover {
    box-shadow: 0 20px 50px rgba(235, 51, 73, 0.5);
}

/* Chart Container */
.chart-container {
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(20px);
    border-radius: 25px;
    padding: 35px;
    box-shadow: 0 15px 50px rgba(0, 0, 0, 0.2);
    margin-bottom: 35px;
    border: 1px solid rgba(255, 255, 255, 0.5);
}

.chart-container h3 {
    font-weight: 800;
    color: #2d3748;
    margin-bottom: 30px;
    font-size: 1.8rem;
}

/* Paslon Cards */
.paslon-card {
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(20px);
    border-radius: 25px;
    padding: 30px;
    margin-bottom: 25px;
    box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    overflow: hidden;
    border: 2px solid rgba(255, 255, 255, 0.5);
}

.paslon-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 8px;
    height: 100%;
    background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
}

.paslon-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.25);
}

.paslon-card.winner {
    background: linear-gradient(135deg, #fff9e6 0%, #ffe9a3 100%);
    border: 3px solid #f39c12;
    box-shadow: 0 15px 50px rgba(243, 156, 18, 0.5);
}

.paslon-card.winner::before {
    background: linear-gradient(180deg, #f39c12 0%, #e74c3c 100%);
    width: 10px;
}

.paslon-card.winner:hover {
    box-shadow: 0 25px 60px rgba(243, 156, 18, 0.6);
}

.winner-badge {
    position: absolute;
    top: 25px;
    right: 25px;
    background: linear-gradient(135deg, #f39c12 0%, #e74c3c 100%);
    color: white;
    padding: 12px 25px;
    border-radius: 50px;
    font-weight: 800;
    font-size: 15px;
    box-shadow: 0 8px 25px rgba(243, 156, 18, 0.5);
    text-transform: uppercase;
    letter-spacing: 1px;
    animation: winner-pulse 2s infinite;
}

@keyframes winner-pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

.winner-badge i {
    margin-right: 8px;
    animation: winner-rotate 3s linear infinite;
}

@keyframes winner-rotate {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.paslon-content {
    display: flex;
    align-items: center;
    gap: 30px;
}

.paslon-photo {
    position: relative;
}

.paslon-img {
    width: 160px;
    height: 160px;
    object-fit: cover;
    border-radius: 20px;
    border: 5px solid #f7fafc;
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.2);
    transition: all 0.3s ease;
}

.paslon-card:hover .paslon-img {
    transform: scale(1.05);
    box-shadow: 0 15px 45px rgba(0, 0, 0, 0.3);
}

.rank-badge {
    position: absolute;
    top: -12px;
    left: -12px;
    width: 55px;
    height: 55px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 900;
    font-size: 1.6rem;
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
    border: 4px solid white;
}

.rank-badge.gold {
    background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
    box-shadow: 0 8px 25px rgba(255, 215, 0, 0.6);
}

.rank-badge.silver {
    background: linear-gradient(135deg, #C0C0C0 0%, #808080 100%);
    box-shadow: 0 8px 25px rgba(192, 192, 192, 0.6);
}

.rank-badge.bronze {
    background: linear-gradient(135deg, #CD7F32 0%, #8B4513 100%);
    box-shadow: 0 8px 25px rgba(205, 127, 50, 0.6);
}

.paslon-info {
    flex: 1;
}

.paslon-name {
    font-size: 2rem;
    font-weight: 900;
    color: #2d3748;
    margin-bottom: 12px;
    text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.05);
}

.paslon-card.winner .paslon-name {
    color: #c0392b;
}

.paslon-visi {
    color: #4a5568;
    font-size: 1rem;
    margin-bottom: 20px;
    line-height: 1.7;
    font-weight: 500;
}

.vote-stats {
    display: flex;
    align-items: center;
    gap: 25px;
    margin-bottom: 20px;
}

.vote-count {
    display: flex;
    align-items: center;
    gap: 12px;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
    padding: 15px 25px;
    border-radius: 15px;
}

.vote-count i {
    color: #667eea;
    font-size: 1.5rem;
}

.vote-number {
    font-size: 2.5rem;
    font-weight: 900;
    color: #2d3748;
    line-height: 1;
}

.vote-label {
    color: #718096;
    font-size: 0.95rem;
    font-weight: 600;
}

.progress-wrapper {
    position: relative;
}

.progress {
    height: 45px;
    border-radius: 25px;
    background: #e2e8f0;
    overflow: visible;
    box-shadow: inset 0 3px 6px rgba(0, 0, 0, 0.1);
}

.progress-bar {
    background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    border-radius: 25px;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    padding-right: 20px;
    font-weight: 800;
    font-size: 1.2rem;
    color: white;
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    transition: width 0.5s ease;
    position: relative;
    overflow: hidden;
}

.progress-bar::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    animation: progress-shine 2s infinite;
}

@keyframes progress-shine {
    0% { left: -100%; }
    100% { left: 100%; }
}

/* Refresh Notice */
.refresh-notice {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    color: #2d3748;
    padding: 18px 30px;
    border-radius: 20px;
    text-align: center;
    margin-bottom: 25px;
    font-weight: 600;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    border: 2px solid rgba(255, 255, 255, 0.5);
}

.refresh-notice i {
    margin-right: 10px;
    color: #667eea;
    animation: spin 2s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Back Button */
.back-button {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 18px 40px;
    border-radius: 20px;
    font-weight: 700;
    font-size: 1.1rem;
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 12px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.back-button:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(102, 126, 234, 0.6);
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
}

/* Responsive */
@media (max-width: 768px) {
    .paslon-content {
        flex-direction: column;
        text-align: center;
    }
    
    .header-section h1 {
        font-size: 2rem;
    }
    
    .vote-stats {
        justify-content: center;
    }
    
    .stats-card h2 {
        font-size: 2.5rem;
    }
    
    .winner-badge {
        position: static;
        display: inline-block;
        margin-bottom: 15px;
    }
}

/* Loading Animation */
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

.paslon-card {
    animation: fadeInUp 0.6s ease-out backwards;
}

.paslon-card:nth-child(1) { animation-delay: 0.1s; }
.paslon-card:nth-child(2) { animation-delay: 0.2s; }
.paslon-card:nth-child(3) { animation-delay: 0.3s; }
.paslon-card:nth-child(4) { animation-delay: 0.4s; }
.paslon-card:nth-child(5) { animation-delay: 0.5s; }
</style>
</head>
<body>
<div class="container py-4">
    <!-- Header Section -->
    <div class="header-section text-center">
        <div class="mb-3">
            <span class="live-indicator">
                <span class="live-dot"></span>
                Live Count
            </span>
        </div>
        <h1><i class="fas fa-chart-line"></i> Hasil Voting Real-Time</h1>
        <p class="subtitle">Pantau perolehan suara secara langsung</p>
        <div class="room-name-badge">
            <i class="fas fa-door-open"></i> <?= htmlspecialchars($ruangan['nama_ruangan']) ?>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="stats-card">
                <i class="fas fa-check-circle"></i>
                <h2 id="total-votes-display">0</h2>
                <p>Total Suara Masuk</p>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="stats-card green">
                <i class="fas fa-users"></i>
                <h2><?= count($labels) ?></h2>
                <p>Total Kandidat</p>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="stats-card red">
                <i class="fas fa-chart-line"></i>
                <h2 id="participation-rate">0%</h2>
                <p>Tingkat Partisipasi</p>
            </div>
        </div>
    </div>

    <!-- Chart -->
    <div class="chart-container">
        <h3 class="text-center"><i class="fas fa-chart-bar"></i> Grafik Perolehan Suara</h3>
        <canvas id="barChart"></canvas>
    </div>

    <!-- Refresh Notice -->
    <div class="refresh-notice">
        <i class="fas fa-sync-alt"></i> 
        <strong>Pembaruan Otomatis:</strong> Halaman akan di-refresh setiap 30 detik untuk menampilkan data terbaru
    </div>

    <!-- Paslon Cards -->
    <div id="paslon-cards">
        <?php foreach($labels as $i => $label): 
            $percentage = $total_suara > 0 ? round(($votes[$i]/$total_suara)*100, 1) : 0;
            $isWinner = $i === 0 && $total_suara > 0;
            $rankClass = $i === 0 ? 'gold' : ($i === 1 ? 'silver' : ($i === 2 ? 'bronze' : ''));
        ?>
        <div class="paslon-card <?= $isWinner ? 'winner' : '' ?>" data-percent="<?= $percentage ?>">
            <?php if($isWinner): ?>
            <span class="winner-badge">
                <i class="fas fa-crown"></i> Memimpin
            </span>
            <?php endif; ?>
            
            <div class="paslon-content">
                <div class="paslon-photo">
                    <div class="rank-badge <?= $rankClass ?>"><?= $i + 1 ?></div>
                    <img src="uploads/<?= htmlspecialchars($photos[$i]) ?>" alt="<?= htmlspecialchars($label) ?>" class="paslon-img">
                </div>
                
                <div class="paslon-info">
                    <h3 class="paslon-name"><?= htmlspecialchars($label) ?></h3>
                    <p class="paslon-visi">
                        <i class="fas fa-quote-left" style="color: #cbd5e0; margin-right: 8px;"></i>
                        <?= nl2br(htmlspecialchars(substr($visi_misi[$i], 0, 180))) ?><?= strlen($visi_misi[$i]) > 180 ? '...' : '' ?>
                    </p>
                    
                    <div class="vote-stats">
                        <div class="vote-count">
                            <i class="fas fa-vote-yea"></i>
                            <div>
                                <div class="vote-number"><?= $votes[$i] ?></div>
                                <div class="vote-label">Suara</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="progress-wrapper">
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" style="width:0%">0%</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="text-center mt-5">
        <button onclick="window.location.href='hasil.php'" class="back-button">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Ruangan
        </button>
    </div>
</div>

<script>
const votes = <?= json_encode($votes) ?>;
const labels = <?= json_encode($labels) ?>;
const totalVotes = <?= $total_suara ?>;

// Chart.js Bar Chart
const ctx = document.getElementById('barChart').getContext('2d');
const chart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Jumlah Suara',
            data: Array(votes.length).fill(0),
            backgroundColor: labels.map((_, i) => {
                const colors = [
                    'rgba(102, 126, 234, 0.85)',
                    'rgba(118, 75, 162, 0.85)',
                    'rgba(17, 153, 142, 0.85)',
                    'rgba(235, 51, 73, 0.85)',
                    'rgba(253, 203, 110, 0.85)'
                ];
                return colors[i % colors.length];
            }),
            borderColor: labels.map((_, i) => {
                const colors = [
                    'rgba(102, 126, 234, 1)',
                    'rgba(118, 75, 162, 1)',
                    'rgba(17, 153, 142, 1)',
                    'rgba(235, 51, 73, 1)',
                    'rgba(253, 203, 110, 1)'
                ];
                return colors[i % colors.length];
            }),
            borderWidth: 3,
            borderRadius: 12,
            borderSkipped: false
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.9)',
                padding: 16,
                titleFont: { size: 16, weight: 'bold' },
                bodyFont: { size: 14 },
                cornerRadius: 10,
                displayColors: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    precision: 0,
                    font: { size: 13, weight: '600' },
                    color: '#4a5568'
                },
                grid: { 
                    color: 'rgba(0, 0, 0, 0.06)',
                    lineWidth: 1
                }
            },
            x: {
                ticks: { 
                    font: { size: 13, weight: '600' },
                    color: '#4a5568'
                },
                grid: { display: false }
            }
        }
    }
});

// Animasi progress bars dan chart
function animate() {
    const bars = document.querySelectorAll('.progress-bar');
    const maxFrames = 100;
    let frame = 0;

    const interval = setInterval(() => {
        frame++;
        const progress = frame / maxFrames;

        bars.forEach((bar, i) => {
            const target = parseFloat(bar.parentElement.parentElement.parentElement.parentElement.getAttribute('data-percent'));
            const val = (target * progress).toFixed(1);
            bar.style.width = val + '%';
            bar.textContent = val + '%';

            chart.data.datasets[0].data[i] = Math.round(votes[i] * progress);
        });
        
        // Animate total votes
        const currentTotal = Math.round(totalVotes * progress);
        document.getElementById('total-votes-display').textContent = currentTotal.toLocaleString('id-ID');
        
        // Animate participation (assuming 100 total voters for example)
        const participation = totalVotes > 0 ? Math.min(100, Math.round((currentTotal / 100) * 100)) : 0;
        document.getElementById('participation-rate').textContent = participation + '%';

        chart.update('none');

        if(frame >= maxFrames) clearInterval(interval);
    }, 15);
}

// Countdown timer display
let countdown = 30;
function updateCountdown() {
    const noticeEl = document.querySelector('.refresh-notice');
    countdown--;
    
    if (countdown > 0) {
        noticeEl.innerHTML = `
            <i class="fas fa-sync-alt"></i> 
            <strong>Pembaruan Otomatis:</strong> Halaman akan di-refresh dalam <strong style="color: #667eea;">${countdown} detik</strong>
        `;
    } else {
        noticeEl.innerHTML = `
            <i class="fas fa-spinner fa-spin"></i> 
            <strong>Memuat ulang data...</strong>
        `;
    }
}

// Initialize animations
window.onload = function() {
    animate();
    
    // Start countdown after 1 second
    setTimeout(() => {
        setInterval(updateCountdown, 1000);
    }, 1000);
};

// Auto refresh every 30 seconds
setTimeout(() => {
    location.reload();
}, 30000);
</script>
</body>
</html>