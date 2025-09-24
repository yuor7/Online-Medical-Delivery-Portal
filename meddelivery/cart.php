<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = getDBConnection();

// Get cart items
$query = "SELECT c.id as cart_id, c.quantity, m.* 
          FROM cart c 
          JOIN medicines m ON c.medicine_id = m.id 
          WHERE c.user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

$total = 0;
$cart_items = [];
while ($item = $result->fetch_assoc()) {
    $item['subtotal'] = $item['price'] * $item['quantity'];
    $total += $item['subtotal'];
    $cart_items[] = $item;
}

closeDBConnection($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - MedDelivery</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container">
        <h1>Shopping Cart</h1>

        <?php if (empty($cart_items)): ?>
            <div class="empty-cart">
                <i class="fas fa-shopping-cart fa-3x"></i>
                <p>Your cart is empty</p>
                <a href="medicines.php" class="btn-primary">Browse Medicines</a>
            </div>
        <?php else: ?>
            <div class="cart-container">
                <div class="cart-items">
                    <?php foreach ($cart_items as $item): ?>
                        <div class="cart-item" data-id="<?php echo $item['cart_id']; ?>">
                            <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="cart-item-image">
                            
                            <div class="cart-item-details">
                                <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                <p class="item-category"><?php echo htmlspecialchars($item['category']); ?></p>
                                <p class="item-price">₹<?php echo number_format($item['price'], 2); ?> each</p>
                                
                                <?php if ($item['requires_prescription']): ?>
                                    <p class="prescription-required"><i class="fas fa-prescription"></i> Prescription Required</p>
                                <?php endif; ?>
                            </div>

                            <div class="cart-item-quantity">
                                <button class="quantity-btn minus" onclick="updateQuantity(<?php echo $item['cart_id']; ?>, 'decrease')">-</button>
                                <input type="number" value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['stock_quantity']; ?>" 
                                       onchange="updateQuantity(<?php echo $item['cart_id']; ?>, 'set', this.value)">
                                <button class="quantity-btn plus" onclick="updateQuantity(<?php echo $item['cart_id']; ?>, 'increase')">+</button>
                            </div>

                            <div class="cart-item-subtotal">
                                ₹<?php echo number_format($item['subtotal'], 2); ?>
                            </div>

                            <button class="remove-item-btn" onclick="removeItem(<?php echo $item['cart_id']; ?>)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="cart-summary">
                    <h3>Order Summary</h3>
                    <div class="summary-item">
                        <span>Subtotal</span>
                        <span>₹<?php echo number_format($total, 2); ?></span>
                    </div>
                    <div class="summary-item">
                        <span>Shipping</span>
                        <span>₹5.00</span>
                    </div>
                    <div class="summary-item total">
                        <span>Total</span>
                        <span>₹<?php echo number_format($total + 5, 2); ?></span>
                    </div>

                    <button class="checkout-btn" onclick="window.location.href='checkout.php'">
                        Proceed to Checkout <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?php include 'footer.php'; ?>

    <script>
    function updateQuantity(cartId, action, value = null) {
        let data = {
            cart_id: cartId,
            action: action
        };
        
        if (value !== null) {
            data.value = value;
        }

        fetch('update_cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'Error updating cart');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error updating cart');
        });
    }

    function removeItem(cartId) {
        if (confirm('Are you sure you want to remove this item?')) {
            fetch('remove_from_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    cart_id: cartId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Error removing item');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error removing item');
            });
        }
    }
    </script>
</body>
</html> 