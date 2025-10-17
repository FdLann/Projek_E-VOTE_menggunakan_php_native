<?php
session_start();
include 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token_input = trim($_POST['token']);
    
    // Cek token di database, hanya yang belum digunakan
    $query = "SELECT * FROM token WHERE kode = '$token_input' AND status='belum digunakan'";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);

    if ($data) {
        // Simpan info token di session untuk voting
        $_SESSION['ruangan_id'] = $data['ruangan_id'];
        $_SESSION['token'] = $token_input;
        header("Location: vote.php");
        exit;
    } else {
        $error = "Token tidak valid atau sudah digunakan.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masukkan Token - E-Vote</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #7c3aed;
            --success-color: #10b981;
            --danger-color: #ef4444;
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
            position: relative;
            overflow-x: hidden;
        }
        
        /* Animated background elements */
        .bg-decoration {
            position: fixed;
            border-radius: 50%;
            opacity: 0.1;
            animation: float 20s infinite ease-in-out;
            pointer-events: none;
        }
        
        .bg-decoration:nth-child(1) {
            width: 300px;
            height: 300px;
            background: white;
            top: -100px;
            left: -100px;
            animation-delay: 0s;
        }
        
        .bg-decoration:nth-child(2) {
            width: 200px;
            height: 200px;
            background: white;
            bottom: -50px;
            right: -50px;
            animation-delay: 5s;
        }
        
        .bg-decoration:nth-child(3) {
            width: 150px;
            height: 150px;
            background: white;
            top: 50%;
            right: 10%;
            animation-delay: 10s;
        }
        
        @keyframes float {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-30px) rotate(180deg);
            }
        }
        
        .main-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 500px;
            margin: 0 auto;
            padding: 20px 0;
        }
        
        .header-section {
            text-align: center;
            margin-bottom: 30px;
            animation: fadeInDown 0.8s ease;
        }
        
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .logo-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            }
            50% {
                transform: scale(1.05);
                box-shadow: 0 25px 70px rgba(0, 0, 0, 0.4);
            }
        }
        
        .logo-icon i {
            font-size: 40px;
            color: white;
        }
        
        .header-section h1 {
            color: white;
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .header-section p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 16px;
            font-weight: 300;
        }
        
        .token-card {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 25px;
            padding: 35px 30px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(10px);
            animation: fadeInUp 0.8s ease;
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
        
        .quote-section {
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.1), rgba(124, 58, 237, 0.1));
            padding: 18px;
            border-radius: 15px;
            margin-bottom: 25px;
            border-left: 4px solid var(--primary-color);
        }
        
        .quote-section i {
            color: var(--primary-color);
            font-size: 20px;
            margin-bottom: 8px;
        }
        
        .quote-section p {
            margin: 0;
            color: #374151;
            font-size: 15px;
            font-style: italic;
            line-height: 1.6;
        }
        
        .form-section h4 {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 20px;
            text-align: center;
            font-size: 22px;
        }
        
        .form-label {
            color: #374151;
            font-weight: 600;
            margin-bottom: 12px;
            font-size: 14px;
        }
        
        .form-label i {
            color: var(--primary-color);
            margin-right: 8px;
        }
        
        .token-input-wrapper {
            position: relative;
            margin-bottom: 20px;
        }
        
        .form-control {
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 14px 20px 14px 50px;
            font-size: 15px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 600;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
            outline: none;
        }
        
        .input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary-color);
            font-size: 18px;
        }
        
        .btn-submit {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            padding: 14px;
            font-size: 16px;
            font-weight: 700;
            border-radius: 12px;
            color: white;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(37, 99, 235, 0.4);
            position: relative;
            overflow: hidden;
        }
        
        .btn-submit::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            transition: left 0.5s ease;
        }
        
        .btn-submit:hover::before {
            left: 100%;
        }
        
        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(37, 99, 235, 0.5);
        }
        
        .btn-submit:active {
            transform: translateY(-1px);
        }
        
        .btn-submit i {
            margin-right: 10px;
        }
        
        .error-alert {
            background: linear-gradient(135deg, var(--danger-color), #dc2626);
            color: white;
            padding: 16px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            border: none;
            box-shadow: 0 10px 30px rgba(239, 68, 68, 0.3);
            animation: shake 0.5s ease;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }
        
        .error-alert i {
            font-size: 18px;
            margin-right: 10px;
        }
        
        .info-section {
            margin-top: 25px;
            text-align: center;
        }
        
        .info-card {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(5, 150, 105, 0.1));
            padding: 18px;
            border-radius: 12px;
            margin-bottom: 15px;
        }
        
        .info-card i {
            color: var(--success-color);
            font-size: 22px;
            margin-bottom: 8px;
        }
        
        .info-card h6 {
            color: #374151;
            font-weight: 600;
            margin-bottom: 6px;
            font-size: 15px;
        }
        
        .info-card p {
            color: #6b7280;
            font-size: 13px;
            margin: 0;
            line-height: 1.5;
        }
        
        .features-list {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-top: 20px;
        }
        
        .feature-item {
            text-align: center;
            padding: 15px 10px;
            background: rgba(37, 99, 235, 0.05);
            border-radius: 12px;
            transition: all 0.3s ease;
        }
        
        .feature-item:hover {
            background: rgba(37, 99, 235, 0.1);
            transform: translateY(-3px);
        }
        
        .feature-item i {
            font-size: 24px;
            color: var(--primary-color);
            margin-bottom: 6px;
        }
        
        .feature-item p {
            margin: 0;
            font-size: 12px;
            color: #6b7280;
            font-weight: 500;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            body {
                padding: 15px;
            }
            
            .main-container {
                padding: 10px 0;
            }
            
            .header-section {
                margin-bottom: 25px;
            }
            
            .logo-icon {
                width: 70px;
                height: 70px;
                margin-bottom: 15px;
            }
            
            .logo-icon i {
                font-size: 35px;
            }
            
            .header-section h1 {
                font-size: 28px;
                margin-bottom: 8px;
            }
            
            .header-section p {
                font-size: 14px;
            }
            
            .token-card {
                padding: 25px 20px;
                border-radius: 20px;
            }
            
            .quote-section {
                padding: 15px;
                margin-bottom: 20px;
            }
            
            .quote-section i {
                font-size: 18px;
            }
            
            .quote-section p {
                font-size: 14px;
            }
            
            .form-section h4 {
                font-size: 20px;
                margin-bottom: 18px;
            }
            
            .form-control {
                padding: 12px 18px 12px 45px;
                font-size: 14px;
            }
            
            .input-icon {
                font-size: 16px;
                left: 15px;
            }
            
            .btn-submit {
                padding: 12px;
                font-size: 15px;
            }
            
            .features-list {
                grid-template-columns: 1fr;
                gap: 10px;
            }
            
            .feature-item {
                padding: 12px;
            }
            
            .feature-item i {
                font-size: 22px;
            }
            
            .info-card {
                padding: 15px;
            }
            
            .info-card i {
                font-size: 20px;
            }
        }
        
        @media (max-width: 480px) {
            body {
                padding: 10px;
            }
            
            .header-section h1 {
                font-size: 24px;
            }
            
            .header-section p {
                font-size: 13px;
            }
            
            .token-card {
                padding: 20px 15px;
            }
            
            .form-section h4 {
                font-size: 18px;
            }
            
            .form-control {
                font-size: 13px;
                letter-spacing: 1px;
            }
            
            .btn-submit {
                font-size: 14px;
            }
        }
        
        /* Extra small devices */
        @media (max-height: 700px) {
            .logo-icon {
                width: 60px;
                height: 60px;
            }
            
            .logo-icon i {
                font-size: 30px;
            }
            
            .header-section {
                margin-bottom: 20px;
            }
            
            .header-section h1 {
                font-size: 24px;
            }
            
            .token-card {
                padding: 20px;
            }
            
            .quote-section {
                padding: 12px;
                margin-bottom: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="bg-decoration"></div>
    <div class="bg-decoration"></div>
    <div class="bg-decoration"></div>
    
    <div class="main-container">
        <div class="header-section">
            <div class="logo-icon">
                <i class="fas fa-vote-yea"></i>
            </div>
            <h1>E-Voting System</h1>
            <p>Platform Pemilihan Digital yang Aman dan Terpercaya</p>
        </div>
        
        <div class="token-card">
            <div class="quote-section">
                <i class="fas fa-quote-left"></i>
                <p>"Demokrasi dimulai dari partisipasi Anda. Setiap suara menciptakan perubahan!"</p>
            </div>
            
            <div class="form-section">
                <h4><i class="fas fa-key me-2"></i>Masukkan Token Voting</h4>
                
                <?php if (!empty($error)): ?>
                    <div class="error-alert">
                        <i class="fas fa-exclamation-circle"></i>
                        <strong><?= htmlspecialchars($error); ?></strong>
                    </div>
                <?php endif; ?>
                
                <form method="post" id="tokenForm">
                    <div class="mb-3">
                        <label for="token" class="form-label">
                            <i class="fas fa-ticket-alt"></i>Kode Token Anda
                        </label>
                        <div class="token-input-wrapper">
                            <i class="fas fa-lock input-icon"></i>
                            <input 
                                type="text" 
                                name="token" 
                                id="token" 
                                class="form-control" 
                                placeholder="Masukkan kode token"
                                required
                                autocomplete="off">
                        </div>
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Token bersifat unik dan hanya dapat digunakan sekali
                        </small>
                    </div>
                    
                    <button type="submit" class="btn btn-submit w-100">
                        <i class="fas fa-arrow-right"></i>
                        Lanjutkan ke Voting
                    </button>
                </form>
            </div>
            
            <div class="features-list">
                <div class="feature-item">
                    <i class="fas fa-shield-alt"></i>
                    <p>Aman & Terenkripsi</p>
                </div>
                <div class="feature-item">
                    <i class="fas fa-user-secret"></i>
                    <p>Rahasia Terjamin</p>
                </div>
                <div class="feature-item">
                    <i class="fas fa-bolt"></i>
                    <p>Cepat & Mudah</p>
                </div>
            </div>
            
            <div class="info-section">
                <div class="info-card">
                    <i class="fas fa-lightbulb"></i>
                    <h6>Tips</h6>
                    <p>Pastikan Anda memasukkan kode token dengan benar. Token bersifat case-sensitive.</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('tokenForm');
            const tokenInput = document.getElementById('token');
            
            // Auto-focus on token input
            tokenInput.focus();
            
            // Add loading state on submit
            form.addEventListener('submit', function(e) {
                const submitBtn = form.querySelector('.btn-submit');
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memvalidasi Token...';
                submitBtn.disabled = true;
            });
            
            // Remove spaces from token input
            tokenInput.addEventListener('input', function(e) {
                this.value = this.value.replace(/\s/g, '');
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>