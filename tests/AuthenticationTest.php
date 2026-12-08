<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../includes/authentication.php';

class AuthenticationTest extends TestCase
{
    private PDO $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
    }

    private function mockUser(): array
    {
        return [
            'id' => 1,
            'name' => 'Test Student',
            'email' => 'student@example.com',
            'password_hash' => password_hash(
                'Test1234',
                PASSWORD_DEFAULT
            ),
            'role' => 'student'
        ];
    }

    private function mockDatabase($result): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->method('execute')->willReturn(true);
        $stmt->method('fetch')->willReturn($result);

        $this->pdo->method('prepare')->willReturn($stmt);
    }

    public function testCorrectLogin(): void
    {
        $this->mockDatabase($this->mockUser());

        $user = authenticate_user(
            $this->pdo,
            'student@example.com',
            'Test1234'
        );

        $this->assertNotNull($user);
        $this->assertSame(1, $user['id']);
    }

    public function testIncorrectPassword(): void
    {
        $this->mockDatabase($this->mockUser());

        $this->assertNull(
            authenticate_user(
                $this->pdo,
                'student@example.com',
                'wrongpassword'
            )
        );
    }

    public function testUserNotFound(): void
    {
        $this->mockDatabase(false);

        $this->assertNull(
            authenticate_user(
                $this->pdo,
                'unknown@example.com',
                'Test1234'
            )
        );
    }

    public function testEmptyEmail(): void
    {
        $this->pdo->expects($this->never())
            ->method('prepare');

        $this->assertNull(
            authenticate_user($this->pdo, '', 'Test1234')
        );
    }

    public function testEmptyPassword(): void
    {
        $this->pdo->expects($this->never())
            ->method('prepare');

        $this->assertNull(
            authenticate_user(
                $this->pdo,
                'student@example.com',
                ''
            )
        );
    }

    public function testEmailNormalization(): void
    {
        $stmt = $this->createMock(PDOStatement::class);

        $stmt->expects($this->once())
            ->method('execute')
            ->with(['student@example.com'])
            ->willReturn(true);

        $stmt->method('fetch')
            ->willReturn($this->mockUser());

        $this->pdo->method('prepare')
            ->willReturn($stmt);

        $this->assertNotNull(
            authenticate_user(
                $this->pdo,
                ' STUDENT@EXAMPLE.COM ',
                'Test1234'
            )
        );
    }

    public function testPasswordHashProtection(): void
    {
        $this->mockDatabase($this->mockUser());

        $user = authenticate_user(
            $this->pdo,
            'student@example.com',
            'Test1234'
        );

        $this->assertNotNull($user);
        $this->assertArrayNotHasKey(
            'password_hash',
            $user
        );
    }

    public function testDatabaseError(): void
    {
        $this->pdo->method('prepare')
            ->willThrowException(
                new PDOException('Database error')
            );

        $this->expectException(PDOException::class);

        authenticate_user(
            $this->pdo,
            'student@example.com',
            'Test1234'
        );
    }
}