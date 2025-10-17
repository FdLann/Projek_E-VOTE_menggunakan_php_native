<?php
session_start();
include '../config/db.php';
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("Ruangan tidak ditemukan!");
}

$ruangan_id = intval($_GET['id']);
$ruangan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM ruangan WHERE id='$ruangan_id'"));

if (!$ruangan) {
    die("Data ruangan tidak ditemukan!");
}

// Ambil data suara berdasarkan ruangan
$query = "
    SELECT p.nama_paslon, COUNT(s.id) as total_suara 
    FROM suara s
    JOIN paslon p ON s.paslon_id = p.id
    WHERE s.ruangan_id = '$ruangan_id'
    GROUP BY p.id
    ORDER BY total_suara DESC
";
$hasil = mysqli_query($conn, $query);
$paslon = [];
$total = [];
$colors = [];
$borderColors = [];

// Generate gradient colors for each candidate
$colorPalette = [
    ['bg' => 'rgba(102, 126, 234, 0.8)', 'border' => 'rgba(102, 126, 234, 1)'],
    ['bg' => 'rgba(118, 75, 162, 0.8)', 'border' => 'rgba(118, 75, 162, 1)'],
    ['bg' => 'rgba(17, 153, 142, 0.8)', 'border' => 'rgba(17, 153, 142, 1)'],
    ['bg' => 'rgba(56, 239, 125, 0.8)', 'border' => 'rgba(56, 239, 125, 1)'],
    ['bg' => 'rgba(240, 147, 251, 0.8)', 'border' => 'rgba(240, 147, 251, 1)'],
    ['bg' => 'rgba(245, 87, 108, 0.8)', 'border' => 'rgba(245, 87, 108, 1)'],
];

$colorIndex = 0;
while ($row = mysqli_fetch_assoc($hasil)) {
    $paslon[] = $row['nama_paslon'];
    $total[] = $row['total_suara'];
    $colors[] = $colorPalette[$colorIndex % count($colorPalette)]['bg'];
    $borderColors[] = $colorPalette[$colorIndex % count($colorPalette)]['border'];
    $colorIndex++;
}

