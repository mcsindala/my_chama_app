<?php
require_once __DIR__ . "/../../../core/bootstrap.php";

// require_once __DIR__ . "/../../../config/config.php";
require_once BASE_PATH . "/app/views/layouts/sidebar/treasurer_sidebar/index.php";


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loans</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/app/views/layouts/sidebar/sidebar.css">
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

            <button>
                <img src="<?= BASE_URL ?>/app/views/admin/loans/images/plus.png">
                New Loan Application
            </button>

        </header>

        <div class="overview">
            <div class="card">
                <div class="info">
                    <p>Total Disbursed</p>
                    <h2>Ksh 1.2M</h2>
                </div>
                <div class="icon" style="background-color: rgba(32, 109, 223, .2);">
                    <img src="<?= BASE_URL ?>/app/views/admin/loans/images/credit-card.png">
                </div>
            </div>

            <div class="card">
                <div class="info">
                    <p>Active Loans</p>
                    <h2>12</h2>
                </div>
                <div class="icon" style="background-color: rgba(12, 178, 21, 0.2);">
                    <img src="<?= BASE_URL ?>/app/views/admin/loans/images/loan.png">
                </div>
            </div>

            <div class="card">
                <div class="info">
                    <p>Pending Approval</p>
                    <h2>5</h2>
                </div>
                <div class="icon" style="background-color: rgba(255, 213, 0, 0.2);">
                    <img src="<?= BASE_URL ?>/app/views/admin/loans/images/clock.png">
                </div>
            </div>

            <div class="card">
                <div class="info">
                    <p>Defaulted</p>
                    <h2>10</h2>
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
                    <tr>
                        <td class="member">
                            <div class="icon">
                                <img src="<?= BASE_URL ?>/app/views/admin/loans/images/user.png">
                            </div>
                            <div class="details">
                                <h2>Peter Chege</h2>
                                <p>2025-09-11</p>
                            </div>
                        </td>
                        <td class="loan-details">
                            <h2>Ksh 24,000</h2>
                            <p>+Ksh 1200 interest</p>
                        </td>
                        <td class="progress">
                            <div class="top">
                                <p>Paid: Ksh 12,500</p>
                                <p>32&percnt;</p>
                            </div>
                            <progress value="32" max="100"></progress>
                            <!-- <progress>32%</progress> -->
                            <p>Balance: 11,500</p>
                        </td>
                        <td class="status">
                            active
                        </td>
                        <td class="actions">
                            <button title="View Contributions">
                                <img src="<?= BASE_URL ?>/app/views/admin/loans/images/contribution.png">
                            </button>
                            <button title="View member">
                                <img src="<?= BASE_URL ?>/app/views/admin/loans/images/user-blue.png" alt="">
                            </button>
                            <button title="Delete Record">
                                <img src="<?= BASE_URL ?>/app/views/admin/loans/images/delete.png" alt="">
                            </button>
                            <!-- <button>View Contributions</button>
                            <button>View member</button>
                            <button>Delete Record</button>                            -->
                        </td>
                    </tr>
                    <tr>
                        <td class="member">
                            <div class="icon">
                                <img src="<?= BASE_URL ?>/app/views/admin/loans/images/user.png">
                            </div>
                            <div class="details">
                                <h2>Peter Chege</h2>
                                <p>2025-09-11</p>
                            </div>
                        </td>
                        <td class="loan-details">
                            <h2>Ksh 24,000</h2>
                            <p>+Ksh 1200 interest</p>
                        </td>
                        <td class="progress">
                            <div class="top">
                                <p>Paid: Ksh 12,500</p>
                                <p>32&percnt;</p>
                            </div>
                            <progress value="32" max="100"></progress>
                            <!-- <progress>32%</progress> -->
                            <p>Balance: 11,500</p>
                        </td>
                        <td class="status">
                            active
                        </td>
                        <td class="actions">
                            <button title="View Contributions">
                                <img src="<?= BASE_URL ?>/app/views/admin/loans/images/contribution.png">
                            </button>
                            <button title="View member">
                                <img src="<?= BASE_URL ?>/app/views/admin/loans/images/user-blue.png" alt="">
                            </button>
                            <button title="Delete Record">
                                <img src="<?= BASE_URL ?>/app/views/admin/loans/images/delete.png" alt="">
                            </button>
                            <!-- <button>View Contributions</button>
                            <button>View member</button>
                            <button>Delete Record</button>                            -->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </section>
</body>

</html>