<?php
require_once 'includes/config.php';
$pageTitle = 'Browse Jobs';

// Filters
$keyword  = sanitize($_GET['keyword'] ?? '');
$location = sanitize($_GET['location'] ?? '');
$category = intval($_GET['category'] ?? 0);
$type     = sanitize($_GET['type'] ?? '');
$level    = sanitize($_GET['level'] ?? '');
$sort     = sanitize($_GET['sort'] ?? 'newest');

// Pagination
$perPage = 12;
$page    = max(1, intval($_GET['page'] ?? 1));
$offset  = ($page - 1) * $perPage;

// Build query
$where = ["j.status = 'active'"];
$params = [];
$types  = '';

if ($keyword) {
    $where[] = "(j.title LIKE ? OR j.description LIKE ? OR ep.company_name LIKE ?)";
    $kw = "%$keyword%";
    $params = array_merge($params, [$kw, $kw, $kw]);
    $types .= 'sss';
}
if ($location) {
    $where[] = "(j.city LIKE ? OR j.location LIKE ?)";
    $params = array_merge($params, ["%$location%", "%$location%"]);
    $types .= 'ss';
}
if ($category) {
    $where[] = "j.category_id = ?";
    $params[] = $category;
    $types .= 'i';
}
if ($type) {
    $where[] = "j.job_type = ?";
    $params[] = $type;
    $types .= 's';
}
if ($level) {
    $where[] = "j.experience_level = ?";
    $params[] = $level;
    $types .= 's';
}

$whereSQL = implode(' AND ', $where);
$orderSQL = $sort === 'salary' ? 'j.salary_max DESC' : ($sort === 'oldest' ? 'j.created_at ASC' : 'j.created_at DESC');

// Count
$countSQL = "SELECT COUNT(*) FROM jobs j LEFT JOIN employer_profiles ep ON ep.user_id = j.employer_id WHERE $whereSQL";
$countStmt = $conn->prepare($countSQL);
if ($types) $countStmt->bind_param($types, ...$params);
$countStmt->execute();
$totalResults = $countStmt->get_result()->fetch_row()[0];
$totalPages = ceil($totalResults / $perPage);

// Fetch jobs
$sql = "SELECT j.*, ep.company_name, ep.company_logo, c.name as category_name
        FROM jobs j
        LEFT JOIN employer_profiles ep ON ep.user_id = j.employer_id
        LEFT JOIN categories c ON c.id = j.category_id
        WHERE $whereSQL ORDER BY $orderSQL LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$allParams = array_merge($params, [$perPage, $offset]);
$allTypes  = $types . 'ii';
$stmt->bind_param($allTypes, ...$allParams);
$stmt->execute();
$jobs = $stmt->get_result();

$categories = $conn->query("SELECT * FROM categories ORDER BY name");

include 'includes/header.php';
?>

<div class="page-hero">
    <h1>Browse All Jobs</h1>
    <p><?= number_format($totalResults) ?> jobs found<?= $keyword ? " for \"$keyword\"" : '' ?></p>
</div>

