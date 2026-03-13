<?php
require_once __DIR__ . '/../src/config.php';
require_once __DIR__ . '/../src/utils.php';
require_once __DIR__ . '/../src/db.php';

$user = currentUser();

$success = null;
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isLoggedIn()) {
        redirect('login.php');
    }
    if (!checkCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid CSRF token.';
    }
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    if ($title === '' || $description === '') {
        $errors[] = 'Please fill in both title and description.';
    }
    if (empty($errors)) {
        $pdo = getPDO();
        $stmt = $pdo->prepare('INSERT INTO reports (user_id,title,description) VALUES (?, ?, ?)');
        $stmt->execute([$user['id'], $title, $description]);
        $success = 'Report submitted successfully.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Issue - AquaWatch</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>
<div class="container" style="padding:40px 0; max-width:600px;">
    <h2>Report a water supply problem</h2>
    <?php if ($success): ?>
        <div class="alert" style="color:#155724; background:#d4edda; padding:12px; margin:12px 0; border-radius:4px;">
            <?= e($success) ?>
        </div>
    <?php endif; ?>
    <?php if ($errors): ?>
        <div class="alert" style="color:#a94442; background:#f2dede; padding:12px; margin:12px 0; border-radius:4px;">
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?= e($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <form method="post" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e(generateCsrfToken()) ?>">
        <div style="margin-bottom:16px;">
            <label for="title">Title</label><br>
            <input type="text" id="title" name="title" required style="width:100%; padding:8px;" value="<?= e($_POST['title'] ?? '') ?>">
        </div>
        <div style="margin-bottom:16px;">
            <label for="description">Description</label><br>
            <textarea id="description" name="description" required style="width:100%; padding:8px;" rows="6"><?= e($_POST['description'] ?? '') ?></textarea>
        </div>
        <button type="submit" class="btn">Submit</button>
    </form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
<script src="assets/script.js"></script>
</body>
</html>