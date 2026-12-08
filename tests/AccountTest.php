<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../includes/account.php';

class AccountTest extends TestCase
{
    private PDO $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
    }

    private function mockInsert(): PDOStatement
    {
        $check = $this->createMock(PDOStatement::class);
        $check->method('execute')->willReturn(true);
        $check->method('fetch')->willReturn(false);

        $insert = $this->createMock(PDOStatement::class);

        $this->pdo->method('prepare')
            ->willReturnOnConsecutiveCalls(
                $check,
                $insert
            );

        return $insert;
    }

    public function testSuccessfulAccountCreation(): void
    {
        $insert = $this->mockInsert();

        $insert->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $this->assertSame([], create_account(
            $this->pdo,
            'Test Student',
            'student@example.com',
            'Test1234'
        ));
    }

    public function testEmptyName(): void
    {
        $this->pdo->expects($this->never())
            ->method('prepare');

        $errors = create_account(
            $this->pdo,
            '',
            'student@example.com',
            'Test1234'
        );

        $this->assertContains(
            'Name is required.',
            $errors
        );
    }

    public function testInvalidEmail(): void
    {
        $errors = create_account(
            $this->pdo,
            'Test Student',
            'invalid-email',
            'Test1234'
        );

        $this->assertContains(
            'Enter a valid email.',
            $errors
        );
    }

    public function testShortPassword(): void
    {
        $errors = create_account(
            $this->pdo,
            'Test Student',
            'student@example.com',
            '123'
        );

        $this->assertContains(
            'Password must be at least 8 characters.',
            $errors
        );
    }

    public function testDuplicateEmail(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->method('execute')->willReturn(true);
        $stmt->method('fetch')->willReturn(['id' => 1]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->willReturn($stmt);

        $errors = create_account(
            $this->pdo,
            'Test Student',
            'student@example.com',
            'Test1234'
        );

        $this->assertContains(
            'This email is already registered.',
            $errors
        );
    }

    public function testEmailNormalization(): void
    {
        $insert = $this->mockInsert();

        $insert->expects($this->once())
            ->method('execute')
            ->with($this->callback(
                function ($data) {
                    return $data[1] ===
                        'student@example.com';
                }
            ))
            ->willReturn(true);

        $this->assertSame([], create_account(
            $this->pdo,
            'Test Student',
            ' STUDENT@EXAMPLE.COM ',
            'Test1234'
        ));
    }

    public function testPasswordHashing(): void
    {
        $insert = $this->mockInsert();

        $insert->expects($this->once())
            ->method('execute')
            ->with($this->callback(
                function ($data) {
                    return $data[2] !== 'Test1234'
                        && password_verify(
                            'Test1234',
                            $data[2]
                        );
                }
            ))
            ->willReturn(true);

        $this->assertSame([], create_account(
            $this->pdo,
            'Test Student',
            'student@example.com',
            'Test1234'
        ));
    }

    public function testStudentRole(): void
    {
        $insert = $this->mockInsert();

        $insert->expects($this->once())
            ->method('execute')
            ->with($this->callback(
                function ($data) {
                    return $data[3] === 'student';
                }
            ))
            ->willReturn(true);

        $this->assertSame([], create_account(
            $this->pdo,
            'Test Student',
            'student@example.com',
            'Test1234'
        ));
    }

    public function testDatabaseError(): void
    {
        $this->pdo->method('prepare')
            ->willThrowException(
                new PDOException('Database error')
            );

        $this->expectException(PDOException::class);

        create_account(
            $this->pdo,
            'Test Student',
            'student@example.com',
            'Test1234'
        );
    }
}