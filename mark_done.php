<?php
include 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$uid = $_SESSION['user_id'];
if (isset($_GET['id'])) {
    $goal_id = intval($_GET['id']);
    // insert or update progress
    $stmt = $conn->prepare("INSERT INTO progress (goal_id, status) VALUES (?, 'done')");
    $stmt->bind_param("i", $goal_id);
    $stmt->execute();
}

header("Location: dashboard.php");
exit;
?>
