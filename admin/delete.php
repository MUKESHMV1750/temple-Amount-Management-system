<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { exit(); }
include '../includes/db.php';

$type = $_GET['type'] ?? '';
$id = $_GET['id'] ?? 0;
$table = ($type === 'cost') ? 'cost_amount' : 'credited_amount';

$conn->query("DELETE FROM $table WHERE id=$id");
header("Location: {$type}_amount.php");
exit();
?>