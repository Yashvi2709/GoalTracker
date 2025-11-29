<?php
include 'config.php';
if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit; 
}

$uid = $_SESSION['user_id'];

// Securely get user's goals
$stmt = $conn->prepare("SELECT * FROM goals WHERE user_id = ? ORDER BY created_at DESC");
if (!$stmt) {
    die("❌ SQL Error in Goals Query: " . $conn->error);
}
$stmt->bind_param("i", $uid);
$stmt->execute();
$goals = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard | GoalTrackr</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
  <div class="navbar">
    <h3>GoalTrackr</h3>
    <div>
      <a href="add_goal.php">+ Add Goal</a> |
      <a href="logout.php">Logout</a>
    </div>
  </div>

  <h2>🎯 Your Goals</h2>

  <?php if ($goals->num_rows == 0): ?>
    <p>No goals added yet. <a href="add_goal.php">Add one now!</a></p>
  <?php else: ?>
  <table>
    <tr>
      <th>Goal</th>
      <th>Target Date</th>
      <th>Progress</th>
      <th>Action</th>
    </tr>
    <?php while ($g = $goals->fetch_assoc()): ?>
      <?php
      $gid = $g['id'];

      // Count done and total from progress table
      $q_done = $conn->prepare("SELECT COUNT(*) AS c FROM progress WHERE goal_id=? AND status='done'");
      if (!$q_done) { die("❌ SQL Error in Done Query: " . $conn->error); }
      $q_done->bind_param("i", $gid);
      $q_done->execute();
      $r_done = $q_done->get_result();
      $done = ($r_done && $r_done->num_rows > 0) ? $r_done->fetch_assoc()['c'] : 0;
      $q_done->close();

      $q_total = $conn->prepare("SELECT COUNT(*) AS c FROM progress WHERE goal_id=?");
      if (!$q_total) { die("❌ SQL Error in Total Query: " . $conn->error); }
      $q_total->bind_param("i", $gid);
      $q_total->execute();
      $r_total = $q_total->get_result();
      $total = ($r_total && $r_total->num_rows > 0) ? $r_total->fetch_assoc()['c'] : 0;
      $q_total->close();

      $percent = ($total > 0) ? round(($done / $total) * 100) : 0;
      ?>
      <tr>
        <td>
          <strong><?= htmlspecialchars($g['title']) ?></strong><br>
          <small><?= htmlspecialchars($g['description']) ?></small>
        </td>
        <td><?= htmlspecialchars($g['target_date']) ?></td>
        <td>
          <div class="bar"><div style="width:<?= $percent ?>%"></div></div>
        </td>
        <td>
          <button class="progress-btn progress-action-btn">Progress</button>
          <button class="progress-btn done-btn">Done</button>
          <a href="delete_goal.php?id=<?= $gid ?>" class="delete">🗑 Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
  <?php endif; ?>
</div>

<!-- ========= JS SCRIPT FOR PROGRESS LOGIC ========= -->
<script>
document.addEventListener("DOMContentLoaded", function() {
  const rows = document.querySelectorAll("tr");

  rows.forEach(row => {
    const bar = row.querySelector(".bar div");
    const progressBtn = row.querySelector(".progress-action-btn");
    const doneBtn = row.querySelector(".done-btn");

    if (!bar || !progressBtn || !doneBtn) return;

    let progress = parseInt(bar.style.width) || 0;

    function updateProgress(value) {
      progress = Math.min(value, 100);
      bar.style.width = progress + "%";

      // Color transition based on progress
      if (progress < 50) {
        bar.style.background = "linear-gradient(90deg, #1a8cff, #0052cc)";
      } else if (progress < 100) {
        bar.style.background = "linear-gradient(90deg, #ffcc00, #ff9900)";
      } else {
        bar.style.background = "linear-gradient(90deg, #28a745, #5cd65c)";
      }

      // Disable buttons when full
      if (progress >= 100) {
        progressBtn.disabled = true;
        doneBtn.disabled = true;
        progressBtn.classList.add("disabled-btn");
        doneBtn.classList.add("disabled-btn");
      }
    }

    progressBtn.addEventListener("click", () => updateProgress(progress + 33));
    doneBtn.addEventListener("click", () => updateProgress(100));
  });
});
</script>
</body>
</html>
