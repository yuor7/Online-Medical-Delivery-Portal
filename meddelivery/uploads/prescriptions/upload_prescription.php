<?php
require_once '../../db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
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
            $upload_dir = '../../uploads/prescriptions/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $filename = uniqid() . '_' . time() . '_' . $file['name'];
            $filepath = $upload_dir . $filename;

            if (move_uploaded_file($file['tmp_name'], $filepath)) {
                $conn = getDBConnection();
                
                // Create new prescription record
                $query = "INSERT INTO prescriptions (user_id, prescription_image) VALUES (?, ?)";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("is", $_SESSION['user_id'], $filename);
                
                if ($stmt->execute()) {
                    $success = true;
                    $_SESSION['message'] = 'Prescription uploaded successfully!';
                } else {
                    $error = 'Error saving prescription details.';
                }
                
                closeDBConnection($conn);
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
    <link rel="stylesheet" href="../../styles.css">
    <style>
        .upload-container {
            max-width: 600px;
            margin: 2rem auto;
            padding: 2rem;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .drop-zone {
            width: 100%;
            height: 200px;
            border: 2px dashed #3498db;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .drop-zone:hover {
            background: #f8f9fa;
            border-color: #2980b9;
        }

        .drop-zone.dragover {
            background: #e3f2fd;
            border-color: #2980b9;
        }

        .drop-zone i {
            font-size: 3rem;
            color: #3498db;
            margin-bottom: 1rem;
        }

        .file-preview {
            margin-top: 1rem;
            display: none;
        }

        .file-preview img {
            max-width: 100%;
            max-height: 200px;
            border-radius: 4px;
        }

        .upload-progress {
            margin-top: 1rem;
            height: 4px;
            width: 100%;
            background: #f0f0f0;
            border-radius: 4px;
            overflow: hidden;
            display: none;
        }

        .progress-bar {
            height: 100%;
            width: 0;
            background: #3498db;
            transition: width 0.3s ease;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .success-animation {
            animation: pulse 0.5s ease;
        }
    </style>
</head>
<body>
    <?php include '../../header.php'; ?>

    <div class="container">
        <div class="upload-container">
            <h2>Upload Prescription</h2>
            
            <?php if ($success): ?>
                <div class="success-message success-animation">
                    <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="error-message">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form id="upload-form" action="upload_prescription.php" method="POST" enctype="multipart/form-data">
                <div class="drop-zone" id="drop-zone">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <p>Drag and drop your prescription here or click to browse</p>
                    <input type="file" name="prescription" id="file-input" accept=".jpg,.jpeg,.png,.pdf" hidden>
                </div>

                <div class="file-preview" id="file-preview">
                    <h4>Selected File:</h4>
                    <p id="file-name"></p>
                    <img id="image-preview" src="" alt="Preview">
                </div>

                <div class="upload-progress" id="upload-progress">
                    <div class="progress-bar" id="progress-bar"></div>
                </div>

                <button type="submit" class="btn-primary" style="width: 100%; margin-top: 1rem;">
                    Upload Prescription
                </button>
            </form>

            <div class="upload-info" style="margin-top: 2rem;">
                <h4>Important Information:</h4>
                <ul>
                    <li>Accepted file formats: JPG, PNG, PDF</li>
                    <li>Maximum file size: 5MB</li>
                    <li>Ensure the prescription is clearly visible</li>
                    <li>Make sure all details are legible</li>
                </ul>
            </div>
        </div>
    </div>

    <?php include '../../footer.php'; ?>

    <script>
        const dropZone = document.getElementById('drop-zone');
        const fileInput = document.getElementById('file-input');
        const filePreview = document.getElementById('file-preview');
        const fileName = document.getElementById('file-name');
        const imagePreview = document.getElementById('image-preview');
        const uploadProgress = document.getElementById('upload-progress');
        const progressBar = document.getElementById('progress-bar');

        // Handle drag and drop
        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.classList.add('dragover');
        });

        dropZone.addEventListener('dragleave', () => {
            dropZone.classList.remove('dragover');
        });

        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.classList.remove('dragover');
            
            if (e.dataTransfer.files.length) {
                fileInput.files = e.dataTransfer.files;
                handleFileSelect(e.dataTransfer.files[0]);
            }
        });

        // Handle click to upload
        dropZone.addEventListener('click', () => {
            fileInput.click();
        });

        fileInput.addEventListener('change', (e) => {
            if (e.target.files.length) {
                handleFileSelect(e.target.files[0]);
            }
        });

        function handleFileSelect(file) {
            fileName.textContent = file.name;
            filePreview.style.display = 'block';
            
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    imagePreview.src = e.target.result;
                    imagePreview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                imagePreview.style.display = 'none';
            }
        }

        // Simulate upload progress
        document.getElementById('upload-form').addEventListener('submit', () => {
            uploadProgress.style.display = 'block';
            let progress = 0;
            const interval = setInterval(() => {
                progress += 5;
                progressBar.style.width = `${progress}%`;
                if (progress >= 100) {
                    clearInterval(interval);
                }
            }, 100);
        });
    </script>
</body>
</html> 