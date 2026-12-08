<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/account.php';

if (current_user()) {
    redirect('dashboard.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    try {
        $errors = create_account(
            $pdo,
            $name,
            $email,
            $password
        );

        if (!$errors) {
            set_flash('Account created. Please log in.');
            redirect('login.php');
        }

    } catch (Throwable $e) {
        $errors[] = 'Could not create account. Please try again.';
    }
}

$pageTitle = 'Create account';
require __DIR__ . '/../includes/header.php';
?>

<section class="form-wrap">
    <form class="form-card" method="post">

        <h1>Create your account</h1>

        <p class="muted">
            Join your campus community.
        </p>

        <?php foreach ($errors as $error): ?>
            <p class="error"><?= e($error) ?></p>
        <?php endforeach; ?>

        <input type="hidden" name="csrf_token"
               value="<?= e(csrf_token()) ?>">

        <label>
            Full name
            <input name="name" required
                   value="<?= e($_POST['name'] ?? '') ?>">
        </label>

        <label>
            University email
            <input type="email" name="email" required
                   value="<?= e($_POST['email'] ?? '') ?>">
        </label>

        <label>
            Password
            <input type="password" name="password"
                   minlength="8" required>
        </label>

        <button class="button full">
            Create account
        </button>

        <p class="muted">
            Already registered?
            <a href="login.php">Log in</a>
        </p>

    </form>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
