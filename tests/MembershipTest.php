<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../includes/membership.php';

class MembershipTest extends TestCase
{
    private PDO $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
    }

    public function testJoinClub(): void
    {
        $check = $this->createMock(PDOStatement::class);
        $check->method('execute')->willReturn(true);
        $check->method('fetch')->willReturn(false);

        $insert = $this->createMock(PDOStatement::class);
        $insert->expects($this->once())
            ->method('execute')
            ->with([1, 2])
            ->willReturn(true);

        $this->pdo->method('prepare')
            ->willReturnOnConsecutiveCalls(
                $check,
                $insert
            );

        $this->assertSame(
            'joined',
            toggle_membership($this->pdo, 1, 2)
        );
    }

    public function testLeaveClub(): void
    {
        $check = $this->createMock(PDOStatement::class);
        $check->method('execute')->willReturn(true);
        $check->method('fetch')->willReturn(['id' => 1]);

        $delete = $this->createMock(PDOStatement::class);
        $delete->expects($this->once())
            ->method('execute')
            ->with([1, 2])
            ->willReturn(true);

        $this->pdo->method('prepare')
            ->willReturnOnConsecutiveCalls(
                $check,
                $delete
            );

        $this->assertSame(
            'left',
            toggle_membership($this->pdo, 1, 2)
        );
    }

    public function testDatabaseError(): void
    {
        $this->pdo->method('prepare')
            ->willThrowException(
                new PDOException('Database error')
            );

        $this->expectException(PDOException::class);

        toggle_membership($this->pdo, 1, 2);
    }
}