<?php

declare(strict_types=1);

function authenticate_user(
    PDO $pdo,
    string $email,
    string $password
): ?array {

    $email = strtolower(trim($email));

    if ($email === '' || $password === '') {
        return null;
    }

    $stmt = $pdo->prepare(
        'SELECT id,name,email,password_hash,role
         FROM users WHERE email = ?'
    );

    $stmt->execute([$email]);

    $user = $stmt->fetch();

    if (!$user) {
        return null;
    }

    if (!password_verify(
        $password,
        $user['password_hash']
    )) {
        return null;
    }

    unset($user['password_hash']);

    return $user;
}