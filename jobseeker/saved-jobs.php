<?php
require_once '../includes/config.php';
if (!isLoggedIn() || !isJobSeeker()) redirect('../login.php');
$pageTitle = 'Saved Jobs';
$uid = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE id=$uid")->fetch_assoc();

$saved = $conn->query("
    SELECT sj.*, j.title, j.job_type, j.city, j.location, j.salary_min, j.salary_max, j.salary_currency, j.experience_level, ep.company_name
    FROM saved_jobs sj
    JOIN jobs j ON j.id = sj.job_id
    LEFT JOIN employer_profiles ep ON ep.user_id = j.employer_id
    WHERE sj.jobseeker_id = $uid
    ORDER BY sj.saved_at DESC
");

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
            <div class="sidebar-avatar"><?= strtoupper(substr($user['name'],0,1)) ?></div>
            <h4><?= htmlspecialchars($user['name']) ?></h4>
            <p>Job Seeker</p>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="applications.php"><i class="fas fa-file-alt"></i> My Applications</a>
            <a href="saved-jobs.php" class="active"><i class="fas fa-bookmark"></i> Saved Jobs</a>
            <a href="profile.php"><i class="fas fa-user-edit"></i> Edit Profile</a>
            <a href="../jobs.php"><i class="fas fa-search"></i> Browse Jobs</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <main class="dashboard-main">
        <div class="page-title">Saved Jobs</div>
        <div class="page-subtitle">Jobs you've bookmarked for later</div>

        <?php if ($saved->num_rows === 0): ?>
        <div class="empty-state card" style="padding:60px;">
            <i class="fas fa-bookmark"></i>
            <h3>No Saved Jobs</h3>
            <p>Save jobs you're interested in to review them later.</p>
            <a href="../jobs.php" class="btn btn-primary" style="margin-top:16px;"><i class="fas fa-search"></i> Browse Jobs</a>
        </div>
        <?php else: ?>
        <div class="jobs-grid">
            <?php while ($job = $saved->fetch_assoc()): ?>
            <div class="job-card">
                <div class="job-card-header">
                    <div class="company-logo"><?= strtoupper(substr($job['company_name']??'C',0,1)) ?></div>
                    <div style="flex:1;">
                        <div class="job-title"><a href="../job-detail.php?id=<?= $job['job_id'] ?>"><?= htmlspecialchars($job['title']) ?></a></div>
                        <div class="company-name"><?= htmlspecialchars($job['company_name']??'Company') ?></div>
                    </div>
                    <a href="../save-job.php?id=<?= $job['job_id'] ?>&remove=1" title="Remove" style="color:var(--danger);font-size:1.1rem;"><i class="fas fa-bookmark"></i></a>
                </div>
                <div class="job-tags">
                    <span class="tag tag-type"><?= $job['job_type'] ?></span>
                    <span class="tag tag-level"><?= $job['experience_level'] ?></span>
                </div>
                <div class="job-salary"><i class="fas fa-money-bill-wave" style="color:var(--text-light);margin-right:6px;font-size:0.8rem;"></i><?= formatSalary($job['salary_min'],$job['salary_max'],$job['salary_currency']) ?></div>
                <div class="job-meta">
                    <span class="job-location"><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($job['location']??$job['city']??'Nepal') ?></span>
                    <span><?= timeAgo($job['saved_at']) ?></span>
                </div>
                <div style="margin-top:14px;display:flex;gap:8px;">
                    <a href="../job-detail.php?id=<?= $job['job_id'] ?>" class="btn btn-primary btn-sm" style="flex:1;justify-content:center;">Apply Now</a>
                    <a href="../save-job.php?id=<?= $job['job_id'] ?>&remove=1" class="btn btn-ghost btn-sm"><i class="fas fa-trash"></i></a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php endif; ?>
    </main>
</div>

<?php include '../includes/footer.php'; ?>
