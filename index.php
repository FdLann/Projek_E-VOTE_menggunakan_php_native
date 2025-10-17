<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Vote - Pemilihan Umum Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800;900&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            overflow-x: hidden;
            background: #f8f9fa;
        }

        /* Navigation */
        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            padding: 15px 0;
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.8rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .navbar-brand i {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-link {
            font-weight: 600;
            color: #2d3748 !important;
            margin: 0 10px;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link:hover {
            color: #667eea !important;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-link:hover::after {
            width: 80%;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            padding: 100px 0 80px;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,165.3C1248,149,1344,107,1392,85.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
            background-position: bottom;
            opacity: 0.3;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: 4rem;
            font-weight: 900;
            color: white;
            margin-bottom: 20px;
            animation: fadeInUp 1s ease;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .hero .lead {
            font-size: 1.4rem;
            color: rgba(255,255,255,0.95);
            margin-bottom: 40px;
            animation: fadeInUp 1s ease 0.2s both;
            font-weight: 300;
        }

        .hero-buttons {
            animation: fadeInUp 1s ease 0.4s both;
        }

        .btn-hero {
            padding: 18px 45px;
            font-size: 1.1rem;
            font-weight: 700;
            border-radius: 50px;
            border: none;
            margin: 10px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .btn-hero-primary {
            background: white;
            color: #667eea;
        }

        .btn-hero-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(255,255,255,0.3);
            color: #667eea;
        }

        .btn-hero-outline {
            background: transparent;
            color: white;
            border: 3px solid white;
        }

        .btn-hero-outline:hover {
            background: white;
            color: #667eea;
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(255,255,255,0.3);
        }

        .hero-illustration {
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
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

        /* Features Section */
        .features-section {
            padding: 100px 0;
            background: white;
        }

        .section-title {
            font-size: 3rem;
            font-weight: 800;
            text-align: center;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .section-subtitle {
            text-align: center;
            color: #718096;
            font-size: 1.2rem;
            margin-bottom: 60px;
        }

        .feature-card {
            padding: 40px 30px;
            border-radius: 20px;
            background: white;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            height: 100%;
            border: 2px solid #f7fafc;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 60px rgba(102, 126, 234, 0.2);
            border-color: #667eea;
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            border-radius: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 2rem;
            color: white;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }

        .feature-card h4 {
            font-weight: 700;
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: #2d3748;
        }

        .feature-card p {
            color: #718096;
            line-height: 1.8;
        }

        /* Steps Section */
        .steps-section {
            padding: 100px 0;
            background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
        }

        .step-card {
            position: relative;
            padding: 40px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            margin-bottom: 30px;
            transition: all 0.3s ease;
        }

        .step-card:hover {
            transform: scale(1.05);
            box-shadow: 0 20px 60px rgba(102, 126, 234, 0.15);
        }

        .step-number {
            position: absolute;
            top: -25px;
            left: 40px;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.8rem;
            font-weight: 800;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        .step-card h5 {
            font-weight: 700;
            font-size: 1.5rem;
            margin-bottom: 15px;
            margin-top: 20px;
            color: #2d3748;
        }

        .step-card p {
            color: #718096;
            line-height: 1.8;
            margin: 0;
        }

        /* Stats Section */
        .stats-section {
            padding: 80px 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .stat-item {
            text-align: center;
            padding: 30px;
        }

        .stat-number {
            font-size: 4rem;
            font-weight: 800;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .stat-label {
            font-size: 1.2rem;
            opacity: 0.9;
            font-weight: 300;
        }

        /* CTA Section */
        .cta-section {
            padding: 100px 0;
            background: white;
        }

        .cta-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 30px;
            padding: 80px 60px;
            text-align: center;
            color: white;
            box-shadow: 0 20px 60px rgba(102, 126, 234, 0.3);
            position: relative;
            overflow: hidden;
        }

        .cta-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: pulse 3s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .cta-card h2 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 20px;
            position: relative;
            z-index: 2;
        }

        .cta-card p {
            font-size: 1.3rem;
            margin-bottom: 40px;
            opacity: 0.95;
            position: relative;
            z-index: 2;
        }

        .btn-cta {
            background: white;
            color: #667eea;
            padding: 20px 50px;
            font-size: 1.2rem;
            font-weight: 700;
            border-radius: 50px;
            border: none;
            transition: all 0.3s ease;
            position: relative;
            z-index: 2;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .btn-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
            color: #667eea;
        }

        /* Footer */
        footer {
            background: #1a202c;
            color: white;
            padding: 60px 0 30px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-section h5 {
            font-weight: 700;
            margin-bottom: 20px;
            font-size: 1.3rem;
        }

        .footer-section p, .footer-section a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            display: block;
            margin-bottom: 10px;
            transition: all 0.3s ease;
        }

        .footer-section a:hover {
            color: white;
            padding-left: 5px;
        }

        .social-links a {
            display: inline-block;
            width: 45px;
            height: 45px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            text-align: center;
            line-height: 45px;
            margin-right: 10px;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: #667eea;
            transform: translateY(-3px);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 30px;
            text-align: center;
            color: rgba(255,255,255,0.7);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 { font-size: 2.5rem; }
            .hero .lead { font-size: 1.1rem; }
            .section-title { font-size: 2rem; }
            .cta-card { padding: 50px 30px; }
            .cta-card h2 { font-size: 2rem; }
            .stat-number { font-size: 2.5rem; }
        }
    </style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-light fixed-top">
    <div class="container">
        <a class="navbar-brand" href="#">
            <i class="fas fa-vote-yea"></i> E-Vote
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#home">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#features">Fitur</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#cara">Cara Kerja</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="admin/login.php">
                        <i class="fas fa-user-shield"></i> Admin
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section id="home" class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 hero-content">
                <h1>Pemilihan Umum Digital yang Aman</h1>
                <p class="lead">Platform voting online terpercaya dengan sistem keamanan tingkat tinggi dan transparansi penuh untuk demokrasi digital Indonesia</p>
                <div class="hero-buttons">
                    <a href="vote_token.php" class="btn btn-hero btn-hero-primary">
                        <i class="fas fa-vote-yea"></i> Mulai Voting
                    </a>
                    <a href="Hasil.php" class="btn btn-hero btn-hero-outline">
                        <i class="fas fa-chart-bar"></i> Lihat Hasil
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center hero-illustration">
                <i class="fas fa-vote-yea" style="font-size: 20rem; color: rgba(255,255,255,0.2);"></i>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="container">
        <div class="row">
            <div class="col-md-4 stat-item">
                <div class="stat-number">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div class="stat-label">Keamanan Terjamin</div>
            </div>
            <div class="col-md-4 stat-item">
                <div class="stat-number">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-label">Transparansi Penuh</div>
            </div>
            <div class="col-md-4 stat-item">
                <div class="stat-number">
                    <i class="fas fa-bolt"></i>
                </div>
                <div class="stat-label">Real-Time Result</div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="features-section">
    <div class="container">
        <h2 class="section-title">Mengapa Memilih E-Vote?</h2>
        <p class="section-subtitle">Platform voting online terlengkap dengan fitur-fitur unggulan</p>
        
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <h4>Keamanan Tinggi</h4>
                    <p>Sistem token unik dan enkripsi data menjamin setiap suara aman dan tidak dapat dimanipulasi</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h4>Real-Time Monitoring</h4>
                    <p>Pantau hasil voting secara langsung dengan visualisasi grafik yang informatif dan mudah dipahami</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h4>Mudah Diakses</h4>
                    <p>Voting dari mana saja menggunakan smartphone, tablet, atau komputer dengan koneksi internet</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-users-cog"></i>
                    </div>
                    <h4>Multi Ruangan</h4>
                    <p>Kelola berbagai pemilihan dari berbagai daerah dalam satu platform terpadu</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-check-double"></i>
                    </div>
                    <h4>Verifikasi Otomatis</h4>
                    <p>Token sekali pakai yang otomatis tervalidasi untuk mencegah voting ganda</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h4>Transparansi Penuh</h4>
                    <p>Hasil voting dapat dipantau secara real-time oleh semua pihak untuk transparansi maksimal</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Steps Section -->
<section id="cara" class="steps-section">
    <div class="container">
        <h2 class="section-title">Cara Menggunakan E-Vote</h2>
        <p class="section-subtitle">Ikuti 3 langkah mudah untuk memberikan suara Anda</p>
        
        <div class="row justify-content-center">
            <div class="col-md-4 mb-4">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <h5><i class="fas fa-ticket-alt"></i> Dapatkan Token</h5>
                    <p>Admin akan memberikan kode token unik kepada setiap pemilih yang terdaftar. Simpan token Anda dengan aman.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="step-card">
                    <div class="step-number">2</div>
                    <h5><i class="fas fa-sign-in-alt"></i> Masukkan Token</h5>
                    <p>Klik tombol "Mulai Voting" dan masukkan kode token Anda untuk mengakses halaman pemilihan.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="step-card">
                    <div class="step-number">3</div>
                    <h5><i class="fas fa-vote-yea"></i> Pilih Kandidat</h5>
                    <p>Pilih kandidat pilihan Anda dan submit. Token akan otomatis tidak berlaku setelah digunakan.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-card">
            <h2><i class="fas fa-user-shield"></i> Area Administrator</h2>
            <p>Kelola pemilihan, kandidat, dan token pemilih dengan dashboard admin yang lengkap</p>
            <a href="admin/login.php" class="btn btn-cta">
                <i class="fas fa-sign-in-alt"></i> Login Admin
            </a>
        </div>
    </div>
</section>

<!-- Footer -->
<footer>
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h5><i class="fas fa-vote-yea"></i> E-Vote</h5>
                <p>Platform pemilihan umum digital yang aman, transparan, dan terpercaya untuk demokrasi Indonesia yang lebih baik.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="footer-section">
                <h5>Quick Links</h5>
                <a href="vote_token.php"><i class="fas fa-angle-right"></i> Mulai Voting</a>
                <a href="Hasil.php"><i class="fas fa-angle-right"></i> Hasil Voting</a>
                <a href="admin/login.php"><i class="fas fa-angle-right"></i> Login Admin</a>
                <a href="#features"><i class="fas fa-angle-right"></i> Fitur</a>
            </div>
            <div class="footer-section">
                <h5>Bantuan</h5>
                <a href="#"><i class="fas fa-angle-right"></i> Panduan Penggunaan</a>
                <a href="#"><i class="fas fa-angle-right"></i> FAQ</a>
                <a href="#"><i class="fas fa-angle-right"></i> Hubungi Kami</a>
                <a href="#"><i class="fas fa-angle-right"></i> Kebijakan Privasi</a>
            </div>
            <div class="footer-section">
                <h5>Kontak</h5>
                <p><i class="fas fa-envelope"></i> support@evote.id</p>
                <p><i class="fas fa-phone"></i> +62 812-3456-7890</p>
                <p><i class="fas fa-map-marker-alt"></i> Jakarta, Indonesia</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <script>document.write(new Date().getFullYear())</script> E-Vote. Semua hak cipta dilindungi undang-undang.</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Smooth scrolling
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Navbar scroll effect
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.style.boxShadow = '0 5px 30px rgba(0,0,0,0.15)';
    } else {
        navbar.style.boxShadow = '0 2px 20px rgba(0,0,0,0.1)';
    }
});
</script>

</body>
</html>