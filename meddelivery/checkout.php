<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
require_once 'db.php';

// Fetch cart items for summary
$conn = getDBConnection();
$user_id = $_SESSION['user_id'];
$query = "SELECT c.quantity, m.name, m.price FROM cart c JOIN medicines m ON c.medicine_id = m.id WHERE c.user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$cart_items = [];
$total = 0;
while ($row = $result->fetch_assoc()) {
    $row['subtotal'] = $row['price'] * $row['quantity'];
    $total += $row['subtotal'];
    $cart_items[] = $row;
}
$shipping = 5.00;
$grand_total = $total + $shipping;
closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - MedDelivery</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .checkout-container { display: flex; flex-wrap: wrap; gap: 2rem; margin: 2rem 0; }
        .checkout-form, .order-summary { background: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.08); padding: 2rem; flex: 1 1 350px; }
        .order-summary { max-width: 400px; }
        .form-group { margin-bottom: 1.2rem; }
        label { font-weight: 500; margin-bottom: 0.5rem; display: block; }
        input, select, textarea { width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 4px; }
        .payment-methods { margin: 1.5rem 0; }
        .payment-methods label { font-weight: 400; margin-right: 1.5rem; }
        .order-items { margin-bottom: 1.5rem; }
        .order-item { display: flex; justify-content: space-between; margin-bottom: 0.5rem; }
        .order-total { font-weight: bold; font-size: 1.1rem; }
        .place-order-btn { width: 100%; padding: 0.75rem; font-size: 1.1rem; background: #3498db; color: #fff; border: none; border-radius: 4px; cursor: pointer; margin-top: 1rem; }
        .place-order-btn:hover { background: #2980b9; }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="container">
        <h1>Checkout</h1>
        <div class="checkout-container">
            <!-- Shipping Address Form -->
            <form class="checkout-form" id="checkoutForm">
                <h2>Shipping Address</h2>
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" required />
                </div>
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" required />
                </div>
                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" rows="2" required></textarea>
                </div>
                <div class="form-group">
                    <label for="city">City</label>
                    <input type="text" id="city" name="city" required />
                </div>
                <div class="form-group">
                    <label for="state">State</label>
                    <input type="text" id="state" name="state" required />
                </div>
                <div class="form-group">
                    <label for="pincode">Pincode</label>
                    <input type="text" id="pincode" name="pincode" required />
                </div>
                <h2>Payment Method</h2>
                <div class="payment-methods">
                    <label><input type="radio" name="payment" value="cod" checked /> Cash on Delivery</label>
                    <label><input type="radio" name="payment" value="upi" /> UPI</label>
                    <label><input type="radio" name="payment" value="card" /> Credit/Debit Card</label>
                </div>
                <button type="submit" class="place-order-btn">Place Order</button>
                <div id="order-message" style="margin-top:1rem;"></div>
            </form>
            <!-- Order Summary -->
            <div class="order-summary">
                <h2>Order Summary</h2>
                <div class="order-items">
                    <?php foreach ($cart_items as $item): ?>
                        <div class="order-item">
                            <span><?php echo htmlspecialchars($item['name']); ?> x <?php echo $item['quantity']; ?></span>
                            <span>₹<?php echo number_format($item['subtotal'], 2); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="order-item"><span>Subtotal</span><span>₹<?php echo number_format($total, 2); ?></span></div>
                <div class="order-item"><span>Shipping</span><span>₹<?php echo number_format($shipping, 2); ?></span></div>
                <div class="order-item order-total"><span>Total</span><span>₹<?php echo number_format($grand_total, 2); ?></span></div>
            </div>
        </div>
    </div>
    <?php include 'footer.php'; ?>
    <script>
    document.getElementById('checkoutForm').addEventListener('submit', function(e) {
        e.preventDefault();
        document.getElementById('order-message').textContent = 'Order placed successfully! (Demo)';
        document.getElementById('order-message').style.color = 'green';
        // Here you would send the form data to a PHP script to save the order
    });
    </script>
</body>
</html> 