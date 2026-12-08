<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/membership.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('clubs.php');
}

verify_csrf();

$clubId = filter_input(
    INPUT_POST,
    'club_id',
    FILTER_VALIDATE_INT
);

if (!$clubId || $clubId < 1) {
    set_flash('Invalid club.');
    redirect('clubs.php');
}

try {
    $status = toggle_membership(
        $pdo,
        $clubId,
        (int) current_user()['id']
    );

    set_flash(
        $status === 'joined'
        ? 'You joined the club!'
        : 'You left the club.'
    );

} catch (Throwable $e) {
    set_flash('Could not update club membership.');
}

redirect('clubs.php');
