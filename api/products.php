<?php
error_reporting(0);
ini_set('display_errors', 0);
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");

ob_start();
require_once '../config/db.php';
ob_clean();

// --- INPUTS ---
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$category = isset($_GET['category']) ? $conn->real_escape_string($_GET['category']) : '';
$sort_param = isset($_GET['sort']) ? $_GET['sort'] : 'default';

$limit = 12;
$offset = ($page - 1) * $limit;

// --- BUILD QUERY PARTS ---
$where_clauses = ["1=1"]; // Default always true

if (!empty($search)) {
    $where_clauses[] = "(name LIKE '%$search%' OR description LIKE '%$search%')";
}
if (!empty($category) && $category !== 'All') {
    $where_clauses[] = "category = '$category'";
}

$where_sql = "WHERE " . implode(' AND ', $where_clauses);

// --- SORTING ---
$sort_sql = "ORDER BY id ASC"; // Default
if ($sort_param === 'price_asc') $sort_sql = "ORDER BY price ASC";
if ($sort_param === 'price_desc') $sort_sql = "ORDER BY price DESC";
if ($sort_param === 'popularity') $sort_sql = "ORDER BY views DESC";

// --- TOTAL COUNT (For Pagination) ---
$count_sql = "SELECT COUNT(*) as total FROM products $where_sql";
$count_result = $conn->query($count_sql);
$total_items = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_items / $limit);

// --- FETCH DATA ---
$sql = "SELECT id, name, description, price, category, views, image_url 
        FROM products 
        $where_sql 
        $sort_sql 
        LIMIT $limit OFFSET $offset";

$result = $conn->query($sql);

$products = [];
if ($result) {
    while($row = $result->fetch_assoc()) {
        $row['price'] = (float)$row['price'];
        $products[] = $row;
    }
}

// --- OUTPUT ---
echo json_encode([
    "products" => $products,
    "pagination" => [
        "current_page" => $page,
        "total_pages" => $total_pages,
        "total_items" => (int)$total_items
    ]
], JSON_PRETTY_PRINT);

$conn->close();
?>