<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    exit('Unauthorized');
}
include '../includes/db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_order') {
    $type = $_POST['type']; // 'credited' or 'cost'
    $orderData = json_decode($_POST['orderData'], true);

    $table = ($type === 'credited') ? 'credited_amount' : (($type === 'cost') ? 'cost_amount' : '');
    
    if($table && is_array($orderData)) {
        foreach($orderData as $item) {
            $id = (int)$item['id'];
            $orderIndex = (int)$item['order'];
            $conn->query("UPDATE $table SET display_order = $orderIndex WHERE id = $id");
        }
        echo 'Success';
    } else {
        echo 'Error';
    }
}
?>