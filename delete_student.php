<?php
include('auth.php');
include('db.php');
require_login();

$id = $_POST['id'] ?? '';
$csrf_token = trim($_POST['csrf_token'] ?? '');
if (!verify_csrf_token($csrf_token) || !validate_int($id)) {
    header('Location: dashboard.php');
    exit();
}

$id = (int) $id;
$stmt = mysqli_prepare($conn, 'DELETE FROM students WHERE id = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header('Location: dashboard.php');
exit();
?>