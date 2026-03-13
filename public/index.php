<?php
require_once __DIR__ . '/../src/config.php'; // starts session etc.
require_once __DIR__ . '/../src/utils.php';
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AquaWatch • professional water portal</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<!-- HERO with background image (blue overlay) -->
<section class="hero">
    <div class="container">
        <h2>Report Water Supply Problems Easily</h2>
        <p>Help us improve water services in your area — professional, fast, transparent.</p>
        <a href="report.php" class="btn">Report Now</a>
        <?php if (!$user): ?>
            <a href="login.php" class="btn">Login</a>
        <?php endif; ?>
    </div>
</section>

<!-- 9 SECTIONS (grid 3x3) with rich images & descriptive content, no emojis -->
<div class="container">
    <h2 class="sections-title"><strong>Water management</strong> — 9 focus areas</h2>

    <div class="grid-9">

        <!-- section 1: leak detection -->
        <div class="card">
            <div class="card-img" style="background-image: url('https://images.unsplash.com/photo-1584622650111-993a426fbf0a?q=80&w=2070&auto=format&fit=crop'); background-size: cover; background-position: center;"></div>
            <div class="card-content">
                <h3>Leak detection</h3>
                <p>Advanced acoustic sensors identify underground leaks before they become critical. Reduced water loss by 28% in pilot zones.</p>
                <div class="card-meta"><span class="badge">12 active</span> <span>updated 2h ago</span></div>
            </div>
        </div>

        <!-- section 2: pressure monitoring -->
        <div class="card">
            <div class="card-img" style="background-image: url('https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?q=80&w=2070&auto=format&fit=crop'); background-size: cover; background-position: center;"></div>
            <div class="card-content">
                <h3>Pressure monitoring</h3>
                <p>Real-time pressure data across 42 districts ensures stable supply and early warning of pipe bursts.</p>
                <div class="card-meta"><span class="badge">stable</span> <span>4 zones</span></div>
            </div>
        </div>

        <!-- section 3: quality testing -->
        <div class="card">
            <div class="card-img" style="background-image: url('https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?q=80&w=2070&auto=format&fit=crop           '); background-size: cover; background-position: center;"></div>
            <div class="card-content">
                <h3>Quality testing</h3>
                <p>Routine lab analysis and online sensors check turbidity, chlorine, pH — results published daily.</p>
                <div class="card-meta"><span class="badge">passed</span> <span>21 stations</span></div>
            </div>
        </div>

        <!-- section 4: wastewater infrastructure -->
        <div class="card">
            <div class="card-img" style="background-image: url('https://images.unsplash.com/photo-1606761568499-6d2451b23c66?q=80&w=2074&auto=format&fit=crop'); background-size: cover; background-position: center;"></div>
            <div class="card-content">
                <h3>Wastewater treatment</h3>
                <p>Modernisation of three main plants to reduce overflow and protect local water bodies.</p>
                <div class="card-meta"><span class="badge">progress 70%</span> <span>Q4 2025</span></div>
            </div>
        </div>

        <!-- section 5: reservoir levels -->
        <div class="card">
            <div class="card-img" style="background-image: url('https://images.unsplash.com/photo-1564419320461-6870880221ad?q=80&w=2070&auto=format&fit=crop');"></div>
            <div class="card-content">
                <h3>Reservoir storage</h3>
                <p>Daily satellite & drone imaging track water volume in 14 reservoirs. current capacity: 73%.</p>
                <div class="card-meta"><span class="badge">above average</span> <span>+2.1%</span></div>
            </div>
        </div>

        <!-- section 6: customer reported issues -->
        <div class="card">
            <div class="card-img" style="background-image: url('https://images.unsplash.com/photo-1463130456064-77fda7f96d6b?q=80&w=2070&auto=format&fit=crop'); background-size: cover; background-position: center;"></div>
            <div class="card-content">
                <h3>Citizen reports</h3>
                <p>Over 1,400 requests resolved this month. Average response time 4.2 hours for urgent cases.</p>
                <div class="card-meta"><span class="badge">open 62</span> <span>resolved 98%</span></div>
            </div>
        </div>

        <!-- section 7: smart metering roll-out -->
        <div class="card">
            <div class="card-img" style="background-image: url('https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?q=80&w=2070&auto=format&fit=crop');"></div>
            <div class="card-content">
                <h3>Smart metering</h3>
                <p>New IoT meters help households track usage and detect anomalies — 8,500 units installed.</p>
                <div class="card-meta"><span class="badge">phase 3</span> <span>24k by dec</span></div>
            </div>
        </div>

        <!-- section 8: drought contingency -->
        <div class="card">
            <div class="card-img" style="background-image: url('https://images.unsplash.com/photo-1463130456064-77fda7f96d6b?q=80&w=2070&auto=format&fit=crop'); background-size: cover; background-position: center;"></div>
            <div class="card-content">
                <h3>Drought planning</h3>
                <p>Interagency taskforce updating contingency protocols based on long-term climate models.</p>
                <div class="card-meta"><span class="badge">advisory</span> <span>6 counties</span></div>
            </div>
        </div>

        <!-- section 9: infrastructure renewal -->
        <div class="card">
            <div class="card-img" style="background-image: url('https://images.unsplash.com/photo-1544724569-5f546fd6f2b5?q=80&w=2071&auto=format&fit=crop'); background-size: cover; background-position: center;"></div>
            <div class="card-content">
                <h3>Pipe renewal</h3>
                <p>Replacing 12km of aged cast-iron mains with ductile iron. project ends May 2025.</p>
                <div class="card-meta"><span class="badge">52% complete</span> <span>on track</span></div>
            </div>
        </div>
    </div>
</div>

<!-- black stats bar (black/white/blue accent) -->
<section class="stats-bar">
    <div class="container stats-flex">
        <div class="stat-item">43.6M <span>gallons saved (year)</span></div>
        <div class="stat-item">187 <span>active field reports</span></div>
        <div class="stat-item">99.2% <span>quality compliance</span></div>
        <div class="stat-item">24/7 <span>monitoring</span></div>
    </div>
</section>

<!-- additional content: about / contact (still part of 9 sections? we already have 9 above – these are supplementary, but to keep design clean we add a callout) -->
<div class="container" style="margin: 40px auto 20px;">
    <div style="background-color: var(--light-blue-bg); border-left: 8px solid var(--deep-blue); padding: 28px 40px; border-radius: 20px;">
        <h3 style="color: var(--deep-blue); font-size: 2rem; font-weight: 400; margin-bottom: 8px;">Integrated water management platform</h3>
        <p style="font-size: 1.2rem; color: #1e2b38;">Real-time analytics, community reporting, and infrastructure insights — all in one professional hub.</p>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

<script src="assets/script.js"></script>
</body>
</html>       