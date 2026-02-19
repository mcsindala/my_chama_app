<?php
require_once __DIR__ . "/../../../core/bootstrap.php";
// require_once __DIR__ . "/../../../config/config.php";
require_once BASE_PATH . "/app/views/layouts/sidebar/treasurer_sidebar/index.php";


// require_once BASE_PATH . "/app/views/layouts/sidebar/member_sidebar/index.php";
// require_once BASE_PATH . "/app/views/layouts/sidebar/sidebar.css";

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/app/views/layouts/sidebar/sidebar.css">
    <script src="<?= BASE_URL ?>/app/views/layouts/sidebar/sidebar.js" defer></script>
    <link rel="stylesheet" href="style.css">
    <script defer src="script.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>

<body>


    <div class="dashboard-section">

        <div class="top-heading">
            <h1>Dashboard Overview</h1>
            <p>Welcome back! Here's what's happening with your Chama.</p>
        </div>

        <div class="overview-1">
            <div class="summary">
                <div class="text">
                    <p>Total Members</p>
                    <h1>48</h1>
                </div>
                <div class="icon">
                    <img src="<?= BASE_URL ?>/app/views/admin/dashboard/images/group.png">
                </div>
            </div>

            <div class="summary">
                <div class="text">
                    <p>Total Contgributions</p>
                    <h1>Ksh 2.4M</h1>
                </div>
                <div class="icon">
                    <img src="<?= BASE_URL ?>/app/views/admin/dashboard/images/wallet.png">
                </div>
            </div>

            <div class="summary">
                <div class="text">
                    <p>Loans Issued</p>
                    <h1>Ksh 1.2M</h1>
                </div>
                <div class="icon">
                    <img src="<?= BASE_URL ?>/app/views/admin/dashboard/images/card.png">
                </div>
            </div>

            <div class="summary">
                <div class="text">
                    <p>Pending Loans</p>
                    <h1>8</h1>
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
                        <li>
                            <div class="details">
                                <div class="header">
                                    <h2>Monthly Contribution</h2>
                                    <h2>+Ksh 5000</h2>
                                </div>
                                <div class="footer">
                                    <p>Daniel Mwangi</p>
                                    <p>Completed</p>
                                </div>
                            </div>
                        </li>


                        <li>
                            <div class="details">
                                <div class="header">
                                    <h2>Loan Disbursement</h2>
                                    <h2>+Ksh 5000</h2>
                                </div>
                                <div class="footer">
                                    <p>Daniel Mwangi</p>
                                    <p>Completed</p>
                                </div>
                            </div>
                        </li>

                        <li>
                            <div class="details">
                                <div class="header">
                                    <h2>Loan Repayment</h2>
                                    <h2>+Ksh 5000</h2>
                                </div>
                                <div class="footer">
                                    <p>Shillah Nafula</p>
                                    <p>Completed</p>
                                </div>
                            </div>
                        </li>

                        <li>
                            <div class="details">
                                <div class="header">
                                    <h2>Monthly Contribution</h2>
                                    <h2>+Ksh 5000</h2>
                                </div>
                                <div class="footer">
                                    <p>Daniel Mwangi</p>
                                    <p>Completed</p>
                                </div>
                            </div>
                        </li>

                        <!-- <li>
                            <div class="details">
                                <div class="header">
                                    <h2>Late Repayment Fine</h2>
                                    <h2>+Ksh 5000</h2>
                                </div>
                                <div class="footer">
                                    <p>Daniel Mwangi</p>
                                    <p>Pending</p>
                                </div>
                            </div>
                        </li> -->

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
                            <p>Ksh 185,000 &#47; 240,000</p>
                        </div>

                        <progress value="70" max="100">ProgressBar</progress>
                        <div class="footer">
                            <div class="text">
                                <p>77&percnt; Collected - 11 days remaining</p>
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