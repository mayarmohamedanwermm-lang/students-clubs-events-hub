<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/authentication.php';

if (current_user()) {
    redirect('dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    try {
        $user = authenticate_user(
            $pdo,
            $email,
            $password
        );

        if ($user) {
            session_regenerate_id(true);
            $_SESSION['user'] = $user;

            redirect('dashboard.php');
        }

        $error = 'Email or password is incorrect.';

    } catch (Throwable $e) {
        $error = 'Could not log in. Please try again.';
    }
}

$pageTitle = 'Login';
require __DIR__ . '/../includes/header.php';
?>

<section class="form-wrap">
    <form class="form-card" method="post">

        <h1>Welcome back</h1>

        <p class="muted">
            Log in to continue to CampusConnect.
        </p>

        <?php if ($error): ?>
            <p class="error"><?= e($error) ?></p>
        <?php endif; ?>

        <input type="hidden" name="csrf_token"
               value="<?= e(csrf_token()) ?>">

        <label>
            Email
            <input type="email" name="email" required>
        </label>

        <label>
            Password
            <input type="password" name="password" required>
        </label>

        <button class="button full">Log in</button>

        <p class="muted">
            New here?
            <a href="register.php">Create an account</a>
        </p>

    </form>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>