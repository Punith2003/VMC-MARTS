<?php
include "db.php"; // Make sure db.php contains your DB connection
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>View Products | Super Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            font-family: 'Segoe UI', sans-serif;
        }

        .sidebar {
            width: 230px;
            height: 100vh;
            background-color: #1e1e2f;
            position: fixed;
            top: 0;
            left: 0;
            color: #fff;
            overflow-y: auto;
        }

        .sidebar a {
            display: block;
            color: #fff;
            padding: 12px 20px;
            text-decoration: none;
            transition: background 0.3s;
        }

        .sidebar a:hover {
            background-color: #34344a;
        }

        .main-content {
            margin-left: 230px;
            padding: 20px;
        }

        .navbar {
            background-color: #f8f9fa;
            padding: 10px 20px;
            border-bottom: 1px solid #ddd;
        }

        .navbar .nav-link {
            color: #000;
            margin-right: 20px;
        }

        .admin-name {
            margin-left: auto;
            font-weight: 600;
        }

        .logo img {
            width: 100px;
            margin: 10px;
        }
    </style>
</head>

<body>

    <?php include "header.php"; ?>

    <!-- Main Content -->
    <?php
include "db.php";
?>

<div class="main-content">
    <div class="container bg-white shadow rounded p-4">
        <h4 class="mb-4 text-center">View Products</h4>

        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center">
                <thead class="table-light">
                    <tr>
                        <th>S.No</th>
                        <th>Product Name</th>
                        <th>MRP</th>
                        <th>DP</th>
                        <th>BV</th>
                        <th>GST (CGST+SGST)</th>
                        <th>Status</th>
                        <th>Category</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // JOIN products with category names
                    $sql = "SELECT p.*, c.category_name 
                            FROM `add-products` p 
                            LEFT JOIN `categories` c ON p.category = c.id 
                            ORDER BY p.id DESC";

                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        $sn = 1;
                        while ($row = $result->fetch_assoc()) {
                            $total_gst = $row['cgst'] + $row['sgst'];
                            $category_name = $row['category_name'] ?? 'Unknown';

                            echo "<tr>
                                <td>{$sn}</td>
                                <td>{$row['product_name']}</td>
                                <td>{$row['actual_price']}</td>
                                <td>{$row['sell_price']}</td>
                                <td>{$row['bv_price']}</td>
                                <td>{$total_gst}%</td>
                                <td>
                                    <span class='badge bg-" . ($row['product_status'] === 'active' ? 'success' : 'danger') . "'>" . ucfirst($row['product_status']) . "</span>
                                </td>
                                <td>{$category_name}</td>
                                <td>
                                    <a href='view-products.php?id={$row['id']}' class='text-primary me-2'><i class='bi bi-table'></i></a>
                                    <a href='delete-product.php?id={$row['id']}' class='text-danger' onclick=\"return confirm('Are you sure to delete this product?')\"><i class='bi bi-trash-fill'></i></a>
                                </td>
                            </tr>";
                            $sn++;
                        }
                    } else {
                        echo "<tr><td colspan='9'>No products found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
