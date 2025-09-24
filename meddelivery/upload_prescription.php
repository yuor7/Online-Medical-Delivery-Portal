<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['prescription'])) {
        $file = $_FILES['prescription'];
        $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf'];
        $max_size = 5 * 1024 * 1024; // 5MB

        if (!in_array($file['type'], $allowed_types)) {
            $error = 'Invalid file type. Please upload JPG, PNG or PDF files only.';
        } elseif ($file['size'] > $max_size) {
            $error = 'File size too large. Maximum size is 5MB.';
        } else {
            $upload_dir = 'uploads/prescriptions/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $filename = uniqid() . '_' . time() . '_' . basename($file['name']);
            $filepath = $upload_dir . $filename;

            if (move_uploaded_file($file['tmp_name'], $filepath)) {
                $success = true;
            } else {
                $error = 'Error uploading file.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Prescription - MedDelivery</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .upload-container { max-width: 600px; margin: 2rem auto; padding: 2rem; background: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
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
        <h1>Upload Prescription</h1>
        <?php if ($success): ?>
            <div class="success-message">Prescription uploaded successfully!</div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>
        <form action="upload_prescription.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="prescription">Select Prescription (JPG, PNG, PDF, max 5MB):</label>
                <input type="file" name="prescription" id="prescription" accept=".jpg,.jpeg,.png,.pdf" required />
            </div>
            <button type="submit" class="btn-primary">Upload</button>
        </form>
        <div style="margin-top:2rem;">
            <h4>Instructions:</h4>
            <ul>
                <li>Accepted file formats: JPG, PNG, PDF</li>
                <li>Maximum file size: 5MB</li>
                <li>Ensure the prescription is clearly visible and legible</li>
            </ul>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>
</body>
</html> 