<?php
session_start();
require_once 'config/database.php';

header('Content-Type: application/json');

// Debug information
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Please login to continue']);
    exit();
}

try {
    // Get JSON data
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['medicine_id'])) {
        throw new Exception('Medicine ID is required');
    }

    $medicine_id = (int)$data['medicine_id'];
    $user_id = $_SESSION['user_id'];
    $quantity = isset($data['quantity']) ? (int)$data['quantity'] : 1;

    // Debug: Log the received data
    error_log("Received data - medicine_id: $medicine_id, user_id: $user_id, quantity: $quantity");

    // Validate medicine exists
    $stmt = $pdo->prepare("SELECT id, stock_quantity FROM medicines WHERE id = ?");
    $stmt->execute([$medicine_id]);
    $medicine = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$medicine) {
        throw new Exception('Medicine not found');
    }

    if ($medicine['stock_quantity'] < $quantity) {
        throw new Exception('Not enough stock available');
    }

    // Check if item already exists in cart
    $stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND medicine_id = ?");
    $stmt->execute([$user_id, $medicine_id]);
    $cart_item = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($cart_item) {
        // Update existing cart item
        $new_quantity = $cart_item['quantity'] + $quantity;
        
        if ($new_quantity > $medicine['stock_quantity']) {
            throw new Exception('Not enough stock available');
        }

        $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        $result = $stmt->execute([$new_quantity, $cart_item['id']]);
        
        if (!$result) {
            throw new Exception('Failed to update cart: ' . implode(', ', $stmt->errorInfo()));
        }
        
        echo json_encode(['success' => true, 'message' => 'Cart updated successfully']);
    } else {
        // Insert new cart item
        $stmt = $pdo->prepare("INSERT INTO cart (user_id, medicine_id, quantity) VALUES (?, ?, ?)");
        $result = $stmt->execute([$user_id, $medicine_id, $quantity]);
        
        if (!$result) {
            throw new Exception('Failed to add to cart: ' . implode(', ', $stmt->errorInfo()));
        }
        
        echo json_encode(['success' => true, 'message' => 'Item added to cart successfully']);
    }

} catch (Exception $e) {
    error_log("Cart error: " . $e->getMessage());
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
