<?php

const HOST = "localhost";
const USER = "root";
const PASSWORD = "";
const DBNAME = "alliance_asset";
const CHARSET = "utf8mb4";

try {
    $dsn = "mysql:host=" . HOST . ";dbname=" . DBNAME . ";charset=" . CHARSET;
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ];

    $conn = new PDO($dsn, USER, PASSWORD, $options);

    // echo "Connected to " . DBNAME . " DataBase";
} catch (PDOException $e) {
    die("Connection Failed. Database doesn't exist or incorrect dabase name" . $e->getMessage());
}
