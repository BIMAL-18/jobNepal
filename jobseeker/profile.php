<?php
require_once '../includes/config.php';
if (!isLoggedIn() || !isJobSeeker()) redirect('../login.php');
$pageTitle = 'Edit Profile';
$uid = $_SESSION['user_id'];

$user    = $conn->query("SELECT * FROM users WHERE id=$uid")->fetch_assoc();
$profile = $conn->query("SELECT * FROM jobseeker_profiles WHERE user_id=$uid")->fetch_assoc();
if (!$profile) {
    $conn->query("INSERT INTO jobseeker_profiles (user_id) VALUES ($uid)");
    $profile = $conn->query("SELECT * FROM jobseeker_profiles WHERE user_id=$uid")->fetch_assoc();
}

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name       = sanitize($_POST['name'] ?? '');
    $phone      = sanitize($_POST['phone'] ?? '');
    $headline   = sanitize($_POST['headline'] ?? '');
    $bio        = sanitize($_POST['bio'] ?? '');
    $skills     = sanitize($_POST['skills'] ?? '');
    $exp        = intval($_POST['experience_years'] ?? 0);
    $education  = sanitize($_POST['education'] ?? '');
    $city       = sanitize($_POST['city'] ?? '');
    $country    = sanitize($_POST['country'] ?? '');

    $conn->prepare("UPDATE users SET name=?, phone=? WHERE id=?")->execute() ||
    $stmt = $conn->prepare("UPDATE users SET name=?, phone=? WHERE id=?");
    $stmt->bind_param('ssi', $name, $phone, $uid);
    $stmt->execute();

    $stmt2 = $conn->prepare("UPDATE jobseeker_profiles SET headline=?,bio=?,skills=?,experience_years=?,education=?,city=?,country=? WHERE user_id=?");
    $stmt2->bind_param('sssissi', $headline, $bio, $skills, $exp, $education, $city, $country, $uid);  // fixed
    // Redo with correct types
    $stmt2 = $conn->prepare("UPDATE jobseeker_profiles SET headline=?,bio=?,skills=?,experience_years=?,education=?,city=?,country=? WHERE user_id=?");
    $stmt2->bind_param('sssisssi', $headline, $bio, $skills, $exp, $education, $city, $country, $uid);
    $stmt2->execute();

    $_SESSION['user_name'] = $name;
    $success = 'Profile updated successfully!';
    $user    = $conn->query("SELECT * FROM users WHERE id=$uid")->fetch_assoc();
    $profile = $conn->query("SELECT * FROM jobseeker_profiles WHERE user_id=$uid")->fetch_assoc();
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
            <div class="sidebar-avatar"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
            <h4><?= htmlspecialchars($user['name']) ?></h4>
            <p>Job Seeker</p>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="applications.php"><i class="fas fa-file-alt"></i> My Applications</a>
            <a href="saved-jobs.php"><i class="fas fa-bookmark"></i> Saved Jobs</a>
            <a href="profile.php" class="active"><i class="fas fa-user-edit"></i> Edit Profile</a>
            <a href="../jobs.php"><i class="fas fa-search"></i> Browse Jobs</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <main class="dashboard-main">
        <div class="page-title">Edit Profile</div>
        <div class="page-subtitle">Keep your profile updated to attract employers</div>

        <?php if ($success): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
        <div class="alert alert-danger"><i class="fas fa-times-circle"></i> <?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
                <!-- Personal Info -->
                <div class="card">
                    <div class="card-header"><h3>Personal Information</h3></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled style="background:var(--bg);cursor:not-allowed;">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Phone</label>
                            <input type="tel" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">City</label>
                                <input type="text" name="city" class="form-control" value="<?= htmlspecialchars($profile['city'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Country</label>
                                <input type="text" name="country" class="form-control" value="<?= htmlspecialchars($profile['country'] ?? 'Nepal') ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Professional Info -->
                <div class="card">
                    <div class="card-header"><h3>Professional Details</h3></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label class="form-label">Professional Headline</label>
                            <input type="text" name="headline" class="form-control" placeholder="e.g. Senior PHP Developer with 5 years experience" value="<?= htmlspecialchars($profile['headline'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Skills <span style="font-size:0.8rem;font-weight:400;color:var(--text-muted)">(comma separated)</span></label>
                            <input type="text" name="skills" class="form-control" placeholder="PHP, MySQL, JavaScript, React..." value="<?= htmlspecialchars($profile['skills'] ?? '') ?>">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Years of Experience</label>
                                <input type="number" name="experience_years" class="form-control" min="0" max="50" value="<?= $profile['experience_years'] ?? 0 ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Education</label>
                                <input type="text" name="education" class="form-control" placeholder="e.g. BSc Computer Science" value="<?= htmlspecialchars($profile['education'] ?? '') ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bio -->
            <div class="card" style="margin-top:20px;">
                <div class="card-header"><h3>About You</h3></div>
                <div class="card-body">
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Professional Bio</label>
                        <textarea name="bio" class="form-control" rows="5" data-max="1000" placeholder="Write a brief description about yourself, your experience, and what you're looking for..."><?= htmlspecialchars($profile['bio'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>

            <div style="margin-top:20px;display:flex;gap:12px;">
                <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save"></i> Save Profile</button>
                <a href="dashboard.php" class="btn btn-ghost btn-lg">Cancel</a>
            </div>
        </form>
    </main>
</div>

<?php include '../includes/footer.php'; ?>
