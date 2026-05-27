<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <title>Page Not Found – ServiceX</title>
  <link rel="stylesheet" href="css/style.css"/>
  <style>
    .error-container {
      text-align: center;
      padding: 100px 20px;
    }
    .error-container h1 {
      font-size: 100px;
      color: #1a73e8;
      margin-bottom: 0;
    }
    .error-container h2 {
      font-size: 28px;
      color: #333;
      margin-bottom: 16px;
    }
    .error-container p {
      color: #888;
      font-size: 16px;
      margin-bottom: 30px;
    }
    .btn-home {
      background: #1a73e8;
      color: white;
      padding: 12px 30px;
      border-radius: 8px;
      text-decoration: none;
      font-size: 16px;
      font-weight: bold;
      transition: background 0.2s;
    }
    .btn-home:hover { background: #1558b0; }
  </style>
</head>
<body>

<nav class="navbar">
  <div class="logo">🔧 ServiceX</div>
  <ul class="nav-links">
    <li><a href="index.php">Home</a></li>
    <li><a href="services.php">Services</a></li>
  </ul>
</nav>

<div class="error-container">
  <h1>404</h1>
  <h2>Oops! Page Not Found</h2>
  <p>The page you're looking for doesn't exist or has been moved.</p>
  <a href="index.php" class="btn-home">🏠 Go Back Home</a>
</div>

</body>
</html>