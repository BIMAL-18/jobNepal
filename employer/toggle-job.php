<?php
require_once '../includes/config.php';
if (!isLoggedIn() || !isEmployer()) redirect('../login.php');
$uid = $_SESSION['user_id'];
$id  = intval($_GET['id'] ?? 0);
if ($id) {
    $job = $conn->query("SELECT status FROM jobs WHERE id=$id AND employer_id=$uid")->fetch_assoc();
    if ($job) {
        $newStatus = $job['status'] === 'active' ? 'closed' : 'active';
        $conn->query("UPDATE jobs SET status='$newStatus' WHERE id=$id");
    }
}
redirect('dashboard.php');
