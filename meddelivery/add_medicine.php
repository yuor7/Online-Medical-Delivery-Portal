<?php
require_once 'db.php';

$conn = getDBConnection();
$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $stock_quantity = intval($_POST['stock_quantity'] ?? 0);
    $category = trim($_POST['category'] ?? '');
    $requires_prescription = isset($_POST['requires_prescription']) ? 1 : 0;
    $image_url = '';

    // Handle image upload if provided
    if (isset($_FILES['medicine_image']) && $_FILES['medicine_image']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['medicine_image'];
        $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
        $max_size = 2 * 1024 * 1024; // 2MB
        if (!in_array($file['type'], $allowed_types)) {
            $message = 'Invalid file type. Please upload JPG or PNG images only.';
        } elseif ($file['size'] > $max_size) {
            $message = 'File size too large. Maximum size is 2MB.';
        } else {
            $upload_dir = 'images/medicine/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = 'medicine_' . time() . '_' . rand(1000,9999) . '.' . $ext;
            $filepath = $upload_dir . $filename;
            if (move_uploaded_file($file['tmp_name'], $filepath)) {
                $image_url = $filename;
            } else {
                $message = 'Error uploading file.';
            }
        }
    }

    if (!$message) {
        $stmt = $conn->prepare('INSERT INTO medicines (name, description, price, stock_quantity, category, requires_prescription, image_url) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('ssdisis', $name, $description, $price, $stock_quantity, $category, $requires_prescription, $image_url);
        if ($stmt->execute()) {
            $message = 'Medicine added successfully!';
        } else {
            $message = 'Database insert failed.';
        }
    }
}
closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Medicine</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .add-container { max-width: 600px; margin: 2rem auto; padding: 2rem; background: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 1.2rem; }
        label { font-weight: 500; margin-bottom: 0.5rem; display: block; }
        input, textarea, select { width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 4px; }
        input[type="file"] { margin-top: 0.5rem; }
        .success-message { color: #27ae60; margin-bottom: 1rem; }
        .error-message { color: #e74c3c; margin-bottom: 1rem; }
    </style>
</head>
<body>
<?php include 'header.php'; ?>
<div class="container">
    <div class="add-container">
        <h2>Add New Medicine</h2>
        <?php if ($message): ?>
            <div class="<?php echo strpos($message, 'successfully') !== false ? 'success-message' : 'error-message'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        <form action="add_medicine.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">Medicine Name:</label>
                <input type="text" name="name" id="name" required>
            </div>
            <div class="form-group">
                <label for="description">Description:</label>
                <textarea name="description" id="description" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label for="price">Price (₹):</label>
                <input type="number" name="price" id="price" step="0.01" min="0" required>
            </div>
            <div class="form-group">
                <label for="stock_quantity">Stock Quantity:</label>
                <input type="number" name="stock_quantity" id="stock_quantity" min="0" required>
            </div>
            <div class="form-group">
                <label for="category">Category:</label>
                <input type="text" name="category" id="category" required>
            </div>
            <div class="form-group">
                <label><input type="checkbox" name="requires_prescription" id="requires_prescription"> Requires Prescription</label>
            </div>
            <div class="form-group">
                <label for="medicine_image">Medicine Image (JPG/PNG, max 2MB):</label>
                <input type="file" name="medicine_image" id="medicine_image" accept=".jpg,.jpeg,.png">
            </div>
            <button type="submit" class="btn-primary">Add Medicine</button>
        </form>
    </div>
</div>
<?php include 'footer.php'; ?>
</body>
</html> 