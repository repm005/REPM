<?php
session_start();
require_once 'config/config.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';

$error = '';
$step = $_SESSION['login_step'] ?? 'credentials';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'verify_otp') {
        $otp = trim($_POST['otp']);
        
        if (isset($_SESSION['otp_expiry']) && time() > $_SESSION['otp_expiry']) {
            $error = 'OTP has expired. Please login again.';
            unset($_SESSION['otp'], $_SESSION['otp_expiry'], $_SESSION['temp_user'], $_SESSION['temp_role'], $_SESSION['login_step']);
            $step = 'credentials';
        } elseif ($otp === $_SESSION['otp']) {
            $role = $_SESSION['temp_role'];
            $temp_user = $_SESSION['temp_user'];
            unset($_SESSION['otp'], $_SESSION['otp_expiry'], $_SESSION['login_step'], $_SESSION['temp_role'], $_SESSION['temp_user']);
            
            $_SESSION['user_id'] = $temp_user['id'];
            $_SESSION['email'] = $temp_user['email'];
            $_SESSION['role'] = $temp_user['role'];
            $_SESSION['full_name'] = $temp_user['full_name'];
            
            header('Location: ' . ($role === 'admin' ? 'admin/' : 'staff/'));
            exit;
        } else {
            $error = 'Invalid OTP. Please try again.';
        }
    } else {
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        
        if (!empty($email) && !empty($password)) {
            try {
                $pdo = getDBConnection();
                $stmt = $pdo->prepare("SELECT id, email, password_hash, role, full_name FROM users WHERE email = ? AND role IN ('admin', 'staff')");
                $stmt->execute([$email]);
                $user = $stmt->fetch();
                
                if ($user && password_verify($password, $user['password_hash'])) {
                    $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
                    $_SESSION['otp'] = $otp;
                    $_SESSION['otp_expiry'] = time() + 120; // 2 minutes
                    $_SESSION['temp_user'] = $user;
                    $_SESSION['temp_role'] = $user['role'];
                    $_SESSION['login_step'] = 'otp';
                    
                    $mail = new PHPMailer(true);
                    try {
                        $mail->isSMTP();
                        $mail->Host = MAIL_HOST;
                        $mail->SMTPAuth = true;
                        $mail->Username = MAIL_USERNAME;
                        $mail->Password = MAIL_PASSWORD;
                        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                        $mail->Port = 587;
                        
                        $mail->setFrom(MAIL_FROM_ADDRESS, MAIL_FROM_NAME);
                        $mail->addAddress($user['email'], $user['full_name']);
                        
                        $mail->isHTML(true);
                        $mail->Subject = 'Your OTP Code - LGU 1 REPM';
                        $mail->Body = "<h3>Your OTP Code</h3><p>Your OTP code is: <strong>$otp</strong></p><p>This code will expire in 2 minutes.</p>";
                        
                        $mail->send();
                        $step = 'otp';
                    } catch (Exception $e) {
                        $error = 'Failed to send OTP. Please try again.';
                        unset($_SESSION['otp'], $_SESSION['otp_expiry'], $_SESSION['temp_user'], $_SESSION['login_step']);
                    }
                } else {
                    $error = 'Invalid credentials or access denied';
                }
            } catch (Exception $e) {
                $error = 'Login failed. Please try again.';
            }
        } else {
            $error = 'Please fill in all fields';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #198754 0%, #20c997 100%); min-height: 100vh; position: relative; overflow: hidden; }
        body::before { content: ''; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%; background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px); background-size: 50px 50px; animation: moveBackground 20s linear infinite; }
        @keyframes moveBackground { 0% { transform: translate(0, 0); } 100% { transform: translate(50px, 50px); } }
        .login-card { border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.2); backdrop-filter: blur(10px); background: rgba(255,255,255,0.95); }
        .btn-custom { border-radius: 25px; padding: 12px 30px; font-weight: 500; transition: all 0.3s ease; }
        .btn-custom:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
        .form-control:focus { border-color: #198754; box-shadow: 0 0 0 0.2rem rgba(25,135,84,0.25); }
        .input-group-text { background: #f8f9fa; border: 1px solid #dee2e6; }
        .logo-container { animation: fadeInDown 0.6s ease; }
        @keyframes fadeInDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
        .form-container { animation: fadeInUp 0.6s ease 0.2s both; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="card login-card border-0">
                    <div class="card-body p-5">
                        <div class="text-center mb-4 logo-container">
                            <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                <img src="assets/images/logo.png" alt="LGU 1 Logo" height="50">
                            </div>
                            <h3 class="fw-bold text-dark mb-2">Staff Login</h3>
                            <p class="text-muted mb-0">Access the REPM Dashboard</p>
                        </div>
                        
                        <div class="form-container">
                        <?php if ($step === 'credentials'): ?>
                        <form method="POST" id="loginForm">
                            <div class="mb-3">
                                <label for="email" class="form-label fw-500">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="bi bi-envelope text-muted"></i>
                                    </span>
                                    <input type="email" class="form-control border-start-0 ps-0" id="email" name="email" 
                                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label for="password" class="form-label fw-500">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="bi bi-lock text-muted"></i>
                                    </span>
                                    <input type="password" class="form-control border-start-0 ps-0" id="password" name="password" required>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-success w-100 btn-custom mb-3" id="loginBtn">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Login
                            </button>
                        </form>
                        <?php else: ?>
                        <form method="POST" id="otpForm">
                            <input type="hidden" name="action" value="verify_otp">
                            <div class="mb-4">
                                <label for="otp" class="form-label fw-500">Enter OTP Code</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="bi bi-shield-check text-muted"></i>
                                    </span>
                                    <input type="text" class="form-control border-start-0 ps-0 text-center" id="otp" name="otp" 
                                           maxlength="6" pattern="[0-9]{6}" required autofocus>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-success w-100 btn-custom mb-3" id="verifyBtn">
                                <i class="bi bi-check-circle me-2"></i>Verify OTP
                            </button>
                        </form>
                        <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <small class="text-white opacity-75">
                        <i class="bi bi-shield-check me-1"></i>
                        Secure access for authorized personnel only
                    </small>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Show loader on login form submit
        document.getElementById('loginForm')?.addEventListener('submit', function() {
            const btn = document.getElementById('loginBtn');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sending OTP...';
        });
        
        // Show loader on OTP verify form submit
        document.getElementById('otpForm')?.addEventListener('submit', function() {
            const btn = document.getElementById('verifyBtn');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Verifying...';
        });
    </script>
    <?php if ($error): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: '<?= addslashes($error) ?>',
            confirmButtonColor: '#198754'
        });
    </script>
    <?php endif; ?>
    <?php if ($step === 'otp' && !$error): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'OTP Sent',
            text: 'Please check your email for the OTP code',
            confirmButtonColor: '#198754'
        });
    </script>
    <?php endif; ?>
</body>
</html>