$total_votes = array_sum($total);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistik - <?= htmlspecialchars($ruangan['nama_ruangan']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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

        .room-badge {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            margin-top: 10px;
        }

        .stats-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .summary-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: all 0.3s ease;
        }

        .summary-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .summary-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 15px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: white;
        }

        .icon-votes {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .icon-candidates {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }

        .icon-winner {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .summary-card h6 {
            color: #718096;
            font-size: 0.9rem;
            margin-bottom: 8px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .summary-card .value {
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .content-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .content-card h5 {
            color: #2d3748;
            font-weight: 700;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .content-card h5 i {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .table-container {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .table thead th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 18px 15px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
        }

        .table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid #f1f1f1;
        }

        .table tbody tr:hover {
            background: linear-gradient(90deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
            transform: scale(1.01);
        }

        .table tbody td {
            padding: 20px 15px;
            vertical-align: middle;
            color: #2d3748;
            font-weight: 500;
        }

        .rank-badge {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.1rem;
            color: white;
        }

        .rank-1 { background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%); }
        .rank-2 { background: linear-gradient(135deg, #C0C0C0 0%, #808080 100%); }
        .rank-3 { background: linear-gradient(135deg, #CD7F32 0%, #8B4513 100%); }
        .rank-other { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }

        .candidate-name {
            font-weight: 600;
            font-size: 1.1rem;
            color: #2d3748;
        }

        .vote-count {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1.2rem;
        }

        .percentage {
            color: #718096;
            font-size: 0.9rem;
            font-weight: 600;
            margin-top: 5px;
        }

        .chart-container {
            position: relative;
            height: 400px;
            margin-top: 30px;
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

        .content-card {
            animation: fadeInUp 0.6s ease-out;
        }

        .summary-card:nth-child(1) { animation: fadeInUp 0.6s ease-out 0.1s both; }
        .summary-card:nth-child(2) { animation: fadeInUp 0.6s ease-out 0.2s both; }
        .summary-card:nth-child(3) { animation: fadeInUp 0.6s ease-out 0.3s both; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light sticky-top">
  <div class="container">
    <a class="navbar-brand" href="statistik.php">
        <i class="fas fa-chart-line"></i> Statistik E-Vote
    </a>
    <div class="d-flex align-items-center gap-2">
      <a href="statistik.php" class="btn btn-outline-primary btn-sm">
          <i class="fas fa-arrow-left"></i> Kembali
      </a>
      <a href="logout.php" class="btn btn-danger btn-sm">
          <i class="fas fa-sign-out-alt"></i> Logout
      </a>
    </div>
  </div>
</nav>

<!-- Main Content -->
<div class="main-container">
    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <h2><i class="fas fa-poll"></i> Hasil Pemilihan</h2>
            <div class="room-badge">
                <i class="fas fa-door-open"></i> <?= htmlspecialchars($ruangan['nama_ruangan']); ?>
            </div>
        </div>

        <?php if (empty($paslon)): ?>
            <!-- Empty State -->
            <div class="content-card">
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h5>Belum Ada Suara Masuk</h5>
                    <p class="text-muted">Belum ada pemilih yang memberikan suara di ruangan ini</p>
                </div>
            </div>
        <?php else: ?>
            <!-- Summary Cards -->
            <div class="stats-summary">
                <div class="summary-card">
                    <div class="summary-icon icon-votes">
                        <i class="fas fa-check-to-slot"></i>
                    </div>
                    <h6>Total Suara</h6>
                    <div class="value"><?= $total_votes; ?></div>
                </div>
                <div class="summary-card">
                    <div class="summary-icon icon-candidates">
                        <i class="fas fa-users"></i>
                    </div>
                    <h6>Jumlah Paslon</h6>
                    <div class="value"><?= count($paslon); ?></div>
                </div>
                <div class="summary-card">
                    <div class="summary-icon icon-winner">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <h6>Paslon Teratas</h6>
                    <div class="value" style="font-size: 1.2rem;"><?= htmlspecialchars($paslon[0]); ?></div>
                </div>
            </div>

            <!-- Results Table -->
            <div class="content-card">
                <h5>
                    <i><i class="fas fa-table"></i></i>
                    Detail Perolehan Suara
                </h5>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th width="80" class="text-center">RANK</th>
                                <th>NAMA PASLON</th>
                                <th width="200" class="text-center">TOTAL SUARA</th>
                                <th width="150" class="text-center">PERSENTASE</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php for ($i = 0; $i < count($paslon); $i++): 
                                $percentage = ($total_votes > 0) ? round(($total[$i] / $total_votes) * 100, 2) : 0;
                                $rankClass = $i == 0 ? 'rank-1' : ($i == 1 ? 'rank-2' : ($i == 2 ? 'rank-3' : 'rank-other'));
                            ?>
                                <tr>
                                    <td class="text-center">
                                        <div class="rank-badge <?= $rankClass; ?>">
                                            <?= $i + 1; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="candidate-name">
                                            <i class="fas fa-user-tie" style="color: #667eea; margin-right: 8px;"></i>
                                            <?= htmlspecialchars($paslon[$i]); ?>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="vote-count">
                                            <?= $total[$i]; ?> <i class="fas fa-vote-yea"></i>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="percentage">
                                            <i class="fas fa-chart-pie"></i> <?= $percentage; ?>%
                                        </div>
                                    </td>
                                </tr>
                            <?php endfor; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Charts -->
            <div class="content-card">
                <h5>
                    <i><i class="fas fa-chart-bar"></i></i>
                    Visualisasi Data
                </h5>
                
                <div class="row g-4">
                    <div class="col-lg-6">
                        <h6 class="text-center mb-3" style="color: #2d3748; font-weight: 600;">
                            <i class="fas fa-chart-bar"></i> Grafik Bar
                        </h6>
                        <div class="chart-container">
                            <canvas id="chartBar"></canvas>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <h6 class="text-center mb-3" style="color: #2d3748; font-weight: 600;">
                            <i class="fas fa-chart-pie"></i> Grafik Pie
                        </h6>
                        <div class="chart-container">
                            <canvas id="chartPie"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php if (!empty($paslon)): ?>
<script>
// Bar Chart
const ctxBar = document.getElementById('chartBar');
new Chart(ctxBar, {
    type: 'bar',
    data: {
        labels: <?= json_encode($paslon); ?>,
        datasets: [{
            label: 'Jumlah Suara',
            data: <?= json_encode($total); ?>,
            backgroundColor: <?= json_encode($colors); ?>,
            borderColor: <?= json_encode($borderColors); ?>,
            borderWidth: 2,
            borderRadius: 10,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                padding: 12,
                titleFont: { size: 14, weight: 'bold' },
                bodyFont: { size: 13 },
                cornerRadius: 8
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                title: { display: true, text: 'Jumlah Suara', font: { size: 13, weight: 'bold' } },
                grid: { color: 'rgba(0, 0, 0, 0.05)' },
                ticks: { font: { size: 12 } }
            },
            x: {
                title: { display: true, text: 'Pasangan Calon', font: { size: 13, weight: 'bold' } },
                grid: { display: false },
                ticks: { font: { size: 12 } }
            }
        }
    }
});

// Pie Chart
const ctxPie = document.getElementById('chartPie');
new Chart(ctxPie, {
    type: 'doughnut',
    data: {
        labels: <?= json_encode($paslon); ?>,
        datasets: [{
            data: <?= json_encode($total); ?>,
            backgroundColor: <?= json_encode($colors); ?>,
            borderColor: '#fff',
            borderWidth: 3,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 20,
                    font: { size: 13, weight: 'bold' },
                    usePointStyle: true,
                    pointStyle: 'circle'
                }
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                padding: 12,
                titleFont: { size: 14, weight: 'bold' },
                bodyFont: { size: 13 },
                cornerRadius: 8,
                callbacks: {
                    label: function(context) {
                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = ((context.parsed / total) * 100).toFixed(2);
                        return context.label + ': ' + context.parsed + ' suara (' + percentage + '%)';
                    }
                }
            }
        }
    }
});
</script>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>