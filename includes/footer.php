
<footer class="footer">
    <div class="footer-container">
        <div class="footer-brand">
            <a href="<?= SITE_URL ?>/index.php" class="nav-logo">
                <span class="logo-icon"><i class="fas fa-briefcase"></i></span>
                <span class="logo-text">Nep<strong>Jobs</strong></span>
            </a>
            <p>Nepal's premier job portal connecting top talent with leading companies. Find your dream job today.</p>
            <div class="social-links">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
        </div>

        <div class="footer-col">
            <h4>For Job Seekers</h4>
            <ul>
                <li><a href="<?= SITE_URL ?>/jobs.php">Browse Jobs</a></li>
                <li><a href="<?= SITE_URL ?>/register.php?role=jobseeker">Create Profile</a></li>
                <li><a href="<?= SITE_URL ?>/jobseeker/dashboard.php">My Applications</a></li>
                <li><a href="<?= SITE_URL ?>/jobseeker/saved-jobs.php">Saved Jobs</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>For Employers</h4>
            <ul>
                <li><a href="<?= SITE_URL ?>/employer/post-job.php">Post a Job</a></li>
                <li><a href="<?= SITE_URL ?>/register.php?role=employer">Register Company</a></li>
                <li><a href="<?= SITE_URL ?>/employer/dashboard.php">Employer Dashboard</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Contact Us</h4>
            <ul class="contact-list">
                <li><i class="fas fa-map-marker-alt"></i> Kathmandu, Nepal</li>
                <li><i class="fas fa-phone"></i> +977-9800000000</li>
                <li><i class="fas fa-envelope"></i> info@nepjobs.com</li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> NepJobs. All rights reserved. Built with ❤️ in Nepal.</p>
    </div>
</footer>

<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
