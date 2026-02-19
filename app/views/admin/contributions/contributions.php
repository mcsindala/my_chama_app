<?php
require_once __DIR__ . "/../../../core/bootstrap.php";


$thisMonthStmt = $conn->prepare(
    "SELECT COALESCE(SUM(amount), 0)
                FROM contributions
                WHERE status = 'completed'
                AND MONTH(contribution_date) = MONTH(CURDATE())
                AND YEAR(contribution_date) = YEAR(CURDATE())
            "
);
$thisMonthStmt->execute();
$thisMonthTotal = $thisMonthStmt->fetchColumn();

$monthlyContribution = 5000;

$expectedStmt = $conn->prepare(
    "SELECT COUNT(*) 
                FROM users 
                WHERE role = 'member' AND status = 'active'
            "
);
$expectedStmt->execute();
$activeMembers = $expectedStmt->fetchColumn();

$expectedTotal = $activeMembers * $monthlyContribution;


$pendingStmt = $conn->prepare(
    "SELECT COUNT(*) 
                FROM users u
                WHERE u.role = 'member'
                AND u.status = 'active'
                AND u.id NOT IN (
                    SELECT DISTINCT user_id
                    FROM contributions
                    WHERE status = 'completed'
                        AND MONTH(contribution_date) = MONTH(CURDATE())
                        AND YEAR(contribution_date) = YEAR(CURDATE())
                )
            "
);
$pendingStmt->execute();
$pendingMembers = $pendingStmt->fetchColumn();



$contributionsStmt = $conn->prepare(
    "SELECT 
                c.contribution_date,
                c.method,
                c.reference,
                c.status,
                c.amount,
                u.first_name,
                u.last_name
            FROM contributions c
            JOIN users u ON u.id = c.user_id
            ORDER BY c.contribution_date DESC
            LIMIT 50
        "
);
$contributionsStmt->execute();
$contributions = $contributionsStmt->fetchAll(PDO::FETCH_ASSOC);




require_once BASE_PATH . "/app/views/layouts/sidebar/admin_sidebar/index.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contributions</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/app/views/layouts/sidebar/sidebar.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/app/views/components/modals/add_contribution_record/styles.css">
    <script defer src="<?= BASE_URL ?>/app/views/layouts/sidebar/sidebar.js" defer></script>
    <script defer src="<?= BASE_URL ?>/app/views/components/modals/add_contribution_record/script.js"></script>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="contributions-page">
        <header>
            <div class="title">
                <h1>Contributions</h1>
                <p>Track and record member contributions</p>
            </div>

            <button id="recordPayment">
                <img src="<?= BASE_URL ?>/app/views/admin/contributions/images/plus.png">
                Record Payment
            </button>
        </header>

        <section class="overview">
            <div class="card">
                <div class="info">
                    <p>This Month</p>
                    <h1>Ksh <?= number_format($thisMonthTotal) ?></h1>
                </div>
                <div class="icon">
                    <img src="<?= BASE_URL ?>/app/views/admin/contributions/images/wallet.png">
                </div>
            </div>

            <div class="card">
                <div class="info">
                    <p>Expected</p>
                    <h1>Ksh <?= number_format($expectedTotal) ?></h1>
                </div>
                <div class="icon">
                    <img src="<?= BASE_URL ?>/app/views/admin/contributions/images/trend.png">
                </div>
            </div>
            <div class="card">
                <div class="info">
                    <p>Pending</p>
                    <h1><?= $pendingMembers ?> Members</h1>
                </div>
                <div class="icon">
                    <img src="<?= BASE_URL ?>/app/views/admin/contributions/images/clock.png">
                </div>
            </div>

        </section>

        <div class="search-bar">
            <img src="<?= BASE_URL ?>/app/views/admin/contributions/images/search.png">
            <input type="text" placeholder="Search Contributions">
        </div>

        <div class="contributions">
            <table>
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Date</th>
                        <th>Method</th>
                        <th>Reference</th>
                        <th>Status</th>
                        <th>Amount</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($contributions): ?>
                        <?php foreach ($contributions as $c): ?>
                            <tr>
                                <td class="member">
                                    <img src="<?= BASE_URL ?>/app/views/admin/contributions/images/user-blue.png">
                                    <p><?= $c['first_name'] . ' ' . $c['last_name'] ?></p>
                                </td>

                                <td class="date">
                                    <?= date('Y-m-d', strtotime($c['contribution_date'])) ?>
                                </td>

                                <td class="method">
                                    <img src="<?= BASE_URL ?>/app/views/admin/contributions/images/smartphone.png">
                                    <p><?= ucfirst($c['method']) ?></p>
                                </td>

                                <td class="code">
                                    <?= htmlspecialchars($c['reference']) ?>
                                </td>

                                <td class="status">
                                    <?php if ($c['status'] === 'completed'): ?>
                                        <img src="<?= BASE_URL ?>/app/views/admin/contributions/images/checked-data.png">
                                    <?php else: ?>
                                        <img src="<?= BASE_URL ?>/app/views/admin/contributions/images/exclamation.png">
                                    <?php endif; ?>
                                    <span><?= ucfirst($c['status']) ?></span>
                                </td>

                                <td class="amount">
                                    +Ksh <?= number_format($c['amount']) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">No contributions recorded</td>
                        </tr>
                    <?php endif; ?>
                </tbody>

                </tbody>
            </table>
        </div>
    </div>


    <?= require_once BASE_PATH . "/app/views/components/modals/add_contribution_record/index.php" ?>
</body>

</html>