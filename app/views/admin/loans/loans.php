<?php
require_once __DIR__ . "/../../../core/bootstrap.php";

// requireRole(["admin"]);



$statsStmt = $conn->query(
    "SELECT
                COALESCE(SUM(principal), 0) AS total_disbursed,
                COUNT(CASE WHEN status = 'active' THEN 1 END) AS active_loans,
                COUNT(CASE WHEN status = 'pending' THEN 1 END) AS pending_loans,
                COUNT(CASE WHEN status = 'defaulted' THEN 1 END) AS defaulted_loans
            FROM loans
        "
);

$stats = $statsStmt->fetch(PDO::FETCH_ASSOC);





$loansStmt = $conn->prepare(
    "SELECT 
                l.id,
                l.principal,
                l.interest_amount,
                l.total_payable,
                l.status,
                l.created_at,
                l.duration_months,
                l.due_date,

                u.first_name,
                u.last_name,

                SUM(r.amount) AS total_paid

            FROM loans l
            JOIN users u ON u.id = l.user_id
            LEFT JOIN loan_repayments r ON r.loan_id = l.id

            GROUP BY l.id
            ORDER BY l.created_at DESC
        "
);
$loansStmt->execute();
$loans = $loansStmt->fetchAll(PDO::FETCH_ASSOC);



require_once BASE_PATH . "/app/views/layouts/sidebar/admin_sidebar/index.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loans</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/app/views/layouts/sidebar/sidebar.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/app/views/components/modals/loan_application/loan_application_modal.css">

    <script src="<?= BASE_URL ?>/app/views/layouts/sidebar/sidebar.js" defer></script>
    <script defer src="<?= BASE_URL ?>/app/views/components/modals/loan_application/loan_application_modal.js"></script>
    <link rel="stylesheet" href="style.css">
    <script defer src="script.js"></script>
</head>

<body>
    <section class="loans">
        <header>
            <div class="title">
                <h2>Loans</h2>
                <p>Manage Loan Applications and Repayments</p>
            </div>

            <!-- <button id="loanApplication">
                <img src="<?= BASE_URL ?>/app/views/admin/loans/images/plus.png">
                New Loan Application
            </button> -->

        </header>

        <div class="overview">
            <div class="card">
                <div class="info">
                    <p>Total Disbursed</p>
                    <h2>Ksh <?= number_format($stats['total_disbursed'] ?? 0) ?></h2>
                </div>
                <div class="icon" style="background-color: rgba(32, 109, 223, .2);">
                    <img src="<?= BASE_URL ?>/app/views/admin/loans/images/credit-card.png">
                </div>
            </div>

            <div class="card">
                <div class="info">
                    <p>Active Loans</p>
                    <h2><?= $stats['active_loans'] ?? 0 ?></h2>
                </div>
                <div class="icon" style="background-color: rgba(12, 178, 21, 0.2);">
                    <img src="<?= BASE_URL ?>/app/views/admin/loans/images/loan.png">
                </div>
            </div>

            <div class="card">
                <div class="info">
                    <p>Pending Approval</p>
                    <h2><?= $stats['pending_loans'] ?? 0 ?></h2>
                </div>
                <div class="icon" style="background-color: rgba(255, 213, 0, 0.2);">
                    <img src="<?= BASE_URL ?>/app/views/admin/loans/images/clock.png">
                </div>
            </div>

            <div class="card">
                <div class="info">
                    <p>Defaulted</p>
                    <h2><?= $stats['defaulted_loans'] ?? 0 ?></h2>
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
                        <th style="padding: .7em;">Member</th>
                        <th>Loan Details</th>
                        <th>Payment Progress</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($loans)): ?>
                        <tr>
                            <td colspan="5">No loans found</td>
                        </tr>
                    <?php endif; ?>

                    <?php
                    foreach ($loans as $loan) :
                        $totalPayable = (float)$loan['total_payable'];
                        $paid = (float)$loan['total_paid'];
                        $balance = $totalPayable - $paid;
                        $progress = $totalPayable > 0
                            ? round(($paid / $totalPayable) * 100)
                            : 0;
                    ?>

                        <tr>
                            <td class="member">
                                <div class="icon">
                                    <img src="<?= BASE_URL ?>/app/views/admin/loans/images/user.png">
                                </div>
                                <div class="details">
                                    <h2><?= $loan['first_name'] . ' ' . $loan['last_name'] ?></h2>
                                    <p><?= date('Y-m-d', strtotime($loan['created_at'])) ?></p>
                                </div>
                            </td>
                            <td class="loan-details">
                                <h2><?= number_format($loan['principal']) ?></h2>
                                <p>+Ksh <?= number_format($loan['interest_amount']) ?> interest • <?= $loan['duration_months'] ?></p>
                            </td>

                            <td class="progress">
                                <div class="top">
                                    <p>Paid: <?= number_format($paid) ?></p>
                                    <p><?= $progress ?>%</p>
                                </div>
                                <progress value="<?= $progress ?>" max="100"></progress>
                                <p>Balance: Ksh <?= number_format($balance) ?></p>
                            </td>
                            <td class="status <?= $loan['status'] ?>">
                                <?= ucfirst($loan['status']) ?>
                            </td>

                            <!-- <button class="approve">
                                Approve
                            </button>
                            <button class="reject">
                                Reject
                            </button> -->




                            <td class="actions">

                                <?php if ($loan['status'] === 'pending'): ?>

                                    <button class="approve" data-id="<?= $loan['id'] ?>">
                                        Approve
                                    </button>

                                    <button class="reject" data-id="<?= $loan['id'] ?>">
                                        Reject
                                    </button>

                                <?php elseif ($loan['status'] === 'active'): ?>

                                    <button class="pay-btn" data-id="<?= $loan['id'] ?>">
                                        Record Payment
                                    </button>

                                    <button class="default-btn" data-id="<?= $loan['id'] ?>">
                                        Default
                                    </button>

                                <?php elseif ($loan['status'] === 'completed'): ?>

                                    <span class="badge completed">Completed</span>

                                <?php elseif ($loan['status'] === 'rejected'): ?>

                                    <span class="badge rejected">Rejected</span>

                                <?php endif; ?>

                            </td>








                            </td>
                        </tr>

                    <?php endforeach ?>

                </tbody>
            </table>
        </div>

    </section>

    <?= require_once BASE_PATH . "/app/views/components/modals/loan_application/loan_application_modal.php" ?>
</body>

</html>