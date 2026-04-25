<?php
require_once 'includes/config.php';
if (isLoggedIn()) redirect('index.php');
$pageTitle = 'Login';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = 'Please fill in all fields.';
    } else {
        $stmt = $conn->prepare("SELECT id, name, password, role FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role']      = $user['role'];
            setFlash('success', 'Welcome back, ' . $user['name'] . '!');
            if ($user['role'] === 'employer') redirect('employer/dashboard.php');
            elseif ($user['role'] === 'admin') redirect('admin/dashboard.php');
            else redirect('jobseeker/dashboard.php');
        } else {
            $error = 'Invalid email or password.';
        }
    }
}

include 'includes/header.php';
?>

<div class="auth-page">
    <div class="auth-container">
        <div style="text-align:center;margin-bottom:32px;">
            <a href="index.php" class="nav-logo" style="justify-content:center;display:inline-flex;">
                <span class="logo-icon"><i class="fas fa-briefcase"></i></span>
                <span class="logo-text">Nep<strong>Jobs</strong></span>
            </a>
        </div>

        <div class="auth-card">
            <h1 class="auth-title">Welcome Back</h1>
            <p class="auth-subtitle">Sign in to your account to continue</p>

            <?php if ($error): ?>
            <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
            <?php endif; ?>

            <?php if ($flash = getFlash('success')): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $flash ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="you@example.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:13px;">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </button>
            </form>

            <div style="margin-top:20px;padding:16px;background:var(--bg);border-radius:var(--radius-sm);font-size:0.83rem;color:var(--text-muted);">
                <strong>Demo Credentials:</strong><br>
                Employer: employer@demo.com / password<br>
                Admin: admin@jobportal.com / password
            </div>

            <div class="auth-switch">
                Don't have an account? <a href="register.php">Create one free</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
