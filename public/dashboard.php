<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_login();

$user = current_user();

// Get student event registrations
$stmt = $pdo->prepare("
    SELECT e.*, r.status
    FROM registrations r
    JOIN events e ON e.id = r.event_id
    WHERE r.user_id = ?
    AND r.status IN ('registered', 'waitlisted')
    ORDER BY e.starts_at
");

$stmt->execute([$user['id']]);
$myEvents = $stmt->fetchAll();

// Get student club memberships
$stmt = $pdo->prepare("
    SELECT c.*
    FROM clubs c
    JOIN memberships m ON m.club_id = c.id
    WHERE m.user_id = ?
    ORDER BY c.name
");

$stmt->execute([$user['id']]);
$myClubs = $stmt->fetchAll();

$pageTitle = 'My dashboard';
require __DIR__ . '/../includes/header.php';
?>

<section class="section-heading">
    <div>
        <p class="eyebrow">YOUR CAMPUS SPACE</p>

        <h1>Hello, <?= e($user['name']) ?> 👋</h1>

        <p class="muted">
            Manage your clubs and upcoming events.
        </p>
    </div>
</section>

<div class="grid two">

    <article class="card">
        <p class="eyebrow">ACCOUNT</p>

        <h2>
            <?= e(ucfirst($user['role'])) ?> profile
        </h2>

        <p><?= e($user['email']) ?></p>

        <a href="clubs.php">Explore clubs →</a>
    </article>

    <article class="card">
        <p class="eyebrow">QUICK ACTION</p>

        <h2>What's happening?</h2>

        <p>Discover your next campus experience.</p>

        <a href="events.php">Explore events →</a>
    </article>

</div>

<!-- My Event Registrations -->

<section class="section-heading">
    <div>
        <p class="eyebrow">YOUR SCHEDULE</p>
        <h2>My event registrations</h2>
    </div>
</section>

<?php if (!$myEvents): ?>

    <div class="empty">
        No event registrations yet.
        <a href="events.php">Find an event</a>.
    </div>

<?php else: ?>

<div class="grid two">

    <?php foreach ($myEvents as $event): ?>

    <article class="card">

        <span class="pill">
            <?= e($event['status']) ?>
        </span>

        <h3><?= e($event['title']) ?></h3>

        <p>
            <?= e(date(
                'M j, Y · g:i A',
                strtotime($event['starts_at'])
            )) ?>
        </p>

        <p><?= e($event['location']) ?></p>

        <!-- Cancel Registration -->

        <?php if ($event['status'] === 'registered'): ?>

        <form method="post"
              action="event_cancel.php"
              onsubmit="return confirm('Are you sure you want to cancel your registration?');">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e(csrf_token()) ?>">

            <input type="hidden"
                   name="event_id"
                   value="<?= (int)$event['id'] ?>">

            <button type="submit"
                    class="button button-small"
                    style="background:#dc2626; color:white;">

                Cancel Registration

            </button>

        </form>

        <?php endif; ?>

    </article>

    <?php endforeach; ?>

</div>

<?php endif; ?>


<!-- My Clubs Section -->

<section class="section-heading">
    <div>
        <p class="eyebrow">YOUR MEMBERSHIPS</p>
        <h2>My Clubs</h2>
    </div>
</section>

<?php if (!$myClubs): ?>

    <div class="empty">

        You haven't joined any clubs yet.

        <a href="clubs.php">Explore clubs</a>.

    </div>

<?php else: ?>

<div class="grid two">

    <?php foreach ($myClubs as $club): ?>

    <article class="card">

        <span class="pill">Member</span>

        <h3><?= e($club['name']) ?></h3>

        <p><?= e($club['description']) ?></p>

        <a href="clubs.php"
           class="button button-small">

            Manage Membership

        </a>

    </article>

    <?php endforeach; ?>

</div>

<?php endif; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
