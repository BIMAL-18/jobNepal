<?php
require_once '../includes/config.php';
if (!isLoggedIn() || !isJobSeeker()) redirect('../login.php');
$pageTitle = 'Job Seeker Dashboard';
$uid = $_SESSION['user_id'];

// Flash message
$flash = getFlash('success');

// Stats
$appliedCount = $conn->query("SELECT COUNT(*) FROM applications WHERE jobseeker_id=$uid")->fetch_row()[0];
$savedCount   = $conn->query("SELECT COUNT(*) FROM saved_jobs WHERE jobseeker_id=$uid")->fetch_row()[0];
$shortlisted  = $conn->query("SELECT COUNT(*) FROM applications WHERE jobseeker_id=$uid AND status='shortlisted'")->fetch_row()[0];
$hired        = $conn->query("SELECT COUNT(*) FROM applications WHERE jobseeker_id=$uid AND status='hired'")->fetch_row()[0];

// Recent applications
$recentApps = $conn->query("
    SELECT a.*, j.title, j.job_type, j.city, ep.company_name
    FROM applications a
    JOIN jobs j ON j.id = a.job_id
    LEFT JOIN employer_profiles ep ON ep.user_id = j.employer_id
    WHERE a.jobseeker_id = $uid
    ORDER BY a.applied_at DESC LIMIT 8
");

// Profile
$profile = $conn->query("SELECT * FROM jobseeker_profiles WHERE user_id=$uid")->fetch_assoc();
$user    = $conn->query("SELECT * FROM users WHERE id=$uid")->fetch_assoc();

include '../includes/header.php';
?>

<div class="dashboard-layout">
    <!-- Sidebar -->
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
            <a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="applications.php"><i class="fas fa-file-alt"></i> My Applications</a>
            <a href="saved-jobs.php"><i class="fas fa-bookmark"></i> Saved Jobs</a>
            <a href="profile.php"><i class="fas fa-user-edit"></i> Edit Profile</a>
            <a href="../jobs.php"><i class="fas fa-search"></i> Browse Jobs</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <!-- Main -->
    <main class="dashboard-main">
        <?php if ($flash): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $flash ?></div>
        <?php endif; ?>

        <div class="page-title">Welcome back, <?= htmlspecialchars(explode(' ', $user['name'])[0]) ?>! 👋</div>
        <div class="page-subtitle">Here's what's happening with your job search</div>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon orange"><i class="fas fa-paper-plane"></i></div>
                <div class="stat-card-info"><strong><?= $appliedCount ?></strong><span>Applied Jobs</span></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fas fa-bookmark"></i></div>
                <div class="stat-card-info"><strong><?= $savedCount ?></strong><span>Saved Jobs</span></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon purple"><i class="fas fa-star"></i></div>
                <div class="stat-card-info"><strong><?= $shortlisted ?></strong><span>Shortlisted</span></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
                <div class="stat-card-info"><strong><?= $hired ?></strong><span>Hired</span></div>
            </div>
        </div>

        <!-- Profile Completion -->
        <?php
        $fields = ['headline','bio','skills','education','city'];
        $filled = 0;
        foreach ($fields as $f) { if (!empty($profile[$f])) $filled++; }
        $pct = intval(($filled / count($fields)) * 100);
        ?>
        <?php if ($pct < 100): ?>
        <div class="card" style="margin-bottom:28px;">
            <div class="card-body">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                    <div>
                        <h4 style="font-family:var(--font-head);font-weight:700;">Complete Your Profile</h4>
                        <p style="font-size:0.85rem;color:var(--text-muted);">A complete profile gets 3x more employer views</p>
                    </div>
                    <div style="font-family:var(--font-head);font-size:1.5rem;font-weight:800;color:var(--primary);"><?= $pct ?>%</div>
                </div>
                <div style="background:var(--border);border-radius:100px;height:8px;overflow:hidden;">
                    <div style="width:<?= $pct ?>%;height:100%;background:var(--primary);border-radius:100px;transition:width 1s ease;"></div>
                </div>
                <a href="profile.php" class="btn btn-primary btn-sm" style="margin-top:14px;"><i class="fas fa-user-edit"></i> Complete Profile</a>
            </div>
        </div>
        <?php endif; ?>

        <!-- Recent Applications -->
        <div class="card">
            <div class="card-header">
                <h3>Recent Applications</h3>
                <a href="applications.php" class="btn btn-ghost btn-sm">View All</a>
            </div>
            <div class="card-body" style="padding:0;">
                <?php if ($recentApps->num_rows === 0): ?>
                <div class="empty-state" style="padding:40px;">
                    <i class="fas fa-file-alt"></i>
                    <h3>No Applications Yet</h3>
                    <p>Start applying to jobs that match your skills</p>
                    <a href="../jobs.php" class="btn btn-primary" style="margin-top:14px;">Browse Jobs</a>
                </div>
                <?php else: ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Job Title</th>
                                <th>Company</th>
                                <th>Type</th>
                                <th>Applied</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($app = $recentApps->fetch_assoc()):
                                $statusColors = ['pending'=>'warning','reviewed'=>'info','shortlisted'=>'primary','rejected'=>'danger','hired'=>'success'];
                                $color = $statusColors[$app['status']] ?? 'info';
                            ?>
                            <tr>
                                <td><a href="../job-detail.php?id=<?= $app['job_id'] ?>" style="font-weight:600;color:var(--text);"><?= htmlspecialchars($app['title']) ?></a></td>
                                <td><?= htmlspecialchars($app['company_name'] ?? '-') ?></td>
                                <td><span class="tag"><?= $app['job_type'] ?></span></td>
                                <td style="color:var(--text-muted);font-size:0.85rem;"><?= timeAgo($app['applied_at']) ?></td>
                                <td><span class="badge badge-<?= $color ?>"><?= ucfirst($app['status']) ?></span></td>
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
