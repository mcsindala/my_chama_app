<?php

require_once __DIR__ . "/../../../config/config.php";
require_once BASE_PATH . "/app/views/layouts/sidebar/admin_sidebar/index.php";

if (isset($_POST["add-member"])) {
    header("Location: " . BASE_PATH . "/app/views/admin/add-member/createUser.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Members</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/app/views/layouts/sidebar/sidebar.css">
    <script src="<?= BASE_URL ?>/app/views/layouts/sidebar/sidebar.js" defer></script>
    <link rel="stylesheet" href="style.css">
    <script defer src="script.js"></script>
</head>

<body>

    <section class="dashboard">
        <div class="header">
            <div class="title">
                <h1>Members</h1>
                <p>Manage your chama members</p>
            </div>

            <div class="add-member">
                <form action="" method="post">
                    <button name="add-member">
                        <img src="<?= BASE_URL ?>/app/views/admin/members/images/plus.png">
                        Add Member
                    </button>
                </form>
            </div>
        </div>

        <div class="search">
            <img src="<?= BASE_URL ?>/app/views/admin/members/images/magnifying-glass.png">
            <input type="search" placeholder="Search members">
        </div>

        <div class="members">
            <table>
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Contact</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Contributions</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>
                            <div class="info info-1">
                                <div class="picture">
                                    <img src="<?= BASE_URL ?>/app/views/admin/members/images/user.png">
                                </div>
                                <div class="names">
                                    <h3>George Mwangi</h3>
                                    <p>geogemwangi@gmail.com</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="info info-2">
                                <!-- <div class="picture"></div> -->
                                <div class="names">
                                    <h3>+254787236154</h3>
                                    <p>geogemwangi@gmail.com</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <p>admin</p>
                        </td>

                        <td>
                            <p>active</p>
                        </td>

                        <td>
                            <p>Ksh 60,000</p>
                        </td>

                        <td>
                            <!-- <div class="action">
                                <p>&vellip;</p>
                            </div>                       -->

                            <button class="action-btn" data-member-id="1">
                                &vellip;
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="info info-1">
                                <div class="picture">
                                    <img src="<?= BASE_URL ?>/app/views/admin/members/images/user.png">
                                </div>
                                <div class="names">
                                    <h3>George Mwangi</h3>
                                    <p>geogemwangi@gmail.com</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="info">
                                <!-- <div class="picture"></div> -->
                                <div class="names">
                                    <h3>+254787236154</h3>
                                    <p>geogemwangi@gmail.com</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <p>admin</p>
                        </td>

                        <td>
                            <p>active</p>
                        </td>

                        <td>
                            <p>Ksh 60,000</p>
                        </td>

                        <td>
                            <!-- <div class="action">
                                &vellip;
                            </div> -->

                            <button class="action-btn" data-member-id="1">
                                &vellip;
                            </button>

                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="info info-1">
                                <div class="picture">
                                    <img src="<?= BASE_URL ?>/app/views/admin/members/images/user.png">
                                </div>
                                <div class="names">
                                    <h3>George Mwangi</h3>
                                    <p>geogemwangi@gmail.com</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="info">
                                <!-- <div class="picture"></div> -->
                                <div class="names">
                                    <h3>+254787236154</h3>
                                    <p>geogemwangi@gmail.com</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <p>admin</p>
                        </td>

                        <td>
                            <p>active</p>
                        </td>

                        <td>
                            <p>Ksh 60,000</p>
                        </td>

                        <td>
                            <!-- <div class="action">
                                &vellip;
                            </div> -->
                            <button class="action-btn" data-member-id="1">
                                &vellip;
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="info info-1">
                                <div class="picture">
                                    <img src="<?= BASE_URL ?>/app/views/admin/members/images/user.png">
                                </div>
                                <div class="names">
                                    <h3>George Mwangi</h3>
                                    <p>geogemwangi@gmail.com</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="info">
                                <!-- <div class="picture"></div> -->
                                <div class="names">
                                    <h3>+254787236154</h3>
                                    <p>geogemwangi@gmail.com</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <p>admin</p>
                        </td>

                        <td>
                            <p>active</p>
                        </td>

                        <td>
                            <p>Ksh 60,000</p>
                        </td>

                        <td>
                            <!-- <div class="action">
                                &vellip;
                            </div> -->
                            <button class="action-btn" data-member-id="1">
                                &vellip;
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <ul class="action-list" id="actionMenu">
        <li data-action="view">View Profile</li>
        <li data-action="edit">Edit Member</li>
        <li data-action="contributions">View Contributions</li>
        <li data-action="remove">Remove member</li>
    </ul>
</body>

</html>