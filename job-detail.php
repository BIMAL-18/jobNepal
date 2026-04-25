<?php
require_once 'includes/config.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) redirect('jobs.php');

$stmt = $conn->prepare("
    SELECT j.*, ep.company_name, ep.company_logo, ep.description as company_desc,
           ep.website, ep.industry, ep.company_size, ep.city as comp_city, ep.country as comp_country,
           c.name as category_name, u.email as employer_email
    FROM jobs j
    LEFT JOIN employer_profiles ep ON ep.user_id = j.employer_id
    LEFT JOIN categories c ON c.id = j.category_id
    LEFT JOIN users u ON u.id = j.employer_id
    WHERE j.id = ? AND j.status = 'active'
");
$stmt->bind_param('i', $id);
$stmt->execute();
$job = $stmt->get_result()->fetch_assoc();
if (!$job) { echo "<p style='padding:100px;text-align:center;'>Job not found.</p>"; include 'includes/footer.php'; exit; }

// Increment views
$conn->query("UPDATE jobs SET views = views + 1 WHERE id = $id");

// Check if applied
$applied = false;
$saved = false;
if (isLoggedIn() && isJobSeeker()) {
    $uid = $_SESSION['user_id'];
    $r = $conn->prepare("SELECT id FROM applications WHERE job_id=? AND jobseeker_id=?");
    $r->bind_param('ii', $id, $uid);
    $r->execute();
    $applied = $r->get_result()->num_rows > 0;

    $r2 = $conn->prepare("SELECT id FROM saved_jobs WHERE job_id=? AND jobseeker_id=?");
    $r2->bind_param('ii', $id, $uid);
    $r2->execute();
    $saved = $r2->get_result()->num_rows > 0;
}

// Handle apply
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply'])) {
    if (!isLoggedIn()) redirect('login.php');
    if (!isJobSeeker()) { $msg = '<div class="alert alert-danger"><i class="fas fa-times-circle"></i> Only job seekers can apply.</div>'; }
    elseif ($applied) { $msg = '<div class="alert alert-warning"><i class="fas fa-info-circle"></i> You have already applied for this job.</div>'; }
    else {
        $cover = sanitize($_POST['cover_letter'] ?? '');
        $uid = $_SESSION['user_id'];
        $ins = $conn->prepare("INSERT INTO applications (job_id, jobseeker_id, cover_letter) VALUES (?,?,?)");
        $ins->bind_param('iis', $id, $uid, $cover);
        if ($ins->execute()) {
            $applied = true;
            $msg = '<div class="alert alert-success"><i class="fas fa-check-circle"></i> Application submitted successfully! The employer will review your profile.</div>';
        }
    }
}

$pageTitle = $job['title'];
include 'includes/header.php';
?>

<!-- Job Hero -->
<div class="job-detail-hero">
    <div class="job-detail-container">
        <div class="job-detail-header">
            <div class="job-detail-logo">
                <?php if ($job['company_logo']): ?>
                    <img src="<?= UPLOAD_URL . $job['company_logo'] ?>" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:18px;">
                <?php else: ?>
                    <?= strtoupper(substr($job['company_name'] ?? 'C', 0, 1)) ?>
                <?php endif; ?>
            </div>
            <div class="job-detail-info">
                <h1><?= htmlspecialchars($job['title']) ?></h1>
                <div style="font-size:1.05rem;color:rgba(255,255,255,0.75);font-weight:500;"><?= htmlspecialchars($job['company_name'] ?? 'Company') ?></div>
                <div class="job-detail-meta">
                    <span><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($job['location'] ?? $job['city'] ?? 'Nepal') ?></span>
                    <span><i class="fas fa-briefcase"></i> <?= $job['job_type'] ?></span>
                    <span><i class="fas fa-layer-group"></i> <?= $job['experience_level'] ?></span>
                    <span><i class="fas fa-folder-open"></i> <?= $job['category_name'] ?></span>
                    <span><i class="fas fa-eye"></i> <?= $job['views'] ?> views</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Job Body -->
