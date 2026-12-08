<?php

declare(strict_types=1);

function create_account(
    PDO $pdo,
    string $name,
    string $email,
    string $password
): array {

    $errors = [];

    $name = trim($name);
    $email = strtolower(trim($email));

    if ($name === '') {
        $errors[] = 'Name is required.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email.';
    }

    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }

    if ($errors) {
        return $errors;
    }

    $stmt = $pdo->prepare(
        'SELECT id FROM users WHERE email = ?'
    );

    $stmt->execute([$email]);

    if ($stmt->fetch()) {
        return ['This email is already registered.'];
    }

    $stmt = $pdo->prepare(
        'INSERT INTO users
         (name,email,password_hash,role)
         VALUES (?,?,?,?)'
    );

    $stmt->execute([
        $name,
        $email,
        password_hash($password, PASSWORD_DEFAULT),
        'student'
    ]);

    return [];
}