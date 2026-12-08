<?php
require_once __DIR__ . '/../config/bootstrap.php';

$eventId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$eventId) {
    redirect('events.php');
}

// Get event details
$stmt = $pdo->prepare("
    SELECT e.*, c.name AS club_name,
    (SELECT COUNT(*) FROM registrations r
     WHERE r.event_id = e.id
     AND r.status = 'registered') AS registered_count
    FROM events e
    JOIN clubs c ON c.id = e.club_id
    WHERE e.id = ?
");

$stmt->execute([$eventId]);
$event = $stmt->fetch();

if (!$event) {
    http_response_code(404);
    $pageTitle = 'Event not found';
    require __DIR__ . '/../includes/header.php';

    echo '<div class="empty">
        Event not found.
        <a href="events.php">Back to Events</a>
    </div>';

    require __DIR__ . '/../includes/footer.php';
    exit;
}

// Calculate available seats
$available = max(
    0,
    (int)$event['capacity'] -
    (int)$event['registered_count']
);

// Check registration status
$status = null;

if (current_user()) {
    $stmt = $pdo->prepare("
        SELECT status FROM registrations
        WHERE event_id = ?
        AND user_id = ?
        AND status IN ('registered', 'waitlisted')
    ");

    $stmt->execute([
        $eventId,
        current_user()['id']
    ]);

    $status = $stmt->fetchColumn();
}

$pageTitle = $event['title'];
require __DIR__ . '/../includes/header.php';
?>

<section class="section-heading">
    <div>
        <p class="eyebrow">EVENT DETAILS</p>
        <h1><?= e($event['title']) ?></h1>
        <p class="muted">
            Discover more about this campus event.
        </p>
    </div>
</section>

<article class="card">

    <span class="pill">
        <?= e($event['club_name']) ?>
    </span>

    <h2>About the event</h2>

    <p><?= e($event['description']) ?></p>

    <h3>Date and time</h3>

    <p>
        📅 <?= e(date(
            'M j, Y · g:i A',
            strtotime($event['starts_at'])
        )) ?>
    </p>

    <h3>Location</h3>

    <p>📍 <?= e($event['location']) ?></p>

    <h3>Available seats</h3>

    <p>
        <?= $available ?> /
        <?= (int)$event['capacity'] ?>
        seats available
    </p>

    <?php if (strtotime($event['starts_at']) <= time()): ?>

        <p>Registration closed.</p>

    <?php elseif (current_user()): ?>

        <?php if ($status === 'registered'): ?>

            <span class="pill">Registered ✓</span>

        <?php elseif ($status === 'waitlisted'): ?>

            <span class="pill">On waiting list</span>

        <?php else: ?>

            <form method="post" action="event_register.php">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= e(csrf_token()) ?>">

                <input type="hidden"
                       name="event_id"
                       value="<?= (int)$event['id'] ?>">

                <button type="submit" class="button">
                    <?= $available === 0
                        ? 'Join waiting list'
                        : 'Register' ?>
                </button>

            </form>

        <?php endif; ?>

    <?php else: ?>

        <a class="button" href="login.php">
            Log in to register
        </a>

    <?php endif; ?>

</article>

<div style="margin-top:20px;">
    <a href="events.php" class="button button-small">
        ← Back to Events
    </a>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>