<div style="background:var(--bg);padding:24px;border-bottom:1px solid var(--border);">
    <div class="container">
        <form method="GET" style="display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;">
            <div style="flex:2;min-width:200px;">
                <label class="form-label">Keywords</label>
                <div style="position:relative;">
                    <i class="fas fa-search" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--text-light);"></i>
                    <input type="text" name="keyword" class="form-control" style="padding-left:38px;" placeholder="Job title or keywords..." value="<?= htmlspecialchars($keyword) ?>">
                </div>
            </div>
            <div style="flex:1;min-width:160px;">
                <label class="form-label">Location</label>
                <input type="text" name="location" class="form-control" placeholder="City..." value="<?= htmlspecialchars($location) ?>">
            </div>
            <div style="min-width:150px;">
                <label class="form-label">Category</label>
                <select name="category" class="form-control">
                    <option value="">All Categories</option>
                    <?php $categories->data_seek(0); while ($cat = $categories->fetch_assoc()): ?>
                    <option value="<?= $cat['id'] ?>" <?= $category == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div style="min-width:140px;">
                <label class="form-label">Job Type</label>
                <select name="type" class="form-control">
                    <option value="">All Types</option>
                    <?php foreach (['Full-time','Part-time','Remote','Contract','Internship','Freelance'] as $t): ?>
                    <option value="<?= $t ?>" <?= $type === $t ? 'selected' : '' ?>><?= $t ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="min-width:140px;">
                <label class="form-label">Level</label>
                <select name="level" class="form-control">
                    <option value="">All Levels</option>
                    <?php foreach (['Entry Level','Mid Level','Senior Level','Executive'] as $l): ?>
                    <option value="<?= $l ?>" <?= $level === $l ? 'selected' : '' ?>><?= $l ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="min-width:130px;">
                <label class="form-label">Sort By</label>
                <select name="sort" class="form-control">
                    <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest</option>
                    <option value="oldest" <?= $sort === 'oldest' ? 'selected' : '' ?>>Oldest</option>
                    <option value="salary" <?= $sort === 'salary' ? 'selected' : '' ?>>Highest Salary</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
            <a href="jobs.php" class="btn btn-ghost">Clear</a>
        </form>
    </div>
</div>

<section class="section" style="padding-top:40px;">
    <div class="container">
        <?php if ($jobs->num_rows === 0): ?>
        <div class="empty-state">
            <i class="fas fa-search"></i>
            <h3>No Jobs Found</h3>
            <p>Try adjusting your filters or search terms.</p>
            <a href="jobs.php" class="btn btn-primary" style="margin-top:16px;">Clear Filters</a>
        </div>
        <?php else: ?>
        <div class="jobs-grid">
            <?php while ($job = $jobs->fetch_assoc()):
                $initial = strtoupper(substr($job['company_name'] ?? 'C', 0, 1));
            ?>
            <div class="job-card fade-in">
                <div class="job-card-header">
                    <div class="company-logo">
                        <?php if ($job['company_logo']): ?>
                            <img src="<?= UPLOAD_URL . $job['company_logo'] ?>" alt="">
                        <?php else: ?>
                            <?= $initial ?>
                        <?php endif; ?>
                    </div>
                    <div style="flex:1;">
                        <div class="job-title">
                            <a href="job-detail.php?id=<?= $job['id'] ?>"><?= htmlspecialchars($job['title']) ?></a>
                        </div>
                        <div class="company-name"><?= htmlspecialchars($job['company_name'] ?? 'Company') ?></div>
                    </div>
                    <?php if (isLoggedIn() && isJobSeeker()): ?>
                    <a href="save-job.php?id=<?= $job['id'] ?>" style="color:var(--text-light);font-size:1.1rem;" title="Save"><i class="far fa-bookmark"></i></a>
                    <?php endif; ?>
                </div>
                <div class="job-tags">
                    <span class="tag tag-type"><?= $job['job_type'] ?></span>
                    <span class="tag tag-level"><?= $job['experience_level'] ?></span>
                    <?php if ($job['category_name']): ?><span class="tag"><?= $job['category_name'] ?></span><?php endif; ?>
                </div>
                <div class="job-salary">
                    <i class="fas fa-money-bill-wave" style="color:var(--text-light);margin-right:6px;font-size:0.8rem;"></i>
                    <?= formatSalary($job['salary_min'], $job['salary_max'], $job['salary_currency']) ?>
                </div>
                <div class="job-meta">
                    <span class="job-location"><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($job['location'] ?? $job['city'] ?? 'Nepal') ?></span>
                    <span><?= timeAgo($job['created_at']) ?></span>
                </div>
                <div style="margin-top:16px;">
                    <a href="job-detail.php?id=<?= $job['id'] ?>" class="btn btn-outline btn-sm" style="width:100%;justify-content:center;">View Details</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>"><i class="fas fa-chevron-left"></i></a>
            <?php endif; ?>
            <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                <?php if ($i === $page): ?>
                    <span class="current"><?= $i ?></span>
                <?php else: ?>
                    <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>
            <?php if ($page < $totalPages): ?>
                <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>"><i class="fas fa-chevron-right"></i></a>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
