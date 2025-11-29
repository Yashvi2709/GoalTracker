<?php
include 'config.php';

// If already logged in, redirect
if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password FROM users WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res && $res->num_rows === 1) {
        $user = $res->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Incorrect password";
        }
    } else {
        $error = "User not found";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login | GoalTrackr</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container auth-box">
  <h2>Welcome Back 👋</h2>
  <p>Log in to track your goals</p>
    <br>
  <?php if (!empty($error)) echo "<p class='error'>".htmlspecialchars($error)."</p>"; ?>

  <form method="POST" autocomplete="off">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
  </form>
    <br>
  <p>Don't have an account? <a href="register.php">Register here</a></p>
</div>
</body>
</html>
