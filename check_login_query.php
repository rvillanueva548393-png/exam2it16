<?php
require 'db.php';
if (!$conn) {
    echo "DB FAIL\n";
    exit(1);
}

$stmt = mysqli_prepare($conn, 'SELECT password_hash FROM users WHERE username = ?');
if (!$stmt) {
    echo "PREPARE FAIL: " . mysqli_error($conn) . "\n";
    exit(1);
}
$username = 'admin';
mysqli_stmt_bind_param($stmt, 's', $username);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $hash);
mysqli_stmt_fetch($stmt);
if ($hash === null) {
    echo "NO HASH\n";
} else {
    echo "HASH LEN=" . strlen($hash) . "\n";
}
mysqli_stmt_close($stmt);
?>