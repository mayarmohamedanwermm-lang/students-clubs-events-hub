<?php
require_once __DIR__ . '/../config/bootstrap.php';
if (current_user()) redirect('dashboard.php');
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    if ($name === '') $errors[] = 'Name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email.';
    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) $errors[] = 'This email is already registered.';
        else {
            $stmt = $pdo->prepare('INSERT INTO users (name,email,password_hash,role) VALUES (?,?,?,?)');
            $stmt->execute([$name,$email,password_hash($password, PASSWORD_DEFAULT),'student']);
            set_flash('Account created. Please log in.');
            redirect('login.php');
        }
    }
}
$pageTitle = 'Create account';
require __DIR__ . '/../includes/header.php';
?>
<section class="form-wrap"><form class="form-card" method="post">
<h1>Create your account</h1><p class="muted">Join your campus community.</p>
<?php foreach ($errors as $error): ?><p class="error"><?= e($error) ?></p><?php endforeach; ?>
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Full name<input name="name" required value="<?= e($_POST['name'] ?? '') ?>"></label>
<label>University email<input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></label>
<label>Password<input type="password" name="password" minlength="8" required></label>
<button class="button full">Create account</button>
<p class="muted">Already registered? <a href="login.php">Log in</a></p>
</form></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
