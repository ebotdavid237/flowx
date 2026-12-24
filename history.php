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

$transactions = [];
$summary = [];

$stmt = $conn->prepare("SELECT * FROM transactions WHERE user_id = ? ORDER BY created_at DESC LIMIT 20");
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $transactions[] = $row;
}

$stmt = $conn->prepare("SELECT transaction_type, COUNT(*) AS total_count, SUM(amount) AS total_amount FROM transactions WHERE user_id = ? GROUP BY transaction_type");
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$summaryResult = $stmt->get_result();
while ($row = $summaryResult->fetch_assoc()) {
    $summary[$row['transaction_type']] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlowX History</title>
    <link rel="stylesheet" href="styles.css">
    <script src="theme.js" defer></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <nav>
        <div class="logo">Flow<span>X</span></div>
        <ul class="nav-links">
            <li><a href="dashboard.php" class="nav-link">Dashboard</a></li>
            <li><a href="transfer.html" class="nav-link">Transfer</a></li>
            <li><a href="bundles.html" class="nav-link">Bundles</a></li>
            <li><a href="airtime.html" class="nav-link">Airtime</a></li>
        </ul>
        <div class="nav-actions">
            <a href="login.php" class="btn-secondary" onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">Logout</a>
            <form id="logoutForm" action="auth.php" method="POST" style="display:none;">
                <input type="hidden" name="action" value="logout">
            </form>
        </div>
    </nav>

    <main class="dashboard-shell">
        <div class="dashboard-header">
            <div class="greeting">
                <h1>Transaction History</h1>
                <p>Review your recent transfers, airtime and bundle activity.</p>
            </div>
            <span class="status-pill">Balance: FCFA <?php echo $balance; ?></span>
        </div>

        <div class="dashboard-grid">
            <section class="panel">
                <h3>Summary</h3>
                <div class="summary-grid">
                    <div class="summary-card">
                        <span class="small">Transfers</span>
                        <span class="value"><?php echo (int)($summary['transfer']['total_count'] ?? 0); ?></span>
                    </div>
                    <div class="summary-card">
                        <span class="small">Bundles</span>
                        <span class="value"><?php echo (int)($summary['bundle']['total_count'] ?? 0); ?></span>
                    </div>
                    <div class="summary-card">
                        <span class="small">Airtime</span>
                        <span class="value"><?php echo (int)($summary['airtime']['total_count'] ?? 0); ?></span>
                    </div>
                </div>
            </section>

            <aside class="panel">
                <h3>Quick links</h3>
                <div class="quick-links">
                    <a class="quick-link" href="transfer.html"><div><strong>New transfer</strong><span>Move funds</span></div><span>→</span></a>
                    <a class="quick-link" href="bundles.html"><div><strong>Buy bundles</strong><span>Internet packages</span></div><span>→</span></a>
                    <a class="quick-link" href="airtime.html"><div><strong>Top up airtime</strong><span>Recharge a number</span></div><span>→</span></a>
                </div>
            </aside>
        </div>

        <section class="panel" style="margin-top:24px;">
            <h3>Recent activity</h3>
            <ul class="transaction-list">
                <?php if (empty($transactions)): ?>
                    <li class="transaction-item">
                        <div class="transaction-meta">
                            <strong>No transactions yet</strong>
                            <span>Your recent activity will appear here.</span>
                        </div>
                    </li>
                <?php else: ?>
                    <?php foreach ($transactions as $txn): ?>
                        <?php
                            $kind = ucfirst($txn['transaction_type']);
                            $amount = number_format((float)$txn['amount'], 2, '.', ',');
                            $direction = $txn['transaction_type'] === 'transfer' ? 'debit' : 'debit';
                        ?>
                        <li class="transaction-item">
                            <div class="transaction-meta">
                                <strong><?php echo htmlspecialchars($kind); ?></strong>
                                <span><?php echo htmlspecialchars($txn['reference_number'] ?? 'N/A'); ?> • <?php echo htmlspecialchars(date('M d, Y', strtotime($txn['created_at']))); ?></span>
                            </div>
                            <span class="transaction-amount <?php echo $direction; ?>">- FCFA <?php echo $amount; ?></span>
                        </li>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ul>
        </section>
    </main>
</body>
</html>
