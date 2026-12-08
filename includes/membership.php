<?php

declare(strict_types=1);

function toggle_membership(
    PDO $pdo,
    int $clubId,
    int $userId
): string {
    $stmt = $pdo->prepare(
        'SELECT id FROM memberships
         WHERE club_id=? AND user_id=?'
    );

    $stmt->execute([$clubId, $userId]);

    if ($stmt->fetch()) {
        $stmt = $pdo->prepare(
            'DELETE FROM memberships
             WHERE club_id=? AND user_id=?'
        );

        $stmt->execute([$clubId, $userId]);

        return 'left';
    }

    $stmt = $pdo->prepare(
        'INSERT INTO memberships
         (club_id,user_id) VALUES (?,?)'
    );

    $stmt->execute([$clubId, $userId]);

    return 'joined';
}