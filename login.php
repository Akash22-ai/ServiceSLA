<?php
session_start();
include 'db/connection.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']);

    $sql    = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user']    = $user['name'];
        $_SESSION['user_id'] = $user['id'];
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid email or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <title>Login – ServiceX</title>
  <link rel="stylesheet" href="css/style.css"/>
  <link rel="stylesheet" href="css/auth.css"/>
</head>
<body>

<nav class="navbar">
  <div class="logo">🔧 ServiceX</div>
  <ul class="nav-links">
    <li><a href="index.php">Home</a></li>
    <li><a href="register.php" class="btn-register">Register</a></li>
  </ul>
</nav>

<div class="auth-container">
  <div class="auth-card">
    <h2>🔐 Welcome Back</h2>

    <?php if ($error): ?>
      <div class="alert error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" placeholder="john@email.com" required/>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="••••••••" required/>
      </div>
      <button type="submit" class="btn-auth">Login</button>
      <p class="auth-link">Don't have an account? <a href="register.php">Register here</a></p>
    </form>
  </div>
</div>

</body>
</html>