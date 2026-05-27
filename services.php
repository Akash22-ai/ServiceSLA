<?php
session_start();
include 'db/connection.php';

$search   = "";
$category = "";
$where    = "";

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where  = "WHERE service_name LIKE '%$search%' 
               OR description LIKE '%$search%'
               OR category LIKE '%$search%'";
}

if (isset($_GET['category']) && !empty($_GET['category'])) {
    $category = mysqli_real_escape_string($conn, $_GET['category']);
    $where    = "WHERE category='$category'";
}

$result = mysqli_query($conn, "SELECT * FROM services $where ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <title>Services – ServiceX</title>
  <link rel="stylesheet" href="css/style.css"/>
  <link rel="stylesheet" href="css/services.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="logo">🔧 ServiceX</div>
  <ul class="nav-links">
    <li><a href="index.php">Home</a></li>
    <li><a href="services.php">Services</a></li>
    <?php if (isset($_SESSION['user'])): ?>
      <li><a href="logout.php">Logout (<?= $_SESSION['user'] ?>)</a></li>
    <?php else: ?>
      <li><a href="login.php">Login</a></li>
      <li><a href="register.php" class="btn-register">Register</a></li>
    <?php endif; ?>
  </ul>
</nav>

<!-- SEARCH BAR -->
<div class="services-header">
  <h2>🔍 Find a Service</h2>
  <form method="GET" class="search-bar-top">
    <input
      type="text"
      name="search"
      placeholder="Search plumber, electrician..."
      value="<?= htmlspecialchars($search) ?>"
    />
    <button type="submit">
      <i class="fas fa-search"></i> Search
    </button>
  </form>
</div>

<!-- CATEGORY FILTER BUTTONS -->
<div class="filter-bar">
  <a href="services.php" class="filter-btn <?= (!$category && !$search) ? 'active' : '' ?>">All</a>
  <a href="services.php?category=Plumbing"   class="filter-btn <?= $category=='Plumbing'   ? 'active' : '' ?>">🪠 Plumbing</a>
  <a href="services.php?category=Electrical" class="filter-btn <?= $category=='Electrical' ? 'active' : '' ?>">⚡ Electrical</a>
  <a href="services.php?category=Cleaning"   class="filter-btn <?= $category=='Cleaning'   ? 'active' : '' ?>">🧹 Cleaning</a>
  <a href="services.php?category=Painting"   class="filter-btn <?= $category=='Painting'   ? 'active' : '' ?>">🎨 Painting</a>
  <a href="services.php?category=Carpentry"  class="filter-btn <?= $category=='Carpentry'  ? 'active' : '' ?>">🪚 Carpentry</a>
  <a href="services.php?category=AC Repair"  class="filter-btn <?= $category=='AC Repair'  ? 'active' : '' ?>">❄️ AC Repair</a>
</div>

<!-- SERVICE CARDS -->
<div class="services-container">
  <?php if (mysqli_num_rows($result) == 0): ?>
    <div class="no-results">
      <h3>😕 No services found</h3>
      <p>Try a different search or category.</p>
    </div>
  <?php else: ?>
    <div class="services-grid">
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <div class="service-card">
          <div class="card-badge"><?= htmlspecialchars($row['category']) ?></div>
          <h3><?= htmlspecialchars($row['service_name']) ?></h3>
          <p class="card-desc"><?= htmlspecialchars($row['description']) ?></p>
          <div class="card-info">
            <!-- Location: opens Google Maps with the worker's address -->
            <p>
                <a href="https://maps.google.com/?q=<?= urlencode($row['address']) ?>" 
                  target="_blank" 
                  style="color:inherit; text-decoration:none;">
                  <i class="fas fa-map-marker-alt" style="color:#e74c3c;"></i> 
                  <?= htmlspecialchars($row['address']) ?>
                </a>
            </p>
            <!-- Call: opens dialer with worker's number -->
            <p>
              <a href="tel:<?= htmlspecialchars($row['contact_number']) ?>" 
                style="color:inherit; text-decoration:none;">
                <i class="fas fa-phone" style="color:#27ae60;"></i> 
                <?= htmlspecialchars($row['contact_number']) ?>
              </a>
            </p>
            <!-- Email: opens email app -->
            <?php if (!empty($row['email'])): ?>
            <p>
              <a href="mailto:<?= htmlspecialchars($row['email']) ?>" 
                style="color:inherit; text-decoration:none;">
                <i class="fas fa-envelope" style="color:#3498db;"></i> 
                <?= htmlspecialchars($row['email']) ?>
              </a>
            </p>
            <?php endif; ?>
          </div>
          <a href="contact.php?provider_id=<?= $row['id'] ?>" class="btn-contact">
            📞 Contact Now
          </a>
        </div>
      <?php endwhile; ?>
    </div>
  <?php endif; ?>
</div>

<!-- FOOTER -->
<footer class="footer">
  <p>© 2025 ServiceX. All rights reserved.</p>
</footer>

</body>
</html>