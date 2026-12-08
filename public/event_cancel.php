<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('dashboard.php');
verify_csrf();
$eventId = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);
try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("SELECT id FROM registrations WHERE event_id=? AND user_id=? AND status='registered' FOR UPDATE");
    $stmt->execute([$eventId,current_user()['id']]);
    $registration = $stmt->fetch();
    if ($registration) {
        $stmt = $pdo->prepare("UPDATE registrations SET status='cancelled' WHERE id=?");
        $stmt->execute([$registration['id']]);
        $stmt = $pdo->prepare("SELECT id FROM registrations WHERE event_id=? AND status='waitlisted' ORDER BY created_at ASC LIMIT 1 FOR UPDATE");
        $stmt->execute([$eventId]);
        $next = $stmt->fetch();
        if ($next) {
            $stmt = $pdo->prepare("UPDATE registrations SET status='registered' WHERE id=?");
            $stmt->execute([$next['id']]);
        }
    }
    $pdo->commit();
    set_flash('Your registration was cancelled. The next waiting-list student is promoted if a seat is available.');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    set_flash('Could not cancel registration.');
}
redirect('dashboard.php');
