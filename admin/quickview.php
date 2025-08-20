<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<?php
include "../db.php";

if (!isset($_GET['id'])) {
    echo "No product selected.";
    exit;
}

$product_id = intval($_GET['id']);

$query = "SELECT p.*, c.category_name 
          FROM `add-products` p 
          LEFT JOIN `categories` c ON p.category = c.id 
          WHERE p.id = $product_id 
          LIMIT 1";

$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "Product not found.";
    exit;
}

$product = mysqli_fetch_assoc($result);

$image1 = !empty($product['image1']) ? '../' . $product['image1'] : 'default.jpg';
$image2 = !empty($product['image2']) ? '../' . $product['image2'] : '';
$image3 = !empty($product['image3']) ? '../' . $product['image3'] : '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Quick View | <?= htmlspecialchars($product['product_name']) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap + AOS + Owl Carousel -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Owl Carousel CSS -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">    

    <link rel="stylesheet" href="style.css">

    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
        }

        .product-img {
            height: 300px;
            object-fit: cover;
            border-radius: 8px;
        }

        .thumbnail-image {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border: 2px solid #dee2e6;
            cursor: pointer;
            transition: transform 0.2s ease-in-out;
        }

        .thumbnail-image:hover {
            transform: scale(1.05);
        }

        .product-details h2 {
            font-weight: 700;
        }

        .price-box {
            font-size: 1.25rem;
        }

        .desc-section {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
        }
    </style>
</head>

<body>
    <?php include 'header.php'; ?>

    <main class="py-5">
        <div class="container">
            <div class="row g-4 align-items-start">
                <!-- Product Image -->
                <div class="col-md-6" data-aos="zoom-in">
                    <img src="<?= htmlspecialchars($image1) ?>" class="img-fluid product-img mb-3" alt="Main Product Image">
                    <div class="d-flex gap-2">
                        <img src="<?= htmlspecialchars($image1) ?>" class="thumbnail-image" alt="Thumb 1">
                        <?php if ($image2): ?>
                        <img src="<?= htmlspecialchars($image2) ?>" class="thumbnail-image" alt="Thumb 2">
                        <?php endif; ?>
                        <?php if ($image3): ?>
                        <img src="<?= htmlspecialchars($image3) ?>" class="thumbnail-image" alt="Thumb 3">
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Product Details -->
                <div class="col-md-6 product-details" data-aos="fade-left">
                    <h2><?= htmlspecialchars($product['product_name']) ?></h2>
                    <div class="text-muted mb-2"><?= htmlspecialchars($product['category_name']) ?></div>

                    <div class="price-box mb-3">
                        <span class="fw-bold text-dark">MRP: ₹<?= number_format($product['actual_price']) ?></span>
                        <span class="text-muted ms-2">(Inclusive of all taxes)</span>
                    </div>

                    <table class="table table-borderless small mb-4">
                        <tbody>
                            <tr>
                                <th style="width: 30%;">Product Code</th>
                                <td>: <?= htmlspecialchars($product['product_code']) ?></td>
                            </tr>
                            
                            <tr>
                                <th>Discount</th>
                                <td>: <?= $product['discount'] ?>%</td>
                            </tr>
                        </tbody>
                    </table>

                    <a href="#" class="btn btn-primary btn-lg">
                        <i class="bi bi-cart-fill me-1"></i> Buy Now
                    </a>
                </div>
            </div>

            <!-- Product Description -->
            <div class="row mt-5">
                <div class="col-12" data-aos="fade-up">
                    <div class="desc-section">
                        <h5 class="text-primary mb-3">Product Description</h5>
                        <p class="text-muted" style="line-height: 1.8;">
                            <?= nl2br(htmlspecialchars($product['description'])) ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init();
    </script>
</body>

</html>
