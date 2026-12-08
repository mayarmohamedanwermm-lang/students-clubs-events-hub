<?php

declare(strict_types=1);

function register_for_event(
    PDO $pdo,
    int $eventId,
    int $userId
): string {
    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            'SELECT id, capacity FROM events
             WHERE id=? FOR UPDATE'
        );

        $stmt->execute([$eventId]);
        $event = $stmt->fetch();

        if (!$event) {
            throw new RuntimeException('Event not found.');
        }

        $stmt = $pdo->prepare(
            "SELECT id FROM registrations
             WHERE event_id=? AND user_id=?
             AND status IN ('registered','waitlisted')"
        );

        $stmt->execute([$eventId, $userId]);

        if ($stmt->fetch()) {
            throw new RuntimeException(
                'You are already registered or on the waiting list.'
            );
        }

        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM registrations
             WHERE event_id=? AND status='registered'"
        );

        $stmt->execute([$eventId]);

        $count = (int) $stmt->fetchColumn();

        $status = $count < (int) $event['capacity']
            ? 'registered'
            : 'waitlisted';

        $stmt = $pdo->prepare(
            'INSERT INTO registrations
             (event_id,user_id,status) VALUES (?,?,?)'
        );

        $stmt->execute([$eventId, $userId, $status]);

        $pdo->commit();

        return $status;

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $e;
    }
}