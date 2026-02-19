<?php
require_once __DIR__ . "/../../../core/bootstrap.php";

$firstName = $_SESSION['user']['first_name'];
$user_id = $_SESSION["user"]["user_id"];

//Total Savings
$savingsStmt = $conn->prepare("SELECT SUM(amount) FROM contributions 
                                    WHERE user_id = :user_id AND status = 'completed';");

$savingsStmt->execute([':user_id' => $user_id]);
$totalSavings = $savingsStmt->fetchColumn() ?? 0;

//Contributions this month
$contributionStmt = $conn->prepare("SELECT SUM(amount) 
                                            FROM contributions
                                            WHERE user_id = :user_id 
                                            AND status = 'completed'
                                            AND MONTH(contribution_date) = MONTH(CURDATE())
                                            AND YEAR(contribution_date) = YEAR(CURDATE())");
$contributionStmt->execute([':user_id' => $user_id]);
$myContributions = $contributionStmt->fetchColumn() ?? 0;

//Active Loans
$loanStmt = $conn->prepare("SELECT principal, due_date
                                    FROM loans
                                    WHERE user_id = :user_id
                                    AND status = 'active'
                                    LIMIT 1
                                ");
$loanStmt->execute(['user_id' => $user_id]);
$activeLoan = $loanStmt->fetch(PDO::FETCH_ASSOC);

//Intereset Earned
$interestStmt = $conn->prepare("SELECT COALESCE(SUM(interest_amount), 0)
                                        FROM loans
                                        WHERE user_id = :user_id
                                        AND status IN ('active', 'completed')
                                    ");
$interestStmt->execute(['user_id' => $user_id]);
$interestEarned = $interestStmt->fetchColumn();


//Recent Contributions
$recentStmt = $conn->prepare("SELECT amount, contribution_date, status
                                        FROM contributions
                                        WHERE user_id = :user_id
                                        ORDER BY contribution_date DESC
                                        LIMIT 5
                                    ");
$recentStmt->execute(['user_id' => $user_id]);
$recentContributions = $recentStmt->fetchAll(PDO::FETCH_ASSOC);


require_once BASE_PATH . "/app/views/layouts/sidebar/member_sidebar/index.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= BASE_URL ?>/app/views/layouts/sidebar/sidebar.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/app/views/components/modals/make_contribution/contribution_modal.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/app/views/components/modals/loan_application/loan_application_modal.css">

    <script src="<?= BASE_URL ?>/app/views/layouts/sidebar/sidebar.js" defer></script>
    <script defer src="<?= BASE_URL ?>/app/views/components/modals/loan_application/loan_application_modal.js"></script>
    <script defer src="<?= BASE_URL ?>/app/views/components/modals/make_contribution/contribution_modal.js"></script>

    <!-- <script defer src="<?= BASE_URL ?>/app/views/member/dashboard/script.js"></script> -->

    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <script defer src="script.js"></script>
</head>

<body>
    <div class="main-dashboard">
        <div class="header top">
            <h1>Welcome back, <?= $firstName ?>!</h1>
            <!-- <h1>Welcome back, Stephen</h1> -->
            <p>Here's dashboard overview. Track your contributions, loans, and savings.</p>
        </div>

        <div class="transactions">
            <div class="card">
                <div class="head">
                    <h2>Total Savings</h2>
                    <div class="icon">
                        <img src="<?= BASE_URL ?>/app/views/member/images/wallet-green.png">
                    </div>
                </div>
                <div class="main">
                    <h3>KES <?= number_format($totalSavings) ?></h3>
                </div>
                <div class="footer">
                    <p>+9% vs last month</p>
                </div>
            </div>


            <div class="card">
                <div class="head">
                    <h2>Contribution this month</h2>
                    <div class="icon">
                        <img src="<?= BASE_URL ?>/app/views/member/images/contribute.png">
                    </div>

                </div>
                <div class="main">
                    <h3>KES <?= number_format($myContributions) ?></h3>
                </div>
                <div class="footer">
                    <p>Due Dec 25</p>
                </div>
            </div>

            <div class="card">
                <div class="head">
                    <h2>Active Loan</h2>
                    <div class="icon">
                        <img src="<?= BASE_URL ?>/app/views/member/images/loan-2.png">
                    </div>

                </div>
                <div class="main">
                    <h3>KES <?= $activeLoan ? number_format($activeLoan['balance']) : '0' ?></h3>
                </div>
                <div class="footer">
                    <p><?= $activeLoan ? 'Due ' . $activeLoan['due_date'] : 'No active loan' ?></p>
                </div>
            </div>

            <div class="card">
                <div class="head">
                    <h2>Interest Earned</h2>
                    <div class="icon">
                        <img src="<?= BASE_URL ?>/app/views/member/images/trend.png">
                    </div>

                </div>
                <div class="main">
                    <h3>KES <?= $interestEarned ?? 0 ?></h3>
                </div>
                <div class="footer">
                    <p>+4.5% vs last month</p>
                </div>
            </div>


        </div>

        <main>
            <div class="contributions">
                <div class="header">
                    <h1>Recent Contributions</h1>
                    <p>View all</p>
                </div>

                <div class="main">
                    <ul>
                        <ul>
                            <?php if ($recentContributions): ?>
                                <?php foreach ($recentContributions as $contribution): ?>
                                    <li>
                                        <div class="name">
                                            <div class="icon">
                                                <img src="<?= BASE_URL ?>/app/views/member/images/contribute.png">
                                            </div>
                                            <div class="text">
                                                <h2>Monthly Contribution</h2>
                                                <p><?= date('Y-m-d', strtotime($contribution['contribution_date'])) ?></p>
                                            </div>
                                        </div>
                                        <div class="info">
                                            <h2>KES <?= number_format($contribution['amount']) ?></h2>
                                            <p><?= ucfirst($contribution['status']) ?></p>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li>
                                    <p>You've not made any contribution yet</p>
                                </li>
                            <?php endif; ?>
                        </ul>

                    </ul>
                </div>
            </div>

            <div class="actions">
                <div class="quick-actions">
                    <div class="heading">
                        <h2>Quick Actions</h2>
                    </div>

                    <button class="loan-btn" id="loanApplication">
                        <img src="<?= BASE_URL ?>/app/views/member/images/plus.png">
                        <p>Request Loan</p>
                    </button>

                    <button id="contributionBtn">Make Contribution</button>
                </div>

                <div class="upcoming-envents">
                    <div class="heading">
                        <h2>Upcoming Events</h2>
                    </div>

                    <ul>
                        <li>
                            <div class="icon">
                                <img src="<?= BASE_URL ?>/app/views/member/images/calendar.png">
                            </div>
                            <div class="info">
                                <h3>Monthly Meeting</h3>
                                <p>2025-12-13</p>
                            </div>
                        </li>
                        <li>
                            <div class="icon">
                                <img src="<?= BASE_URL ?>/app/views/member/images/clock.png">
                            </div>
                            <div class="info">
                                <h3>Contribution Deadline </h3>
                                <p>2025-12-24</p>
                            </div>
                        </li>
                        <li>
                            <div class="icon">
                                <img src="<?= BASE_URL ?>/app/views/member/images/check-mark.png">
                            </div>
                            <div class="info">
                                <h3>End Year Party</h3>
                                <p>2025-12-29</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </main>
    </div>


    <?= require_once BASE_PATH . "/app/views/components/modals/make_contribution/contribution_modal.php" ?>
    <?= require_once BASE_PATH . "/app/views/components/modals/loan_application/loan_application_modal.php" ?>

</body>

</html>