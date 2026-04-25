<?php
require_once '../includes/config.php';
if (!isLoggedIn() || !isEmployer()) redirect('../login.php');
$uid = $_SESSION['user_id'];
$id  = intval($_GET['id'] ?? 0);
if ($id) {
    $stmt = $conn->prepare("DELETE FROM jobs WHERE id=? AND employer_id=?");
    $stmt->bind_param('ii', $id, $uid);
    $stmt->execute();
    setFlash('success', 'Job deleted successfully.');
}
redirect('dashboard.php');
