<?php
include 'config.php';
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $gid = intval($_GET['id']);
    $uid = intval($_SESSION['user_id']);
    $stmt = $conn->prepare("DELETE FROM goals WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $gid, $uid);
    $stmt->execute();
}
header("Location: dashboard.php");
exit;
?>