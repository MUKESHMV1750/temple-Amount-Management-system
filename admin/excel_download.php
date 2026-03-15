<?php
session_start();
include '../includes/db.php';

$type = $_GET['type'] ?? '';
$table = ($type === 'cost') ? 'cost_amount' : 'credited_amount';
$filename = $type . "_amount_data_" . date('Ymd') . ".xls";

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"$filename\"");

$result = $conn->query("SELECT id as S_No, date as Date, name as Name, amount as Amount FROM $table ORDER BY id DESC");

$isPrintHeader = false;
while ($row = $result->fetch_assoc()) {
    if (! $isPrintHeader) {
        echo implode("\t", array_keys($row)) . "\n";
        $isPrintHeader = true;
    }
    echo implode("\t", array_values($row)) . "\n";
}
exit();
?>