<?php
// This file is copied to config/database.php only on the isolated CI runner.
declare(strict_types=1);
if (getenv('CC_TEST_DB') !== 'campusconnect_test') {
    http_response_code(500);
    exit('Test database configuration refused.');
}
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=campusconnect_test;charset=utf8mb4', 'root', (string)getenv('CC_TEST_PASSWORD'), [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
