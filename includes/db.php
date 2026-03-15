<?php
// Default DB connection
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'amount_system';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Auto-fix: Rename 'message' to 'name' if the old column still exists
$check_col = $conn->query("SHOW COLUMNS FROM credited_amount LIKE 'message'");
if($check_col && $check_col->num_rows > 0) {
    $conn->query("ALTER TABLE credited_amount CHANGE message name varchar(255)");
    $conn->query("ALTER TABLE cost_amount CHANGE message name varchar(255)");
}
?>