<?php
require_once 'includes/config.php';
$pageTitle = 'Find Your Dream Job in Nepal';

// Stats
$totalJobs = $conn->query("SELECT COUNT(*) FROM jobs WHERE status='active'")->fetch_row()[0];
$totalCompanies = $conn->query("SELECT COUNT(DISTINCT employer_id) FROM jobs WHERE status='active'")->fetch_row()[0];
$totalUsers = $conn->query("SELECT COUNT(*) FROM users WHERE role='jobseeker'")->fetch_row()[0];

// Categories
$categories = $conn->query("SELECT c.*, COUNT(j.id) as job_count FROM categories c LEFT JOIN jobs j ON j.category_id = c.id AND j.status='active' GROUP BY c.id ORDER BY job_count DESC LIMIT 10");

// Latest jobs
$latestJobs = $conn->query("
    SELECT j.*, ep.company_name, ep.company_logo, c.name as category_name
    FROM jobs j
    LEFT JOIN employer_profiles ep ON ep.user_id = j.employer_id
    LEFT JOIN categories c ON c.id = j.category_id
    WHERE j.status = 'active'
    ORDER BY j.created_at DESC LIMIT 6
");

include 'includes/header.php';
?>

<!-- Mobile Nav -->
<div class="mobile-nav" id="mobileNav">
    <a href="index.php"><i class="fas fa-home"></i> Home</a>
    <a href="jobs.php"><i class="fas fa-briefcase"></i> Find Jobs</a>
    <a href="companies.php"><i class="fas fa-building"></i> Companies</a>
    <a href="contact.php"><i class="fas fa-envelope"></i> Contact</a>
    <hr style="border-color:#eee;margin:8px 0;">
    <?php if (isLoggedIn()): ?>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    <?php else: ?>
        <a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
        <a href="register.php" style="background:var(--primary);color:white;text-align:center;border-radius:8px;"><i class="fas fa-user-plus"></i> Get Started</a>
    <?php endif; ?>
</div>

<!-- HERO -->
<section class="hero">
    <div class="hero-grid"></div>
    <div class="hero-container">
        <div class="hero-badge">
            <i class="fas fa-star"></i>
            Nepal's #1 Job Portal — <?= number_format($totalJobs) ?>+ Active Jobs
        </div>
        <h1>Find Your <span>Dream Job</span><br>in Nepal</h1>
        <p>Connect with top companies across Nepal. Whether you're a fresh graduate or a seasoned professional — your next opportunity starts here.</p>

        <form class="search-box" id="searchForm">
            <div class="search-field">
                <i class="fas fa-search"></i>
                <input type="text" id="searchKeyword" placeholder="Job title, skills, or keywords...">
            </div>
            <div class="search-field">
                <i class="fas fa-map-marker-alt"></i>
                <input type="text" id="searchLocation" placeholder="City or location...">
            </div>
            <div class="search-field">
                <i class="fas fa-th-large"></i>
                <select id="searchCategory">
                    <option value="">All Categories</option>
                    <?php
                    $cats = $conn->query("SELECT * FROM categories");
                    while ($cat = $cats->fetch_assoc()):
                    ?>
                    <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="fas fa-search"></i> Search Jobs
            </button>
        </form>

        <div class="hero-stats">
            <div class="stat-item">
                <strong><?= number_format($totalJobs) ?>+</strong>
                <span>Active Jobs</span>
            </div>
            <div class="stat-item">
                <strong><?= number_format($totalCompanies) ?>+</strong>
                <span>Companies</span>
            </div>
            <div class="stat-item">
                <strong><?= number_format($totalUsers) ?>+</strong>
                <span>Job Seekers</span>
            </div>
            <div class="stat-item">
                <strong>100%</strong>
                <span>Free to Use</span>
            </div>
        </div>
    </div>
</section>

<!-- CATEGORIES -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-label">Browse by Category</div>
            <h2>Explore Popular Job Categories</h2>
            <p>Find jobs that match your skills and passion across all major industries</p>
        </div>
        <div class="categories-grid">
            <?php while ($cat = $categories->fetch_assoc()): ?>
            <a href="jobs.php?category=<?= $cat['id'] ?>" class="category-card">
                <div class="category-icon">
                    <i class="fas <?= htmlspecialchars($cat['icon']) ?>"></i>
                </div>
                <h4><?= htmlspecialchars($cat['name']) ?></h4>
                <span><?= $cat['job_count'] ?> Jobs</span>
            </a>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- LATEST JOBS -->
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <div class="section-label">Fresh Opportunities</div>
            <h2>Latest Job Openings</h2>
            <p>Don't miss these recently posted opportunities from top companies</p>
        </div>
        <div class="jobs-grid">
            <?php while ($job = $latestJobs->fetch_assoc()):
                $logo = $job['company_logo'] ? UPLOAD_URL . $job['company_logo'] : null;
                $initial = strtoupper(substr($job['company_name'] ?? 'C', 0, 1));
            ?>
            <div class="job-card">
                <div class="job-card-header">
                    <div class="company-logo">
                        <?php if ($logo): ?>
                            <img src="<?= $logo ?>" alt="<?= htmlspecialchars($job['company_name']) ?>">
                        <?php else: ?>
                            <?= $initial ?>
                        <?php endif; ?>
                    </div>
                    <div>
                        <div class="job-title">
                            <a href="job-detail.php?id=<?= $job['id'] ?>"><?= htmlspecialchars($job['title']) ?></a>
                        </div>
                        <div class="company-name"><?= htmlspecialchars($job['company_name'] ?? 'Company') ?></div>
                    </div>
                    <?php if (isLoggedIn() && isJobSeeker()): ?>
                    <a href="save-job.php?id=<?= $job['id'] ?>" style="margin-left:auto;color:var(--text-light);font-size:1.1rem;" title="Save job">
                        <i class="far fa-bookmark"></i>
                    </a>
                    <?php endif; ?>
                </div>
                <div class="job-tags">
                    <span class="tag tag-type"><?= $job['job_type'] ?></span>
                    <span class="tag tag-level"><?= $job['experience_level'] ?></span>
                    <?php if ($job['city']): ?>
                    <span class="tag"><?= htmlspecialchars($job['city']) ?></span>
                    <?php endif; ?>
                </div>
                <div class="job-salary">
                    <i class="fas fa-money-bill-wave" style="color:var(--text-light);margin-right:6px;font-size:0.8rem;"></i>
                    <?= formatSalary($job['salary_min'], $job['salary_max'], $job['salary_currency']) ?>
                </div>
                <div class="job-meta">
                    <span class="job-location"><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($job['location'] ?? $job['city'] ?? 'Nepal') ?></span>
                    <span><?= timeAgo($job['created_at']) ?></span>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <div style="text-align:center;margin-top:40px;">
            <a href="jobs.php" class="btn btn-outline btn-lg">View All Jobs <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<!-- HOW IT WORKS -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-label">Simple Process</div>
            <h2>How NepJobs Works</h2>
            <p>Get hired in 3 easy steps</p>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:32px;text-align:center;">
            <?php
            $steps = [
                ['fas fa-user-plus','Create Your Profile','Sign up and build your professional profile to stand out to employers.','1'],
                ['fas fa-search','Search & Apply','Browse thousands of jobs and apply with one click using your profile.','2'],
                ['fas fa-handshake','Get Hired','Get shortlisted, attend interviews, and land your dream job.','3'],
            ];
            foreach ($steps as $step):
            ?>
            <div style="padding:32px 24px;background:var(--bg-card);border:1.5px solid var(--border);border-radius:var(--radius);position:relative;">
                <div style="width:56px;height:56px;background:var(--primary);color:white;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:1.4rem;margin:0 auto 20px;">
                    <i class="<?= $step[0] ?>"></i>
                </div>
                <div style="position:absolute;top:16px;right:20px;font-family:var(--font-head);font-size:3rem;font-weight:800;color:var(--border);line-height:1;"><?= $step[3] ?></div>
                <h3 style="font-family:var(--font-head);font-size:1.1rem;font-weight:700;margin-bottom:10px;"><?= $step[1] ?></h3>
                <p style="color:var(--text-muted);font-size:0.9rem;"><?= $step[2] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA BANNER -->
<section class="section section-alt">
    <div class="container">
        <div style="background:var(--bg-dark);border-radius:var(--radius-lg);padding:60px;display:flex;align-items:center;justify-content:space-between;gap:32px;flex-wrap:wrap;">
            <div style="color:white;">
                <h2 style="font-family:var(--font-head);font-size:2rem;font-weight:800;margin-bottom:10px;">Are You an Employer?</h2>
                <p style="color:rgba(255,255,255,0.6);max-width:440px;">Post your job openings and connect with thousands of talented professionals across Nepal. It's fast, easy, and effective.</p>
            </div>
            <div style="display:flex;gap:14px;flex-wrap:wrap;">
                <a href="register.php?role=employer" class="btn btn-primary btn-lg">Post a Job <i class="fas fa-arrow-right"></i></a>
                <a href="contact.php" class="btn btn-outline btn-lg" style="border-color:rgba(255,255,255,0.3);color:white;">Learn More</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
