<?php
require_once __DIR__ . '/../config/bootstrap.php';
$pageTitle = 'About | CampusConnect';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-hero">
  <p class="eyebrow">ABOUT US</p>
  <h1>Built by students, <span class="grad-text">for students.</span></h1>
  <p>CampusConnect brings every club and event on campus into one place, so nobody misses out on the things that make university life worth remembering.</p>
</section>

<section class="section-heading">
  <div><p class="eyebrow">HOW IT WORKS</p><h2>Three simple steps</h2></div>
</section>
<div class="grid three steps">
  <article class="card step"><h3>Create an account</h3><p>Sign up with your email in under a minute.</p></article>
  <article class="card step"><h3>Join your clubs</h3><p>Browse clubs by category and join the ones that match your interests.</p></article>
  <article class="card step"><h3>Register for events</h3><p>Save your spot at workshops, talks and competitions, and manage everything from your dashboard.</p></article>
</div>

<section class="section-heading">
  <div><p class="eyebrow">WHAT WE BELIEVE</p><h2>Our principles</h2></div>
</section>
<div class="grid three">
  <article class="card"><div class="card-icon">◎</div><h3>Open to everyone</h3><p>Every student should find a community where they belong.</p></article>
  <article class="card"><div class="card-icon">✦</div><h3>Fair access</h3><p>Events have limited seats, and registration is handled clearly and fairly.</p></article>
  <article class="card"><div class="card-icon">↗</div><h3>Simple by design</h3><p>No clutter. Find a club, pick an event, and get on with your day.</p></article>
</div>

<?php if (!$user): ?>
<section class="cta-band">
  <h2>Join CampusConnect today</h2>
  <p>Your next favourite club is waiting.</p>
  <a class="button button-light" href="register.php">Create an account</a>
</section>
<?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
