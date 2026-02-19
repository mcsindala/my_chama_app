<?php
require_once __DIR__ . "/../../../core/bootstrap.php";

$adminInfo = $_SESSION["user"]["first_name"];


//get total members from the database
$stmt = $conn->prepare(
    "SELECT COUNT(*) AS total_members 
            FROM users WHERE status = 'active' AND role = 'member'"
);
$stmt->execute();
// $result = $stmt->fetch();
// $totalMembers = $result['total_members'] ?? 0;
$totalMembers = $stmt->fetch(PDO::FETCH_ASSOC)['total_members'] ?? 0;

// Evaluate the expected total amount for each month
$monthlyContribution = 5000;
$expectedMonthlyTotal = $monthlyContribution * $totalMembers;

//Get the total contributions made so far
$stmt = $conn->prepare("SELECT SUM(amount) AS total FROM contributions");
$stmt->execute();
$totalContributions = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

//Get the total collected amount for the current month
$stmt = $conn->prepare(
    "SELECT SUM(amount) AS total_amount FROM transactions
                WHERE type = 'contribution'
                AND direction = 'in'
                AND status = 'completed'
                AND MONTH(created_at) = MONTH(CURDATE())
                AND YEAR(created_at) = YEAR(CURDATE());"
);

$stmt->execute();
$totalMonthlyCollection = $stmt->fetch(PDO::FETCH_ASSOC)['total_amount'] ?? 0;

//CALCULATE THE % COLLECTION
$collectionPercentage = 0;

if ($expectedMonthlyTotal > 0) {
    $collectionPercentage = round(($totalMonthlyCollection / $expectedMonthlyTotal), 2) * 100;
}

//HOW MANY DAYS B4 ENDMONTH
$today = new DateTime();
$lastDay = new DateTime('last day of this month');

$daysRemaining = $today->diff($lastDay)->days;


//FILL OUT RECENT TRANSACTIONS MADE
$recentStmt = $conn->prepare("SELECT 
                                t.type,
                                t.amount,
                                t.direction,
                                t.status,
                                t.description,
                                t.created_at,
                                u.first_name,
                                u.last_name
                            FROM transactions t
                            JOIN users u ON t.user_id = u.id
                            ORDER BY t.created_at DESC
                            LIMIT 5
                        ");
$recentStmt->execute();

$recentTransactions = $recentStmt->fetchAll(PDO::FETCH_ASSOC);



require_once BASE_PATH . "/app/views/layouts/sidebar/admin_sidebar/index.php";

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/app/views/layouts/sidebar/sidebar.css">
    <script defer src="<?= BASE_URL ?>/app/views/layouts/sidebar/sidebar.js"></script>
    <link rel="stylesheet" href="style.css">
    <script defer src="script.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>

<body>


    <div class="dashboard-section">

        <div class="top-heading">
            <h1>Dashboard Overview</h1>
            <p>Hello <?= ucfirst($adminInfo) ?>. Welcome back! Here's what's happening with your Chama.</p>
        </div>

        <div class="overview-1">
            <div class="summary">
                <div class="text">
                    <p>Total Members</p>
                    <h1><?= $totalMembers ?></h1>
                </div>
                <div class="icon">
                    <img src="<?= BASE_URL ?>/app/views/admin/dashboard/images/group.png">
                </div>
            </div>

            <div class="summary">
                <div class="text">
                    <p>Total Contributions</p>
                    <h1>Ksh <?= number_format($totalContributions) ?></h1>
                </div>
                <div class="icon">
                    <img src="<?= BASE_URL ?>/app/views/admin/dashboard/images/wallet.png">
                </div>
            </div>

            <div class="summary">
                <div class="text">
                    <p>Loans Issued</p>
                    <h1>Ksh - </h1>
                </div>
                <div class="icon">
                    <img src="<?= BASE_URL ?>/app/views/admin/dashboard/images/loan-2.png">
                </div>
            </div>

            <div class="summary">
                <div class="text">
                    <p>Pending Loans</p>
                    <h1>-</h1>
                </div>
                <div class="icon">
                    <img src="<?= BASE_URL ?>/app/views/admin/dashboard/images/clock.png">
                </div>
            </div>
        </div>


        <div class="overview-2">
            <div class="detailed-1">
                <div class="heading">
                    <h1>Recent Transactions</h1>
                </div>

                <div class="transactions">
                    <ul>
                        <?php if (empty($recentTransactions)): ?>
                            <li>
                                <h2 style="text-align: center ;font-size: 1.2em; color: #ff6600;">No transactions made so far</h2>
                            </li>
                        <?php else: ?>
                            <?php foreach ($recentTransactions as $transaction): ?>
                                <li>
                                    <div class="details">
                                        <div class="header">
                                            <h2><?= $transaction['description'] ?></h2>
                                            <h2 id="amount">
                                                <?= $transaction['direction'] === 'in' ? '+' : '-' ?>
                                                Ksh <?= number_format($transaction['amount']) ?>
                                            </h2>
                                        </div>
                                        <div class="footer">
                                            <p><?= $transaction['first_name'] . ' ' . $transaction['last_name'] ?></p>
                                            <p id="status"><?= ucfirst($transaction['status']) ?></p>
                                        </div>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>

                </div>
            </div>

            <div class="detailed-2">
                <div class="monthly-collection">
                    <div class="header">
                        <h1>Monthly Collection</h1>
                    </div>

                    <div class="main">
                        <div class="progress">
                            <p>Progress</p>
                            <p>Ksh <?= number_format($totalMonthlyCollection) ?> &#47; <?= number_format($expectedMonthlyTotal) ?></p>
                        </div>

                        <progress value="<?= $collectionPercentage ?>" max="100">ProgressBar</progress>
                        <div class="footer">
                            <div class="text">
                                <p><?= $collectionPercentage ?>&percnt; Collected - <?= $daysRemaining ?> days remaining</p>
                            </div>
                        </div>
                    </div>

                    <div class="footer"></div>
                </div>

                <div class="upcoming-events">
                    <div class="header">
                        <h1>Upcoming Deadlines</h1>
                    </div>

                    <div class="list">
                        <ul>
                            <li>
                                <div class="icon"></div>
                                <div class="description">
                                    <p>Monthly Contribution</p>
                                    <p>Nov 25 2026</p>
                                </div>
                            </li>

                            <li>
                                <div class="icon"></div>
                                <div class="description">
                                    <p>Loan Repayment - John K</p>
                                    <p>Nov 3 2025</p>
                                </div>
                            </li>

                            <li>
                                <div class="icon"></div>
                                <div class="description">
                                    <p>AGM Meeting</p>
                                    <p>Jan 25 2026</p>
                                </div>
                            </li>

                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>