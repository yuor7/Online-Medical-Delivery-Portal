<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<header>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <a href="index.php">
                    <?php if (file_exists('images/logo.png')): ?>
                        <img src="images/logo.png" alt="MedDelivery Logo" class="logo-icon">
                    <?php else: ?>
                        <i class="fas fa-pills logo-icon"></i>
                    <?php endif; ?>
                    <span class="logo-text">MedDelivery</span>
                </a>
            </div>
            
            <div class="nav-links">
                <a href="index.php" class="nav-link">Home</a>
                <a href="medicines.php" class="nav-link">Medicines</a>
                <a href="about.php" class="nav-link">About</a>
                <a href="contact.php" class="nav-link">Contact</a>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="cart.php" class="nav-link">
                        <i class="fas fa-shopping-cart"></i>
                        <span id="cart-count" class="cart-badge">0</span>
                    </a>
                    <div class="dropdown">
                        <button class="dropbtn">
                            Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="dropdown-content">
                            <a href="index.php">My Account</a>
                            <a href="cart.php">My Cart</a>
                            <a href="logout.php">Logout</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="nav-link">Login</a>
                    <a href="register.php" class="btn-primary">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</header>

<!-- Add Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<!-- Add cart count update script -->
<?php if (isset($_SESSION['user_id'])): ?>
<script>
function updateCartCount() {
    fetch('get_cart_count.php')
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            const cartCountElement = document.getElementById('cart-count');
            if (cartCountElement) {
                cartCountElement.textContent = data.count || '0';
            }
        })
        .catch(error => {
            console.error('Error updating cart count:', error);
            const cartCountElement = document.getElementById('cart-count');
            if (cartCountElement) {
                cartCountElement.textContent = '0';
            }
        });
}

// Update cart count when page loads
document.addEventListener('DOMContentLoaded', updateCartCount);

// Update cart count every 30 seconds
setInterval(updateCartCount, 30000);
</script>
<?php endif; ?> 