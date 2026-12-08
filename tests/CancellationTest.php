<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../includes/cancellation.php';

class CancellationTest extends TestCase
{
    private PDO $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
    }

    private function statement($result): PDOStatement
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->method('execute')->willReturn(true);
        $stmt->method('fetch')->willReturn($result);

        return $stmt;
    }

    public function testCancelRegistration(): void
    {
        $this->pdo->method('prepare')
            ->willReturnOnConsecutiveCalls(
                $this->statement(['id' => 1]),
                $this->statement(['id' => 10]),
                $this->statement(false),
                $this->statement(false)
            );

        $this->pdo->expects($this->once())
            ->method('commit')->willReturn(true);

        $this->assertTrue(
            cancel_registration($this->pdo, 1, 1)
        );
    }

    public function testPromoteWaitingList(): void
    {
        $promote = $this->createMock(PDOStatement::class);

        $promote->expects($this->once())
            ->method('execute')
            ->with([20])
            ->willReturn(true);

        $this->pdo->method('prepare')
            ->willReturnOnConsecutiveCalls(
                $this->statement(['id' => 1]),
                $this->statement(['id' => 10]),
                $this->statement(false),
                $this->statement(['id' => 20]),
                $promote
            );

        $this->pdo->expects($this->once())
            ->method('commit')->willReturn(true);

        $this->assertTrue(
            cancel_registration($this->pdo, 1, 1)
        );
    }

    public function testCancelWithoutWaitingList(): void
    {
        $this->pdo->expects($this->exactly(4))
            ->method('prepare')
            ->willReturnOnConsecutiveCalls(
                $this->statement(['id' => 1]),
                $this->statement(['id' => 10]),
                $this->statement(false),
                $this->statement(false)
            );

        $this->pdo->expects($this->once())
            ->method('commit')->willReturn(true);

        $this->assertTrue(
            cancel_registration($this->pdo, 1, 1)
        );
    }

    public function testNotRegistered(): void
    {
        $this->pdo->method('prepare')
            ->willReturnOnConsecutiveCalls(
                $this->statement(['id' => 1]),
                $this->statement(false)
            );

        $this->pdo->expects($this->once())
            ->method('rollBack')->willReturn(true);

        $this->assertFalse(
            cancel_registration($this->pdo, 1, 1)
        );
    }

    public function testInvalidEvent(): void
    {
        $this->pdo->method('prepare')
            ->willReturn($this->statement(false));

        $this->pdo->expects($this->once())
            ->method('rollBack')->willReturn(true);

        $this->assertFalse(
            cancel_registration($this->pdo, 999, 1)
        );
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

        cancel_registration($this->pdo, 1, 1);
    }
}