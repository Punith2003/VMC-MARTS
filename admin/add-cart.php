
    <?php
session_start();
include "../db.php";

// Initialize cart if not already
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<h4 class='text-center mt-5'>🛒 Your cart is empty.</h4>";
    exit;
}

$productIds = array_keys($_SESSION['cart']);

// Convert to comma-separated list for SQL
$idList = implode(",", array_map('intval', $productIds));

// Fetch product details
$query = "SELECT * FROM `add-products` WHERE id IN ($idList)";
$result = mysqli_query($conn, $query);

// Prepare array to map product_id => product_data
$products = [];
while ($row = mysqli_fetch_assoc($result)) {
    $products[$row['id']] = $row;
}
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
    <?php include 'header.php' ?>





<div class="container my-5">
    <h2 class="mb-4">🛍️ Your Shopping Cart</h2>

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-primary">
            <tr>
                <th>Image</th>
                <th>Product</th>
                <th>MRP</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Remove</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $grandTotal = 0;
            foreach ($_SESSION['cart'] as $productId => $qty):
                if (!isset($products[$productId])) continue;
                $product = $products[$productId];
                $price = $product['actual_price'];
                $total = $price * $qty;
                $grandTotal += $total;
                $image = !empty($product['image1']) ? "../" . $product['image1'] : "default.jpg";
            ?>
                <tr>
                    <td><img src="<?= htmlspecialchars($image) ?>" width="60" height="60" style="object-fit: cover;"></td>
                    <td><?= htmlspecialchars($product['product_name']) ?></td>
                    <td>₹<?= number_format($price, 2) ?></td>
                    <td><?= $qty ?></td>
                    <td>₹<?= number_format($total, 2) ?></td>
                    <td>
                        <a href="remove-cart-item.php?id=<?= $productId ?>" class="btn btn-sm btn-danger">Remove</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="table-success">
                <td colspan="4" class="text-end"><strong>Grand Total:</strong></td>
                <td colspan="2"><strong>₹<?= number_format($grandTotal, 2) ?></strong></td>
            </tr>
        </tfoot>
    </table>

    <div class="text-end">
        <a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>
    </div>
</div>









    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init();
    </script>
</body>

</html>
