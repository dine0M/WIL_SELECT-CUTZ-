<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$site = get_settings($conn);
$logo = 'assets\uploads\logo.jpg';
?>
<header class="topbar">
  <div class="brand">
    <img class="logo" src="<?php echo e($logo); ?>" alt="Logo">
    <div><h2><?php echo e($site['SiteName'] ?? 'SELECT CUTZ'); ?></h2><small>Hair Salon</small></div>
  </div>
  <nav>
    <a href="index.php">Home</a>
    <a href="services.php">Services</a>
    <a href="about.php">Owner</a>
    <?php if(isset($_SESSION['customer_id'])): ?>
      <a href="customer_dashboard.php">My Dashboard</a><a href="logout.php">Logout</a>
    <?php elseif(isset($_SESSION['admin_id'])): ?>
      <a href="admin_dashboard.php">Admin</a><a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="login.php">Login</a>
    <?php endif; ?>
  </nav>
</header>
