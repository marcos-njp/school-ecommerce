<?php
// api/orders.php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

require_once '../config/db.php';

// 1. Capture raw input
$input = file_get_contents("php://input");
$data = json_decode($input, true);

// 2. Validate Input
if (!isset($data['user_id']) || !isset($data['items']) || empty($data['items'])) {
    http_response_code(400);
    echo json_encode(["message" => "No items provided for checkout."]);
    exit;
}

$user_id = intval($data['user_id']);
$items = $data['items']; // Array of items from frontend
$total_amount = 0;
$clean_items = [];

// 3. Calculate Total (Verify prices against DB for security)
foreach ($items as $item) {
    $pid = intval($item['id']); // Ensure ID is integer
    // Fetch real price from DB
    $query = $conn->query("SELECT price FROM products WHERE id = $pid");
    if ($query && $query->num_rows > 0) {
        $db_row = $query->fetch_assoc();
        $real_price = floatval($db_row['price']);
        
        $clean_items[] = [
            'id' => $pid,
            'price' => $real_price,
            'quantity' => 1 // Defaulting to 1 for this exam scope
        ];
        $total_amount += $real_price;
    }
}

if (empty($clean_items)) {
    http_response_code(400);
    echo json_encode(["message" => "Invalid items in cart."]);
    exit;
}

// 4. Create Order
$stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, status, created_at) VALUES (?, ?, 'pending', NOW())");
$stmt->bind_param("id", $user_id, $total_amount);

if ($stmt->execute()) {
    $order_id = $conn->insert_id;

    // 5. Insert Order Items
    $item_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price_at_purchase) VALUES (?, ?, ?, ?)");
    
    foreach ($clean_items as $item) {
        $qty = 1; // Hardcoded for simplicity as per previous logic
        $item_stmt->bind_param("iiid", $order_id, $item['id'], $qty, $item['price']);
        $item_stmt->execute();
    }

    // 6. Clear Database Cart (Cleanup)
    $conn->query("DELETE FROM cart WHERE user_id = $user_id");

    echo json_encode([
        "message" => "Order placed successfully",
        "order_id" => $order_id,
        "total" => $total_amount
    ]);
} else {
    http_response_code(500);
    echo json_encode(["message" => "Database Error: " . $conn->error]);
}

$conn->close();
?>