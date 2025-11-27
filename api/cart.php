<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

require_once '../config/db.php';

// 1. Check Request Method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["message" => "Method Not Allowed"]);
    exit;
}

// 2. Get and Decode JSON Input
$data = json_decode(file_get_contents("php://input"), true);

// 3. Validation
if (!isset($data['product_id']) || !isset($data['quantity'])) {
    http_response_code(400);
    echo json_encode(["message" => "Missing product_id or quantity"]);
    exit;
}

$product_id = intval($data['product_id']);
$quantity = intval($data['quantity']);
$user_id = isset($data['user_id']) ? intval($data['user_id']) : 2; // Default to user ID 2 (John Doe) for testing

// 4. Check if product exists
$check_product = $conn->query("SELECT id FROM products WHERE id = $product_id");
if ($check_product->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["message" => "Product not found"]);
    exit;
}

// 5. Check if item already in cart for this user
$check_cart = $conn->query("SELECT id, quantity FROM cart WHERE user_id = $user_id AND product_id = $product_id");

if ($check_cart->num_rows > 0) {
    // Update existing quantity
    $row = $check_cart->fetch_assoc();
    $new_qty = $row['quantity'] + $quantity;
    $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
    $stmt->bind_param("ii", $new_qty, $row['id']);
} else {
    // Insert new row
    $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
    $stmt->bind_param("iii", $user_id, $product_id, $quantity);
}

if ($stmt->execute()) {
    http_response_code(201);
    echo json_encode(["message" => "Item added to cart"]);
} else {
    http_response_code(500);
    echo json_encode(["message" => "Failed to add item"]);
}

$conn->close();
?>