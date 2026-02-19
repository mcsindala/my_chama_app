<?php
require_once __DIR__ . "/../../../core/bootstrap.php";

$user_id = $_SESSION["user"]["user_id"];

// Total disbursed (approved + disbursed loans)
$totalDisbursedStmt = $conn->prepare("SELECT SUM(principal)
                                                FROM loans 
                                                WHERE user_id = :user_id 
                                                AND status = 'approved'
                                    ");

$totalDisbursedStmt->execute(['user_id' => $user_id]);
$totalDisbursed = $totalDisbursedStmt->fetchColumn();

// Active loans
$activeLoansStmt = $conn->prepare("SELECT COUNT(*) 
                                            FROM loans 
                                            WHERE user_id = :user_id 
                                            AND status = 'active'
                                ");
$activeLoansStmt->execute(['user_id' => $user_id]);
$activeLoans = $activeLoansStmt->fetchColumn();

// Pending approval
$pendingLoansStmt = $conn->prepare("SELECT COUNT(*) 
                                            FROM loans 
                                            WHERE user_id = :user_id 
                                            AND status = 'pending'
                                    ");

$pendingLoansStmt->execute(['user_id' => $user_id]);
$pendingLoans = $pendingLoansStmt->fetchColumn();

// Defaulted loans
$defaultedLoansStmt = $conn->prepare("SELECT COUNT(*) 
                                                FROM loans 
                                                WHERE user_id = :user_id AND status = 'defaulted'
                                    ");

$defaultedLoansStmt->execute(['user_id' => $user_id]);
$defaultedLoans = $defaultedLoansStmt->fetchColumn();




$loansStmt = $conn->prepare(
    "SELECT 
        l.id,
        l.principal,
        l.interest_amount,
        l.status,
        l.created_at,
        r.amount AS total_paid
    FROM loans l
    LEFT JOIN loan_repayments r ON r.loan_id = l.id
    WHERE l.user_id = :user_id
    GROUP BY l.id
    ORDER BY l.created_at DESC
"
);

$loansStmt->execute(['user_id' => $user_id]);
$loans = $loansStmt->fetchAll(PDO::FETCH_ASSOC);







require_once BASE_PATH . "/app/views/layouts/sidebar/member_sidebar/index.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loans</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/app/views/layouts/sidebar/sidebar.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/app/views/components/modals/loan_application/loan_application_modal.css">

    <script defer src="<?= BASE_URL ?>/app/views/components/modals/loan_application/loan_application_modal.js"></script>
    <script src="<?= BASE_URL ?>/app/views/layouts/sidebar/sidebar.js" defer></script>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <section class="loans">
        <header>
            <div class="title">
                <h2>Loans</h2>
                <p>Manage Loan Applications and Repayments</p>
            </div>

            <button id="loanApplication">
                <img src="<?= BASE_URL ?>/app/views/admin/loans/images/plus.png">
                New Loan Application
            </button>

        </header>

        <div class="overview">
            <div class="card">
                <div class="info">
                    <p>Total Disbursed</p>
                    <h2>Ksh <?= number_format($totalDisbursed) ?></h2>
                </div>
                <div class="icon" style="background-color: rgba(32, 109, 223, .2);">
                    <img src="<?= BASE_URL ?>/app/views/admin/loans/images/credit-card.png">
                </div>
            </div>

            <div class="card">
                <div class="info">
                    <p>Active Loans</p>
                    <h2><?= $activeLoans ?></h2>
                </div>
                <div class="icon" style="background-color: rgba(12, 178, 21, 0.2);">
                    <img src="<?= BASE_URL ?>/app/views/admin/loans/images/loan.png">
                </div>
            </div>

            <div class="card">
                <div class="info">
                    <p>Pending Approval</p>
                    <h2><?= $pendingLoans ?></h2>
                </div>
                <div class="icon" style="background-color: rgba(255, 213, 0, 0.2);">
                    <img src="<?= BASE_URL ?>/app/views/admin/loans/images/clock.png">
                </div>
            </div>

            <div class="card">
                <div class="info">
                    <p>Defaulted</p>
                    <h2><?= $defaultedLoans ?></h2>
                </div>
                <div class="icon" style="background-color: rgba(230, 89, 42, 0.2);">
                    <img src="<?= BASE_URL ?>/app/views/admin/loans/images/exclamation-mark.png">
                </div>
            </div>
        </div>

        <div class="search-bar">
            <img src="<?= BASE_URL ?>/app/views/admin/loans/images/search.png">
            <input type="text" placeholder="Search Loans">
        </div>

        <div class="loan-records">
            <table>
                <thead>
                    <tr>
                        <th>Date Applied</th>
                        <th>Loan Details</th>
                        <th>Payment Progress</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($loans)): ?>
                        <tr>
                            <td class="empty" colspan="5">
                                You've not applied for any loan so far
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($loans as $loan):
                            $totalPayable = $loan['principal'] + $loan['interest_amount'];
                            $paid = $loan['total_paid'];
                            $balance = $totalPayable - $paid;
                            $progress = $totalPayable > 0 ? round(($paid / $totalPayable) * 100) : 0;
                        ?>
                            <tr>
                                <td class="member">
                                    <div class="icon">
                                        <img src="<?= BASE_URL ?>/app/views/admin/loans/images/calendar.png">
                                    </div>
                                    <div class="details">
                                        <h2><?= date('Y-m-d', strtotime($loan['created_at'])) ?></h2>
                                        <!-- <p>2025-09-11</p> -->
                                    </div>
                                </td>
                                <td class="loan-details">
                                    <h2>Ksh <?= number_format($loan['principal']) ?></h2>
                                    <p>+Ksh <?= number_format($loan['interest_amount']) ?> interest</p>
                                </td>
                                <td class="progress">
                                    <div class="top">
                                        <p>Paid: Ksh <?= number_format($paid) ?></p>
                                        <p><?= $progress ?>%</p>
                                    </div>
                                    <progress value="<?= $progress ?>" max="100"></progress>
                                    <p>Balance: <?= number_format($balance) ?></p>
                                </td>
                                <td class="status">
                                    <?= htmlspecialchars($loan['status']) ?>
                                </td>
                                <td class="actions">
                                    <button title="Delete Record" data-loan-id="<?= $loan['id'] ?>">
                                        <img src="<?= BASE_URL ?>/app/views/admin/loans/images/delete.png" alt="">
                                    </button>
                                </td>
                            <?php endforeach ?>
                            </tr>
                        <?php endif ?>

                </tbody>
            </table>
        </div>

    </section>

    <?= require_once BASE_PATH . "/app/views/components/modals/loan_application/loan_application_modal.php" ?>

</body>

</html>