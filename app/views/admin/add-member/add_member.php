<?php
require_once __DIR__ . "/../../../core/bootstrap.php";

// requireRole("admin");

$msg = null;

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $profileImage = 'default.png';

    if (!empty($_FILES['profileUpload']['name'])) {

        require_once BASE_PATH . '/app/helpers/upload_profile_picture.php';

        $uploadResult = uploadProfilePicture($_FILES['profileUpload']);

        if (!$uploadResult['success']) {
            $msg = $uploadResult['message'];
        } else {
            $profile_picture = $uploadResult['filename'];
        }
    }

    if (isset($_POST['cancel'])) {
        header("Location: " . BASE_URL . "/app/views/admin/members/members.php");;
        exit;
    }

    if (isset($_POST['create_user'])) {

        if (
            empty($_POST['first_name']) ||
            empty($_POST['last_name']) ||
            empty($_POST['email']) ||
            empty($_POST['phone_number']) ||
            empty($_POST['role']) ||
            empty($_POST['status']) ||
            empty($_POST['created_at']) ||
            empty($_POST['password'])
        ) {
            $msg = "All fields are required! You must fill all the details above to add a member";
        } else {
            if ($msg === null) {
                $user_data = [
                    'first_name' => $_POST['first_name'],
                    'last_name' => $_POST['last_name'],
                    'email' => $_POST['email'],
                    'phone_number' => $_POST['phone_number'],
                    'role' => $_POST['role'],
                    'status' => $_POST['status'],
                    'created_at' => $_POST['created_at'],
                    'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
                    'profile_picture' => $profile_picture
                ];


                try {
                    $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, profile_picture, email, phone_number, role, status, created_at, password) 
                                            VALUES (:first_name, :last_name, :profile_picture, :email, :phone_number, :role, :status, :created_at, :password)");

                    $stmt->execute($user_data);

                    header("Location: " . BASE_URL . "/app/views/admin/members/members.php");
                    exit;
                } catch (PDOException $e) {
                    die("User not created. Something went wrong! " . $e->getMessage());
                }
            }
        }
    }
}


require_once BASE_PATH . "/app/views/layouts/sidebar/admin_sidebar/index.php";


?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Member</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/app/views/layouts/sidebar/sidebar.css">
    <script defer src="<?= BASE_URL ?>/app/views/layouts/sidebar/sidebar.js"></script>
    <link rel="stylesheet" href="style.css">
    <script defer src="script.js"></script>
</head>

<body>

    <section class="add-member">
        <div class="header">
            <h1>Add new member to your chama</h1>
            <p>Create new profile here.</p>
        </div>

        <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" enctype="multipart/form-data" class="member-info">
            <div class="profile-picture">
                <div class="picture">
                    <img id="profilePreview" src="<?= BASE_URL ?>/app/views/admin/add-member/images/mc.jpg">
                </div>
                <label for="profileUpload" class="icon">
                    <img src="<?= BASE_URL ?>/app/views/admin/add-member/images/plus.png" title="Change profile picture">
                </label>

                <input type="file" id="profileUpload" name="profileUpload" accept="image/*" hidden>
                <p>Change profile picture</p>
            </div>

            <div class="form-section">
                <div class="form">

                    <div class="input-grp">
                        <label for="first_name">First Name</label>
                        <input type="text" name="first_name">
                    </div>

                    <div class="input-grp">
                        <label for="last_name">Last Name</label>
                        <input type="text" name="last_name">
                    </div>

                    <div class="input-grp">
                        <label for="email">Email</label>
                        <input type="email" name="email">
                    </div>

                    <div class="input-grp">
                        <label for="phone">Phone Number</label>
                        <input type="text" name="phone_number" placeholder="E.g., +254787120827">
                    </div>

                    <div class="input-grp">
                        <label for="role">Role</label>
                        <select name="role" id="role">
                            <option value="">Select</option>
                            <option value="admin">Admin</option>
                            <option value="treasurer">Treasurer</option>
                            <option value="member">Member</option>
                        </select>
                    </div>

                    <div class="input-grp">
                        <label for="status">Status</label>
                        <select name="status" id="status">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="suspended">Suspended</option>
                        </select>
                    </div>

                    <div class="input-grp">
                        <label for="created_at">Created At</label>
                        <input type="date" name="created_at">
                    </div>

                    <div class="input-grp pwd">
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password">
                        <!-- <img src="hide.png" alt="" id="showPwd"> -->
                        <img src="<?= BASE_URL ?>/storage/site_images/index_images/icons/hide.png" title="show" id="showPwd">
                    </div>

                </div>

                <?php if (isset($msg)): ?>
                    <div class="error-msg">
                        <?= $msg ?>
                    </div>
                <?php endif; ?>

                <div class="footer-section">
                    <div class="notification">
                        <div class="checkbox">
                            <input type="checkbox" name="send_email" value="1">
                        </div>

                        <div class="text">
                            <h2>Email Notification</h2>
                            <p>Notify the user that their account is created</p>
                        </div>
                    </div>
                    <div class="create-btn">
                        <button type="submit" name="cancel">Cancel</button>
                        <button type="submit" name="create_user">Create User</button>
                    </div>
                </div>
            </div>
        </form>
    </section>

    <script>
        const BASE_URL = "<?= BASE_URL ?>";
    </script>
</body>

</html>