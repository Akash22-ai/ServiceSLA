<?php 
session_start();
include 'db/connection.php';

error_reporting(0);
ini_set('display_errors', 0);

$provider_phone    = '';
$provider_email    = '';
$provider_location = '';
$provider_name     = '';
$provider_id       = 0;

if (isset($_GET['provider_id'])) {
    $provider_id = (int)$_GET['provider_id'];
    
    $query  = "SELECT service_name, contact_number, address, email
               FROM services WHERE id = $provider_id";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $provider = mysqli_fetch_assoc($result);
        $provider_name     = $provider['service_name'];
        $provider_phone    = $provider['contact_number'];
        $provider_email    = $provider['email'];
        $provider_location = $provider['address'];
    }
} else {
    // No provider selected
    $provider_name     = 'ServiceX';
    $provider_phone    = '';
    $provider_email    = '';
    $provider_location = '';
}

$provider_map_url = $provider_location
    ? 'https://www.google.com/maps/search/' . urlencode($provider_location)
    : 'https://www.google.com/maps/search/ServiceX';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <title>Contact Us – ServiceX</title>
  <link rel="stylesheet" href="css/style.css"/>
  <link rel="stylesheet" href="css/auth.css"/>                                                                                                                                                     
  <style>
    .contact-info {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      max-width: 800px;
      margin: 40px auto;
      padding: 0 20px;
    }
    .info-card {
      background: white;
      border-radius: 12px;
      padding: 24px;
      text-align: center;
      box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }
    .info-card .icon {
      font-size: 32px;
      margin-bottom: 12px;
    }
    .info-card h4 {
      color: #1a73e8;
      margin-bottom: 6px;
    }
    .info-card p { color: #666; font-size: 14px; }

    .info-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 6px 20px rgba(0,0,0,0.15);
      cursor: pointer;
      transition: all 0.3s ease;
    }
  </style>
</head>
<body>

<nav class="navbar">
  <div class="logo">🔧 ServiceX</div>
  <ul class="nav-links">
    <li><a href="index.php">Home</a></li>
    <li><a href="services.php">Services</a></li>
    <li><a href="contact.php">Contact</a></li>
    <?php if (isset($_SESSION['user'])): ?>
      <li><a href="logout.php">Logout</a></li>
    <?php else: ?>
      <li><a href="login.php">Login</a></li>
      <li><a href="register.php" class="btn-register">Register</a></li>
    <?php endif; ?>
  </ul>
</nav>

<!-- CONTACT INFO CARDS -->
<div class="contact-info">

  <!-- Provider Email: opens email with worker's email -->
  <?php if (!empty($provider_email)): ?>
  <a href="mailto:<?= htmlspecialchars($provider_email) ?>" style="text-decoration:none;">
    <div class="info-card">
      <div class="icon">✉️</div>
      <h4>Email Provider</h4>
      <p style="margin-top:8px;color:#666;font-size:13px;"><?= htmlspecialchars($provider_email) ?></p>
    </div>
  </a>
  <?php endif; ?>

  <!-- Provider phone card -->
  <a href="tel:<?= htmlspecialchars($provider_phone) ?>" style="text-decoration:none;">
      <div class="info-card">
          <div class="icon">📞</div>
          <h4>Call Us</h4>
          <?php if (!empty($provider_phone)): ?>
          <p style="margin-top:8px;color:#666;font-size:13px;"><?= htmlspecialchars($provider_phone) ?></p>
          <?php endif; ?>
      </div>
  </a>

  <!-- Location: opens Google Maps with provider's location -->
  <a href="<?= $provider_map_url ?>"
  target="_blank" style="text-decoration:none;">
    <div class="info-card">
        <div class="icon">📍</div>
        <h4>Location</h4>
        <p style="margin-top:8px;color:#666;font-size:13px;"><?= htmlspecialchars($provider_location ?: 'Search ServiceX') ?></p>
    </div>
</a>

</div>

<!-- CONTACT FORM -->
<div class="auth-container" style="padding-top:0;">
  <div class="auth-card" style="max-width:520px;">
    <h2 style="color:#1a1a2e;">💬 Send Us a Message</h2>
    <?php if (isset($_GET['sent'])): ?>
      <div class="alert success">Message sent successfully! We'll get back to you soon.</div>
    <?php endif; ?>
    <form method="POST" action="send_message.php">
      <div class="form-group">
        <label>Your Name</label>
        <input type="text" name="name" placeholder="John Doe" required/>
      </div>
      <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" placeholder="john@email.com" required/>
      </div>
      <?php if ($provider_id): ?>
        <input type="hidden" name="provider_id" value="<?= $provider_id ?>" />
      <?php endif; ?>
      <div class="form-group">
        <label>Subject</label>
        <input type="text" name="subject" placeholder="How can we help?" required/>
      </div>
      <div class="form-group">
        <label>Message</label>
        <textarea name="message" rows="4"
          placeholder="Write your message here..."
          style="width:100%;padding:12px;border:1px solid #ddd;
                 border-radius:8px;font-size:15px;"
          required></textarea>
      </div>
      <button type="submit" class="btn-auth">Send Message 📨</button>
    </form>
  </div>
</div>

<footer class="footer">
  <p>© 2026 ServiceX. All rights reserved.</p>
</footer>

</body>
</html>