<?php
require_once __DIR__ . '/../src/config.php';
require_once __DIR__ . '/../src/utils.php';
require_once __DIR__ . '/../src/db.php';

// fetch last 20 resolved reports
$pdo = getPDO();
$stmt = $pdo->query("SELECT r.id, r.title, r.updated_at, u.username FROM reports r JOIN users u ON r.user_id = u.id WHERE r.status='resolved' ORDER BY r.updated_at DESC LIMIT 20");
$reports = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solved Issues - AquaWatch</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>
<div class="container" style="padding:40px 0;">
    <h2>Resolved reports</h2>
    <?php if ($reports): ?>
        <ul style="list-style:none; padding:0;">
            <?php foreach ($reports as $r): ?>
                <li style="margin-bottom:16px;">
                    <strong>##<?= e($r['id']) ?> <?= e($r['title']) ?></strong><br>
                    updated <?= e($r['updated_at']) ?> by <?= e($r['username']) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>No resolved reports yet.</p>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
<script src="assets/script.js"></script>
</body>
</html>