<?php
require_once 'includes/config.php';
if (isLoggedIn()) redirect('index.php');
$pageTitle = 'Register';
$error = '';
$role = sanitize($_GET['role'] ?? 'jobseeker');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = sanitize($_POST['name'] ?? '');
    $email    = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';
    $role     = in_array($_POST['role'] ?? '', ['jobseeker','employer']) ? $_POST['role'] : 'jobseeker';
    $phone    = sanitize($_POST['phone'] ?? '');
    $company  = sanitize($_POST['company_name'] ?? '');

    if (!$name || !$email || !$password) {
        $error = 'Please fill all required fields.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        // Check duplicate
        $chk = $conn->prepare("SELECT id FROM users WHERE email=?");
        $chk->bind_param('s', $email);
        $chk->execute();
        if ($chk->get_result()->num_rows > 0) {
            $error = 'Email already registered. Please login.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $conn->prepare("INSERT INTO users (name, email, password, role, phone) VALUES (?,?,?,?,?)");
            $ins->bind_param('sssss', $name, $email, $hash, $role, $phone);
            if ($ins->execute()) {
                $userId = $conn->insert_id;
                if ($role === 'employer' && $company) {
                    $ep = $conn->prepare("INSERT INTO employer_profiles (user_id, company_name) VALUES (?,?)");
                    $ep->bind_param('is', $userId, $company);
                    $ep->execute();
                } elseif ($role === 'jobseeker') {
                    $jp = $conn->prepare("INSERT INTO jobseeker_profiles (user_id) VALUES (?)");
                    $jp->bind_param('i', $userId);
                    $jp->execute();
                }
                $_SESSION['user_id']   = $userId;
                $_SESSION['user_name'] = $name;
                $_SESSION['role']      = $role;
                setFlash('success', 'Account created successfully! Welcome to NepJobs.');
                redirect($role === 'employer' ? 'employer/dashboard.php' : 'jobseeker/dashboard.php');
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}

include 'includes/header.php';
?>

<div class="auth-page">
    <div class="auth-container" style="max-width:540px;">
        <div style="text-align:center;margin-bottom:32px;">
            <a href="index.php" class="nav-logo" style="justify-content:center;display:inline-flex;">
                <span class="logo-icon"><i class="fas fa-briefcase"></i></span>
                <span class="logo-text">Nep<strong>Jobs</strong></span>
            </a>
        </div>

        <div class="auth-card">
            <h1 class="auth-title">Create Account</h1>
            <p class="auth-subtitle">Join thousands of professionals on NepJobs</p>

            <?php if ($error): ?>
            <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <!-- Role Tabs -->
                <div class="role-tabs">
                    <button type="button" class="role-tab <?= $role !== 'employer' ? 'active' : '' ?>"
                        onclick="setRole('jobseeker')">
                        <i class="fas fa-user"></i> Job Seeker
                    </button>
                    <button type="button" class="role-tab <?= $role === 'employer' ? 'active' : '' ?>"
                        onclick="setRole('employer')">
                        <i class="fas fa-building"></i> Employer
                    </button>
                </div>
                <input type="hidden" name="role" id="roleInput" value="<?= $role ?>">

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Full Name <span style="color:var(--danger)">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="John Doe" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" name="phone" class="form-control" placeholder="+977-98XXXXXXXX" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Email Address <span style="color:var(--danger)">*</span></label>
                    <input type="email" name="email" class="form-control" placeholder="you@example.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>

                <div id="companyField" style="<?= $role === 'employer' ? '' : 'display:none;' ?>">
                    <div class="form-group">
                        <label class="form-label">Company Name <span style="color:var(--danger)">*</span></label>
                        <input type="text" name="company_name" class="form-control" placeholder="Your company name" value="<?= htmlspecialchars($_POST['company_name'] ?? '') ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Password <span style="color:var(--danger)">*</span></label>
                        <input type="password" name="password" class="form-control" placeholder="Min. 6 characters" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Confirm Password <span style="color:var(--danger)">*</span></label>
                        <input type="password" name="confirm_password" class="form-control" placeholder="Repeat password" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:13px;">
                    <i class="fas fa-user-plus"></i> Create Account
                </button>
            </form>

            <div class="auth-switch">
                Already have an account? <a href="login.php">Sign in</a>
            </div>
        </div>
    </div>
</div>

<script>
function setRole(role) {
    document.getElementById('roleInput').value = role;
    document.querySelectorAll('.role-tab').forEach(t => t.classList.remove('active'));
    event.target.classList.add('active');
    document.getElementById('companyField').style.display = role === 'employer' ? '' : 'none';
}
</script>

<?php include 'includes/footer.php'; ?>
