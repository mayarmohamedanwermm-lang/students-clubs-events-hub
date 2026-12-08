<?php
require_once __DIR__ . '/../config/bootstrap.php';
$pageTitle = 'CampusConnect | Find your community';

// Live numbers for the stats band
$stats = [
    'Active clubs'        => (int) $pdo->query('SELECT COUNT(*) FROM clubs')->fetchColumn(),
    'Upcoming events'     => (int) $pdo->query('SELECT COUNT(*) FROM events WHERE starts_at >= NOW()')->fetchColumn(),
    'Students'            => (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn(),
    'Event registrations' => (int) $pdo->query("SELECT COUNT(*) FROM registrations WHERE status = 'registered'")->fetchColumn(),
];

// Next 3 events, with how many seats are still free (capacity minus 'registered')
$upcoming = $pdo->query(
    "SELECT e.id, e.title, e.starts_at, e.location, e.capacity, c.name AS club_name,
            (SELECT COUNT(*) FROM registrations r
              WHERE r.event_id = e.id AND r.status = 'registered') AS registered_count
       FROM events e
       JOIN clubs c ON c.id = e.club_id
      WHERE e.starts_at >= NOW()
      ORDER BY e.starts_at ASC
      LIMIT 3"
)->fetchAll();

// Top 3 clubs by number of members
$featured = $pdo->query(
    "SELECT c.id, c.name, c.category, c.description, COUNT(m.id) AS members
       FROM clubs c
       LEFT JOIN memberships m ON m.club_id = c.id
      GROUP BY c.id, c.name, c.category, c.description
      ORDER BY members DESC, c.name ASC
      LIMIT 3"
)->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<section class="hero hero-neon">
  <div class="hero-copy">
    <p class="eyebrow">YOUR CAMPUS. YOUR COMMUNITY.</p>
    <h1>Find your people.<br><span>Make things happen.</span></h1>
    <p>Discover student clubs, explore campus events, and turn your interests into real campus experiences.</p>
    <div class="actions">
      <a class="button" href="clubs.php">Explore clubs <span aria-hidden="true">↗</span></a>
      <a class="button button-light" href="events.php">Explore events</a>
    </div>
    <div class="hero-trust"><span class="pulse-dot"></span> One hub for everything happening on campus</div>
  </div>
  <div class="hero-visual" aria-label="CampusConnect activity preview">
    <div class="visual-glow"></div>
    <div class="visual-window">
      <div class="visual-window-top"><span class="window-dots"><i></i><i></i><i></i></span><span>campusconnect / explore</span><span class="live-label">LIVE</span></div>
      <div class="visual-heading"><span>YOUR CAMPUS FEED</span><b>Discover what moves you.</b></div>
      <div class="visual-feature">
        <div class="visual-feature-icon">✦</div>
        <div><small>FEATURED EXPERIENCE</small><strong>Make your next move.</strong><span>Find a community. Learn something new.</span></div>
      </div>
      <div class="visual-mini-grid">
        <div class="visual-mini"><span class="mini-icon">⌘</span><b>Tech & AI</b><small>Build the future</small></div>
        <div class="visual-mini"><span class="mini-icon">✧</span><b>Arts & Media</b><small>Create together</small></div>
        <div class="visual-mini"><span class="mini-icon">⚡</span><b>Competitions</b><small>Show your talent</small></div>
        <div class="visual-mini"><span class="mini-icon">♡</span><b>Community</b><small>Make an impact</small></div>
      </div>
      <div class="visual-bottom"><span><i></i> New experiences are waiting</span><span>CampusConnect ✦</span></div>
    </div>
    <div class="floating-chip chip-top">✦ &nbsp; Discover your community</div>
    <div class="floating-chip chip-bottom">↗ &nbsp; Your next opportunity starts here</div>
  </div>
</section>

<section class="stats">
  <?php foreach ($stats as $label => $value): ?>
    <div class="stat"><strong><?= $value ?></strong><span><?= e($label) ?></span></div>
  <?php endforeach; ?>
</section>

<section class="section-heading">
  <div><p class="eyebrow">COMING UP</p><h2>Upcoming events</h2></div>
  <a class="view-all" href="events.php">View all events &rarr;</a>
</section>
<?php if (!$upcoming): ?>
  <div class="empty">No upcoming events yet. Check back soon.</div>
<?php else: ?>
<div class="grid three">
  <?php foreach ($upcoming as $event):
      $ts   = strtotime($event['starts_at']);
      $left = max(0, (int) $event['capacity'] - (int) $event['registered_count']);
      $spotsClass = $left === 0 ? 'spots spots-full' : ($left <= 5 ? 'spots spots-low' : 'spots');
      $spotsText  = $left === 0 ? 'Full' : $left . ' spot' . ($left === 1 ? '' : 's') . ' left';
  ?>
  <article class="card event-card">
    <div class="event-top">
      <div class="event-date"><b><?= e(date('d', $ts)) ?></b><small><?= e(date('M', $ts)) ?></small></div>
      <div>
        <span class="pill"><?= e($event['club_name']) ?></span>
        <h3><?= e($event['title']) ?></h3>
        <p class="muted"><?= e($event['location']) ?> &middot; <?= e(date('H:i', $ts)) ?></p>
      </div>
    </div>
    <div class="card-foot">
      <span class="<?= $spotsClass ?>"><?= e($spotsText) ?></span>
      <a href="events.php">Details &rarr;</a>
    </div>
  </article>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<section class="section-heading">
  <div><p class="eyebrow">COMMUNITIES</p><h2>Popular clubs</h2></div>
  <a class="view-all" href="clubs.php">View all clubs &rarr;</a>
</section>
<?php if (!$featured): ?>
  <div class="empty">No clubs yet.</div>
<?php else: ?>
<div class="grid three">
  <?php foreach ($featured as $club): ?>
  <article class="card club-card">
    <span class="pill"><?= e($club['category']) ?></span>
    <h3><?= e($club['name']) ?></h3>
    <p><?= e(mb_strimwidth($club['description'], 0, 110, '…')) ?></p>
    <div class="card-foot">
      <span class="muted"><?= (int) $club['members'] ?> member<?= (int) $club['members'] === 1 ? '' : 's' ?></span>
      <a href="clubs.php">Explore &rarr;</a>
    </div>
  </article>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<section class="section-heading">
  <div><p class="eyebrow">GET INVOLVED</p><h2>Explore CampusConnect</h2></div>
</section>
<div class="grid three">
  <article class="card"><div class="card-icon">◎</div><h3>Find your club</h3><p>Explore communities built around your interests and meet people who share them.</p><a href="clubs.php">Browse clubs →</a></article>
  <article class="card"><div class="card-icon">✦</div><h3>Discover events</h3><p>Keep up with workshops, competitions, talks, and campus activities.</p><a href="events.php">Browse events →</a></article>
  <article class="card"><div class="card-icon">↗</div><h3>Save your spot</h3><p>Register for events and manage your upcoming activities in one place.</p><a href="register.php">Create an account →</a></article>
</div>

<?php if (!$user): ?>
<section class="cta-band">
  <h2>Ready to join your campus community?</h2>
  <p>Create a free account and register for your first event in minutes.</p>
  <a class="button button-light" href="register.php">Join now</a>
</section>
<?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
