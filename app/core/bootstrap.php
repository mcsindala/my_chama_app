<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

//Load global config
require_once __DIR__ . "/../config/config.php";
require_once BASE_PATH . "/app/config/db.php";

//load core helpers
require_once BASE_PATH . "/app/core/auth.php";
require_once BASE_PATH . "/app/core/helpers.php";
