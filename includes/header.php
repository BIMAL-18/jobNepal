<?php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$siteName = SITE_NAME ?? 'NepJobs';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? "$pageTitle | $siteName" : $siteName ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <a href="<?= SITE_URL ?>/index.php" class="nav-logo">
            <span class="logo-icon"><i class="fas fa-briefcase"></i></span>
            <span class="logo-text">Nep<strong>Jobs</strong></span>
        </a>

        <ul class="nav-links">
            <li><a href="<?= SITE_URL ?>/index.php" class="<?= $currentPage==='index'?'active':'' ?>">Home</a></li>
            <li><a href="<?= SITE_URL ?>/jobs.php" class="<?= $currentPage==='jobs'?'active':'' ?>">Find Jobs</a></li>
            <li><a href="<?= SITE_URL ?>/companies.php" class="<?= $currentPage==='companies'?'active':'' ?>">Companies</a></li>
            <li><a href="<?= SITE_URL ?>/contact.php" class="<?= $currentPage==='contact'?'active':'' ?>">Contact</a></li>
        </ul>

        <div class="nav-actions">
            <?php if (isLoggedIn()): ?>
                <?php if (isEmployer()): ?>
                    <a href="<?= SITE_URL ?>/employer/dashboard.php" class="btn btn-ghost">Dashboard</a>
                    <a href="<?= SITE_URL ?>/employer/post-job.php" class="btn btn-primary">Post Job</a>
                <?php elseif (isJobSeeker()): ?>
                    <a href="<?= SITE_URL ?>/jobseeker/dashboard.php" class="btn btn-ghost">Dashboard</a>
                <?php elseif (isAdmin()): ?>
                    <a href="<?= SITE_URL ?>/admin/dashboard.php" class="btn btn-ghost">Admin Panel</a>
                <?php endif; ?>
                <a href="<?= SITE_URL ?>/logout.php" class="btn btn-outline">Logout</a>
            <?php else: ?>
                <a href="<?= SITE_URL ?>/login.php" class="btn btn-ghost">Login</a>
                <a href="<?= SITE_URL ?>/register.php" class="btn btn-primary">Get Started</a>
            <?php endif; ?>
        </div>

        <button class="hamburger" id="hamburger">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>
