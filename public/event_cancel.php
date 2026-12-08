<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/cancellation.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('dashboard.php');
}

verify_csrf();

$eventId = filter_input(
    INPUT_POST,
    'event_id',
    FILTER_VALIDATE_INT
);

if (!$eventId || $eventId < 1) {
    set_flash('Invalid event.');
    redirect('dashboard.php');
}

try {
    $cancelled = cancel_registration(
        $pdo,
        $eventId,
        (int) current_user()['id']
    );

    if ($cancelled) {
        set_flash(
            'Your registration was cancelled successfully.'
        );
    } else {
        set_flash('No active registration found.');
    }

} catch (Throwable $e) {
    set_flash('Could not cancel registration.');
}

redirect('dashboard.php');
