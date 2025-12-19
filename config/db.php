<?php
$conn = new mysqli("localhost", "root", "", "db_safe_locker");
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("DB Error");
}
session_start();
?>
