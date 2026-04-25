<?php
require_once '../includes/config.php';
if (!isLoggedIn() || !isJobSeeker()) redirect('../login.php');
$pageTitle = 'My Applications';
$uid = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE id=$uid")->fetch_assoc();

$apps = $conn->query("
    SELECT a.*, j.title, j.job_type, j.city, j.salary_min, j.salary_max, j.salary_currency, ep.company_name
    FROM applications a
    JOIN jobs j ON j.id = a.job_id
    LEFT JOIN employer_profiles ep ON ep.user_id = j.employer_id
    WHERE a.jobseeker_id = $uid
    ORDER BY a.applied_at DESC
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
            <a href="applications.php" class="active"><i class="fas fa-file-alt"></i> My Applications</a>
            <a href="saved-jobs.php"><i class="fas fa-bookmark"></i> Saved Jobs</a>
            <a href="profile.php"><i class="fas fa-user-edit"></i> Edit Profile</a>
            <a href="../jobs.php"><i class="fas fa-search"></i> Browse Jobs</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <main class="dashboard-main">
        <div class="page-title">My Applications</div>
        <div class="page-subtitle">Track all your job applications in one place</div>

        <div class="card">
            <div class="card-body" style="padding:0;">
                <?php if ($apps->num_rows === 0): ?>
                <div class="empty-state" style="padding:60px;">
                    <i class="fas fa-file-alt"></i>
                    <h3>No Applications Yet</h3>
                    <p>You haven't applied for any jobs yet.</p>
                    <a href="../jobs.php" class="btn btn-primary" style="margin-top:16px;"><i class="fas fa-search"></i> Find Jobs</a>
                </div>
                <?php else: ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Job</th>
                                <th>Company</th>
                                <th>Salary</th>
                                <th>Applied On</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($app = $apps->fetch_assoc()):
                                $colors = ['pending'=>'warning','reviewed'=>'info','shortlisted'=>'primary','rejected'=>'danger','hired'=>'success'];
                                $color  = $colors[$app['status']] ?? 'info';
                            ?>
                            <tr>
                                <td>
                                    <a href="../job-detail.php?id=<?= $app['job_id'] ?>" style="font-weight:600;color:var(--text);">
                                        <?= htmlspecialchars($app['title']) ?>
                                    </a>
                                    <div style="font-size:0.8rem;color:var(--text-muted);"><?= $app['job_type'] ?> · <?= $app['city'] ?></div>
                                </td>
                                <td><?= htmlspecialchars($app['company_name'] ?? '-') ?></td>
                                <td style="font-size:0.88rem;"><?= formatSalary($app['salary_min'],$app['salary_max'],$app['salary_currency']) ?></td>
                                <td style="font-size:0.85rem;color:var(--text-muted);"><?= date('M d, Y', strtotime($app['applied_at'])) ?></td>
                                <td><span class="badge badge-<?= $color ?>"><?= ucfirst($app['status']) ?></span></td>
                                <td><a href="../job-detail.php?id=<?= $app['job_id'] ?>" class="btn btn-ghost btn-sm">View</a></td>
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
