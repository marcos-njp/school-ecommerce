<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");

require_once '../config/db.php';

// Hardcode user ID for this exam
$user_id = 2; 

// 1. Fetch all orders for this user, newest first
$sql = "SELECT id, total_amount, status, created_at 
        FROM orders 
        WHERE user_id = ? 
        ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$orders = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $order_id = $row['id'];
        
        // 2. For each order, fetch the items inside it
        $items_sql = "SELECT p.name, oi.quantity, oi.price_at_purchase 
                      FROM order_items oi 
                      JOIN products p ON oi.product_id = p.id 
                      WHERE oi.order_id = ?";
        
        $items_stmt = $conn->prepare($items_sql);
        $items_stmt->bind_param("i", $order_id);
        $items_stmt->execute();
        $items_result = $items_stmt->get_result();
        
        $items = [];
        while($item_row = $items_result->fetch_assoc()) {
            $items[] = $item_row;
        }
        
        // 3. Attach the items array to the order
        $row['items'] = $items;
        $orders[] = $row;
    }
}

echo json_encode($orders);
$conn->close();
?>