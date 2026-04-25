<?php
require_once '../includes/config.php';
if (!isLoggedIn() || !isAdmin()) redirect('../login.php');
$pageTitle = 'Admin Panel';

$totalUsers    = $conn->query("SELECT COUNT(*) FROM users WHERE role='jobseeker'")->fetch_row()[0];
$totalEmployers= $conn->query("SELECT COUNT(*) FROM users WHERE role='employer'")->fetch_row()[0];
$totalJobs     = $conn->query("SELECT COUNT(*) FROM jobs WHERE status='active'")->fetch_row()[0];
$totalApps     = $conn->query("SELECT COUNT(*) FROM applications")->fetch_row()[0];

$recentJobs = $conn->query("SELECT j.*, ep.company_name FROM jobs j LEFT JOIN employer_profiles ep ON ep.user_id=j.employer_id ORDER BY j.created_at DESC LIMIT 10");
$recentUsers = $conn->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 10");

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
            <div class="sidebar-avatar"><i class="fas fa-shield-alt"></i></div>
            <h4>Administrator</h4>
            <p style="color:rgba(255,255,255,0.4);font-size:0.78rem;">Super Admin</p>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="users.php"><i class="fas fa-users"></i> Users</a>
            <a href="jobs.php"><i class="fas fa-briefcase"></i> All Jobs</a>
            <a href="applications.php"><i class="fas fa-file-alt"></i> Applications</a>
            <a href="categories.php"><i class="fas fa-th-large"></i> Categories</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <main class="dashboard-main">
        <div class="page-title">Admin Dashboard</div>
        <div class="page-subtitle">Overview of the entire platform</div>

        <div class="stats-grid">
            <div class="stat-card"><div class="stat-icon blue"><i class="fas fa-users"></i></div><div class="stat-card-info"><strong><?= $totalUsers ?></strong><span>Job Seekers</span></div></div>
            <div class="stat-card"><div class="stat-icon orange"><i class="fas fa-building"></i></div><div class="stat-card-info"><strong><?= $totalEmployers ?></strong><span>Employers</span></div></div>
            <div class="stat-card"><div class="stat-icon green"><i class="fas fa-briefcase"></i></div><div class="stat-card-info"><strong><?= $totalJobs ?></strong><span>Active Jobs</span></div></div>
            <div class="stat-card"><div class="stat-icon purple"><i class="fas fa-file-alt"></i></div><div class="stat-card-info"><strong><?= $totalApps ?></strong><span>Applications</span></div></div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
            <div class="card">
                <div class="card-header"><h3>Recent Jobs</h3></div>
                <div class="card-body" style="padding:0;">
                    <div class="table-wrapper">
                        <table>
                            <thead><tr><th>Title</th><th>Company</th><th>Status</th><th>Posted</th></tr></thead>
                            <tbody>
                                <?php while ($j = $recentJobs->fetch_assoc()): $sc = $j['status']==='active'?'success':'danger'; ?>
                                <tr>
                                    <td style="font-size:0.88rem;font-weight:600;"><?= htmlspecialchars($j['title']) ?></td>
                                    <td style="font-size:0.85rem;"><?= htmlspecialchars($j['company_name']??'-') ?></td>
                                    <td><span class="badge badge-<?= $sc ?>"><?= ucfirst($j['status']) ?></span></td>
                                    <td style="font-size:0.8rem;color:var(--text-muted);"><?= timeAgo($j['created_at']) ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header"><h3>Recent Users</h3></div>
                <div class="card-body" style="padding:0;">
                    <div class="table-wrapper">
                        <table>
                            <thead><tr><th>Name</th><th>Role</th><th>Joined</th></tr></thead>
                            <tbody>
                                <?php while ($u = $recentUsers->fetch_assoc()): $rc = $u['role']==='employer'?'primary':($u['role']==='admin'?'danger':'info'); ?>
                                <tr>
                                    <td style="font-size:0.88rem;font-weight:600;"><?= htmlspecialchars($u['name']) ?></td>
                                    <td><span class="badge badge-<?= $rc ?>"><?= ucfirst($u['role']) ?></span></td>
                                    <td style="font-size:0.8rem;color:var(--text-muted);"><?= timeAgo($u['created_at']) ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<?php include '../includes/footer.php'; ?>
