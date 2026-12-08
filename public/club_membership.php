<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('clubs.php');
verify_csrf();
$clubId = filter_input(INPUT_POST, 'club_id', FILTER_VALIDATE_INT);
if (!$clubId) { set_flash('Invalid club.'); redirect('clubs.php'); }
$stmt = $pdo->prepare('SELECT id FROM memberships WHERE club_id=? AND user_id=?');
$stmt->execute([$clubId,current_user()['id']]);
if ($stmt->fetch()) {
    $stmt = $pdo->prepare('DELETE FROM memberships WHERE club_id=? AND user_id=?');
    $stmt->execute([$clubId,current_user()['id']]);
    set_flash('You left the club.');
} else {
    $stmt = $pdo->prepare('INSERT INTO memberships (club_id,user_id) VALUES (?,?)');
    $stmt->execute([$clubId,current_user()['id']]);
    set_flash('You joined the club!');
}
redirect('clubs.php');
