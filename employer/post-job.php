<?php
require_once '../includes/config.php';
if (!isLoggedIn() || !isEmployer()) redirect('../login.php');
$pageTitle = 'Post a Job';
$uid  = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE id=$uid")->fetch_assoc();
$ep   = $conn->query("SELECT * FROM employer_profiles WHERE user_id=$uid")->fetch_assoc();

$errors  = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = sanitize($_POST['title'] ?? '');
    $desc     = sanitize($_POST['description'] ?? '');
    $req      = sanitize($_POST['requirements'] ?? '');
    $benefits = sanitize($_POST['benefits'] ?? '');
    $type     = sanitize($_POST['job_type'] ?? '');
    $level    = sanitize($_POST['experience_level'] ?? '');
    $catId    = intval($_POST['category_id'] ?? 0);
    $salMin   = floatval($_POST['salary_min'] ?? 0);
    $salMax   = floatval($_POST['salary_max'] ?? 0);
    $location = sanitize($_POST['location'] ?? '');
    $city     = sanitize($_POST['city'] ?? '');
    $country  = sanitize($_POST['country'] ?? 'Nepal');
    $deadline = $_POST['deadline'] ?? null;
    $currency = 'NPR';

    if (!$title) $errors[] = 'Job title is required.';
    if (!$desc)  $errors[] = 'Job description is required.';
    if (!$type)  $errors[] = 'Job type is required.';

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO jobs (employer_id, category_id, title, description, requirements, benefits, job_type, experience_level, salary_min, salary_max, salary_currency, location, city, country, deadline, status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,'active')");
        $stmt->bind_param('iissssssddsssss', $uid, $catId, $title, $desc, $req, $benefits, $type, $level, $salMin, $salMax, $currency, $location, $city, $country, $deadline);
        if ($stmt->execute()) {
            // Update category count
            $conn->query("UPDATE categories SET job_count = (SELECT COUNT(*) FROM jobs WHERE category_id = $catId AND status='active') WHERE id = $catId");
            setFlash('success', 'Job posted successfully!');
            redirect('dashboard.php');
        } else {
            $errors[] = 'Failed to post job. Please try again.';
        }
    }
}

$categories = $conn->query("SELECT * FROM categories ORDER BY name");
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
            <a href="post-job.php" class="active"><i class="fas fa-plus-circle"></i> Post a Job</a>
            <a href="my-jobs.php"><i class="fas fa-briefcase"></i> My Jobs</a>
            <a href="applications.php"><i class="fas fa-users"></i> Applications</a>
            <a href="profile.php"><i class="fas fa-building"></i> Company Profile</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <main class="dashboard-main">
        <div class="page-title">Post a New Job</div>
        <div class="page-subtitle">Fill in the details to attract the right candidates</div>

        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= implode(' • ', $errors) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div style="display:grid;grid-template-columns:2fr 1fr;gap:24px;">
                <div>
                    <div class="card" style="margin-bottom:20px;">
                        <div class="card-header"><h3>Job Details</h3></div>
                        <div class="card-body">
                            <div class="form-group">
                                <label class="form-label">Job Title <span style="color:var(--danger)">*</span></label>
                                <input type="text" name="title" class="form-control" placeholder="e.g. Senior PHP Developer" value="<?= htmlspecialchars($_POST['title'] ?? '') ?>" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Job Description <span style="color:var(--danger)">*</span></label>
                                <textarea name="description" class="form-control" rows="7" data-max="5000" placeholder="Describe the role, responsibilities, and what makes this opportunity great..." required><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Requirements</label>
                                <textarea name="requirements" class="form-control" rows="4" placeholder="List the required skills, qualifications, and experience..."><?= htmlspecialchars($_POST['requirements'] ?? '') ?></textarea>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Benefits <span style="font-size:0.8rem;font-weight:400;color:var(--text-muted)">(Optional)</span></label>
                                <textarea name="benefits" class="form-control" rows="3" placeholder="Health insurance, annual leave, flexible hours..."><?= htmlspecialchars($_POST['benefits'] ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="card" style="margin-bottom:20px;">
                        <div class="card-header"><h3>Job Settings</h3></div>
                        <div class="card-body">
                            <div class="form-group">
                                <label class="form-label">Category</label>
                                <select name="category_id" class="form-control">
                                    <option value="">Select Category</option>
                                    <?php while ($cat = $categories->fetch_assoc()): ?>
                                    <option value="<?= $cat['id'] ?>" <?= ($_POST['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>><?= $cat['name'] ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Job Type <span style="color:var(--danger)">*</span></label>
                                <select name="job_type" class="form-control" required>
                                    <option value="">Select Type</option>
                                    <?php foreach (['Full-time','Part-time','Remote','Contract','Internship','Freelance'] as $t): ?>
                                    <option value="<?= $t ?>" <?= ($_POST['job_type'] ?? '') === $t ? 'selected' : '' ?>><?= $t ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Experience Level</label>
                                <select name="experience_level" class="form-control">
                                    <?php foreach (['Entry Level','Mid Level','Senior Level','Executive'] as $l): ?>
                                    <option value="<?= $l ?>" <?= ($_POST['experience_level'] ?? '') === $l ? 'selected' : '' ?>><?= $l ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Application Deadline</label>
                                <input type="date" name="deadline" class="form-control" min="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($_POST['deadline'] ?? '') ?>">
                            </div>
                        </div>
                    </div>

                    <div class="card" style="margin-bottom:20px;">
                        <div class="card-header"><h3>Salary & Location</h3></div>
                        <div class="card-body">
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Min Salary (NPR)</label>
                                    <input type="number" id="salary_min" name="salary_min" class="form-control" placeholder="e.g. 50000" value="<?= htmlspecialchars($_POST['salary_min'] ?? '') ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Max Salary (NPR)</label>
                                    <input type="number" id="salary_max" name="salary_max" class="form-control" placeholder="e.g. 100000" value="<?= htmlspecialchars($_POST['salary_max'] ?? '') ?>">
                                </div>
                            </div>
                            <div style="text-align:center;font-size:0.85rem;color:var(--primary);font-weight:600;margin-bottom:14px;" id="salaryDisplay">Enter salary range above</div>
                            <div class="form-group">
                                <label class="form-label">Location</label>
                                <input type="text" name="location" class="form-control" placeholder="e.g. Kathmandu, Nepal or Remote" value="<?= htmlspecialchars($_POST['location'] ?? '') ?>">
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">City</label>
                                    <input type="text" name="city" class="form-control" placeholder="Kathmandu" value="<?= htmlspecialchars($_POST['city'] ?? '') ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Country</label>
                                    <input type="text" name="country" class="form-control" value="<?= htmlspecialchars($_POST['country'] ?? 'Nepal') ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;">
                        <i class="fas fa-paper-plane"></i> Publish Job
                    </button>
                    <a href="dashboard.php" class="btn btn-ghost" style="width:100%;justify-content:center;margin-top:10px;">Cancel</a>
                </div>
            </div>
        </form>
    </main>
</div>

<?php include '../includes/footer.php'; ?>
