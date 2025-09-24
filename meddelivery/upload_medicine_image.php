<?php
require_once 'db.php';

$conn = getDBConnection();
$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $medicine_id = isset($_POST['medicine_id']) ? (int)$_POST['medicine_id'] : 0;
    if ($medicine_id && isset($_FILES['medicine_image']) && $_FILES['medicine_image']['error'] === UPLOAD_ERR_OK) {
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
            $filename = 'medicine_' . $medicine_id . '_' . time() . '.' . $ext;
            $filepath = $upload_dir . $filename;
            if (move_uploaded_file($file['tmp_name'], $filepath)) {
                // Update database
                $stmt = $conn->prepare('UPDATE medicines SET image_url = ? WHERE id = ?');
                $stmt->bind_param('si', $filename, $medicine_id);
                if ($stmt->execute()) {
                    $message = 'Image uploaded and medicine updated successfully!';
                } else {
                    $message = 'Database update failed.';
                }
            } else {
                $message = 'Error uploading file.';
            }
        }
    } else {
        $message = 'Please select a medicine and an image to upload.';
    }
}

// Fetch medicines for dropdown
$medicines = [];
$result = $conn->query('SELECT id, name FROM medicines ORDER BY name');
while ($row = $result->fetch_assoc()) {
    $medicines[] = $row;
}
closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Medicine Image</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .upload-container { max-width: 500px; margin: 2rem auto; padding: 2rem; background: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 1.2rem; }
        label { font-weight: 500; margin-bottom: 0.5rem; display: block; }
        input[type="file"] { margin-top: 0.5rem; }
        .success-message { color: #27ae60; margin-bottom: 1rem; }
        .error-message { color: #e74c3c; margin-bottom: 1rem; }
    </style>
</head>
<body>
<?php include 'header.php'; ?>
<div class="container">
    <div class="upload-container">
        <h2>Upload Medicine Image</h2>
        <?php if ($message): ?>
            <div class="<?php echo strpos($message, 'successfully') !== false ? 'success-message' : 'error-message'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        <form action="upload_medicine_image.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="medicine_id">Select Medicine:</label>
                <select name="medicine_id" id="medicine_id" required>
                    <option value="">-- Select Medicine --</option>
                    <?php foreach ($medicines as $med): ?>
                        <option value="<?php echo $med['id']; ?>"><?php echo htmlspecialchars($med['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="medicine_image">Select Image (JPG/PNG, max 2MB):</label>
                <input type="file" name="medicine_image" id="medicine_image" accept=".jpg,.jpeg,.png" required>
            </div>
            <button type="submit" class="btn-primary">Upload Image</button>
        </form>
    </div>
</div>
<?php include 'footer.php'; ?>
</body>
</html> 