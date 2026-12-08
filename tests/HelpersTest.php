<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../includes/helpers.php';

class HelpersTest extends TestCase
{
    protected function setUp(): void
    {
        $_SESSION = [];
    }

    public function testSetFlash(): void
    {
        set_flash('Registration successful');

        $this->assertSame(
            'Registration successful',
            $_SESSION['flash']
        );
    }

    public function testGetFlash(): void
    {
        set_flash('Welcome');

        $this->assertSame('Welcome', get_flash());
    }

    public function testFlashIsRemovedAfterReading(): void
    {
        set_flash('Success');
        get_flash();

        $this->assertArrayNotHasKey('flash', $_SESSION);
    }

    public function testGetFlashWhenEmpty(): void
    {
        $this->assertNull(get_flash());
    }
    public function testCsrfTokenIsGenerated(): void
{
    $token = csrf_token();

    $this->assertSame(64, strlen($token));
}

public function testCsrfTokenIsStoredInSession(): void
{
    $token = csrf_token();

    $this->assertSame($token, $_SESSION['csrf_token']);
}

public function testCsrfTokenIsReused(): void
{
    $first = csrf_token();
    $second = csrf_token();

    $this->assertSame($first, $second);
}

public function testValidCsrfToken(): void
{
    $_POST['csrf_token'] = csrf_token();

    verify_csrf();

    $this->assertSame(
        $_SESSION['csrf_token'],
        $_POST['csrf_token']
    );

    unset($_POST['csrf_token']);
}
}