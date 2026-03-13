<?php
// dashboard.php - Working version
session_start();

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];

// Dashboard data
$totalIssues = 247;
$pendingIssues = 42;
$solvedIssues = 189;
$usersRegistered = 1832;

$recentIssues = [
    ['id' => 'INC-4283', 'location' => 'building A, floor 3', 'status' => 'solved', 'date' => '2026-02-15'],
    ['id' => 'INC-4721', 'location' => 'data center · row 7', 'status' => 'solved', 'date' => '2026-02-24'],
    ['id' => 'INC-5013', 'location' => 'south wing kitchen', 'status' => 'solved', 'date' => '2026-03-03'],
    ['id' => 'INC-5510', 'location' => 'parking gate', 'status' => 'pending', 'date' => '2026-03-10'],
    ['id' => 'INC-5612', 'location' => 'network closet', 'status' => 'pending', 'date' => '2026-03-11'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AquaWatch • dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #0b1120;
            color: white;
        }
        .dashboard-container {
            max-width: 1400px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .welcome-bar {
            background: rgba(18,28,45,0.7);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(59,130,246,0.3);
            border-radius: 3rem;
            padding: 1.5rem 2.5rem;
            margin-bottom: 3rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
            margin-bottom: 3rem;
        }
        .kpi-card {
            background: rgba(255,255,255,0.03);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(59,130,246,0.25);
            border-radius: 2.5rem;
            padding: 2rem 1.8rem;
        }
        .kpi-label {
            color: #b0d0ff;
            font-size: 0.9rem;
            text-transform: uppercase;
            margin-bottom: 1rem;
        }
        .kpi-value {
            color: white;
            font-size: 3.2rem;
            font-weight: 450;
            line-height: 1;
        }
        .kpi-trend {
            color: #9bbaff;
            margin-top: 1rem;
            font-size: 0.9rem;
            border-top: 1px solid #3b82f640;
            padding-top: 1rem;
        }
        .dashboard-grid-2 {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
            margin-bottom: 2.5rem;
        }
        .panel {
            background: rgba(20,30,50,0.5);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(59,130,246,0.2);
            border-radius: 2.5rem;
            padding: 2rem;
        }
        .panel h3 {
            color: white;
            font-size: 1.4rem;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid #3b82f640;
            padding-bottom: 0.8rem;
        }
        .issue-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.8rem 0;
            border-bottom: 1px dashed #3b82f630;
        }
        .badge-solved {
            background: rgba(34,197,94,0.2);
            color: #86efac;
            padding: 0.2rem 1rem;
            border-radius: 60px;
            font-size: 0.8rem;
            border: 1px solid #22c55e;
        }
        .badge-pending {
            background: rgba(234,179,8,0.2);
            color: #fde047;
            padding: 0.2rem 1rem;
            border-radius: 60px;
            font-size: 0.8rem;
            border: 1px solid #eab308;
        }
        .stat-row {
            display: flex;
            justify-content: space-between;
            color: #cbd5e1;
            margin-bottom: 1rem;
        }
        .stat-row span:last-child {
            color: white;
            font-weight: 500;
        }
        .quick-actions {
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
        }
        .action-link {
            color: #b0d0ff;
            border-bottom: 1px dotted #3b82f6;
            padding-bottom: 0.2rem;
            text-decoration: none;
            width: fit-content;
        }
        .logout-btn {
            background: transparent;
            border: 1px solid #3b82f6;
            color: white;
            padding: 0.6rem 1.8rem;
            border-radius: 60px;
            text-decoration: none;
            font-size: 0.9rem;
            display: inline-block;
        }
        .logout-btn:hover {
            background: #3b82f6;
        }
        .btn-primary {
            background: #3b82f6;
        }
        .footer-stats {
            margin-top: 2rem;
            background: rgba(0,30,70,0.5);
            backdrop-filter: blur(10px);
            border-radius: 4rem;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            color: #9bbaff;
            border: 1px solid #3b82f640;
        }
        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            margin-top: 2rem;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Welcome Bar -->
        <div class="welcome-bar">
            <div>
                <h2 style="color:white; margin:0; font-size:1.8rem;">welcome, <?php echo $user['name']; ?></h2>
                <p style="color:#b0d0ff; margin:0.3rem 0 0;"><?php echo $user['role']; ?> · logged in</p>
            </div>
            <div style="display:flex; gap:1rem;">
                <a href="report.php" class="logout-btn btn-primary">+ new report</a>
                <a href="logout.php" class="logout-btn">logout</a>
            </div>
        </div>

        <!-- KPI Cards -->
        <div class="kpi-grid">
            <div class="kpi-card">
                <div class="kpi-label">total issues</div>
                <div class="kpi-value"><?php echo $totalIssues; ?></div>
                <div class="kpi-trend">+12% from last month</div>
            </div>
            <div class="kpi-card">
                <div class="kpi-label">pending issues</div>
                <div class="kpi-value"><?php echo $pendingIssues; ?></div>
                <div class="kpi-trend">awaiting assignment</div>
            </div>
            <div class="kpi-card">
                <div class="kpi-label">solved issues</div>
                <div class="kpi-value"><?php echo $solvedIssues; ?></div>
                <div class="kpi-trend">resolved this quarter</div>
            </div>
            <div class="kpi-card">
                <div class="kpi-label">users registered</div>
                <div class="kpi-value"><?php echo $usersRegistered; ?></div>
                <div class="kpi-trend">+48 this week</div>
            </div>
        </div>

        <!-- Main Grid -->
        <div class="dashboard-grid-2">
            <div class="panel">
                <h3>recent issue activity</h3>
                <?php foreach ($recentIssues as $issue): ?>
                <div class="issue-row">
                    <div>
                        <span style="color:#ffffff;"><?php echo $issue['id']; ?></span>
                        <span style="color:#9bbaff; margin-left:0.8rem;"><?php echo $issue['location']; ?></span>
                    </div>
                    <div>
                        <span class="<?php echo $issue['status'] === 'solved' ? 'badge-solved' : 'badge-pending'; ?>">
                            <?php echo $issue['status']; ?>
                        </span>
                        <span style="color:#a0a0b0; margin-left:0.8rem;"><?php echo $issue['date']; ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="panel">
                <h3>user registration</h3>
                <div class="stat-row"><span>new today</span> <span>12</span></div>
                <div class="stat-row"><span>this week</span> <span>48</span></div>
                <div class="stat-row"><span>active accounts</span> <span>1,652</span></div>
                <div class="stat-row"><span>inactive</span> <span>180</span></div>
                
                <h3 style="margin-top:2rem;">quick actions</h3>
                <div class="quick-actions">
                    <a href="#" class="action-link">generate report</a>
                    <a href="#" class="action-link">assign pending issues</a>
                    <a href="#" class="action-link">user management</a>
                </div>
            </div>
        </div>

        <!-- Additional Metrics -->
        <div class="grid-3">
            <div class="panel">
                <h3>by category</h3>
                <div class="stat-row"><span>hardware</span> <span>94</span></div>
                <div class="stat-row"><span>network</span> <span>67</span></div>
                <div class="stat-row"><span>software</span> <span>52</span></div>
            </div>
            <div class="panel">
                <h3>avg resolution</h3>
                <div class="stat-row"><span>critical</span> <span>4.2h</span></div>
                <div class="stat-row"><span>high</span> <span>12.5h</span></div>
                <div class="stat-row"><span>medium</span> <span>2.1d</span></div>
            </div>
            <div class="panel">
                <h3>water quality</h3>
                <div class="stat-row"><span>turbidity</span> <span>0.8 NTU</span></div>
                <div class="stat-row"><span>chlorine</span> <span>1.2 ppm</span></div>
                <div class="stat-row"><span>pH</span> <span>7.3</span></div>
            </div>
        </div>

        <!-- Footer Stats -->
        <div class="footer-stats">
            <span>system health: all services operational</span>
            <span>sla compliance 98%</span>
        </div>
    </div>
</body>
</html>