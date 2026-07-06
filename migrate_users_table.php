<?php
$conn = mysqli_connect('localhost', 'root', '', 'infosec_lab');
if (!$conn) {
    echo "CONN FAIL\n";
    exit(1);
}

$res = mysqli_query($conn, 'ALTER TABLE users CHANGE password password_hash varchar(255) NOT NULL');
if (!$res) {
    echo 'ALTER FAIL: ' . mysqli_error($conn) . "\n";
    exit(1);
}

$hash = password_hash('admin123', PASSWORD_DEFAULT);
$hash_safe = mysqli_real_escape_string($conn, $hash);
$res = mysqli_query($conn, "UPDATE users SET password_hash='$hash_safe' WHERE username='admin'");
if (!$res) {
    echo 'UPDATE FAIL: ' . mysqli_error($conn) . "\n";
    exit(1);
}

echo "OK\n";
?>