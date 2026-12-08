<?php
// CLI only; the config used here belongs to the temporary CI checkout.
if (PHP_SAPI !== 'cli' || getenv('CC_TEST_DB') !== 'campusconnect_test') {
    exit(1);
}
require __DIR__ . '/../../config/database.php';
if ($pdo->query('SELECT DATABASE()')->fetchColumn() !== 'campusconnect_test') {
    throw new RuntimeException('Refusing to seed a non-test database');
}
$stmt = $pdo->prepare('INSERT INTO users (name,email,password_hash,role) VALUES (?,?,?,?)');
$hash = password_hash('ExampleTest123!', PASSWORD_DEFAULT);
$stmt->execute(['Test Admin','admin@example.test',$hash,'admin']);
for ($i=1; $i<=4; $i++) {
    $stmt->execute(['Student '.$i,'student'.$i.'@example.test',$hash,'student']);
}
$stmt = $pdo->prepare('INSERT INTO events (club_id,title,description,starts_at,location,capacity,created_by) VALUES (1,?,?,?,?,?,1)');
for ($i=1; $i<=7; $i++) {
    $stmt->execute(['Test Event '.$i,'Test description',$i===6?'2000-01-01 12:00:00':'2099-01-0'.$i.' 12:00:00','Test Hall',$i===3||$i===5?1:10]);
}
