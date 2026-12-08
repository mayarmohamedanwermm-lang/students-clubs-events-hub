<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('events.php');
verify_csrf();
$eventId = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);
if (!$eventId) { set_flash('Invalid event.'); redirect('events.php'); }
try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare('SELECT id,capacity FROM events WHERE id=? FOR UPDATE');
    $stmt->execute([$eventId]);
    $event = $stmt->fetch();
    if (!$event) throw new RuntimeException('Event not found.');
    $stmt = $pdo->prepare("SELECT id FROM registrations WHERE event_id=? AND user_id=? AND status IN ('registered','waitlisted')");
    $stmt->execute([$eventId,current_user()['id']]);
    if ($stmt->fetch()) throw new RuntimeException('You are already registered or on the waiting list.');
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE event_id=? AND status='registered'");
    $stmt->execute([$eventId]);
    $count = (int)$stmt->fetchColumn();
    $status = $count < (int)$event['capacity'] ? 'registered' : 'waitlisted';
    $stmt = $pdo->prepare('INSERT INTO registrations (event_id,user_id,status) VALUES (?,?,?)');
    $stmt->execute([$eventId,current_user()['id'],$status]);
    $pdo->commit();
    set_flash($status === 'registered' ? 'Registration confirmed!' : 'Event is full. You joined the waiting list.');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    set_flash($e instanceof RuntimeException ? $e->getMessage() : 'Could not complete registration.');
}
redirect('events.php');
