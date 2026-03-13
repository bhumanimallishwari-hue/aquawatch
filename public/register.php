<?php
require_once __DIR__ . '/../src/config.php';
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/utils.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!checkCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = "Invalid request.";
    }

    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($username === '' || $email === '' || $password === '') {
        $errors[] = "All fields are required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }

    if ($password !== $confirm) {
        $errors[] = "Passwords do not match.";
    }

    if (empty($errors)) {

        if (registerUser($username, $email, $password)) {

            loginUser($email, $password);

            redirect('dashboard.php');

        } else {

            $errors[] = "Username or Email already exists.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - AquaWatch</title>
<link rel="stylesheet" href="assets/style.css">
</head>

<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<div class="container" style="max-width:600px;padding:40px 0;">

<h2>Create an account</h2>

<?php if (!empty($errors)): ?>
<div style="background:#f8d7da;color:#842029;padding:12px;border-radius:6px;margin-bottom:20px;">
<ul>
<?php foreach ($errors as $error): ?>
<li><?= e($error) ?></li>
<?php endforeach; ?>
</ul>
</div>
<?php endif; ?>

<form method="post">

<input type="hidden" name="csrf_token" value="<?= e(generateCsrfToken()) ?>">

<div style="margin-bottom:16px;">
<label>Username</label>
<input type="text" name="username" required style="width:100%;padding:8px;"
value="<?= e($_POST['username'] ?? '') ?>">
</div>

<div style="margin-bottom:16px;">
<label>Email</label>
<input type="email" name="email" required style="width:100%;padding:8px;"
value="<?= e($_POST['email'] ?? '') ?>">
</div>

<div style="margin-bottom:16px;">
<label>Password</label>
<input type="password" name="password" required style="width:100%;padding:8px;">
</div>

<div style="margin-bottom:16px;">
<label>Confirm Password</label>
<input type="password" name="confirm_password" required style="width:100%;padding:8px;">
</div>

<button type="submit" class="btn">Register</button>

</form>

</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

</body>
</html>