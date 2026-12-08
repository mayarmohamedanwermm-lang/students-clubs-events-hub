<?php
require_once __DIR__ . '/../config/bootstrap.php';

$user = current_user();
$search = trim($_GET['search'] ?? '');

// Get upcoming events
$sql = "SELECT e.*, c.name AS club_name,
    (SELECT COUNT(*)
     FROM registrations r
     WHERE r.event_id = e.id
     AND r.status = 'registered') AS registered_count
    FROM events e
    JOIN clubs c ON c.id = e.club_id
    WHERE e.starts_at >= NOW()";

$params = [];

if ($search !== '') {
    $sql .= " AND e.title LIKE ?";
    $params[] = '%' . $search . '%';
}

$sql .= " ORDER BY e.starts_at";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$events = $stmt->fetchAll();

// Get current student registrations
$myRegistrations = [];

if ($user) {
    $stmt = $pdo->prepare("
        SELECT event_id, status
        FROM registrations
        WHERE user_id = ?
        AND status IN ('registered', 'waitlisted')
    ");

    $stmt->execute([$user['id']]);

    foreach ($stmt->fetchAll() as $registration) {
        $myRegistrations[$registration['event_id']] =
            $registration['status'];
    }
}

$pageTitle = 'Upcoming events';
require __DIR__ . '/../includes/header.php';
?>

<section class="section-heading">
    <div>
        <p class="eyebrow">WHAT'S ON CAMPUS</p>

        <h1>Upcoming events</h1>

        <p class="muted">
            Discover something new and save your spot.
        </p>
    </div>
</section>

<!-- Search Events -->

<form method="get"
      action="events.php"
      style="display:flex; gap:12px; margin-bottom:24px;">

    <input type="search"
           name="search"
           placeholder="Search events..."
           value="<?= e($search) ?>"
           style="flex:1; min-width:0;">

    <button type="submit" class="button">
        Search
    </button>

    <?php if ($search !== ''): ?>

        <a href="events.php" class="button">
            Clear
        </a>

    <?php endif; ?>

</form>

<!-- Events List -->

<div class="grid two">

<?php foreach ($events as $event):

    $full = (int)$event['registered_count']
        >= (int)$event['capacity'];

    $status = $myRegistrations[$event['id']] ?? null;

?>

<article class="card event-card">

    <span class="pill">
        <?= e($event['club_name']) ?>
    </span>

    <h3>
        <a href="event_details.php?id=<?= (int)$event['id'] ?>"
           style="color:inherit; text-decoration:none;">

            <?= e($event['title']) ?>

        </a>
    </h3>

    <p><?= e($event['description']) ?></p>

    <p>
        📅 <?= e(date(
            'M j, Y · g:i A',
            strtotime($event['starts_at'])
        )) ?>
    </p>

    <p>
        📍 <?= e($event['location']) ?>
    </p>

    <p class="muted">
        <?= (int)$event['registered_count'] ?>
        / <?= (int)$event['capacity'] ?>
        seats filled
    </p>

    <!-- View Details Button -->

    <a href="event_details.php?id=<?= (int)$event['id'] ?>"
       class="button button-small"
       style="margin-bottom:10px;">

        View Details

    </a>

    <!-- Registration -->

    <?php if ($user): ?>

        <?php if ($status === 'registered'): ?>

            <div>
                <span class="pill"
                      style="color:#22c55e;">
                    Registered ✓
                </span>
            </div>

        <?php elseif ($status === 'waitlisted'): ?>

            <div>
                <span class="pill">
                    On waiting list
                </span>
            </div>

        <?php else: ?>

            <form method="post"
                  action="event_register.php">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= e(csrf_token()) ?>">

                <input type="hidden"
                       name="event_id"
                       value="<?= (int)$event['id'] ?>">

                <button type="submit"
                        class="button button-small">

                    <?= $full
                        ? 'Join waiting list'
                        : 'Register' ?>

                </button>

            </form>

        <?php endif; ?>

    <?php else: ?>

        <div>
            <a class="button button-small"
               href="login.php">

                Log in to register

            </a>
        </div>

    <?php endif; ?>

</article>

<?php endforeach; ?>

<?php if (!$events): ?>

    <div class="empty">

        <?= $search !== ''
            ? 'No matching events found.'
            : 'No upcoming events yet.' ?>

    </div>

<?php endif; ?>

</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
