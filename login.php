<?php
include("db.php");
include("auth.php");

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $csrf_token = trim($_POST['csrf_token'] ?? '');

    if (!verify_csrf_token($csrf_token)) {
        $error = 'Invalid form submission.';
    } elseif (!validate_required($username) || !validate_required($password)) {
        $error = 'Username and password are required.';
    } else {
        $stmt = mysqli_prepare($conn, 'SELECT password_hash FROM users WHERE username = ?');
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $password_hash);
        if (mysqli_stmt_fetch($stmt) && password_verify($password, $password_hash)) {
            mysqli_stmt_close($stmt);
            login_user($username);
            header('Location: dashboard.php');
            exit();
        }
        mysqli_stmt_close($stmt);
        $error = 'Invalid username or password.';
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="page">
        <div class="header">
            <h1>Admin Login</h1>
            <p>Secure access to student records and management.</p>
        </div>

        <div class="card">
            <?php if ($error): ?>
                <div class="error"><?php echo html_escape($error); ?></div>
                <script>
                    alert('<?php echo addslashes(html_escape($error)); ?>');
                </script>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo html_escape(generate_csrf_token()); ?>">

                <div class="form-group">
                    <label for="username">Username</label>
                    <input id="username" type="text" name="username" placeholder="Enter your username"
                        value="<?php echo html_escape($username); ?>">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" placeholder="Enter your password">
                </div>

                <div class="button-row">
                    <button type="submit" name="login" class="btn-primary">Login</button>
                </div>
            </form>
        </div>
    </div>

</body>

</html>