<?php
require_once 'includes/config.php';
if (!isLoggedIn() || !isJobSeeker()) redirect('login.php');

$jobId  = intval($_GET['id'] ?? 0);
$remove = isset($_GET['remove']);
$uid    = $_SESSION['user_id'];

if ($jobId) {
    if ($remove) {
        $stmt = $conn->prepare("DELETE FROM saved_jobs WHERE jobseeker_id=? AND job_id=?");
        $stmt->bind_param('ii', $uid, $jobId);
        $stmt->execute();
    } else {
        $stmt = $conn->prepare("INSERT IGNORE INTO saved_jobs (jobseeker_id, job_id) VALUES (?,?)");
        $stmt->bind_param('ii', $uid, $jobId);
        $stmt->execute();
    }
}

// Redirect back
$back = $_SERVER['HTTP_REFERER'] ?? 'jobs.php';
redirect($back);
