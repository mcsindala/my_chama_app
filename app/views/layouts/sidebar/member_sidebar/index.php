<?php
require_once __DIR__ . "/../../../../core/bootstrap.php";
?>

<aside id="sidebar">
    <div class="sidebar">
        <div class="chama-logo">
            <div class="logo">
                <img src="<?= BASE_URL ?>/app/views/layouts/sidebar/icons/favicon-2.png">
            </div>
            <div class="text">
                <h1>My Chama</h1>
                <p>Management</p>
            </div>
            <div class="close-btn" id="close-btn">
                <!-- <img src="<?= BASE_URL ?>/app/views/layouts/sidebar/icons/left-arrow.png"> -->
                <img
                    id="toggle-icon"
                    data-expand-icon="<?= BASE_URL ?>/app/views/layouts/sidebar/icons/more.png"
                    data-collapse-icon="<?= BASE_URL ?>/app/views/layouts/sidebar/icons/left-arrow.png"
                    src="<?= BASE_URL ?>/app/views/layouts/sidebar/icons/left-arrow.png">
            </div>
        </div>
        <ul>
            <li>
                <a href="<?= BASE_URL ?>/app/views/member/dashboard/index.php">
                    <div class="content">
                        <div class="icon">
                            <img src="<?= BASE_URL ?>/app/views/layouts/sidebar/icons/masonry.png">
                        </div>
                        <p>My Dashboard</p>
                    </div>
                </a>
            </li>

            <li>
                <a href="<?= BASE_URL ?>/app/views/member/contributions/contributions.php">
                    <div class="content">
                        <div class="icon">
                            <img src="<?= BASE_URL ?>/app/views/layouts/sidebar/icons/donation.png">
                        </div>
                        <p>My Contributions</p>
                    </div>
                </a>
            </li>

            <li>
                <a href="<?= BASE_URL ?>/app/views/member/loans/loans.php">
                    <div class="content">
                        <div class="icon">
                            <img src="<?= BASE_URL ?>/app/views/layouts/sidebar/icons/loan.png">
                        </div>
                        <p>My Loans</p>
                    </div>
                </a>
            </li>

            <li>
                <a href="<?= BASE_URL ?>/app/views/member/notifications/notifications.php">
                    <div class="content">
                        <div class="icon">
                            <img src="<?= BASE_URL ?>/app/views/layouts/sidebar/icons/bell.png">
                        </div>
                        <p>Notifications</p>
                    </div>
                </a>
            </li>

        </ul>

        <div class="user-id">
            <div class="content">
                <h2 class="user-name"><?= htmlspecialchars($_SESSION["user"]["first_name"] . " " . $_SESSION["user"]["last_name"]) ?></h2>
                <p class="user-role"><?= ucfirst(htmlspecialchars($_SESSION["user"]["role"])) ?></p>
            </div>

            <!-- <div class="logout">
                <div class="icon">
                    <img src="<?= BASE_URL ?>/app/views/layouts/sidebar/icons/logout.png">
                </div>
                <div class="text">Logot</div>
            </div> -->

            <a class="logout" href="<?= BASE_URL ?>/public/logout.php" class="logout">
                <div class="icon">
                    <img src="<?= BASE_URL ?>/app/views/layouts/sidebar/icons/logout.png">
                </div>
                <div class="text">Logout</div>
            </a>

        </div>
    </div>

</aside>