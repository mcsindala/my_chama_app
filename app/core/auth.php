<?php
// session_start();

require_once BASE_PATH . "/app/config/config.php";

// if (!isset($_SESSION['user_id'])) {
//     header("Location: " . BASE_PATH . "/public/login.php");
//     exit;
// }


function requireRole($role)
{
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== $role) {
        header("Location: " . BASE_PATH . "/public/login.php");
        exit;
    }
}
