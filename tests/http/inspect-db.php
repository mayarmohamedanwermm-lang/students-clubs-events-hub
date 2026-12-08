<?php
if (PHP_SAPI !== 'cli' || getenv('CC_TEST_DB') !== 'campusconnect_test') { exit(1); }
require __DIR__ . '/../../config/database.php';
if ($pdo->query('SELECT DATABASE()')->fetchColumn() !== 'campusconnect_test') { exit(1); }
$stmt = $pdo->prepare('SELECT r.status FROM registrations r JOIN users u ON u.id=r.user_id WHERE r.event_id=? AND u.email=? ORDER BY r.id');
$stmt->execute([(int)$argv[1], $argv[2]]);
echo json_encode($stmt->fetchAll(PDO::FETCH_COLUMN), JSON_THROW_ON_ERROR);
