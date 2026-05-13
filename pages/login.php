<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Panggil koneksinya
require __DIR__ . '/../config/database.php';

$error = '';

// 2. Sekarang variabel $pdo sudah bisa dipakai untuk query
if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    try {
        // Query mengambil data user dengan prepared statement
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$user]);
        $user_data = $stmt->fetch();

        if ($user_data && password_verify($pass, $user_data['password'])) {
            // Login berhasil
            $_SESSION['user_id'] = $user_data['id'];
            $_SESSION['username'] = $user_data['username'];
            $_SESSION['role'] = $user_data['role'];

            // Redirect using JavaScript to avoid header issues
            echo "<script>window.location.href = 'index.php?page=home';</script>";
            exit;
        } else {
            $error = 'Username atau Password salah!';
            // Debug: Log failed login
            error_log("Login failed for username: " . $user . " | User found: " . ($user_data ? 'yes' : 'no'));
        }
    } catch (PDOException $e) {
        $error = 'Terjadi kesalahan sistem!';
    }
}
?>
<link rel="stylesheet" href="../assets/css/styles.css">
<style>
    /* MENGHILANGKAN SCROLLBAR BODY SAAT LOGIN TERBUKA */
    body {
        overflow: hidden;
    }
</style>

<!-- LAPISAN BLUR -->
<div class="login-overlay"></div>

<!-- KARTU LOGIN -->
<div class="login-container">
    <div class="card login-card">
        <div class="login-header">
            <i class="bi bi-person-circle login-icon"></i>
            <h4 class="login-title">Welcome Back!</h4>
            <p style="color: rgba(255,255,255,0.9); margin-top: 5px;">Login to your account</p>
        </div>
        <div class="card-body login-body">
            <?php if (isset($error)): ?>
                <div class="alert alert-danger border-0 small py-2" role="alert">
                    <i class="bi bi-exclamation-circle-fill me-2"></i><?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="index.php?page=login">
                <div class="mb-3">
                    <label for="username" class="form-label"><i class="bi bi-person-fill me-2"></i>Username</label>
                    <input type="text" class="form-control" id="username" name="username" required placeholder="Enter username">
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label"><i class="bi bi-lock-fill me-2"></i>Password</label>
                    <input type="password" class="form-control" id="password" name="password" required placeholder="Enter password">
                </div>
                <button type="submit" name="login" class="btn btn-login w-100">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Login
                </button>
            </form>

            <!-- Tombol Kembali jika user salah masuk ke halaman login -->
            <div class="text-center mt-3">
                <a href="index.php?page=home" class="text-muted small text-decoration-none">
                    <i class="bi bi-arrow-left me-1"></i> Back to Home
                </a>
            </div>
        </div>
    </div>
</div>