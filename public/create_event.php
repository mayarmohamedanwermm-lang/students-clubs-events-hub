<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_admin();
$errors = [];
$clubs = $pdo->query('SELECT id,name FROM clubs ORDER BY name')->fetchAll();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $clubId = filter_input(INPUT_POST, 'club_id', FILTER_VALIDATE_INT);
    $startsAt = trim($_POST['starts_at'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $capacity = filter_input(INPUT_POST, 'capacity', FILTER_VALIDATE_INT);
    if (!$title || !$description || !$clubId || !$startsAt || !$location || !$capacity || $capacity < 1) $errors[] = 'Please complete all fields with a valid capacity.';
    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO events (club_id,title,description,starts_at,location,capacity,created_by) VALUES (?,?,?,?,?,?,?)');
        $stmt->execute([$clubId,$title,$description,date('Y-m-d H:i:s',strtotime($startsAt)),$location,$capacity,current_user()['id']]);
        set_flash('Event created successfully.');
        redirect('events.php');
    }
}
$pageTitle = 'Create event';
require __DIR__ . '/../includes/header.php';
?>
<section class="form-wrap"><form class="form-card" method="post"><h1>Create an event</h1>
<?php foreach ($errors as $error): ?><p class="error"><?= e($error) ?></p><?php endforeach; ?>
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Event title<input name="title" required></label>
<label>Description<textarea name="description" required></textarea></label>
<label>Club<select name="club_id" required><?php foreach ($clubs as $club): ?><option value="<?= (int)$club['id'] ?>"><?= e($club['name']) ?></option><?php endforeach; ?></select></label>
<label>Date and time<input type="datetime-local" name="starts_at" required></label>
<label>Location<input name="location" required></label>
<label>Capacity<input type="number" name="capacity" min="1" required></label>
<button class="button full">Publish event</button></form></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
