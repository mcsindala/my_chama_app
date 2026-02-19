<?php
require_once __DIR__ . "/../app/core/bootstrap.php";

// require_once __DIR__ . "/../app/config/config.php";
// require_once BASE_PATH . "/app/config/db.php";

// echo DBNAME . " DataBase is active";

$msg = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['userRole'])) {
        $msg = "Please select either (Admin, Treasurer, or Memmer) to login";
        header("Location: login.php?msg=$msg");
        exit;
    }

    if (empty($_POST['email']) && empty($_POST['password']) && empty($_POST['userRole'])) {
        $msg = "Please fill in all fields";
        header("Location: login.php?msg=$msg");
        exit;
    } else {
        $userRole = $_POST['userRole'] ?? null;
        $email = trim($_POST["email"]);
        $password = $_POST["password"];

        if (isset($_POST['login'])) {
            $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
            $stmt->execute([":email" => $email]);

            $user = $stmt->fetch();

            if (!$user) {
                $msg = "Invalid email or password";
                header("Location: login.php?msg=$msg");
                exit;
            } elseif ($user['role'] !== $userRole) {
                $msg = "Unauthorized role selection. " . ucfirst($user['role']) . "s only";
                header("Location: login.php?msg=$msg");
                exit;
            } elseif ($user["status"] !== "active") {
                $msg = "Your account inactive. Please contact admin";
                header("Location: login.php?msg=$msg");
                exit;
            } elseif (!password_verify($password, $user["password"])) {
                $msg = "Incorrect password. Please try again";
                header("Location: login.php?msg=$msg");
                exit;
            } else {
                session_start();

                $_SESSION["user"] = [
                    "user_id" => $user['id'],
                    "first_name" => $user['first_name'],
                    "last_name" => $user['last_name'],
                    "role" => $user['role']
                ];

                // $_SESSION["user_id"] = $user["id"];
                // $_SESSION["name"] = $user["first_name"] . " " . $user["last_name"];
                // $_SESSION["role"] = $user["role"];


                switch ($user['role']) {
                    case "admin":
                        header("Location: " . BASE_URL . "/app/views/admin/dashboard/dashboard.php");
                        break;

                    case "treasurer":
                        header("Location: " . BASE_URL . "/app/views/treasurer/dashboard/dashboard.php");
                        break;

                    case "member":
                        header("Location: " . BASE_URL . "/app/views/member/dashboard/index.php");
                        break;

                    default:
                        $msg = "Please select either (Admin, Treasurer, or Memmer) to login";
                        header("Location: login.php?msg=$msg");
                }
                exit;
            }
        }
    }
} else {
    header("Location: login.php");
    exit;
}
