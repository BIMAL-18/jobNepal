<?php
require_once '../includes/config.php';
if (!isLoggedIn() || !isEmployer()) redirect('../login.php');
$pageTitle = 'Company Profile';
$uid  = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE id=$uid")->fetch_assoc();
$ep   = $conn->query("SELECT * FROM employer_profiles WHERE user_id=$uid")->fetch_assoc();
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company  = sanitize($_POST['company_name'] ?? '');
    $industry = sanitize($_POST['industry'] ?? '');
    $size     = sanitize($_POST['company_size'] ?? '');
    $website  = sanitize($_POST['website'] ?? '');
    $desc     = sanitize($_POST['description'] ?? '');
    $address  = sanitize($_POST['address'] ?? '');
    $city     = sanitize($_POST['city'] ?? '');
    $country  = sanitize($_POST['country'] ?? '');

    $stmt = $conn->prepare("UPDATE employer_profiles SET company_name=?,industry=?,company_size=?,website=?,description=?,address=?,city=?,country=? WHERE user_id=?");
    $stmt->bind_param('ssssssssi', $company, $industry, $size, $website, $desc, $address, $city, $country, $uid);
    $stmt->execute();
    $success = 'Company profile updated!';
    $ep = $conn->query("SELECT * FROM employer_profiles WHERE user_id=$uid")->fetch_assoc();
}

include '../includes/header.php';
?>

<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="sidebar-logo">
            <a href="../index.php" class="nav-logo">
                <span class="logo-icon"><i class="fas fa-briefcase"></i></span>
                <span class="logo-text" style="color:white;">Nep<strong style="color:var(--primary);">Jobs</strong></span>
            </a>
        </div>
        <div class="sidebar-user">
            <div class="sidebar-avatar"><i class="fas fa-building"></i></div>
            <h4><?= htmlspecialchars($ep['company_name'] ?? $user['name']) ?></h4>
            <p style="color:rgba(255,255,255,0.4);font-size:0.78rem;">Employer</p>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="post-job.php"><i class="fas fa-plus-circle"></i> Post a Job</a>
            <a href="my-jobs.php"><i class="fas fa-briefcase"></i> My Jobs</a>
            <a href="applications.php"><i class="fas fa-users"></i> Applications</a>
            <a href="profile.php" class="active"><i class="fas fa-building"></i> Company Profile</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <main class="dashboard-main">
        <div class="page-title">Company Profile</div>
        <div class="page-subtitle">Help candidates learn more about your company</div>

        <?php if ($success): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div>
        <?php endif; ?>

        <form method="POST">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
                <div class="card">
                    <div class="card-header"><h3>Basic Information</h3></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label class="form-label">Company Name</label>
                            <input type="text" name="company_name" class="form-control" value="<?= htmlspecialchars($ep['company_name'] ?? '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Industry</label>
                            <select name="industry" class="form-control">
                                <option value="">Select Industry</option>
                                <?php foreach (['Technology','Finance','Healthcare','Education','Marketing','Manufacturing','Retail','Media','Other'] as $ind): ?>
                                <option value="<?= $ind ?>" <?= ($ep['industry'] ?? '') === $ind ? 'selected' : '' ?>><?= $ind ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Company Size</label>
                            <select name="company_size" class="form-control">
                                <option value="">Select Size</option>
                                <?php foreach (['1-10','11-50','50-200','200-500','500-1000','1000+'] as $s): ?>
                                <option value="<?= $s ?>" <?= ($ep['company_size'] ?? '') === $s ? 'selected' : '' ?>><?= $s ?> employees</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Website</label>
                            <input type="url" name="website" class="form-control" placeholder="https://yourcompany.com" value="<?= htmlspecialchars($ep['website'] ?? '') ?>">
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><h3>Location</h3></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" class="form-control" placeholder="Street address" value="<?= htmlspecialchars($ep['address'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">City</label>
                            <input type="text" name="city" class="form-control" placeholder="Kathmandu" value="<?= htmlspecialchars($ep['city'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Country</label>
                            <input type="text" name="country" class="form-control" value="<?= htmlspecialchars($ep['country'] ?? 'Nepal') ?>">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card" style="margin-top:20px;">
                <div class="card-header"><h3>Company Description</h3></div>
                <div class="card-body">
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">About Your Company</label>
                        <textarea name="description" class="form-control" rows="6" data-max="2000" placeholder="Tell candidates what makes your company a great place to work..."><?= htmlspecialchars($ep['description'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>

            <div style="margin-top:20px;">
                <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save"></i> Save Profile</button>
            </div>
        </form>
    </main>
</div>

<?php include '../includes/footer.php'; ?>
