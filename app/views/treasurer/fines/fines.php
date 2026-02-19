<?php
require_once __DIR__ . "/../../../config/config.php";
require_once BASE_PATH . "/app/views/layouts/sidebar/admin_sidebar/index.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fines</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/app/views/layouts/sidebar/sidebar.css">
    <script src="<?= BASE_URL ?>/app/views/layouts/sidebar/sidebar.js" defer></script>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="fines">
        <header>
            <h1>Fines</h1>
            <p>Track and Manage member fines and penalties</p>
        </header>

        <section class="overview">
            <div class="card">
                <div class="text">
                    <p>Total fines</p>
                    <h2>Ksh 24,000</h2>
                </div>
                <div class="icon">
                    <img src="<?= BASE_URL ?>/app/views/admin/fines/images/exclamation-mark.png">
                </div>
            </div>

            <div class="card">
                <div class="text">
                    <p>Collected</p>
                    <h2>Ksh 19,000</h2>
                </div>
                <div class="icon">
                    <img src="<?= BASE_URL ?>/app/views/admin/fines/images/wallet.png">
                </div>
            </div>

            <div class="card">
                <div class="text">
                    <p>Outstanding</p>
                    <h2>Ksh 5,000</h2>
                </div>
                <div class="icon">
                    <img src="<?= BASE_URL ?>/app/views/admin/fines/images/clock.png">
                </div>
            </div>

        </section>

        <div class="all-fines">
            <h1>All fines</h1>

            <div class="fine-card">
                <div class="fine-info">
                    <div class="icon">
                        <img src="<?= BASE_URL ?>/app/views/admin/fines/images/checked-data.png">
                    </div>
                    <div class="text">
                        <h2>David Njoroge</h2>
                        <p>Late payment - <span>December 2023</span></p>
                        <p class="paid">2024-01-13</p>
                    </div>
                </div>
                <div class="details">
                    <h2>Ksh 950</h2>
                    <span>Paid</span>
                </div>
            </div>

            <div class="fine-card">
                <div class="fine-info">
                    <div class="icon">
                        <img src="<?= BASE_URL ?>/app/views/admin/fines/images/checked-data.png">
                    </div>
                    <div class="text">
                        <h2>David Njoroge</h2>
                        <p>Late payment - <span>December 2023</span></p>
                        <p class="paid">2024-01-13</p>
                    </div>
                </div>
                <div class="details">
                    <h2>Ksh 950</h2>
                    <span>Paid</span>
                </div>
            </div>
        </div>
    </div>
</body>

</html>