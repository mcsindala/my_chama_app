<?php
require_once __DIR__ . "/../../../config/config.php";
require_once BASE_PATH . "/app/views/layouts/sidebar/member_sidebar/index.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/app/views/layouts/sidebar/sidebar.css">
    <script src="<?= BASE_URL ?>/app/views/layouts/sidebar/sidebar.js" defer></script>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="notifications">
        <header>
            <div class="title">
                <h1>Notifications</h1>
                <p>Stay updated with chama activities</p>
            </div>

            <button>Mark all as read</button>
        </header>

        <section class="notification-box">
            <div class="notification-card">
                <div class="icon">
                    <img src="<?= BASE_URL ?>/app/views/admin/notifications/images/wallet.png">
                </div>
                <div class="text">
                    <h3>Contribution received <span>New</span></h3>
                    <p>Peter Otieno paid Ksh 5000 via M-Pesa</p>
                    <p class="time">2 hrs ago</p>
                </div>
            </div>

            <div class="notification-card">
                <div class="icon">
                    <img src="<?= BASE_URL ?>/app/views/admin/notifications/images/loan.png">
                </div>
                <div class="text">
                    <h3>loan Application <span>New</span></h3>
                    <p>John Kamau applied for a loan of KSh 30,000</p>
                    <p class="time">2 hrs ago</p>
                </div>
            </div>

            <div class="notification-card">
                <div class="icon">
                    <img src="<?= BASE_URL ?>/app/views/admin/notifications/images/loan.png">
                </div>
                <div class="text">
                    <h3>loan Application <span>New</span></h3>
                    <p>John Kamau applied for a loan of KSh 30,000</p>
                    <p class="time">2 hrs ago</p>
                </div>
            </div>

            <div class="notification-card">
                <div class="icon">
                    <img src="<?= BASE_URL ?>/app/views/admin/notifications/images/loan.png">
                </div>
                <div class="text">
                    <h3>loan Application <span>New</span></h3>
                    <p>John Kamau applied for a loan of KSh 30,000</p>
                    <p class="time">2 hrs ago</p>
                </div>
            </div>

            <div class="notification-card">
                <div class="icon">
                    <img src="<?= BASE_URL ?>/app/views/admin/notifications/images/loan.png">
                </div>
                <div class="text">
                    <h3>loan Application <span>New</span></h3>
                    <p>John Kamau applied for a loan of KSh 30,000</p>
                    <p class="time">2 hrs ago</p>
                </div>
            </div>
        </section>
    </div>
</body>

</html>