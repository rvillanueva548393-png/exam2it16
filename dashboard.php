<?php
include('auth.php');
include('db.php');
require_login();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="page">
        <div class="header">
            <h1>Dashboard</h1>
            <p>Manage your student records securely from one place.</p>
        </div>

        <div class="nav-links">
            <a href="add_student.php" class="btn-primary">Add Student</a>
            <a href="logout.php" class="btn-secondary">Logout</a>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th class="action-cell">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = mysqli_prepare($conn, 'SELECT id, student_id, fullname, email, course FROM students');
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_bind_result($stmt, $id, $student_id, $fullname, $email, $course);

                    while (mysqli_stmt_fetch($stmt)) {
                        ?>
                        <tr>
                            <td><?php echo html_escape((string) $id); ?></td>
                            <td><?php echo html_escape($student_id); ?></td>
                            <td><?php echo html_escape($fullname); ?></td>
                            <td><?php echo html_escape($email); ?></td>
                            <td><?php echo html_escape($course); ?></td>
                            <td>
                                <form method="POST" action="delete_student.php"
                                    onsubmit="return confirm('Are you sure you want to delete this record?');">
                                    <input type="hidden" name="id" value="<?php echo html_escape((string) $id); ?>">
                                    <input type="hidden" name="csrf_token"
                                        value="<?php echo html_escape(generate_csrf_token()); ?>">
                                    <button type="submit" class="btn-secondary">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php }
                    mysqli_stmt_close($stmt);
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>