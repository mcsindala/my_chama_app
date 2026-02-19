<?php

require_once __DIR__ . "/../../../config/config.php";
// require_once BASE_PATH . "/app/views/layouts/sidebar/admin_sidebar/index.php";
require_once BASE_PATH . "/app/views/layouts/sidebar/admin_sidebar/index.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contributions</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/app/views/layouts/sidebar/sidebar.css">
    <script src="<?= BASE_URL ?>/app/views/layouts/sidebar/sidebar.js" defer></script>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="contributions-page">
        <header>
            <div class="title">
                <h1>Contributions</h1>
                <p>Track and record member contributions</p>
            </div>

            <button>
                <img src="<?= BASE_URL ?>/app/views/admin/contributions/images/plus.png">
                Record Payment
            </button>
        </header>

        <section class="overview">
            <div class="card">
                <div class="info">
                    <p>This Month</p>
                    <h1>Ksh 185,000</h1>
                </div>
                <div class="icon">
                    <img src="<?= BASE_URL ?>/app/views/admin/contributions/images/wallet.png">
                </div>
            </div>

            <div class="card">
                <div class="info">
                    <p>Expected</p>
                    <h1>Ksh 250,000</h1>
                </div>
                <div class="icon">
                    <img src="<?= BASE_URL ?>/app/views/admin/contributions/images/trend.png">
                </div>
            </div>
            <div class="card">
                <div class="info">
                    <p>Pending</p>
                    <h1>11 Members</h1>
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
                    <tr>
                        <td class="member">
                            <img src="<?= BASE_URL ?>/app/views/admin/contributions/images/user-blue.png">
                            <p>Grace Wanjiku</p>
                        </td>

                        <td class="date">2024-07-19</td>

                        <td class="method">
                            <img src="<?= BASE_URL ?>/app/views/admin/contributions/images/smartphone.png">
                            <p>M-Pesa STK</p>
                        </td>

                        <td class="code">TLIIJ19T2R</td>

                        <td class="status">
                            <img src="<?= BASE_URL ?>/app/views/admin/contributions/images/checked-data.png">
                            <span>Completed</span>
                        </td>

                        <td class="amount">
                            +Ksh 5000
                        </td>
                    </tr>

                    <tr>
                        <td class="member">
                            <img src="<?= BASE_URL ?>/app/views/admin/contributions/images/user-blue.png">
                            <p>Grace Wanjiku</p>
                        </td>

                        <td class="date">2024-07-19</td>

                        <td class="method">
                            <img src="<?= BASE_URL ?>/app/views/admin/contributions/images/smartphone.png">
                            <p>M-Pesa STK</p>
                        </td>

                        <td class="code">TLIIJ19T2R</td>

                        <td class="status">
                            <img src="<?= BASE_URL ?>/app/views/admin/contributions/images/exclamation.png">
                            <span>Completed</span>
                        </td>

                        <td class="amount">
                            +Ksh 5000
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>