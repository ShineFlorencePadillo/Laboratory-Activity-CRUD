<?php
// db_connect.php
$host = 'localhost';
$user = 'root';
$pass = ''; // default for XAMPP/WAMP. Put your MySQL password here if you set one.
$dbname = 'student_lab';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}
?>
