<?php
require_once '../includes/config.php';
if (!isLoggedIn() || !isEmployer()) redirect('../login.php');
$pageTitle = 'Applications';
$uid  = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE id=$uid")->fetch_assoc();
$ep   = $conn->query("SELECT * FROM employer_profiles WHERE user_id=$uid")->fetch_assoc();

$jobFilter = intval($_GET['job'] ?? 0);

// Update status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $appId  = intval($_POST['app_id']);
    $status = sanitize($_POST['status']);
    $allowed = ['pending','reviewed','shortlisted','rejected','hired'];
    if (in_array($status, $allowed)) {
        $conn->query("UPDATE applications SET status='$status' WHERE id=$appId");
    }
    redirect($_SERVER['PHP_SELF'] . ($jobFilter ? "?job=$jobFilter" : ''));
}

$whereJob = $jobFilter ? "AND j.id = $jobFilter" : "";
$apps = $conn->query("
    SELECT a.*, j.title as job_title, u.name as applicant_name, u.email as applicant_email,
           jp.headline, jp.skills, jp.experience_years, jp.city as applicant_city
    FROM applications a
    JOIN jobs j ON j.id = a.job_id
    JOIN users u ON u.id = a.jobseeker_id
    LEFT JOIN jobseeker_profiles jp ON jp.user_id = a.jobseeker_id
    WHERE j.employer_id = $uid $whereJob
    ORDER BY a.applied_at DESC
");

$myJobs = $conn->query("SELECT id, title FROM jobs WHERE employer_id=$uid ORDER BY created_at DESC");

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
            <a href="applications.php" class="active"><i class="fas fa-users"></i> Applications</a>
            <a href="profile.php"><i class="fas fa-building"></i> Company Profile</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <main class="dashboard-main">
        <div class="page-title">Applications</div>
        <div class="page-subtitle">Review and manage all applications</div>

        <!-- Filter by job -->
        <div style="margin-bottom:22px;display:flex;gap:10px;align-items:center;">
            <label class="form-label" style="margin:0;white-space:nowrap;">Filter by Job:</label>
            <select class="form-control" style="max-width:320px;" onchange="window.location='applications.php?job='+this.value">
                <option value="0">All Jobs</option>
                <?php while ($j = $myJobs->fetch_assoc()): ?>
                <option value="<?= $j['id'] ?>" <?= $jobFilter == $j['id'] ? 'selected' : '' ?>><?= htmlspecialchars($j['title']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <?php if ($apps->num_rows === 0): ?>
        <div class="empty-state card" style="padding:60px;">
            <i class="fas fa-users"></i>
            <h3>No Applications Yet</h3>
            <p>Applications will appear here once candidates apply to your jobs.</p>
        </div>
        <?php else: ?>
        <div style="display:grid;gap:16px;">
            <?php while ($app = $apps->fetch_assoc()):
                $colors = ['pending'=>'warning','reviewed'=>'info','shortlisted'=>'primary','rejected'=>'danger','hired'=>'success'];
                $color  = $colors[$app['status']] ?? 'info';
            ?>
            <div class="card">
                <div class="card-body">
                    <div style="display:flex;gap:20px;flex-wrap:wrap;align-items:flex-start;">
                        <div style="width:48px;height:48px;background:var(--primary);color:white;border-radius:12px;display:flex;align-items:center;justify-content:center;font-weight:800;font-family:var(--font-head);font-size:1.2rem;flex-shrink:0;">
                            <?= strtoupper(substr($app['applicant_name'],0,1)) ?>
                        </div>
                        <div style="flex:1;">
                            <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:6px;">
                                <h4 style="font-family:var(--font-head);font-weight:700;"><?= htmlspecialchars($app['applicant_name']) ?></h4>
                                <span class="badge badge-<?= $color ?>"><?= ucfirst($app['status']) ?></span>
                            </div>
                            <div style="font-size:0.85rem;color:var(--text-muted);margin-bottom:6px;">
                                <?= htmlspecialchars($app['applicant_email']) ?>
                                <?php if ($app['applicant_city']): ?> · <?= $app['applicant_city'] ?><?php endif; ?>
                            </div>
                            <?php if ($app['headline']): ?>
                            <div style="font-size:0.88rem;color:var(--text);margin-bottom:8px;"><?= htmlspecialchars($app['headline']) ?></div>
                            <?php endif; ?>
                            <?php if ($app['skills']): ?>
                            <div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:8px;">
                                <?php foreach (array_slice(explode(',', $app['skills']), 0, 5) as $skill): ?>
                                <span class="tag"><?= trim(htmlspecialchars($skill)) ?></span>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                            <div style="font-size:0.82rem;color:var(--text-muted);">
                                Applied for: <strong><?= htmlspecialchars($app['job_title']) ?></strong> · <?= timeAgo($app['applied_at']) ?>
                                <?php if ($app['experience_years']): ?> · <?= $app['experience_years'] ?> yrs exp<?php endif; ?>
                            </div>
                            <?php if ($app['cover_letter']): ?>
                            <div style="margin-top:12px;padding:12px;background:var(--bg);border-radius:var(--radius-sm);font-size:0.88rem;color:var(--text-muted);line-height:1.6;border-left:3px solid var(--primary);">
                                <?= nl2br(htmlspecialchars(substr($app['cover_letter'], 0, 300))) ?><?= strlen($app['cover_letter']) > 300 ? '...' : '' ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div>
                            <form method="POST" style="display:flex;gap:8px;flex-direction:column;">
                                <input type="hidden" name="app_id" value="<?= $app['id'] ?>">
                                <select name="status" class="form-control form-control" style="font-size:0.85rem;padding:8px 12px;">
                                    <?php foreach (['pending','reviewed','shortlisted','rejected','hired'] as $s): ?>
                                    <option value="<?= $s ?>" <?= $app['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-primary btn-sm"><i class="fas fa-save"></i> Update</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php endif; ?>
    </main>
</div>

<?php include '../includes/footer.php'; ?>
