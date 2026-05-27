<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ServiceX – Find Local Services</title>
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="logo">🔧 ServiceX</div>
  <ul class="nav-links">
    <li><a href="index.php">Home</a></li>
    <li><a href="services.php">Services</a></li>
    <li><a href="contact.php">Contact</a></li>
    <?php if (isset($_SESSION['user'])): ?>
      <li><a href="logout.php">Logout (<?= $_SESSION['user'] ?>)</a></li>
    <?php else: ?>
      <li><a href="login.php">Login</a></li>
      <li><a href="register.php" class="btn-register">Register</a></li>
    <?php endif; ?>
  </ul>
</nav>

<!-- HERO SECTION -->
<section class="hero">
  <div class="hero-content">
    <h1>Find Trusted Local Services</h1>
    <p>Plumbers, Electricians, Cleaners & more — all near you.</p>
    <form action="services.php" method="GET" class="search-bar">
      <input type="text" name="search" placeholder="Search a service (e.g. Plumber)..." />
      <button type="submit"><i class="fas fa-search"></i> Search</button>
    </form>
  </div>
</section>

<!-- CATEGORIES SECTION -->
<section class="categories">
  <h2>Browse by Category</h2>
  <div class="cat-grid">
    <a href="services.php?category=Plumbing" class="cat-card">🪠 Plumbing</a>
    <a href="services.php?category=Electrical" class="cat-card">⚡ Electrical</a>
    <a href="services.php?category=Cleaning" class="cat-card">🧹 Cleaning</a>
    <a href="services.php?category=Painting" class="cat-card">🎨 Painting</a>
    <a href="services.php?category=Carpentry" class="cat-card">🪚 Carpentry</a>
    <a href="services.php?category=AC Repair" class="cat-card">❄️ AC Repair</a>
  </div>
</section>

<!-- FOOTER -->
<footer class="footer">
  <p>© 2025 ServiceX. All rights reserved.</p>
</footer>

</body>
</html>