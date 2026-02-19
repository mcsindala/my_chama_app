<?php
require_once __DIR__ . "/../../../core/bootstrap.php";

$user_id = $_SESSION["user"]["user_id"];

if (isset($_POST["add-member"])) {
    header("Location: " . BASE_URL . "/app/views/admin/add-member/add_member.php");
    exit;
}

try {
    $stmt = $conn->prepare(
        "SELECT 
                u.id,
                u.first_name,
                u.last_name,
                u.email,
                u.phone_number,
                u.role,
                u.status,
                COALESCE(SUM(c.amount), 0) AS total_contributions
            FROM users u
            LEFT JOIN contributions c 
                ON u.id = c.user_id 
                AND c.status = 'completed'
            GROUP BY u.id
        "
    );
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching users from the database. " . $e->getMessage());
}



require_once BASE_PATH . "/app/views/layouts/sidebar/admin_sidebar/index.php";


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
                <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
                    <button name="add-member">
                        <img src="<?= BASE_URL ?>/app/views/admin/members/images/plus.png">
                        Add Member
                    </button>
                </form>

                <!-- <a href="<?= BASE_URL ?>/app/views/admin/add-member/add_member.php" class="btn">
                    <img src="<?= BASE_URL ?>/app/views/admin/members/images/plus.png">
                    Add Member
                </a> -->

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
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="6">No members found at the moment</td>
                        </tr>
                    <?php else: ?>

                        <?php foreach ($users as $user): ?>

                            <tr>
                                <td>
                                    <div class="info info-1">
                                        <div class="picture">
                                            <img src="<?= BASE_URL ?>/app/views/admin/members/images/user.png">
                                        </div>
                                        <div class="names">
                                            <h3><?= $user['first_name'] . ' ' . $user['last_name']; ?></h3>
                                            <p><?= $user['email']; ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="info info-2">
                                        <div class="names">
                                            <h3><?= $user['phone_number']; ?></h3>
                                            <p><?= $user['email']; ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <p><?= $user['role']; ?></p>
                                </td>

                                <td>
                                    <p><?= $user['status']; ?></p>
                                </td>

                                <td>
                                    <?php if ($user['role'] === 'admin'): ?>
                                        <p class="na">N/A</p>
                                    <?php else: ?>
                                        <p>Ksh <?= number_format($user['total_contributions']) ?></p>
                                    <?php endif; ?>
                                </td>


                                <td>
                                    <button class="action-btn" data-member-id="1">
                                        &vellip;
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>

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