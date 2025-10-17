<?php
session_start();
include '../config/db.php';

// Cek superadmin
if (!isset($_SESSION['admin_id']) || $_SESSION['role'] != 'superadmin') {
    header("Location: login.php");
    exit;
}

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = htmlspecialchars(trim($_POST['username']));
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];

    // Validasi
    if(strlen($username) < 4){
        $error = "Username minimal 4 karakter!";
    } elseif(strlen($password) < 6){
        $error = "Password minimal 6 karakter!";
    } elseif($password !== $confirm_password){
        $error = "Konfirmasi password tidak cocok!";
    } else {
        $check = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username'");
        if(mysqli_num_rows($check) > 0){
            $error = "Username sudah terpakai! Silakan gunakan username lain.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert = mysqli_query($conn, "INSERT INTO admin (username, password, role) VALUES ('$username', '$hashed_password', '$role')");
            
            if($insert){
                $success = "Admin berhasil dibuat! Silakan kembali ke daftar admin.";
            } else {
                $error = "Terjadi kesalahan saat membuat admin!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Admin - E-Vote System</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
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
            max-width: 600px;
        }

        .form-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.5);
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

        .form-header {
            text-align: center;
            margin-bottom: 35px;
        }

        .form-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .form-icon i {
            font-size: 40px;
            color: white;
        }

        .form-header h2 {
            font-weight: 800;
            font-size: 1.9rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 8px;
        }

        .form-header p {
            color: #718096;
            font-size: 0.95rem;
            font-weight: 500;
        }

        .alert {
            border-radius: 15px;
            padding: 15px 20px;
            border: none;
            font-weight: 600;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideDown 0.5s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-danger {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            color: white;
            box-shadow: 0 8px 20px rgba(255, 107, 107, 0.3);
        }

        .alert-success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            box-shadow: 0 8px 20px rgba(17, 153, 142, 0.3);
        }

        .alert i {
            font-size: 1.3rem;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            margin-bottom: 10px;
            color: #2d3748;
            font-weight: 700;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-label i {
            color: #667eea;
            font-size: 1rem;
        }

        .form-label .required {
            color: #ff6b6b;
            margin-left: 4px;
        }

        .input-wrapper {
            position: relative;
        }

        .form-control {
            width: 100%;
            padding: 14px 50px 14px 20px;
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
            right: 18px;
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

        select.form-control {
            cursor: pointer;
            padding-right: 45px;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23cbd5e0' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 18px center;
        }

        .role-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 10px;
        }

        .role-option {
            position: relative;
        }

        .role-option input[type="radio"] {
            position: absolute;
            opacity: 0;
        }

        .role-option label {
            display: block;
            padding: 15px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            font-weight: 600;
            background: white;
        }

        .role-option input[type="radio"]:checked + label {
            border-color: #667eea;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            color: #667eea;
            transform: scale(1.05);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.2);
        }

        .role-option label:hover {
            border-color: #667eea;
            transform: translateY(-2px);
        }

        .role-option label i {
            display: block;
            font-size: 1.8rem;
            margin-bottom: 8px;
        }

        .role-option label .role-title {
            display: block;
            font-size: 0.95rem;
            font-weight: 700;
        }

        .role-option label .role-desc {
            display: block;
            font-size: 0.75rem;
            color: #718096;
            margin-top: 4px;
            font-weight: 500;
        }

        .password-strength {
            margin-top: 8px;
            height: 4px;
            background: #e2e8f0;
            border-radius: 2px;
            overflow: hidden;
            display: none;
        }

        .password-strength-bar {
            height: 100%;
            width: 0%;
            transition: all 0.3s ease;
            border-radius: 2px;
        }

        .password-strength.show {
            display: block;
        }

        .strength-weak { background: #ff6b6b; width: 33%; }
        .strength-medium { background: #ffd89b; width: 66%; }
        .strength-strong { background: #38ef7d; width: 100%; }

        .password-hint {
            margin-top: 8px;
            font-size: 0.8rem;
            color: #718096;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .password-hint i {
            font-size: 0.9rem;
        }

        .btn-group {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        .btn-submit {
            flex: 1;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 15px;
            color: white;
            font-weight: 700;
            font-size: 1.05rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.5);
        }

        .btn-submit:active {
            transform: translateY(-1px);
        }

        .btn-submit.loading {
            pointer-events: none;
            opacity: 0.8;
        }

        .btn-submit.loading::after {
            content: '';
            width: 18px;
            height: 18px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .btn-back {
            flex: 0.8;
            padding: 15px;
            background: white;
            border: 2px solid #667eea;
            border-radius: 15px;
            color: #667eea;
            font-weight: 700;
            font-size: 1.05rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-back:hover {
            background: #f7fafc;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.2);
            color: #667eea;
        }

        .info-box {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            border-left: 4px solid #667eea;
            padding: 15px 18px;
            border-radius: 12px;
            margin-top: 25px;
            font-size: 0.88rem;
            color: #4a5568;
            line-height: 1.6;
        }

        .info-box i {
            color: #667eea;
            margin-right: 8px;
            font-size: 1.1rem;
        }

        .info-box strong {
            color: #2d3748;
        }

        @media (max-width: 576px) {
            body {
                padding: 20px 0;
            }

            .form-card {
                padding: 30px 25px;
                border-radius: 25px;
            }

            .form-header h2 {
                font-size: 1.6rem;
            }

            .form-icon {
                width: 70px;
                height: 70px;
            }

            .form-icon i {
                font-size: 35px;
            }

            .role-options {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .btn-group {
                flex-direction: column-reverse;
            }

            .btn-submit,
            .btn-back {
                flex: 1;
            }
        }

        @media (max-width: 380px) {
            .form-card {
                padding: 25px 20px;
            }

            .form-header h2 {
                font-size: 1.4rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-card">
            <!-- Form Header -->
            <div class="form-header">
                <div class="form-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h2>Tambah Admin Baru</h2>
                <p>Buat akun administrator untuk sistem E-Vote</p>
            </div>

            <!-- Alert Messages -->
            <?php if($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <?php if($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <span><?= htmlspecialchars($success) ?></span>
                </div>
            <?php endif; ?>

            <!-- Form -->
            <form method="post" id="adminForm">
                <!-- Username -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-user"></i>
                        Username
                        <span class="required">*</span>
                    </label>
                    <div class="input-wrapper">
                        <input 
                            type="text" 
                            name="username" 
                            class="form-control" 
                            placeholder="Masukkan username (min. 4 karakter)"
                            required
                            minlength="4"
                            autocomplete="off"
                            value="<?= isset($_POST['username']) && $error ? htmlspecialchars($_POST['username']) : '' ?>"
                        >
                        <i class="fas fa-user input-icon"></i>
                    </div>
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-lock"></i>
                        Password
                        <span class="required">*</span>
                    </label>
                    <div class="input-wrapper">
                        <input 
                            type="password" 
                            name="password" 
                            class="form-control" 
                            id="passwordInput"
                            placeholder="Masukkan password (min. 6 karakter)"
                            required
                            minlength="6"
                            autocomplete="new-password"
                        >
                        <i class="fas fa-eye toggle-password input-icon" id="togglePassword"></i>
                    </div>
                    <div class="password-strength" id="passwordStrength">
                        <div class="password-strength-bar" id="strengthBar"></div>
                    </div>
                    <div class="password-hint">
                        <i class="fas fa-info-circle"></i>
                        <span>Password harus minimal 6 karakter untuk keamanan</span>
                    </div>
                </div>

                <!-- Confirm Password -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-lock"></i>
                        Konfirmasi Password
                        <span class="required">*</span>
                    </label>
                    <div class="input-wrapper">
                        <input 
                            type="password" 
                            name="confirm_password" 
                            class="form-control" 
                            id="confirmPasswordInput"
                            placeholder="Ketik ulang password"
                            required
                            minlength="6"
                            autocomplete="new-password"
                        >
                        <i class="fas fa-eye toggle-password input-icon" id="toggleConfirmPassword"></i>
                    </div>
                </div>

                <!-- Role -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-user-tag"></i>
                        Pilih Role
                        <span class="required">*</span>
                    </label>
                    <div class="role-options">
                        <div class="role-option">
                            <input type="radio" name="role" value="admin" id="roleAdmin" checked>
                            <label for="roleAdmin">
                                <i class="fas fa-user-tie"></i>
                                <span class="role-title">Admin</span>
                                <span class="role-desc">Akses terbatas</span>
                            </label>
                        </div>
                        <div class="role-option">
                            <input type="radio" name="role" value="superadmin" id="roleSuperadmin">
                            <label for="roleSuperadmin">
                                <i class="fas fa-crown"></i>
                                <span class="role-title">Superadmin</span>
                                <span class="role-desc">Akses penuh</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="btn-group">
                    <button type="submit" class="btn-submit" id="btnSubmit">
                        <i class="fas fa-plus-circle"></i>
                        <span>Buat Admin</span>
                    </button>
                    <a href="admin_list.php" class="btn-back">
                        <i class="fas fa-arrow-left"></i>
                        <span>Kembali</span>
                    </a>
                </div>
            </form>

            <!-- Info Box -->
            <div class="info-box">
                <i class="fas fa-shield-alt"></i>
                <strong>Keamanan:</strong> Password akan di-enkripsi secara otomatis menggunakan algoritma bcrypt untuk menjaga keamanan akun administrator.
            </div>
        </div>
    </div>

    <script>
        // Toggle Password Visibility
        function setupPasswordToggle(toggleId, inputId) {
            const toggle = document.getElementById(toggleId);
            const input = document.getElementById(inputId);

            toggle.addEventListener('click', function() {
                const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                input.setAttribute('type', type);
                
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });
        }

        setupPasswordToggle('togglePassword', 'passwordInput');
        setupPasswordToggle('toggleConfirmPassword', 'confirmPasswordInput');

        // Password Strength Indicator
        const passwordInput = document.getElementById('passwordInput');
        const strengthDiv = document.getElementById('passwordStrength');
        const strengthBar = document.getElementById('strengthBar');

        passwordInput.addEventListener('input', function() {
            const password = this.value;
            
            if(password.length === 0) {
                strengthDiv.classList.remove('show');
                return;
            }

            strengthDiv.classList.add('show');
            
            let strength = 0;
            if(password.length >= 6) strength++;
            if(password.length >= 10) strength++;
            if(/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
            if(/\d/.test(password)) strength++;
            if(/[^a-zA-Z0-9]/.test(password)) strength++;

            strengthBar.className = 'password-strength-bar';
            
            if(strength <= 2) {
                strengthBar.classList.add('strength-weak');
            } else if(strength <= 3) {
                strengthBar.classList.add('strength-medium');
            } else {
                strengthBar.classList.add('strength-strong');
            }
        });

        // Form Validation
        const form = document.getElementById('adminForm');
        const confirmPassword = document.getElementById('confirmPasswordInput');
        const btnSubmit = document.getElementById('btnSubmit');

        form.addEventListener('submit', function(e) {
            const password = passwordInput.value;
            const confirm = confirmPassword.value;

            if(password !== confirm) {
                e.preventDefault();
                alert('⚠️ Password dan Konfirmasi Password tidak cocok!\n\nSilakan periksa kembali.');
                confirmPassword.focus();
                return false;
            }

            // Add loading state
            btnSubmit.classList.add('loading');
            btnSubmit.innerHTML = '<span style="opacity: 0;">Loading...</span>';
        });

        // Real-time password match validation
        confirmPassword.addEventListener('input', function() {
            if(this.value && this.value !== passwordInput.value) {
                this.style.borderColor = '#ff6b6b';
            } else if(this.value === passwordInput.value) {
                this.style.borderColor = '#38ef7d';
            } else {
                this.style.borderColor = '#e2e8f0';
            }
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
        form.addEventListener('submit', function(e) {
            if(isSubmitting) {
                e.preventDefault();
                return false;
            }
            isSubmitting = true;
        });

        // Auto-hide success message and redirect
        <?php if($success): ?>
        setTimeout(function() {
            window.location.href = 'admin_list.php';
        }, 2000);
        <?php endif; ?>
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>