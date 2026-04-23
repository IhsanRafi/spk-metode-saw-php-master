<?php
// Set connection timeout
$konek = new mysqli('localhost', 'root', '', 'spksaw', 3306);

// Set timeout
$konek->options(MYSQLI_OPT_CONNECT_TIMEOUT, 5);
if (defined('MYSQLI_OPT_READ_TIMEOUT')) {
    $konek->options(MYSQLI_OPT_READ_TIMEOUT, 5);
}
if (defined('MYSQLI_OPT_WRITE_TIMEOUT')) {
    $konek->options(MYSQLI_OPT_WRITE_TIMEOUT, 5);
}

if ($konek->connect_errno) {
    die("Database Error: " . $konek->connect_error);
}

// Set charset
$konek->set_charset("utf8mb4");
?>