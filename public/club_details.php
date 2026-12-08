<?php
require_once __DIR__ . '/../config/bootstrap.php';

// Get selected club ID
$clubId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Check club ID
if (!$clubId) {
    redirect('clubs.php');
}

// Get club details
$stmt = $pdo->prepare("
    SELECT c.*,
    (SELECT COUNT(*) FROM memberships m
    WHERE m.club_id = c.id) AS member_count
    FROM clubs c
    WHERE c.id = ?
");

$stmt->execute([$clubId]);
$club = $stmt->fetch();

// Check if club exists
if (!$club) {
    http_response_code(404);
    $pageTitle = 'Club not found';
    require __DIR__ . '/../includes/header.php';
    echo '<div class="empty">Club not found. <a href="clubs.php">Back to clubs</a></div>';
    require __DIR__ . '/../includes/footer.php';
    exit;
}

// Check student membership
$isMember = false;

if (current_user()) {
    $stmt = $pdo->prepare("
        SELECT id FROM memberships
        WHERE club_id = ? AND user_id = ?
    ");

    $stmt->execute([
        $clubId,
        current_user()['id']
    ]);

    $isMember = (bool)$stmt->fetch();
}

$pageTitle = $club['name'];
require __DIR__ . '/../includes/header.php';
?>

<section class="section-heading">
    <div>
        <p class="eyebrow">CLUB DETAILS</p>

        <h1><?= e($club['name']) ?></h1>

        <p class="muted">
            Discover more about this community.
        </p>
    </div>
</section>

<article class="card">

    <span class="pill">
        <?= e($club['category']) ?>
    </span>

    <h2>About the club</h2>

    <p><?= e($club['description']) ?></p>

    <h3>Members</h3>

    <p>
        <?= (int)$club['member_count'] ?> members
    </p>

    <?php if (current_user()): ?>

        <form method="post" action="club_membership.php">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e(csrf_token()) ?>">

            <input type="hidden"
                   name="club_id"
                   value="<?= (int)$club['id'] ?>">

            <button class="button" type="submit">
                <?= $isMember ? 'Leave Club' : 'Join Club' ?>
            </button>

        </form>

    <?php else: ?>

        <a class="button" href="login.php">
            Log in to join
        </a>

    <?php endif; ?>

</article>

<div style="margin-top:20px;">
    <a href="clubs.php" class="button button-small">
        ← Back to Clubs
    </a>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>