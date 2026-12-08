<?php
require_once __DIR__ . '/../config/bootstrap.php';
$pageTitle = 'Contact | CampusConnect';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-hero">
  <p class="eyebrow">CONTACT</p>
  <h1>We would love to <span class="grad-text">hear from you.</span></h1>
  <p>Questions about a club, an event or your account? Reach out and we will get back to you.</p>
</section>
<div class="grid three">
  <article class="card"><div class="card-icon">✉</div><h3>Email</h3><p>Write to us any time.</p><a href="mailto:hello@campusconnect.example">hello@campusconnect.example</a></article>
  <article class="card"><div class="card-icon">⌖</div><h3>Visit us</h3><p>Student Activities Office<br>Main campus, Building A</p></article>
  <article class="card"><div class="card-icon">◷</div><h3>Office hours</h3><p>Sunday to Thursday<br>9:00 AM to 4:00 PM</p></article>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
