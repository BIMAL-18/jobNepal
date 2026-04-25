<?php
require_once '../includes/config.php';
if (!isLoggedIn() || !isEmployer()) redirect('../login.php');
$pageTitle = 'Employer Dashboard';
$uid  = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE id=$uid")->fetch_assoc();
$ep   = $conn->query("SELECT * FROM employer_profiles WHERE user_id=$uid")->fetch_assoc();

if (!$ep) {
    $conn->query("INSERT INTO employer_profiles (user_id, company_name) VALUES ($uid, '" . $conn->real_escape_string($user['name']) . "')");
    $ep = $conn->query("SELECT * FROM employer_profiles WHERE user_id=$uid")->fetch_assoc();
}

$flash = getFlash('success');

// Stats
$totalJobs   = $conn->query("SELECT COUNT(*) FROM jobs WHERE employer_id=$uid")->fetch_row()[0];
$activeJobs  = $conn->query("SELECT COUNT(*) FROM jobs WHERE employer_id=$uid AND status='active'")->fetch_row()[0];
$totalApps   = $conn->query("SELECT COUNT(*) FROM applications a JOIN jobs j ON j.id=a.job_id WHERE j.employer_id=$uid")->fetch_row()[0];
$newApps     = $conn->query("SELECT COUNT(*) FROM applications a JOIN jobs j ON j.id=a.job_id WHERE j.employer_id=$uid AND a.status='pending'")->fetch_row()[0];

// Recent jobs
$myJobs = $conn->query("SELECT j.*, (SELECT COUNT(*) FROM applications WHERE job_id=j.id) as app_count FROM jobs j WHERE j.employer_id=$uid ORDER BY j.created_at DESC LIMIT 6");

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
            <a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="post-job.php"><i class="fas fa-plus-circle"></i> Post a Job</a>
            <a href="my-jobs.php"><i class="fas fa-briefcase"></i> My Jobs</a>
            <a href="applications.php"><i class="fas fa-users"></i> Applications</a>
            <a href="profile.php"><i class="fas fa-building"></i> Company Profile</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <main class="dashboard-main">
        <?php if ($flash): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $flash ?></div>
        <?php endif; ?>

        <div class="page-title">Employer Dashboard</div>
        <div class="page-subtitle">Manage your job postings and review applications</div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon orange"><i class="fas fa-briefcase"></i></div>
                <div class="stat-card-info"><strong><?= $totalJobs ?></strong><span>Total Jobs Posted</span></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
                <div class="stat-card-info"><strong><?= $activeJobs ?></strong><span>Active Jobs</span></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fas fa-file-alt"></i></div>
                <div class="stat-card-info"><strong><?= $totalApps ?></strong><span>Total Applications</span></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon purple"><i class="fas fa-bell"></i></div>
                <div class="stat-card-info"><strong><?= $newApps ?></strong><span>New Applications</span></div>
            </div>
        </div>

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;">
            <h3 style="font-family:var(--font-head);font-weight:700;">My Recent Jobs</h3>
            <a href="post-job.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Post New Job</a>
        </div>

        <div class="card">
            <div class="card-body" style="padding:0;">
                <?php if ($myJobs->num_rows === 0): ?>
                <div class="empty-state" style="padding:50px;">
                    <i class="fas fa-briefcase"></i>
                    <h3>No Jobs Posted Yet</h3>
                    <p>Start attracting talent by posting your first job.</p>
                    <a href="post-job.php" class="btn btn-primary" style="margin-top:14px;"><i class="fas fa-plus"></i> Post a Job</a>
                </div>
                <?php else: ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr><th>Job Title</th><th>Type</th><th>Applications</th><th>Posted</th><th>Status</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php while ($j = $myJobs->fetch_assoc()):
                                $scolor = $j['status'] === 'active' ? 'success' : ($j['status'] === 'closed' ? 'danger' : 'warning');
                            ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($j['title']) ?></strong><div style="font-size:0.8rem;color:var(--text-muted);"><?= $j['city'] ?></div></td>
                                <td><span class="tag"><?= $j['job_type'] ?></span></td>
                                <td><a href="applications.php?job=<?= $j['id'] ?>" style="font-weight:700;color:var(--primary);"><?= $j['app_count'] ?> applicants</a></td>
                                <td style="font-size:0.85rem;color:var(--text-muted);"><?= timeAgo($j['created_at']) ?></td>
                                <td><span class="badge badge-<?= $scolor ?>"><?= ucfirst($j['status']) ?></span></td>
                                <td style="display:flex;gap:6px;">
                                    <a href="edit-job.php?id=<?= $j['id'] ?>" class="btn btn-ghost btn-sm"><i class="fas fa-edit"></i></a>
                                    <a href="toggle-job.php?id=<?= $j['id'] ?>" class="btn btn-ghost btn-sm" title="Toggle status"><i class="fas fa-power-off"></i></a>
                                    <a href="delete-job.php?id=<?= $j['id'] ?>" class="btn btn-ghost btn-sm" style="color:var(--danger);" data-confirm="Delete this job?"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<?php include '../includes/footer.php'; ?>
