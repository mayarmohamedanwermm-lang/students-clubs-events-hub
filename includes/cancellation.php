<?php

declare(strict_types=1);

function cancel_registration(
    PDO $pdo,
    int $eventId,
    int $userId
): bool {
    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            'SELECT id FROM events WHERE id=? FOR UPDATE'
        );
        $stmt->execute([$eventId]);

        if (!$stmt->fetch()) {
            $pdo->rollBack();
            return false;
        }

        $stmt = $pdo->prepare(
            "SELECT id FROM registrations
             WHERE event_id=? AND user_id=?
             AND status='registered' FOR UPDATE"
        );

        $stmt->execute([$eventId, $userId]);
        $registration = $stmt->fetch();

        if (!$registration) {
            $pdo->rollBack();
            return false;
        }

        $stmt = $pdo->prepare(
            "UPDATE registrations
             SET status='cancelled' WHERE id=?"
        );

        $stmt->execute([$registration['id']]);

        $stmt = $pdo->prepare(
            "SELECT id FROM registrations
             WHERE event_id=? AND status='waitlisted'
             ORDER BY created_at ASC, id ASC
             LIMIT 1 FOR UPDATE"
        );

        $stmt->execute([$eventId]);
        $next = $stmt->fetch();

        if ($next) {
            $stmt = $pdo->prepare(
                "UPDATE registrations
                 SET status='registered' WHERE id=?"
            );

            $stmt->execute([$next['id']]);
        }

        $pdo->commit();

        return true;

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $e;
    }
}