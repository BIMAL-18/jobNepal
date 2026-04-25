<?php
require_once '../includes/config.php';
if (!isLoggedIn() || !isEmployer()) redirect('../login.php');
$pageTitle = 'Edit Job';
$uid = $_SESSION['user_id'];
$id  = intval($_GET['id'] ?? 0);

$user = $conn->query("SELECT * FROM users WHERE id=$uid")->fetch_assoc();
$ep   = $conn->query("SELECT * FROM employer_profiles WHERE user_id=$uid")->fetch_assoc();

$stmt = $conn->prepare("SELECT * FROM jobs WHERE id=? AND employer_id=?");
$stmt->bind_param('ii', $id, $uid);
$stmt->execute();
$job = $stmt->get_result()->fetch_assoc();
if (!$job) { redirect('dashboard.php'); }

$errors = [];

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
    $status   = sanitize($_POST['status'] ?? 'active');

    if (!$title) $errors[] = 'Job title is required.';
    if (!$desc)  $errors[] = 'Description is required.';

    if (empty($errors)) {
        $stmt2 = $conn->prepare("UPDATE jobs SET category_id=?,title=?,description=?,requirements=?,benefits=?,job_type=?,experience_level=?,salary_min=?,salary_max=?,location=?,city=?,country=?,deadline=?,status=? WHERE id=? AND employer_id=?");
        $stmt2->bind_param('issssssddsssssii', $catId,$title,$desc,$req,$benefits,$type,$level,$salMin,$salMax,$location,$city,$country,$deadline,$status,$id,$uid);
        if ($stmt2->execute()) {
            setFlash('success', 'Job updated successfully!');
            redirect('dashboard.php');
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
            <a href="post-job.php"><i class="fas fa-plus-circle"></i> Post a Job</a>
            <a href="my-jobs.php"><i class="fas fa-briefcase"></i> My Jobs</a>
            <a href="applications.php"><i class="fas fa-users"></i> Applications</a>
            <a href="profile.php"><i class="fas fa-building"></i> Company Profile</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <main class="dashboard-main">
        <div class="page-title">Edit Job</div>
        <div class="page-subtitle">Update your job listing details</div>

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
                                <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($job['title']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Description <span style="color:var(--danger)">*</span></label>
                                <textarea name="description" class="form-control" rows="7" required><?= htmlspecialchars($job['description']) ?></textarea>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Requirements</label>
                                <textarea name="requirements" class="form-control" rows="4"><?= htmlspecialchars($job['requirements'] ?? '') ?></textarea>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Benefits</label>
                                <textarea name="benefits" class="form-control" rows="3"><?= htmlspecialchars($job['benefits'] ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="card" style="margin-bottom:20px;">
                        <div class="card-header"><h3>Settings</h3></div>
                        <div class="card-body">
                            <div class="form-group">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-control">
                                    <option value="active" <?= $job['status']==='active'?'selected':'' ?>>Active</option>
                                    <option value="closed" <?= $job['status']==='closed'?'selected':'' ?>>Closed</option>
                                    <option value="draft" <?= $job['status']==='draft'?'selected':'' ?>>Draft</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Category</label>
                                <select name="category_id" class="form-control">
                                    <option value="">Select Category</option>
                                    <?php while ($cat = $categories->fetch_assoc()): ?>
                                    <option value="<?= $cat['id'] ?>" <?= $job['category_id']==$cat['id']?'selected':'' ?>><?= $cat['name'] ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Job Type</label>
                                <select name="job_type" class="form-control">
                                    <?php foreach (['Full-time','Part-time','Remote','Contract','Internship','Freelance'] as $t): ?>
                                    <option value="<?= $t ?>" <?= $job['job_type']===$t?'selected':'' ?>><?= $t ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Experience Level</label>
                                <select name="experience_level" class="form-control">
                                    <?php foreach (['Entry Level','Mid Level','Senior Level','Executive'] as $l): ?>
                                    <option value="<?= $l ?>" <?= $job['experience_level']===$l?'selected':'' ?>><?= $l ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Deadline</label>
                                <input type="date" name="deadline" class="form-control" value="<?= $job['deadline'] ?? '' ?>">
                            </div>
                        </div>
                    </div>

                    <div class="card" style="margin-bottom:20px;">
                        <div class="card-header"><h3>Salary & Location</h3></div>
                        <div class="card-body">
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Min (NPR)</label>
                                    <input type="number" id="salary_min" name="salary_min" class="form-control" value="<?= $job['salary_min'] ?? '' ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Max (NPR)</label>
                                    <input type="number" id="salary_max" name="salary_max" class="form-control" value="<?= $job['salary_max'] ?? '' ?>">
                                </div>
                            </div>
                            <div style="text-align:center;font-size:0.85rem;color:var(--primary);font-weight:600;margin-bottom:14px;" id="salaryDisplay"></div>
                            <div class="form-group">
                                <label class="form-label">Location</label>
                                <input type="text" name="location" class="form-control" value="<?= htmlspecialchars($job['location'] ?? '') ?>">
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">City</label>
                                    <input type="text" name="city" class="form-control" value="<?= htmlspecialchars($job['city'] ?? '') ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Country</label>
                                    <input type="text" name="country" class="form-control" value="<?= htmlspecialchars($job['country'] ?? 'Nepal') ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;">
                        <i class="fas fa-save"></i> Update Job
                    </button>
                    <a href="dashboard.php" class="btn btn-ghost" style="width:100%;justify-content:center;margin-top:10px;">Cancel</a>
                </div>
            </div>
        </form>
    </main>
</div>

<?php include '../includes/footer.php'; ?>
