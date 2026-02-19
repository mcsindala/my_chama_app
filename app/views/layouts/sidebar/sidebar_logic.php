<?php
if (!isset($_SESSION["role"])) {
    echo "Sisebar error: user role not set";
    return;
}

switch ($_SESSION["role"]) {
    case "admin":
        require_once __DIR__ . "/admin_sidebar/index.php";
        break;

    case "treasurer":
        require_once __DIR__ . "/treasurer_sidebar/index.php";
        break;

    case "member":
        require_once __DIR__ . "/member_sidebar/index.php";
        break;

    default:
        echo "Sidebar error: invalid role";
}