<div class="job-detail-body">
    <!-- Main Content -->
    <div>
        <?= $msg ?>
        <div class="job-content-card">
            <h3>Job Description</h3>
            <div style="line-height:1.8;color:var(--text-muted);"><?= nl2br(htmlspecialchars($job['description'])) ?></div>

            <?php if ($job['requirements']): ?>
            <h3>Requirements</h3>
            <div style="line-height:1.8;color:var(--text-muted);"><?= nl2br(htmlspecialchars($job['requirements'])) ?></div>
            <?php endif; ?>

            <?php if ($job['benefits']): ?>
            <h3>Benefits</h3>
            <div style="line-height:1.8;color:var(--text-muted);"><?= nl2br(htmlspecialchars($job['benefits'])) ?></div>
            <?php endif; ?>
        </div>

        <!-- Apply Form -->
        <div class="job-content-card" style="margin-top:24px;">
            <h3>Apply for this Position</h3>
            <?php if (!isLoggedIn()): ?>
                <div class="alert alert-info"><i class="fas fa-info-circle"></i> Please <a href="login.php" style="color:var(--primary);font-weight:600;">login</a> or <a href="register.php?role=jobseeker" style="color:var(--primary);font-weight:600;">create an account</a> to apply.</div>
            <?php elseif (!isJobSeeker()): ?>
                <div class="alert alert-warning"><i class="fas fa-info-circle"></i> Only job seekers can apply for jobs.</div>
            <?php elseif ($applied): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> You have already applied for this job. Good luck!</div>
            <?php else: ?>
                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">Cover Letter <span style="color:var(--text-light);font-weight:400;">(Optional but recommended)</span></label>
                        <textarea name="cover_letter" class="form-control" rows="6" data-max="2000" placeholder="Introduce yourself and explain why you're a great fit for this position..."></textarea>
                    </div>
                    <button type="submit" name="apply" class="btn btn-primary btn-lg"><i class="fas fa-paper-plane"></i> Submit Application</button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <!-- Sidebar -->
    <div>
        <div class="job-sidebar-card">
            <h4>Job Overview</h4>
            <div class="sidebar-info-item">
                <i class="fas fa-calendar-alt"></i>
                <div>
                    <strong>Posted</strong>
                    <span><?= date('M d, Y', strtotime($job['created_at'])) ?></span>
                </div>
            </div>
            <?php if ($job['deadline']): ?>
            <div class="sidebar-info-item">
                <i class="fas fa-clock"></i>
                <div>
                    <strong>Deadline</strong>
                    <span><?= date('M d, Y', strtotime($job['deadline'])) ?></span>
                </div>
            </div>
            <?php endif; ?>
            <div class="sidebar-info-item">
                <i class="fas fa-briefcase"></i>
                <div>
                    <strong>Job Type</strong>
                    <span><?= $job['job_type'] ?></span>
                </div>
            </div>
            <div class="sidebar-info-item">
                <i class="fas fa-layer-group"></i>
                <div>
                    <strong>Experience</strong>
                    <span><?= $job['experience_level'] ?></span>
                </div>
            </div>
            <div class="sidebar-info-item">
                <i class="fas fa-money-bill-wave"></i>
                <div>
                    <strong>Salary</strong>
                    <span><?= formatSalary($job['salary_min'], $job['salary_max'], $job['salary_currency']) ?></span>
                </div>
            </div>
            <div class="sidebar-info-item">
                <i class="fas fa-map-marker-alt"></i>
                <div>
                    <strong>Location</strong>
                    <span><?= htmlspecialchars($job['location'] ?? $job['city'] ?? 'Nepal') ?></span>
                </div>
            </div>
        </div>

        <?php if ($job['company_name']): ?>
        <div class="job-sidebar-card" style="margin-top:20px;">
            <h4>About the Company</h4>
            <div style="font-weight:700;font-family:var(--font-head);font-size:1rem;margin-bottom:4px;"><?= htmlspecialchars($job['company_name']) ?></div>
            <?php if ($job['industry']): ?><div style="font-size:0.85rem;color:var(--text-muted);margin-bottom:12px;"><?= $job['industry'] ?></div><?php endif; ?>
            <?php if ($job['company_desc']): ?><p style="font-size:0.88rem;color:var(--text-muted);line-height:1.6;margin-bottom:14px;"><?= htmlspecialchars(substr($job['company_desc'], 0, 200)) ?>...</p><?php endif; ?>
            <?php if ($job['website']): ?><a href="<?= htmlspecialchars($job['website']) ?>" target="_blank" class="btn btn-ghost btn-sm" style="width:100%;justify-content:center;"><i class="fas fa-globe"></i> Visit Website</a><?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if (isLoggedIn() && isJobSeeker()): ?>
        <div style="margin-top:14px;">
            <a href="save-job.php?id=<?= $id ?>" class="btn <?= $saved ? 'btn-dark' : 'btn-ghost' ?>" style="width:100%;justify-content:center;">
                <i class="<?= $saved ? 'fas' : 'far' ?> fa-bookmark"></i>
                <?= $saved ? 'Saved' : 'Save Job' ?>
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
