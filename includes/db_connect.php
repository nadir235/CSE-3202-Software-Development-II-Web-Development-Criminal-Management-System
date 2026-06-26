<?php
/**
 * Database Connection
 * Criminal Management System
 * Project by: SK. NADIRUL HAQUE NADIR | ID: 11230121155 | 6th Semester
 *
 * If you changed your MySQL username/password in XAMPP, update below.
 * Default XAMPP MySQL has username "root" and an EMPTY password.
 */

$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "criminal_management_system";

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error() .
        "<br><br>Make sure XAMPP's Apache and MySQL are running, " .
        "and that you imported database.sql in phpMyAdmin.");
}

mysqli_set_charset($conn, "utf8mb4");
?>
