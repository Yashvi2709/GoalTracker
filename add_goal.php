<?php
include 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
$uid = $_SESSION['user_id'];

if (isset($_POST['add_goal'])) {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $target = $_POST['target_date'];

    $stmt = $conn->prepare("INSERT INTO goals (user_id, title, description, target_date) VALUES (?,?,?,?)");
    $stmt->bind_param("isss", $uid, $title, $desc, $target);
    $stmt->execute();
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Goal | GoalTrackr</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
  <div class="navbar">
    <h3>GoalTrackr</h3>
    <div>
      <a href="dashboard.php">← Dashboard</a> |
      <a href="logout.php">Logout</a>
    </div>
  </div>
  <h2>+ Add a New Goal</h2>
  <form method="POST" class="goal-form">
    <input type="text" name="title" placeholder="Goal Title" required>
    <textarea name="description" placeholder="Description (optional)"></textarea>
    <input type="date" name="target_date" required>
    <button type="submit" name="add_goal">Add Goal</button>
  </form>
</div>
</body>
</html>
