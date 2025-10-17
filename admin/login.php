<?php
session_start();
include '../config/db.php';
$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $query = "SELECT * FROM admin WHERE username='$username'";
    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        if (password_verify($password, $data['password'])) {
            $_SESSION['admin_id'] = $data['id'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['role'] = $data['role'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - E-Vote System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            overflow-x: hidden;
            overflow-y: auto;
            padding: 20px 0;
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
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 20%, rgba(255, 255, 255, 0.08) 0%, transparent 50%);
            animation: float 15s ease-in-out infinite;
            z-index: 0;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }

        .shape {
            position: fixed;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(5px);
            animation: float-shapes 20s infinite ease-in-out;
            z-index: 0;
        }

        .shape:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 10%;
            left: 10%;
            animation-delay: 0s;
        }

        .shape:nth-child(2) {
            width: 60px;
            height: 60px;
            top: 70%;
            left: 80%;
            animation-delay: 2s;
        }

        .shape:nth-child(3) {
            width: 100px;
            height: 100px;
            top: 40%;
            left: 5%;
            animation-delay: 4s;
        }

        @keyframes float-shapes {
            0%, 100% { transform: translateY(0) rotate(0deg); opacity: 0.3; }
            50% { transform: translateY(-30px) rotate(180deg); opacity: 0.6; }
        }

        .login-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 480px;
            margin: 0 auto;
            padding: 15px;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            padding: 40px 35px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.5);
            position: relative;
            overflow: hidden;
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        .logo-section {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4); }
            50% { transform: scale(1.05); box-shadow: 0 15px 40px rgba(102, 126, 234, 0.6); }
        }

        .logo-icon i {
            font-size: 40px;
            color: white;
        }

        .logo-section h2 {
            font-weight: 800;
            font-size: 1.8rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 5px;
        }

        .logo-section p {
            color: #718096;
            font-weight: 500;
            font-size: 0.95rem;
            margin-bottom: 10px;
        }

        .admin-badge {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 6px 18px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 5px;
        }

        /* Quote Section */
        .quote-section {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.15) 0%, rgba(118, 75, 162, 0.15) 100%);
            border-radius: 15px;
            padding: 15px 20px;
            margin-bottom: 25px;
            text-align: center;
            border-left: 4px solid #667eea;
            animation: fadeIn 1s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .quote-text {
            font-size: 0.9rem;
            font-weight: 600;
            color: #2d3748;
            font-style: italic;
            line-height: 1.6;
            margin-bottom: 8px;
        }

        .quote-icon {
            color: #667eea;
            font-size: 1.2rem;
            margin-bottom: 5px;
        }

        .alert {
            border-radius: 15px;
            padding: 12px 18px;
            border: none;
            font-weight: 600;
            animation: shake 0.5s;
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            color: white;
            box-shadow: 0 8px 20px rgba(255, 107, 107, 0.3);
            margin-bottom: 20px;
            font-size: 0.9rem;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }

        .alert i {
            margin-right: 8px;
            font-size: 1rem;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #2d3748;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .form-label i {
            margin-right: 6px;
            color: #667eea;
        }

        .input-wrapper {
            position: relative;
        }

        .form-control {
            width: 100%;
            padding: 14px 45px 14px 18px;
            border: 2px solid #e2e8f0;
            border-radius: 15px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: white;
            font-weight: 500;
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        .input-icon {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #cbd5e0;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus ~ .input-icon {
            color: #667eea;
        }

        .toggle-password {
            cursor: pointer;
            user-select: none;
        }

        .toggle-password:hover {
            color: #667eea;
        }

        .btn-login {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 15px;
            color: white;
            font-weight: 700;
            font-size: 1.05rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }

        .btn-login:hover::before {
            left: 100%;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.5);
        }

        .btn-login:active {
            transform: translateY(-1px);
        }

        .btn-login i {
            margin-left: 8px;
            transition: transform 0.3s ease;
        }

        .btn-login:hover i {
            transform: translateX(5px);
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
        }

        .back-link a:hover {
            color: #764ba2;
            gap: 12px;
        }

        .security-notice {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            border-left: 4px solid #667eea;
            padding: 12px 15px;
            border-radius: 10px;
            margin-top: 20px;
            font-size: 0.85rem;
            color: #4a5568;
            line-height: 1.5;
        }

        .security-notice i {
            color: #667eea;
            margin-right: 6px;
        }

        .btn-login.loading {
            pointer-events: none;
            opacity: 0.8;
        }

        .btn-login.loading::after {
            content: '';
            position: absolute;
            width: 18px;
            height: 18px;
            top: 50%;
            left: 50%;
            margin-left: -9px;
            margin-top: -9px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Responsive Styles */
        @media (max-width: 576px) {
            body {
                padding: 15px 0;
            }

            .login-container {
                padding: 10px;
            }

            .login-card {
                padding: 30px 25px;
                border-radius: 25px;
            }
            
            .logo-section h2 {
                font-size: 1.5rem;
            }

            .logo-section p {
                font-size: 0.9rem;
            }
            
            .logo-icon {
                width: 70px;
                height: 70px;
                border-radius: 18px;
            }
            
            .logo-icon i {
                font-size: 35px;
            }

            .admin-badge {
                font-size: 0.75rem;
                padding: 5px 15px;
            }

            .quote-section {
                padding: 12px 15px;
                margin-bottom: 20px;
            }

            .quote-text {
                font-size: 0.85rem;
                line-height: 1.5;
            }

            .form-control {
                padding: 13px 40px 13px 16px;
                font-size: 0.9rem;
            }

            .btn-login {
                padding: 14px;
                font-size: 1rem;
            }

            .security-notice {
                font-size: 0.8rem;
                padding: 10px 12px;
            }

            .back-link a {
                font-size: 0.85rem;
            }

            .shape {
                display: none;
            }
        }

        @media (max-width: 380px) {
            .login-card {
                padding: 25px 20px;
            }

            .logo-section h2 {
                font-size: 1.3rem;
            }

            .logo-icon {
                width: 65px;
                height: 65px;
            }

            .logo-icon i {
                font-size: 30px;
            }

            .quote-text {
                font-size: 0.8rem;
            }

            .form-control {
                font-size: 0.85rem;
            }
        }

        /* Landscape Mobile */
        @media (max-height: 600px) and (orientation: landscape) {
            body {
                padding: 10px 0;
            }

            .login-card {
                padding: 25px 30px;
            }

            .logo-icon {
                width: 60px;
                height: 60px;
                margin-bottom: 10px;
            }

            .logo-icon i {
                font-size: 30px;
            }

            .logo-section {
                margin-bottom: 20px;
            }

            .logo-section h2 {
                font-size: 1.4rem;
                margin-bottom: 3px;
            }

            .logo-section p {
                font-size: 0.85rem;
            }

            .quote-section {
                padding: 10px 15px;
                margin-bottom: 15px;
            }

            .form-group {
                margin-bottom: 15px;
            }

            .security-notice {
                margin-top: 15px;
            }
        }

        /* Tablet */
        @media (min-width: 577px) and (max-width: 768px) {
            .login-container {
                max-width: 450px;
            }
        }

        /* Desktop */
        @media (min-width: 1200px) {
            .login-container {
                max-width: 500px;
            }

            .login-card {
                padding: 50px 45px;
            }
        }
    </style>
</head>
<body>
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>

    <div class="login-container">
        <div class="login-card">
            <div class="logo-section">
                <div class="logo-icon">
                    <i class="fas fa-shield-halved"></i>
                </div>
                <h2>E-Vote System</h2>
                <p>Portal Administrator</p>
                <span class="admin-badge">
                    <i class="fas fa-user-shield"></i> Admin Login
                </span>
            </div>

            <!-- Quote Section -->
            <div class="quote-section" id="quoteSection">
                <div class="quote-icon">
                    <i class="fas fa-quote-left"></i>
                </div>
                <div class="quote-text" id="quoteText">
                    "Jangan Golput! Suara Anda adalah Hak dan Tanggung Jawab untuk Masa Depan yang Lebih Baik"
                </div>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="post" id="loginForm">
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-user"></i> Username
                    </label>
                    <div class="input-wrapper">
                        <input 
                            type="text" 
                            name="username" 
                            class="form-control" 
                            placeholder="Masukkan username"
                            required 
                            autofocus
                            autocomplete="username"
                        >
                        <i class="fas fa-user input-icon"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <div class="input-wrapper">
                        <input 
                            type="password" 
                            name="password" 
                            class="form-control" 
                            id="passwordInput"
                            placeholder="Masukkan password"
                            required
                            autocomplete="current-password"
                        >
                        <i class="fas fa-eye toggle-password input-icon" id="togglePassword"></i>
                    </div>
                </div>

                <button type="submit" class="btn-login" id="btnLogin">
                    Login
                    <i class="fas fa-arrow-right"></i>
                </button>
            </form>

            <div class="security-notice">
                <i class="fas fa-info-circle"></i>
                <strong>Keamanan:</strong> Akses terbatas untuk administrator resmi. Semua aktivitas login dicatat oleh sistem.
            </div>

            <div class="back-link">
                <a href="../index.php">
                    <i class="fas fa-arrow-left"></i>
                    <span>Kembali ke Halaman Utama</span>
                </a>
            </div>
        </div>
    </div>

    <script>
        // Quotes Array
        const quotes = [
            "Jangan Golput! Suara Anda adalah Hak dan Tanggung Jawab untuk Masa Depan yang Lebih Baik",
            "Memilih dengan Bijak adalah Kunci Demokrasi yang Sehat. Jangan Sia-siakan Hak Suara Anda!",
            "Jangan Curang dalam Pemilu! Integritas adalah Fondasi Demokrasi yang Kuat",
            "Pilihlah dengan Hati Nurani, Bukan karena Tekanan atau Iming-iming",
            "Suara Anda Berharga! Gunakan dengan Cerdas untuk Memilih Pemimpin yang Amanah",
            "Jangan Terpengaruh Money Politik! Pilih Berdasarkan Program dan Integritas",
            "Demokrasi Butuh Partisipasi Aktif. Jangan Golput, Wujudkan Perubahan!",
            "Memilih dengan Pintar: Teliti Track Record, Bukan Hanya Janji Manis",
            "Jujur dalam Memilih, Jujur dalam Menghitung. Jaga Suara Rakyat dari Kecurangan!",
            "Hak Pilih adalah Amanah. Gunakan untuk Memilih yang Terbaik bagi Bangsa"
        ];

        let currentQuoteIndex = 0;

        // Change Quote Function
        function changeQuote() {
            const quoteText = document.getElementById('quoteText');
            currentQuoteIndex = (currentQuoteIndex + 1) % quotes.length;
            
            quoteText.style.opacity = '0';
            quoteText.style.transform = 'translateY(-10px)';
            
            setTimeout(() => {
                quoteText.textContent = quotes[currentQuoteIndex];
                quoteText.style.opacity = '1';
                quoteText.style.transform = 'translateY(0)';
            }, 300);
        }

        // Change quote every 5 seconds
        setInterval(changeQuote, 5000);

        // Add transition to quote text
        const quoteText = document.getElementById('quoteText');
        quoteText.style.transition = 'all 0.3s ease';

        // Toggle Password Visibility
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('passwordInput');

        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        // Form Submit Loading Animation
        const loginForm = document.getElementById('loginForm');
        const btnLogin = document.getElementById('btnLogin');

        loginForm.addEventListener('submit', function(e) {
            btnLogin.classList.add('loading');
            btnLogin.innerHTML = '<span style="opacity: 0;">Loading...</span>';
        });

        // Input Focus Animation
        const inputs = document.querySelectorAll('.form-control');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.parentElement.style.transform = 'scale(1.02)';
                this.parentElement.parentElement.style.transition = 'transform 0.3s ease';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.parentElement.style.transform = 'scale(1)';
            });
        });

        // Prevent multiple submissions
        let isSubmitting = false;
        loginForm.addEventListener('submit', function(e) {
            if (isSubmitting) {
                e.preventDefault();
                return false;
            }
            isSubmitting = true;
        });

        // Prevent body scroll on mobile when content fits
        document.addEventListener('DOMContentLoaded', function() {
            const loginContainer = document.querySelector('.login-container');
            const loginCard = document.querySelector('.login-card');
            
            // Ensure smooth scrolling
            if (loginCard.offsetHeight > window.innerHeight - 40) {
                document.body.style.overflowY = 'auto';
            }
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            const loginCard = document.querySelector('.login-card');
            if (loginCard.offsetHeight > window.innerHeight - 40) {
                document.body.style.overflowY = 'auto';
            } else {
                document.body.style.overflowY = 'hidden';
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>