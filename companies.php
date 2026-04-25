<?php
require_once 'includes/config.php';
$pageTitle = 'Companies';

$companies = $conn->query("
    SELECT ep.*, u.email,
           COUNT(j.id) as active_jobs
    FROM employer_profiles ep
    JOIN users u ON u.id = ep.user_id
    LEFT JOIN jobs j ON j.employer_id = ep.user_id AND j.status = 'active'
    GROUP BY ep.id
    HAVING active_jobs > 0
    ORDER BY active_jobs DESC
");

include 'includes/header.php';
?>

<div class="page-hero">
    <h1>Top Companies Hiring</h1>
    <p>Discover companies that are actively looking for talent like you</p>
</div>

<section class="section">
    <div class="container">
        <?php if ($companies->num_rows === 0): ?>
        <div class="empty-state">
            <i class="fas fa-building"></i>
            <h3>No Companies Yet</h3>
            <p>Companies will appear here once they post jobs.</p>
        </div>
        <?php else: ?>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:20px;">
            <?php while ($co = $companies->fetch_assoc()):
                $initial = strtoupper(substr($co['company_name'] ?? 'C', 0, 1));
            ?>
            <div class="card" style="transition:var(--transition);cursor:pointer;" onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='var(--shadow)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
                <div class="card-body" style="text-align:center;padding:32px 24px;">
                    <div style="width:70px;height:70px;background:linear-gradient(135deg,var(--primary),var(--primary-dark));border-radius:16px;display:flex;align-items:center;justify-content:center;color:white;font-weight:800;font-size:1.8rem;font-family:var(--font-head);margin:0 auto 18px;">
                        <?php if ($co['company_logo']): ?>
                            <img src="<?= UPLOAD_URL . $co['company_logo'] ?>" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:16px;">
                        <?php else: ?>
                            <?= $initial ?>
                        <?php endif; ?>
                    </div>
                    <h3 style="font-family:var(--font-head);font-size:1.1rem;font-weight:700;margin-bottom:6px;"><?= htmlspecialchars($co['company_name']) ?></h3>
                    <?php if ($co['industry']): ?>
                    <div style="font-size:0.85rem;color:var(--text-muted);margin-bottom:10px;"><?= htmlspecialchars($co['industry']) ?></div>
                    <?php endif; ?>
                    <?php if ($co['city']): ?>
                    <div style="font-size:0.82rem;color:var(--text-light);margin-bottom:16px;"><i class="fas fa-map-marker-alt" style="color:var(--primary);margin-right:4px;"></i><?= htmlspecialchars($co['city']) ?></div>
                    <?php endif; ?>
                    <?php if ($co['description']): ?>
                    <p style="font-size:0.85rem;color:var(--text-muted);line-height:1.6;margin-bottom:16px;"><?= htmlspecialchars(substr($co['description'], 0, 100)) ?>...</p>
                    <?php endif; ?>
                    <div style="display:flex;gap:8px;justify-content:center;">
                        <a href="jobs.php?employer=<?= $co['user_id'] ?>" class="btn btn-primary btn-sm">
                            <i class="fas fa-briefcase"></i> <?= $co['active_jobs'] ?> Open Jobs
                        </a>
                        <?php if ($co['website']): ?>
                        <a href="<?= htmlspecialchars($co['website']) ?>" target="_blank" class="btn btn-ghost btn-sm"><i class="fas fa-globe"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
