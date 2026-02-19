<?php

require_once __DIR__ . "/../../../core/bootstrap.php";

$user_id = $_SESSION["user"]["user_id"];

$cardQuery = "SELECT SUM(amount) AS total FROM contributions
        WHERE user_id = :user_id AND status IN ('Completed', 'completed') 
        AND MONTH(contribution_date) = MONTH(CURDATE())
        AND YEAR(contribution_date) = YEAR(CURDATE())";

$stmt = $conn->prepare($cardQuery);
$stmt->execute([':user_id' => $user_id]);
$monthlyTotal = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

$expectedAmount = (float)5000;
$pendingAmount = $expectedAmount - (float)$monthlyTotal;

$tableQuery = "SELECT contribution_type, contribution_date, method, reference, status, amount
                FROM contributions
                WHERE user_id = :user_id
                ORDER BY contribution_date DESC";
$stmt = $conn->prepare($tableQuery);
$stmt->execute([':user_id' => $user_id]);
$contributions = $stmt->fetchAll(PDO::FETCH_ASSOC);


require_once BASE_PATH . "/app/views/layouts/sidebar/member_sidebar/index.php";


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contributions</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/app/views/layouts/sidebar/sidebar.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/app/views/components/modals/make_contribution/contribution_modal.css">
    <script src="<?= BASE_URL ?>/app/views/layouts/sidebar/sidebar.js" defer></script>
    <script defer src="<?= BASE_URL ?>/app/views/components/modals/make_contribution/contribution_modal.js"></script>

    <link rel="stylesheet" href="style.css">
    <script defer src="script.js"></script>
</head>

<body>
    <div class="contributions-page">
        <header>
            <div class="title">
                <h1>My Chama Contributions</h1>
                <p>Track your perticipation in the chama</p>
            </div>

            <button id="contributionBtn">
                <img src="<?= BASE_URL ?>/app/views/admin/contributions/images/plus.png">
                New Contribution
            </button>

            <!-- <button id="contributionBtn">New Contribution</button> -->
        </header>

        <section class="overview">
            <div class="card">
                <div class="info">
                    <p>This Month</p>
                    <!-- <h1>Ksh 185,000</h1> -->
                    <h1>Ksh <?= number_format($monthlyTotal) ?></h1>
                </div>
                <div class="icon">
                    <img src="<?= BASE_URL ?>/app/views/admin/contributions/images/wallet.png">
                </div>
            </div>

            <div class="card">
                <div class="info">
                    <p>Expected</p>
                    <h1>Ksh <?= number_format($expectedAmount) ?></h1>
                </div>
                <div class="icon">
                    <img src="<?= BASE_URL ?>/app/views/admin/contributions/images/trend.png">
                </div>
            </div>

            <div class="card pending">
                <div class="info">
                    <p>Pending</p>
                    <h1>Ksh <?= number_format($pendingAmount) ?></h1>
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
                        <th>Contribution Type</th>
                        <th>Date</th>
                        <th>Method</th>
                        <th>Reference</th>
                        <th>Status</th>
                        <th>Amount</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($contributions)): ?>
                        <tr>
                            <td colspan="5" style="font-size: 1.2em; color: #ff452d;">No contributions made so far</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($contributions as $contribution): ?>
                            <tr>
                                <td class="member">
                                    <img src="<?= BASE_URL ?>/app/views/member/images/contribute.png">
                                    <p><?= $contribution['contribution_type'] ?></p>
                                </td>

                                <td class="date"><?= $contribution['contribution_date'] ?></td>

                                <td class="method">
                                    <?php if ($contribution['method'] === 'm-pesa'): ?>

                                        <img src="<?= BASE_URL ?>/app/views/admin/contributions/images/smartphone.png">
                                        <p><?= ucfirst($contribution['method']) ?></p>
                                    <?php else: ?>
                                        <img src="<?= BASE_URL ?>/app/views/admin/contributions/images/wallet-green.png">
                                        <p><?= ucfirst($contribution['method']) ?></p>
                                    <?php endif; ?>
                                </td>

                                <td class="code"><?= $contribution['reference'] ?></td>

                                <td class="status">
                                    <!-- <img src="<?= BASE_URL ?>/app/views/admin/contributions/images/checked-data.png">
                                    <span><?= $contribution['status'] ?></span> -->
                                    <?php if ($contribution['status'] === 'Completed' || $contribution['status'] === 'completed'): ?>
                                        <img src="<?= BASE_URL ?>/app/views/admin/contributions/images/checked-data.png">
                                        <span>Completed</span>
                                    <?php else: ?>
                                        <img src="<?= BASE_URL ?>/app/views/admin/contributions/images/exclamation.png">
                                        <span>Pending</span>
                                    <?php endif; ?>
                                </td>

                                <td class="amount">
                                    +Ksh <?= number_format($contribution['amount']) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?= require_once BASE_PATH . "/app/views/components/modals/make_contribution/contribution_modal.php" ?>

</body>

</html>