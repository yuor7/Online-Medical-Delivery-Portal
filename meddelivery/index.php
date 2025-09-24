<?php
require_once 'db.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedDelivery - Your Health at Your Doorstep</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <style>
        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            padding: 4rem 0;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            max-width: 600px;
            position: relative;
            z-index: 1;
        }

        .hero-title {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            color: #2c3e50;
            line-height: 1.2;
        }

        .hero-description {
            font-size: 1.25rem;
            margin-bottom: 2rem;
            color: #34495e;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
        }

        /* Featured Sections */
        .featured-section {
            padding: 4rem 0;
            background: #fff;
        }

        .section-title {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-title h2 {
            font-size: 2.5rem;
            color: #2c3e50;
            margin-bottom: 1rem;
        }

        .section-title p {
            color: #7f8c8d;
            font-size: 1.1rem;
        }

        /* Medicine Categories */
        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .category-card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s ease;
            cursor: pointer;
        }

        .category-card:hover {
            transform: translateY(-5px);
        }

        .category-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .category-info {
            padding: 1.5rem;
            text-align: center;
        }

        /* Best Sellers */
        .best-sellers {
            background: #f8f9fa;
        }

        .product-slider {
            display: flex;
            gap: 2rem;
            overflow-x: auto;
            padding: 1rem;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
        }

        .product-slider::-webkit-scrollbar {
            display: none;
        }

        .product-card {
            flex: 0 0 300px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        /* Reviews Section */
        .reviews-section {
            background: #fff;
        }

        .reviews-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .review-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 2rem;
            position: relative;
        }

        .review-card::before {
            content: '"';
            position: absolute;
            top: 1rem;
            left: 1rem;
            font-size: 4rem;
            color: #e0e0e0;
            font-family: serif;
            line-height: 1;
        }

        .reviewer-info {
            display: flex;
            align-items: center;
            margin-top: 1.5rem;
        }

        .reviewer-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            margin-right: 1rem;
        }

        /* Upload Prescription CTA */
        .upload-cta {
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: #fff;
            text-align: center;
            padding: 4rem 0;
        }

        .upload-cta h2 {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
        }

        .upload-cta p {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        /* Animations */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        .floating {
            animation: float 3s ease-in-out infinite;
        }

        @keyframes slideIn {
            from { transform: translateX(-100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        .slide-in {
            animation: slideIn 0.5s ease-out;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content" data-aos="fade-right">
                <h1 class="hero-title">Your Health, Delivered to Your Doorstep</h1>
                <p class="hero-description">Get your medicines delivered safely and conveniently. Upload your prescription or browse our extensive collection.</p>
                <div class="hero-buttons">
                    <a href="upload_prescription.php" class="btn-primary">Upload Prescription</a>
                    <a href="medicines.php" class="btn-primary" style="background: transparent; border: 2px solid #3498db; color: #3498db;">Browse Medicines</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Medicine Categories -->
    <section class="featured-section">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Browse by Category</h2>
                <p>Find medicines by their therapeutic categories</p>
            </div>
            <div class="categories-grid">
                <?php
                $categories = [
                    ['name' => 'Antibiotics', 'icon' => 'fas fa-capsules'],
                    ['name' => 'Pain Relief', 'icon' => 'fas fa-band-aid'],
                    ['name' => 'Diabetes Care', 'icon' => 'fas fa-syringe'],
                    ['name' => 'Heart Health', 'icon' => 'fas fa-heartbeat'],
                    ['name' => 'Vitamins', 'icon' => 'fas fa-pills'],
                    ['name' => 'First Aid', 'icon' => 'fas fa-first-aid']
                ];

                foreach ($categories as $category):
                ?>
                <div class="category-card" data-aos="fade-up" onclick="window.location.href='medicines.php?category=<?php echo urlencode($category['name']); ?>'">
                    <div class="category-info">
                        <i class="<?php echo $category['icon']; ?> fa-3x floating"></i>
                        <h3><?php echo $category['name']; ?></h3>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Best Sellers -->
    <section class="featured-section best-sellers">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Best Sellers</h2>
                <p>Most popular medicines trusted by our customers</p>
            </div>
            <div class="product-slider" id="product-slider" data-aos="fade-left">
                <?php
                $conn = getDBConnection();
                $query = "SELECT * FROM medicines ORDER BY stock_quantity DESC LIMIT 10";
                $result = $conn->query($query);

                while ($medicine = $result->fetch_assoc()):
                ?>
                <div class="product-card">
                    <div class="medicine-info">
                        <h3><?php echo htmlspecialchars($medicine['name']); ?></h3>
                        <p class="medicine-price">₹<?php echo number_format($medicine['price'], 2); ?></p>
                        <?php if ($medicine['stock_quantity'] > 0): ?>
                            <button class="btn-primary" onclick="addToCart(<?php echo $medicine['id']; ?>)">
                                Add to Cart
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php 
                endwhile;
                closeDBConnection($conn);
                ?>
            </div>
        </div>
    </section>

    <!-- Customer Reviews -->
    <section class="featured-section reviews-section">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>What Our Customers Say</h2>
                <p>Real experiences from our valued customers</p>
            </div>
            <div class="reviews-grid">
                <?php
                $reviews = [
                    [
                        'text' => "Great service! My medicines were delivered on time and the prices are very reasonable.",
                        'name' => "sai kumar",
                        'date' => "2 days ago"
                    ],
                    [
                        'text' => "The prescription upload feature is so convenient. I don't have to visit the pharmacy anymore.",
                        'name' => "chetan krishna",
                        'date' => "1 week ago"
                    ],
                    [
                        'text' => "Very reliable service. The medicines are genuine and the delivery is always on time.",
                        'name' => "dushyanth reddy",
                        'date' => "2 weeks ago"
                    ]
                ];

                foreach ($reviews as $review):
                ?>
                <div class="review-card" data-aos="fade-up">
                    <p><?php echo $review['text']; ?></p>
                    <div class="reviewer-info">
                        <img src="images/avatars/default.png" alt="<?php echo $review['name']; ?>" class="reviewer-avatar">
                        <div>
                            <h4><?php echo $review['name']; ?></h4>
                            <p><?php echo $review['date']; ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Upload Prescription CTA -->
    <section class="upload-cta" data-aos="fade-up">
        <div class="container">
            <h2>Have a Prescription?</h2>
            <p>Upload your prescription now and get your medicines delivered to your doorstep</p>
            <a href="upload_prescription.php" class="btn-primary" style="background: #fff; color: #3498db;">Upload Now</a>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            offset: 100,
            once: true
        });

        // Product slider navigation
        const slider = document.getElementById('product-slider');
        let isDown = false;
        let startX;
        let scrollLeft;

        slider.addEventListener('mousedown', (e) => {
            isDown = true;
            slider.classList.add('active');
            startX = e.pageX - slider.offsetLeft;
            scrollLeft = slider.scrollLeft;
        });

        slider.addEventListener('mouseleave', () => {
            isDown = false;
            slider.classList.remove('active');
        });

        slider.addEventListener('mouseup', () => {
            isDown = false;
            slider.classList.remove('active');
        });

        slider.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - slider.offsetLeft;
            const walk = (x - startX) * 2;
            slider.scrollLeft = scrollLeft - walk;
        });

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
            .then(async response => {
                const text = await response.text();
                let data;
                try {
                    data = JSON.parse(text);
                } catch (e) {
                    throw new Error('Server error: ' + text.replace(/<[^>]+>/g, '').trim());
                }
                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Error adding medicine to cart');
                }
                return data;
            })
            .then(data => {
                updateCartCount && updateCartCount();
                alert('Medicine added to cart successfully!');
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error adding medicine to cart. ' + (error.message || ''));
            });
        }

        if (typeof updateCartCount !== 'function') {
            function updateCartCount() {}
        }
    </script>
</body>
</html> 