<?php
require_once __DIR__ . '/../config/bootstrap.php';

$q = trim($_GET['q'] ?? '');

$sql = 'SELECT c.*, 
(SELECT COUNT(*) FROM memberships m 
WHERE m.club_id=c.id) AS member_count 
FROM clubs c';

$params = [];

if ($q !== '') {
    $sql .= ' WHERE c.name LIKE ? OR c.description LIKE ?';
    $params = ["%$q%", "%$q%"];
}

$sql .= ' ORDER BY c.name';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$clubs = $stmt->fetchAll();

$pageTitle = 'Explore clubs';
require __DIR__ . '/../includes/header.php';
?>

<section class="section-heading">
    <div>
        <p class="eyebrow">FIND YOUR COMMUNITY</p>
        <h1>Explore clubs</h1>
        <p class="muted">
            Find a community that matches your interests.
        </p>
    </div>
</section>

<form class="search" method="get">
    <input name="q"
           placeholder="Search clubs..."
           value="<?= e($q) ?>">

    <button class="button">Search</button>
</form>

<div class="grid three">

<?php foreach ($clubs as $club): ?>

    <article class="card">

        <span class="pill">
            <?= e($club['category']) ?>
        </span>

        <h3>
            <a href="club_details.php?id=<?= (int)$club['id'] ?>"
               style="color:inherit; text-decoration:none;">
                <?= e($club['name']) ?>
            </a>
        </h3>

        <p><?= e($club['description']) ?></p>

        <p class="muted">
            <?= (int)$club['member_count'] ?> members
        </p>

        <a class="button button-small"
           href="club_details.php?id=<?= (int)$club['id'] ?>"
           style="margin-bottom:10px;">
            View Details
        </a>

        <?php if (current_user()): ?>

        <form method="post" action="club_membership.php">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e(csrf_token()) ?>">

            <input type="hidden"
                   name="club_id"
                   value="<?= (int)$club['id'] ?>">

            <button class="button button-small">
                Join / Leave
            </button>

        </form>

        <?php else: ?>

        <a class="button button-small" href="login.php">
            Log in to join
        </a>

        <?php endif; ?>

    </article>

<?php endforeach; ?>

<?php if (!$clubs): ?>
    <div class="empty">No clubs found.</div>
<?php endif; ?>

</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
