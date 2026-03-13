<?php
require_once __DIR__ . '/../../src/utils.php';
// ensure session started via config in pages
$user = currentUser();
?>
<header>
    <div class="container header-flex">
        <div class="logo-area">
            <h1><a href="index.php" style="color:white; text-decoration:none;">Aqua<span>Watch</span></a></h1>
        </div>
        <nav>
            <a href="index.php">Home</a>
            <a href="report.php">Report issue</a>
            <a href="track.php">Track progress</a>
            <?php if ($user): ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
