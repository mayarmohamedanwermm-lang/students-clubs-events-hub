<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../includes/registration.php';

class RegistrationTest extends TestCase
{
    private PDO $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
    }

    private function prepareRegistration(
        int $capacity,
        int $count,
        bool $duplicate = false
    ): void {
        $event = $this->createMock(PDOStatement::class);
        $event->method('execute')->willReturn(true);
        $event->method('fetch')->willReturn([
            'id' => 1,
            'capacity' => $capacity
        ]);

        $existing = $this->createMock(PDOStatement::class);
        $existing->method('execute')->willReturn(true);
        $existing->method('fetch')->willReturn(
            $duplicate ? ['id' => 1] : false
        );

        $registered = $this->createMock(PDOStatement::class);
        $registered->method('execute')->willReturn(true);
        $registered->method('fetchColumn')->willReturn($count);

        $insert = $this->createMock(PDOStatement::class);
        $insert->method('execute')->willReturn(true);

        $this->pdo->method('prepare')
            ->willReturnOnConsecutiveCalls(
                $event,
                $existing,
                $registered,
                $insert
            );
    }

    public function testAvailableSeats(): void
    {
        $this->prepareRegistration(10, 2);

        $this->pdo->expects($this->once())
            ->method('commit')->willReturn(true);

        $result = register_for_event($this->pdo, 1, 1);

        $this->assertSame('registered', $result);
    }

    public function testFullEvent(): void
    {
        $this->prepareRegistration(10, 10);

        $this->pdo->expects($this->once())
            ->method('commit')->willReturn(true);

        $result = register_for_event($this->pdo, 1, 2);

        $this->assertSame('waitlisted', $result);
    }

    public function testDuplicateRegistration(): void
    {
        $this->prepareRegistration(10, 2, true);

        $this->pdo->method('inTransaction')
            ->willReturn(true);

        $this->pdo->expects($this->once())
            ->method('rollBack')->willReturn(true);

        $this->expectException(RuntimeException::class);

        $this->expectExceptionMessage(
            'You are already registered or on the waiting list.'
        );

        register_for_event($this->pdo, 1, 1);
    }

    public function testEventNotFound(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->method('fetch')->willReturn(false);

        $this->pdo->method('prepare')->willReturn($stmt);

        $this->pdo->method('inTransaction')
            ->willReturn(true);

        $this->pdo->expects($this->once())
            ->method('rollBack')->willReturn(true);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Event not found.');

        register_for_event($this->pdo, 999, 1);
    }

    public function testDatabaseError(): void
    {
        $this->pdo->method('prepare')
            ->willThrowException(
                new PDOException('Database error')
            );

        $this->pdo->method('inTransaction')
            ->willReturn(true);

        $this->pdo->expects($this->once())
            ->method('rollBack')->willReturn(true);

        $this->expectException(PDOException::class);

        register_for_event($this->pdo, 1, 1);
    }
}