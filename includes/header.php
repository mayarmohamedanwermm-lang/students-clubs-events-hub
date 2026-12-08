<?php
$pageTitle = $pageTitle ?? 'Students Clubs & Events Hub';
$user = current_user();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
  <script defer src="assets/js/app.js"></script>
</head>
<body>
<header class="site-header">
  <a class="brand" href="index.php">Campus<span>Connect</span></a>
  <nav>
    <a href="clubs.php">Clubs</a>
    <a href="events.php">Events</a>
    <a href="about.php">About</a>
    <?php if ($user): ?>
      <a href="dashboard.php">Dashboard</a>
      <?php if ($user['role'] === 'admin'): ?><a href="create_event.php">Create event</a><?php endif; ?>
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="login.php">Login</a>
      <a class="nav-cta" href="register.php">Join now</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
<?php if ($flash = get_flash()): ?><div class="flash"><?= e($flash) ?></div><?php endif; ?>
