<?php
include('auth.php');
include('db.php');
require_login();

$error = '';
$student_id = '';
$fullname = '';
$email = '';
$course = '';
$course_description = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $student_id = trim($_POST['student_id'] ?? '');
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $course = trim($_POST['course'] ?? '');
    $course_description = trim($_POST['course_description'] ?? '');
    $csrf_token = trim($_POST['csrf_token'] ?? '');

    if (!verify_csrf_token($csrf_token)) {
        $error = 'Invalid form submission.';
    } elseif (!validate_required($student_id) || !validate_required($fullname) || !validate_required($email) || !validate_required($course)) {
        $error = 'Student ID, full name, email, and course are required.';
    } elseif (!validate_email($email)) {
        $error = 'Please enter a valid email address.';
    } else {
        $stmt = mysqli_prepare($conn, 'SELECT id FROM students WHERE student_id = ? OR email = ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 'ss', $student_id, $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $error = 'This student ID or email is already in the record.';
            mysqli_stmt_close($stmt);
        } else {
            mysqli_stmt_close($stmt);
            $stmt = mysqli_prepare($conn, 'INSERT INTO students (student_id, fullname, email, course, course_description) VALUES (?, ?, ?, ?, ?)');
            mysqli_stmt_bind_param($stmt, 'sssss', $student_id, $fullname, $email, $course, $course_description);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            header('Location: dashboard.php');
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="page">
        <div class="header">
            <h1>Add New Student</h1>
            <p>Enter student details to add a record to the system.</p>
        </div>

        <div class="card">
            <?php if ($error): ?>
                <div class="error"><?php echo html_escape($error); ?></div>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo html_escape(generate_csrf_token()); ?>">

                <div class="form-group">
                    <label for="student_id">Student ID</label>
                    <input id="student_id" type="text" name="student_id" value="<?php echo html_escape($student_id); ?>"
                        placeholder="Enter student ID">
                </div>

                <div class="form-group">
                    <label for="fullname">Full Name</label>
                    <input id="fullname" type="text" name="fullname" value="<?php echo html_escape($fullname); ?>"
                        placeholder="Student full name">
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="<?php echo html_escape($email); ?>"
                        placeholder="Email address">
                </div>

                <div class="form-group">
                    <label for="course">Course</label>
                    <input id="course" type="text" name="course" value="<?php echo html_escape($course); ?>"
                        placeholder="Course name">
                </div>

                <div class="form-group">
                    <label for="course_description">Course Description</label>
                    <input id="course_description" type="text" name="course_description"
                        value="<?php echo html_escape($course_description); ?>" placeholder="Course description">
                </div>

                <div class="button-row">
                    <button type="submit" name="add" class="btn-primary">Add Student</button>
                    <a href="dashboard.php" class="btn-secondary">Back to Dashboard</a>
                </div>
            </form>
        </div>
    </div>

</body>

</html>