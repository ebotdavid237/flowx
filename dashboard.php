<?php
require 'config.php';
require 'auth.php';

if (!Auth::is_logged_in()) {
    header('Location: login.php');
    exit();
}

$user = Auth::get_user_info();
$balanceQuery = $conn->prepare('SELECT account_balance FROM users WHERE id = ?');
$balanceQuery->bind_param('i', $user['id']);
$balanceQuery->execute();
$balance = number_format((float)($balanceQuery->get_result()->fetch_assoc()['account_balance'] ?? 0), 2, '.', ',');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlowX Dashboard</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="theme.js" defer></script>
</head>
<body>
    <nav>
        <div class="logo">Flow<span>X</span></div>
        <ul class="nav-links">
            <li><a href="http://localhost/My%20Project/dashboard.php" class="nav-link active">Dashboard</a></li>
            <li><a href="transfer.html" class="nav-link">Transfer</a></li>
            <li><a href="bundles.html" class="nav-link">Bundles</a></li>
            <li><a href="airtime.html" class="nav-link">Airtime</a></li>
            <li><a href="support.html" class="nav-link">Support</a></li>
        </ul>
        <div class="nav-actions">
            <a href="http://localhost/My%20Project/login.php" class="btn-secondary" onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">Logout</a>
            <form id="logoutForm" action="http://localhost/My%20Project/auth.php" method="POST" style="display:none;">
                <input type="hidden" name="action" value="logout">
            </form>
        </div>
    </nav>

    <main class="dashboard-shell">
        <div class="dashboard-header">
            <div class="greeting">
                <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username'] ?? 'Customer'); ?>!</h1>
                <p>Your account overview and payment activity is ready.</p>
            </div>
            <span class="status-pill">● Account active</span>
        </div>

        <div class="dashboard-grid">
            <section class="panel balance-panel">
                <div>
                    <span class="label">Available balance</span>
                    <div class="amount">FCFA <?php echo $balance; ?></div>
                </div>
                <div class="balance-actions">
                    <a href="transfer.html" class="btn-primary">Send money</a>
                    <a href="bundles.html" class="btn-secondary" style="background: rgba(255,255,255,0.12); color:white; border-color: rgba(255,255,255,0.4);">Buy bundle</a>
                </div>
            </section>

            <aside class="panel">
                <h3>Quick actions</h3>
                <div class="quick-links">
                    <a class="quick-link" href="transfer.html">
                        <div>
                            <strong>Transfer</strong>
                            <span>Send funds instantly</span>
                        </div>
                        <span>→</span>
                    </a>
                    <a class="quick-link" href="bundles.html">
                        <div>
                            <strong>Bundles</strong>
                            <span>Buy data bundles</span>
                        </div>
                        <span>→</span>
                    </a>
                    <a class="quick-link" href="airtime.html">
                        <div>
                            <strong>Airtime</strong>
                            <span>Top up a number</span>
                        </div>
                        <span>→</span>
                    </a>
                </div>
            </aside>
        </div>

        <div class="dashboard-grid" style="margin-top:24px;">
            <section class="panel">
                <h3>Account summary</h3>
                <div class="summary-grid">
                    <div class="summary-card">
                        <span class="small">Transfers</span>
                        <span class="value">0</span>
                    </div>
                    <div class="summary-card">
                        <span class="small">Bundles</span>
                        <span class="value">0</span>
                    </div>
                    <div class="summary-card">
                        <span class="small">Airtime</span>
                        <span class="value">0</span>
                    </div>
                </div>
                <ul class="transaction-list">
                    <li class="transaction-item">
                        <div class="transaction-meta">
                            <strong>Welcome bonus</strong>
                            <span>Today</span>
                        </div>
                        <span class="transaction-amount credit">+ FCFA 2,000</span>
                    </li>
                    <li class="transaction-item">
                        <div class="transaction-meta">
                            <strong>Profile setup</strong>
                            <span>Today</span>
                        </div>
                        <span class="transaction-amount debit">- FCFA 0</span>
                    </li>
                </ul>
            </section>

            <section class="panel">
                <h3>Security</h3>
                <div class="quick-links">
                    <div class="quick-link">
                        <div>
                            <strong>Verified account</strong>
                            <span>Your identity is active</span>
                        </div>
                        <span>✓</span>
                    </div>
                    <div class="quick-link">
                        <div>
                            <strong>Two-factor ready</strong>
                            <span>Add stronger protection</span>
                        </div>
                        <span>→</span>
                    </div>
                    <div class="quick-link">
                        <div>
                            <strong>Support</strong>
                            <span>Get help fast</span>
                        </div>
                        <span>→</span>
                    </div>
                </div>
            </section>
        </div>
    </main>
</body>
</html>
