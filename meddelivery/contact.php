<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - MedDelivery</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .contact-container { max-width: 700px; margin: 2rem auto; background: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.08); padding: 2rem; }
        .contact-info { margin-bottom: 2rem; }
        .contact-info h2 { margin-bottom: 1rem; }
        .contact-details { list-style: none; padding: 0; }
        .contact-details li { margin-bottom: 0.7rem; font-size: 1.1rem; }
        .contact-form h2 { margin-bottom: 1rem; }
        .form-group { margin-bottom: 1.2rem; }
        label { font-weight: 500; margin-bottom: 0.5rem; display: block; }
        input, textarea { width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 4px; }
        .btn-primary { width: 100%; }
        .success-message { color: #27ae60; margin-bottom: 1rem; }
        .error-message { color: #e74c3c; margin-bottom: 1rem; }
    </style>
</head>
<body>
<?php include 'header.php'; ?>
<div class="container">
    <div class="contact-container">
        <div class="contact-info">
            <h1>Contact Us</h1>
            <ul class="contact-details">
                <li><strong>Phone:</strong> +91 7895123545</li>
                <li><strong>Email:</strong> chetankrishna@gmail.com</li>
                <li><strong>Address:</strong> SRM institute of science and technology kattankulathur</li>
            </ul>
        </div>
        <div class="contact-form">
            <h2>Send us a message</h2>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="name">Your Name</label>
                    <input type="text" id="name" name="name" required />
                </div>
                <div class="form-group">
                    <label for="email">Your Email</label>
                    <input type="email" id="email" name="email" required />
                </div>
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" rows="4" required></textarea>
                </div>
                <button type="submit" class="btn-primary">Send Message</button>
            </form>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>
</body>
</html> 