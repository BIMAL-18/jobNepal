// ============================================================
// NEPJOBS - MAIN JAVASCRIPT
// ============================================================

document.addEventListener('DOMContentLoaded', function () {

    // Mobile Nav Toggle
    const hamburger = document.getElementById('hamburger');
    const mobileNav = document.getElementById('mobileNav');
    if (hamburger && mobileNav) {
        hamburger.addEventListener('click', () => {
            mobileNav.classList.toggle('open');
        });
    }

    // Auto-dismiss alerts
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-8px)';
            alert.style.transition = 'all 0.4s ease';
            setTimeout(() => alert.remove(), 400);
        }, 4000);
    });

    // Animate elements on scroll
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, i) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }, i * 80);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.job-card, .category-card, .stat-card').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(18px)';
        el.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
        observer.observe(el);
    });

    // Character counter for textareas
    document.querySelectorAll('textarea[data-max]').forEach(ta => {
        const max = parseInt(ta.dataset.max);
        const counter = document.createElement('div');
        counter.style.cssText = 'text-align:right;font-size:0.78rem;color:#9CA3AF;margin-top:4px;';
        ta.parentNode.appendChild(counter);
        const update = () => counter.textContent = `${ta.value.length}/${max}`;
        ta.addEventListener('input', update);
        update();
    });

    // Confirm delete
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', function (e) {
            if (!confirm(this.dataset.confirm || 'Are you sure?')) e.preventDefault();
        });
    });

    // Navbar scroll effect
    const navbar = document.querySelector('.navbar');
    if (navbar) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 20) {
                navbar.style.boxShadow = '0 4px 20px rgba(0,0,0,0.08)';
            } else {
                navbar.style.boxShadow = 'none';
            }
        });
    }

    // Search form
    const searchForm = document.getElementById('searchForm');
    if (searchForm) {
        searchForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const keyword = document.getElementById('searchKeyword')?.value || '';
            const location = document.getElementById('searchLocation')?.value || '';
            const category = document.getElementById('searchCategory')?.value || '';
            const params = new URLSearchParams();
            if (keyword) params.set('keyword', keyword);
            if (location) params.set('location', location);
            if (category) params.set('category', category);
            window.location.href = 'jobs.php?' + params.toString();
        });
    }

    // Image preview for file inputs
    document.querySelectorAll('input[type="file"][data-preview]').forEach(input => {
        input.addEventListener('change', function () {
            const previewId = this.dataset.preview;
            const preview = document.getElementById(previewId);
            if (preview && this.files[0]) {
                const reader = new FileReader();
                reader.onload = e => preview.src = e.target.result;
                reader.readAsDataURL(this.files[0]);
            }
        });
    });

    // Salary range display
    const salMin = document.getElementById('salary_min');
    const salMax = document.getElementById('salary_max');
    if (salMin && salMax) {
        [salMin, salMax].forEach(el => {
            el.addEventListener('input', () => {
                const display = document.getElementById('salaryDisplay');
                if (display) {
                    const min = salMin.value ? 'NPR ' + parseInt(salMin.value).toLocaleString() : '?';
                    const max = salMax.value ? 'NPR ' + parseInt(salMax.value).toLocaleString() : '?';
                    display.textContent = `${min} – ${max}`;
                }
            });
        });
    }
});
