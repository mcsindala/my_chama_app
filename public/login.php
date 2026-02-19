<?php
require_once __DIR__ . "/../app/core/bootstrap.php";

// require_once __DIR__ . "/../app/config/config.php";
// require_once BASE_PATH . "/app/config/db.php";
$msg = $_GET["msg"] ?? null;


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asset Alliance</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Monoton&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Satisfy&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Monoton&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Satisfy&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/boxicons/2.1.0/dist/boxicons.js">
    <!-- <script defer src="login.js"></script> -->
    <script defer src="<?= BASE_URL ?>/public/login.js"></script>
</head>

<body>

    <div class="login-page">
        <div class="aside">
            <div class="title">
                <div class="logo">
                    <div class="icon">
                        <img src="<?= BASE_URL ?>/storage/site_images/index_images/icons/favicon-2.png">
                    </div>
                    <div class="text">
                        <h1>Alliance Asset</h1>
                    </div>
                </div>
                <p>Your Trusted Chama Management System. M-Pesa Integrated Group Savings.</p>
            </div>

            <div class="info">
                <div class="info-txt">
                    <p>
                        "Managing our Chama has never been easier.
                        The M-Pesa integration is seamless!"<br><br>
                        — Sarah Wambui, Chama Treasurer
                    </p>
                </div>
            </div>

            <div class="rates">
                <div class="rate">
                    <h1>500&plus;</h1>
                    <p>Active Chamas</p>
                </div>
                <div class="rate">
                    <h1>Ksh 50M&plus;</h1>
                    <p>Managed monthly</p>
                </div>

            </div>
        </div>

        <div class="login">
            <div class="top">
                <!-- <div class="logo">
                    <div class="icon"><img src="/images/wallet.png" alt=""></div>
                    <h1>Chama Manager</h1>
                </div> -->

                <h2>Welcome Back</h2>
                <p>Signin to your account to continue</p>
            </div>

            <div class="role">
                <p>Select Role</p>

                <div class="users">
                    <div class="user" data-role="admin">
                        <div class="icon"><i class="fa-solid fa-shield fa-2xl" style="color: #ababab;"></i></div>
                        <div class="text">
                            <h1>Admin</h1>
                            <p>Full System Access</p>
                        </div>
                    </div>

                    <div class="user" data-role="treasurer">
                        <div class="icon"><i class="fa-solid fa-users fa-2xl" style="color: #ababab;"></i></div>
                        <div class="text">
                            <h1>Treasurer</h1>
                            <p>Financial management</p>
                        </div>
                    </div>

                    <div class="user" data-role="member">
                        <div class="icon"><i class="fa-solid fa-user fa-2xl" style="color: #ababab;"></i></div>
                        <div class="text">
                            <h1>Member</h1>
                            <p>Personal account access</p>
                        </div>
                    </div>
                </div>


            </div>

            <div class="input-container">

                <?php if (isset($msg)): ?>
                    <div class="error-msg">
                        <?= $msg ?>
                    </div>
                <?php endif; ?>

                <form action="loginproc.php" method="post">
                    <div class="input-grp">
                        <label for="email">Email Address</label>
                        <input type="email" name="email" placeholder="youremail@example.com">
                        <!-- <?php if (isset($msg)): ?>
                            <style>
                                .input-grp input {
                                    border-color: tomato;
                                }
                            </style>
                        <?php endif; ?> -->
                        <span class="errorMsg"></span>
                    </div>
                    <div class="input-grp">
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password">
                        <img src="<?= BASE_URL ?>/storage/site_images/index_images/icons/hide.png" title="show" id="showPwd">
                    </div>

                    <div class="input-grp">
                        <input type="submit" value="Sign In" name="login">
                    </div>

                    <input type="hidden" name="userRole" id="userRole">

                    <p>Demo: Enter any email/password to login with selected role</p>
                </form>
            </div>

        </div>
    </div>

    <script>
        const BASE_URL = "<?= BASE_URL ?>";
    </script>

</body>

</html>