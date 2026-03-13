<?php
require_once __DIR__ . '/../src/config.php';
require_once __DIR__ . '/../src/utils.php';
require_once __DIR__ . '/../src/db.php';

$status = null;
$report = null;
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['report_id'] ?? 0);
    if ($id <= 0) {
        $errors[] = 'Invalid report ID.';
    } else {
        $pdo = getPDO();
        $stmt = $pdo->prepare('SELECT r.*, u.username FROM reports r JOIN users u ON r.user_id = u.id WHERE r.id = ?');
        $stmt->execute([$id]);
        $report = $stmt->fetch();
        if (!$report) {
            $errors[] = 'Report not found.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Progress - AquaWatch</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>
<div class="container" style="padding:40px 0; max-width:600px;">
    <h2>Track your report</h2>
    <?php if ($errors): ?>
        <div class="alert" style="color:#a94442; background:#f2dede; padding:12px; margin:12px 0; border-radius:4px;">
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?= e($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <form method="post" style="margin-bottom:24px;">
        <label for="report_id">Report ID</label><br>
        <input type="number" id="report_id" name="report_id" required style="width:100%; padding:8px;" value="<?= e($_POST['report_id'] ?? '') ?>">
        <button type="submit" class="btn" style="margin-top:12px;">Lookup</button>
    </form>

    <?php if ($report): ?>
        <div style="background:#f8fafc; padding:20px; border:1px solid #eef4f9; border-radius:8px;">
            <h3><?= e($report['title']) ?></h3>
            <p><?= nl2br(e($report['description'])) ?></p>
            <p>Status: <strong><?= e($report['status']) ?></strong></p>
            <p>Submitted by: <?= e($report['username']) ?> at <?= e($report['created_at']) ?></p>
        </div>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
<script src="assets/script.js"></script>
</body>
</html>