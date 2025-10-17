<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['token'])) {
    header("Location: vote_token.php");
    exit;
}

$token_input = $_SESSION['token'];

// Ambil token dari DB
$token_query = mysqli_query($conn, "SELECT * FROM token WHERE kode='$token_input' AND status='belum digunakan'");
$token_data = mysqli_fetch_assoc($token_query);

if (!$token_data) {
    die("<h4 style='color:red;text-align:center;'>❌ Token tidak valid atau sudah digunakan!</h4>");
}

$ruangan_id = $token_data['ruangan_id'];
$token_id = $token_data['id'];

// Ambil data ruangan untuk cek status & waktu
$ruangan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM ruangan WHERE id=$ruangan_id"));
$now = date('Y-m-d H:i:s');
if ($ruangan['status_voting'] !== 'aktif' || ($ruangan['waktu_tutup'] && $now >= $ruangan['waktu_tutup'])) {
    die("<h4 style='color:red;text-align:center;'>❌ Voting untuk ruangan ini sudah ditutup.</h4>");
}

// Ambil daftar paslon di ruangan ini
$paslon_query = mysqli_query($conn, "SELECT * FROM paslon WHERE ruangan_id=$ruangan_id");

// Jika form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $paslon_id = intval($_POST['paslon_id']);
    $nama_pemilih = htmlspecialchars($_POST['nama_pemilih']);

    // Simpan vote di tabel 'suara'
    mysqli_query($conn, "INSERT INTO suara (token_id, paslon_id, ruangan_id, waktu_vote) VALUES ($token_id, $paslon_id, $ruangan_id, NOW())");

    // Update token menjadi sudah digunakan
    mysqli_query($conn, "UPDATE token SET status='sudah digunakan', digunakan_oleh='$nama_pemilih', waktu_gunakan=NOW() WHERE id=$token_id");

    unset($_SESSION['token']);
    $success = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voting - <?= htmlspecialchars($ruangan['nama_ruangan']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #7c3aed;
            --success-color: #10b981;
            --danger-color: #ef4444;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .hero-section {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .quote-box {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            position: relative;
            z-index: 1;
        }
        
        .quote-icon {
            font-size: 40px;
            opacity: 0.3;
            position: absolute;
            top: 10px;
            left: 20px;
        }
        
        .quote-text {
            font-size: 20px;
            font-style: italic;
            margin: 0;
            position: relative;
            z-index: 2;
            text-align: center;
            font-weight: 300;
        }
        
        .voting-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        
        .paslon-card {
            cursor: pointer;
            transition: all 0.3s ease;
            border: 3px solid transparent;
            border-radius: 15px;
            overflow: hidden;
            position: relative;
            height: 100%;
        }
        
        .paslon-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        }
        
        .paslon-card.selected {
            border-color: var(--success-color);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
        }
        
        .paslon-foto {
            width: 100%;
            height: 280px;
            object-fit: cover;
        }
        
        .paslon-content {
            padding: 20px;
        }
        
        .paslon-number {
            position: absolute;
            top: 15px;
            left: 15px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            z-index: 10;
        }
        
        .paslon-title {
            color: var(--primary-color);
            font-weight: 700;
            font-size: 22px;
            margin-bottom: 15px;
        }
        
        .paslon-visi {
            color: #666;
            font-size: 14px;
            line-height: 1.6;
            max-height: 120px;
            overflow-y: auto;
        }
        
        .radio-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
            z-index: 5;
        }
        
        .check-icon {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--success-color);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: none;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            box-shadow: 0 5px 15px rgba(16, 185, 129, 0.4);
            z-index: 10;
        }
        
        .paslon-card.selected .check-icon {
            display: flex;
            animation: scaleIn 0.3s ease;
        }
        
        @keyframes scaleIn {
            from {
                transform: scale(0);
            }
            to {
                transform: scale(1);
            }
        }
        
        .btn-submit {
            background: linear-gradient(135deg, var(--success-color), #059669);
            border: none;
            padding: 15px;
            font-size: 18px;
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(16, 185, 129, 0.3);
        }
        
        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(16, 185, 129, 0.4);
        }
        
        .btn-submit:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        
        .success-message {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: fadeInUp 0.5s ease;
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
        
        .success-icon {
            font-size: 80px;
            margin-bottom: 20px;
            animation: checkBounce 0.6s ease;
        }
        
        @keyframes checkBounce {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.2); }
        }
        
        .form-control {
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        
        .form-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 10px;
        }
        
        .badge-ruangan {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 10px 20px;
            border-radius: 20px;
            display: inline-block;
            margin-bottom: 20px;
            font-size: 16px;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <?php if (isset($success)): ?>
        <div class="success-message">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2 class="mb-3">Suara Anda Berhasil Tersimpan!</h2>
            <p class="mb-4" style="font-size: 18px;">Terima kasih telah berpartisipasi dalam pemilihan ini. Setiap suara sangat berarti untuk masa depan yang lebih baik.</p>
            <a href="vote_token.php" class="btn btn-light btn-lg px-5">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Halaman Utama
            </a>
        </div>
    <?php else: ?>
        <div class="hero-section">
            <div class="text-center">
                <h1 class="mb-3" style="color: var(--primary-color); font-weight: 700;">
                    <i class="fas fa-vote-yea me-2"></i>Form Voting
                </h1>
                <span class="badge-ruangan">
                    <i class="fas fa-door-open me-2"></i><?= htmlspecialchars($ruangan['nama_ruangan']) ?>
                </span>
            </div>
            
            <div class="quote-box">
                <i class="fas fa-quote-left quote-icon"></i>
                <p class="quote-text">
                    "Pilihan ada di tangan Anda. Setiap suara adalah kekuatan untuk perubahan!"
                </p>
            </div>
        </div>

        <div class="voting-card">
            <form method="post" id="votingForm">
                <div class="mb-4">
                    <label class="form-label">
                        <i class="fas fa-user me-2"></i>Nama Lengkap Pemilih
                    </label>
                    <input type="text" name="nama_pemilih" class="form-control" placeholder="Masukkan nama lengkap Anda" required>
                    <small class="text-muted">Data ini akan dijaga kerahasiaannya</small>
                </div>

                <div class="mb-4">
                    <h5 class="mb-3" style="color: var(--primary-color); font-weight: 600;">
                        <i class="fas fa-users me-2"></i>Pilih Kandidat Anda
                    </h5>
                    <div class="row g-4">
                        <?php 
                        $nomor = 1;
                        while ($p = mysqli_fetch_assoc($paslon_query)): 
                        ?>
                            <div class="col-md-6">
                                <div class="card paslon-card" data-paslon="<?= $p['id'] ?>">
                                    <div class="paslon-number"><?= $nomor ?></div>
                                    <div class="check-icon">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <img src="uploads/<?= htmlspecialchars($p['foto']) ?>" alt="Foto Paslon" class="paslon-foto">
                                    <div class="paslon-content">
                                        <h5 class="paslon-title"><?= htmlspecialchars($p['nama_paslon']) ?></h5>
                                        <div class="paslon-visi">
                                            <?= nl2br(htmlspecialchars($p['visi_misi'])) ?>
                                        </div>
                                    </div>
                                    <input type="radio" name="paslon_id" value="<?= $p['id'] ?>" class="radio-overlay" required>
                                </div>
                            </div>
                        <?php 
                        $nomor++;
                        endwhile; 
                        ?>
                    </div>
                </div>

                <div class="alert alert-info" role="alert">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Perhatian:</strong> Pastikan pilihan Anda sudah tepat. Setelah mengirim, suara tidak dapat diubah.
                </div>

                <button type="submit" class="btn btn-success btn-submit w-100" id="submitBtn" disabled>
                    <i class="fas fa-paper-plane me-2"></i>Kirim Suara Saya
                </button>
            </form>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const paslonCards = document.querySelectorAll('.paslon-card');
    const submitBtn = document.getElementById('submitBtn');
    const form = document.getElementById('votingForm');
    
    paslonCards.forEach(card => {
        card.addEventListener('click', function() {
            // Remove selected class from all cards
            paslonCards.forEach(c => c.classList.remove('selected'));
            
            // Add selected class to clicked card
            this.classList.add('selected');
            
            // Check the radio button
            const radio = this.querySelector('input[type="radio"]');
            radio.checked = true;
            
            // Enable submit button
            submitBtn.disabled = false;
        });
    });
    
    // Confirm before submit
    form.addEventListener('submit', function(e) {
        const selectedPaslon = document.querySelector('.paslon-card.selected .paslon-title');
        if (selectedPaslon) {
            const confirm = window.confirm(`Anda akan memilih: ${selectedPaslon.textContent}\n\nApakah Anda yakin dengan pilihan ini?`);
            if (!confirm) {
                e.preventDefault();
            }
        }
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>