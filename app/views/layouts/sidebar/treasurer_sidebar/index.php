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
                <img src="<?= BASE_URL ?>/app/views/layouts/sidebar/icons/left-arrow.png">
            </div>
        </div>
        <ul>
            <li>
                <a href="">
                    <div class="content">
                        <div class="icon">
                            <img src="<?= BASE_URL ?>/app/views/layouts/sidebar/icons/masonry.png">
                        </div>
                        <p>Dashboard</p>
                    </div>
                </a>
            </li>

            <li>
                <a href="">
                    <div class="content">
                        <div class="icon">
                            <img src="<?= BASE_URL ?>/app/views/layouts/sidebar/icons/donation.png">
                        </div>
                        <p>Contributions</p>
                    </div>
                </a>
            </li>


            <li>
                <a href="">
                    <div class="content">
                        <div class="icon">
                            <img src="<?= BASE_URL ?>/app/views/layouts/sidebar/icons/people.png">
                        </div>
                        <p>Members</p>
                    </div>
                </a>
            </li>


            <li>
                <a href="">
                    <div class="content">
                        <div class="icon">
                            <img src="<?= BASE_URL ?>/app/views/layouts/sidebar/icons/loan.png">
                        </div>
                        <p>Loans</p>
                    </div>
                </a>
            </li>

            <li>
                <a href="">
                    <div class="content">
                        <div class="icon">
                            <img src="<?= BASE_URL ?>/app/views/layouts/sidebar/icons/retribution.png">
                        </div>
                        <p>Fines</p>
                    </div>
                </a>
            </li>

            <li>
                <a href="">
                    <div class="content">
                        <div class="icon">
                            <img src="<?= BASE_URL ?>/app/views/layouts/sidebar/icons/report.png">
                        </div>
                        <p>Reports</p>
                    </div>
                </a>
            </li>

            <li>
                <a href="">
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

            <div class="logout">
                <div class="icon">
                    <img src="<?= BASE_URL ?>/app/views/layouts/sidebar/icons/logout.png">
                </div>
                <div class="text">Logot</div>
            </div>

        </div>
    </div>

</aside>

<!-- </body>

</html> -->