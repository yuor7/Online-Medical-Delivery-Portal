<?php
require_once 'db.php';
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to continue']);
    exit();
}

// Get JSON data
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['cart_id']) || !isset($data['action'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit();
}

$conn = getDBConnection();
$cart_id = (int)$data['cart_id'];
$action = $data['action'];
$user_id = $_SESSION['user_id'];

// Verify cart item belongs to user
$verify_query = "SELECT c.quantity, m.stock_quantity 
                FROM cart c 
                JOIN medicines m ON c.medicine_id = m.id 
                WHERE c.id = ? AND c.user_id = ?";
$stmt = $conn->prepare($verify_query);
$stmt->bind_param("ii", $cart_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Cart item not found']);
    exit();
}

$cart_item = $result->fetch_assoc();
$current_quantity = $cart_item['quantity'];
$stock_quantity = $cart_item['stock_quantity'];
$new_quantity = $current_quantity;

switch ($action) {
    case 'increase':
        $new_quantity = $current_quantity + 1;
        break;
    case 'decrease':
        $new_quantity = $current_quantity - 1;
        break;
    case 'set':
        if (!isset($data['value']) || !is_numeric($data['value'])) {
            echo json_encode(['success' => false, 'message' => 'Invalid quantity']);
            exit();
        }
        $new_quantity = (int)$data['value'];
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        exit();
}

// Validate new quantity
if ($new_quantity < 1) {
    echo json_encode(['success' => false, 'message' => 'Quantity cannot be less than 1']);
    exit();
}

if ($new_quantity > $stock_quantity) {
    echo json_encode(['success' => false, 'message' => 'Not enough stock available']);
    exit();
}

// Update quantity
$update_query = "UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($update_query);
$stmt->bind_param("iii", $new_quantity, $cart_id, $user_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error updating cart']);
}

closeDBConnection($conn); 