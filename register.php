<?php
include 'config.php';

// Redirect if already logged in
if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password_raw = $_POST['password'];
    $password = password_hash($password_raw, PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT id FROM users WHERE username=?");
    $check->bind_param("s", $username);
    $check->execute();
    $res = $check->get_result();

    if ($res && $res->num_rows > 0) {
        $error = "Username already exists";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $username, $password);
        if ($stmt->execute()) {
            $_SESSION['user_id'] = $stmt->insert_id;
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Something went wrong. Try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Register | GoalTrackr</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container auth-box">
  <h2>Create Account ✨</h2>
  <p>Join GoalTrackr and start achieving your goals</p>
  <br>
  <?php if (!empty($error)) echo "<p class='error'>".htmlspecialchars($error)."</p>"; ?>

  <form method="POST" autocomplete="off">
    <input type="text" name="username" placeholder="Choose a username" required>
    <input type="password" name="password" placeholder="Create a password" required>
    <button type="submit">Register</button>
  </form>
   <br>
  <p>Already have an account? <a href="login.php">Login here</a></p>
</div>
</body>
</html>
