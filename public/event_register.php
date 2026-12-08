<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/registration.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('events.php');
}

verify_csrf();

$eventId = filter_input(
    INPUT_POST,
    'event_id',
    FILTER_VALIDATE_INT
);

if (!$eventId) {
    set_flash('Invalid event.');
    redirect('events.php');
}

try {
    $status = register_for_event(
        $pdo,
        $eventId,
        (int) current_user()['id']
    );

    set_flash(
        $status === 'registered'
        ? 'Registration confirmed!'
        : 'Event is full. You joined the waiting list.'
    );

} catch (Throwable $e) {
    set_flash(
        $e instanceof RuntimeException && !($e instanceof PDOException)
        ? $e->getMessage()
        : 'Could not complete registration.'
    );
}

redirect('events.php');
