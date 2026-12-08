</main>
<footer class="footer">
  <div class="footer-inner">
    <div class="footer-brand">
      <a class="brand" href="index.php">Campus<span>Connect</span></a>
      <p>Find your people. Make things happen.</p>
    </div>
    <div class="footer-col">
      <h4>Explore</h4>
      <a href="clubs.php">Clubs</a>
      <a href="events.php">Events</a>
    </div>
    <div class="footer-col">
      <h4>Company</h4>
      <a href="about.php">About</a>
      <a href="faq.php">FAQ</a>
      <a href="contact.php">Contact</a>
    </div>
    <div class="footer-col">
      <h4>Account</h4>
      <?php if (!empty($user)): ?>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php">Create account</a>
      <?php endif; ?>
    </div>
  </div>
  <div class="footer-bottom">&copy; <?= date('Y') ?> CampusConnect &middot; Students Clubs &amp; Events Hub</div>
</footer>
</body>
</html>
