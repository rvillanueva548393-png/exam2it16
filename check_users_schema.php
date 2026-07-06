<?php
$conn = mysqli_connect('localhost', 'root', '', 'infosec_lab');
if (!$conn) {
    echo "CONN FAIL\n";
    exit(1);
}
$res = mysqli_query($conn, 'DESCRIBE users');
if (!$res) {
    echo 'DESCRIBE failed: ' . mysqli_error($conn) . "\n";
    exit(1);
}
while ($row = mysqli_fetch_assoc($res)) {
    echo $row['Field'] . ':' . $row['Type'] . "\n";
}
?>