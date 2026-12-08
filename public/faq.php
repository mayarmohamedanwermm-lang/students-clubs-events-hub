<?php
require_once __DIR__ . '/../config/bootstrap.php';
$pageTitle = 'FAQ | CampusConnect';
$faqs = [
    'How do I join a club?'                       => 'Create an account, open the Clubs page and choose the club you like. Then use its join button.',
    'How do I register for an event?'             => 'Log in, open the Events page and register for the event you want. Your registrations appear on your dashboard.',
    'What happens when an event is full?'         => 'Every event has a limited number of seats. When it reaches its capacity, new registrations are placed on the waitlist.',
    'Can I cancel my registration?'               => 'Yes. If your plans change, cancel your registration so your seat can go to someone else.',
    'Who can create events?'                      => 'Events are created by administrators on behalf of the clubs.',
    'I forgot to log out on a shared computer.'   => 'Use the Logout link in the top menu whenever you finish, especially on shared devices.',
];
require __DIR__ . '/../includes/header.php';
?>
<section class="page-hero">
  <p class="eyebrow">HELP CENTRE</p>
  <h1>Frequently asked <span class="grad-text">questions</span></h1>
  <p>Quick answers about clubs, events and your account.</p>
</section>
<div class="faq-list">
  <?php foreach ($faqs as $question => $answer): ?>
    <details class="faq-item">
      <summary><?= e($question) ?></summary>
      <p><?= e($answer) ?></p>
    </details>
  <?php endforeach; ?>
</div>
<p class="muted">Still need help? <a href="contact.php">Contact us</a>.</p>
<?php require __DIR__ . '/../includes/footer.php'; ?>
