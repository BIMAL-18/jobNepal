<?php
require_once 'includes/config.php';
$pageTitle = 'Contact Us';
$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = sanitize($_POST['name'] ?? '');
    $email   = sanitize($_POST['email'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');

    if (!$name || !$email || !$message) {
        $error = 'Please fill in all required fields.';
    } else {
        $stmt = $conn->prepare("INSERT INTO contacts (name, email, subject, message) VALUES (?,?,?,?)");
        $stmt->bind_param('ssss', $name, $email, $subject, $message);
        if ($stmt->execute()) {
            $success = 'Thank you! Your message has been sent. We will get back to you soon.';
        } else {
            $error = 'Failed to send message. Please try again.';
        }
    }
}

include 'includes/header.php';
?>

<div class="page-hero">
    <h1>Contact Us</h1>
    <p>Have questions? We'd love to hear from you.</p>
</div>

<section class="section">
    <div class="container">
        <div style="display:grid;grid-template-columns:1fr 1.6fr;gap:48px;max-width:960px;margin:0 auto;">
            <!-- Info -->
            <div>
                <h2 style="font-family:var(--font-head);font-size:1.6rem;font-weight:800;margin-bottom:16px;">Get in Touch</h2>
                <p style="color:var(--text-muted);margin-bottom:32px;line-height:1.7;">Whether you're a job seeker needing help or an employer looking to post jobs, our team is here to assist you.</p>

                <?php
                $infos = [
                    ['fas fa-map-marker-alt','Address','Kathmandu, Bagmati Province, Nepal'],
                    ['fas fa-phone','Phone','+977-9800000000'],
                    ['fas fa-envelope','Email','info@nepjobs.com'],
                    ['fas fa-clock','Working Hours','Sun–Fri: 9:00 AM – 6:00 PM'],
                ];
                foreach ($infos as $info):
                ?>
                <div style="display:flex;gap:16px;margin-bottom:24px;align-items:flex-start;">
                    <div style="width:44px;height:44px;background:rgba(255,77,0,0.1);border-radius:10px;display:flex;align-items:center;justify-content:center;color:var(--primary);flex-shrink:0;">
                        <i class="<?= $info[0] ?>"></i>
                    </div>
                    <div>
                        <div style="font-weight:700;font-size:0.85rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.06em;margin-bottom:2px;"><?= $info[1] ?></div>
                        <div style="font-size:0.95rem;color:var(--text);"><?= $info[2] ?></div>
                    </div>
                </div>
                <?php endforeach; ?>

                <div style="display:flex;gap:10px;margin-top:28px;">
                    <?php foreach ([['fab fa-facebook-f','#'],['fab fa-twitter','#'],['fab fa-linkedin-in','#']] as $s): ?>
                    <a href="<?= $s[1] ?>" style="width:40px;height:40px;background:var(--bg-dark);color:rgba(255,255,255,0.7);border-radius:10px;display:flex;align-items:center;justify-content:center;transition:var(--transition);" onmouseover="this.style.background='var(--primary)'" onmouseout="this.style.background='var(--bg-dark)'">
                        <i class="<?= $s[0] ?>"></i>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Form -->
            <div class="card">
                <div class="card-body">
                    <?php if ($success): ?>
                    <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                    <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Full Name <span style="color:var(--danger)">*</span></label>
                                <input type="text" name="name" class="form-control" placeholder="Your name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Email Address <span style="color:var(--danger)">*</span></label>
                                <input type="email" name="email" class="form-control" placeholder="you@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Subject</label>
                            <input type="text" name="subject" class="form-control" placeholder="How can we help?" value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Message <span style="color:var(--danger)">*</span></label>
                            <textarea name="message" class="form-control" rows="6" data-max="1000" placeholder="Write your message here..." required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
