<?php
require_once 'db.php';
session_start();

$conn = getDBConnection();
$category = isset($_GET['category']) ? sanitize($conn, $_GET['category']) : '';
$search = isset($_GET['search']) ? sanitize($conn, $_GET['search']) : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$items_per_page = 12;
$offset = ($page - 1) * $items_per_page;

// Get categories for filter
$categories_query = "SELECT DISTINCT category FROM medicines ORDER BY category";
$categories_result = $conn->query($categories_query);
$categories = [];
while ($row = $categories_result->fetch_assoc()) {
    $categories[] = $row['category'];
}

// Build query based on filters
$where_conditions = [];
$params = [];
$param_types = '';

if (!empty($category)) {
    $where_conditions[] = "category = ?";
    $params[] = $category;
    $param_types .= 's';
}

if (!empty($search)) {
    $where_conditions[] = "(name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $param_types .= 'ss';
}

$where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";

// Get total number of medicines for pagination
$count_query = "SELECT COUNT(*) as total FROM medicines $where_clause";
$stmt = $conn->prepare($count_query);
if (!empty($params)) {
    $stmt->bind_param($param_types, ...$params);
}
$stmt->execute();
$total_result = $stmt->get_result()->fetch_assoc();
$total_items = $total_result['total'];
$total_pages = ceil($total_items / $items_per_page);

// Get medicines
$query = "SELECT * FROM medicines $where_clause ORDER BY name LIMIT ? OFFSET ?";
$param_types .= 'ii';
$params[] = $items_per_page;
$params[] = $offset;

$stmt = $conn->prepare($query);
$stmt->bind_param($param_types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

closeDBConnection($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medicines - MedDelivery</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container">
        <div class="medicines-header">
            <h1>Available Medicines</h1>
            
            <!-- Search and Filter Form -->
            <form action="medicines.php" method="GET" class="filters-form">
                <div class="search-box">
                    <input type="text" name="search" placeholder="Search medicines..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </div>
                
                <select name="category" class="category-filter" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo $category === $cat ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>

        <!-- Medicines Grid -->
        <div class="medicines-grid">
            <?php while ($medicine = $result->fetch_assoc()): ?>
                <div class="medicine-card">
                    <div class="medicine-image-container">
                        <img src="images/medicine/<?php echo htmlspecialchars($medicine['image_url']); ?>" 
                             alt="<?php echo htmlspecialchars($medicine['name']); ?>" 
                             class="medicine-image">
                    </div>
                    <div class="medicine-info">
                        <h3><?php echo htmlspecialchars($medicine['name']); ?></h3>
                        <p class="medicine-category"><?php echo htmlspecialchars($medicine['category']); ?></p>
                        <p class="medicine-price">₹<?php echo number_format($medicine['price'], 2); ?></p>
                        <p class="medicine-description"><?php echo htmlspecialchars(substr($medicine['description'], 0, 100)) . '...'; ?></p>
                        
                        <?php if ($medicine['requires_prescription']): ?>
                            <p class="prescription-required"><i class="fas fa-prescription"></i> Prescription Required</p>
                        <?php endif; ?>
                        
                        <?php if ($medicine['stock_quantity'] > 0): ?>
                            <button class="add-to-cart-btn" onclick="addToCart(<?php echo $medicine['id']; ?>)">
                                Add to Cart <i class="fas fa-cart-plus"></i>
                            </button>
                        <?php else: ?>
                            <button class="out-of-stock-btn" disabled>
                                Out of Stock <i class="fas fa-times-circle"></i>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=<?php echo ($page - 1); ?>&category=<?php echo urlencode($category); ?>&search=<?php echo urlencode($search); ?>" class="page-link">
                        <i class="fas fa-chevron-left"></i> Previous
                    </a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>&category=<?php echo urlencode($category); ?>&search=<?php echo urlencode($search); ?>" 
                       class="page-link <?php echo $page === $i ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                    <a href="?page=<?php echo ($page + 1); ?>&category=<?php echo urlencode($category); ?>&search=<?php echo urlencode($search); ?>" class="page-link">
                        Next <i class="fas fa-chevron-right"></i>
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <?php include 'footer.php'; ?>

    <script>
    function addToCart(medicineId) {
        fetch('add_to_cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                medicine_id: medicineId,
                quantity: 1
            })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                updateCartCount();
                // Create and show a success message
                const messageDiv = document.createElement('div');
                messageDiv.className = 'alert alert-success';
                messageDiv.textContent = data.message;
                document.body.appendChild(messageDiv);
                
                // Remove the message after 3 seconds
                setTimeout(() => {
                    messageDiv.remove();
                }, 3000);
            } else {
                // Create and show an error message
                const messageDiv = document.createElement('div');
                messageDiv.className = 'alert alert-error';
                messageDiv.textContent = data.message || 'Error adding medicine to cart';
                document.body.appendChild(messageDiv);
                
                // Remove the message after 3 seconds
                setTimeout(() => {
                    messageDiv.remove();
                }, 3000);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            // Create and show an error message
            const messageDiv = document.createElement('div');
            messageDiv.className = 'alert alert-error';
            messageDiv.textContent = 'An error occurred while adding to cart. Please try again.';
            document.body.appendChild(messageDiv);
            
            // Remove the message after 3 seconds
            setTimeout(() => {
                messageDiv.remove();
            }, 3000);
        });
    }

    // Function to update cart count
    function updateCartCount() {
        fetch('get_cart_count.php')
            .then(response => response.json())
            .then(data => {
                const cartCountElement = document.querySelector('.cart-count');
                if (cartCountElement) {
                    cartCountElement.textContent = data.count;
                }
            })
            .catch(error => console.error('Error updating cart count:', error));
    }
    </script>
</body>
</html> 