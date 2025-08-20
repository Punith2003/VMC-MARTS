<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Super Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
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

        .sidebar .dropdown-toggle::after {
            float: right;
            margin-top: 6px;
        }

        .sidebar .nav-item {
            border-bottom: 1px solid #2c2c3e;
        }

        .main-content {
            margin-left: 230px;
            padding: 0;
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


    <?php include "header.php" ?>
    

      <?php
        include "db.php";

        if (isset($_GET['id'])) {
            $productId = intval($_GET['id']);
            $deleteQuery = "DELETE FROM `product-stock` WHERE product_id = $productId";
            if (mysqli_query($conn, $deleteQuery)) {
                echo "<script>alert('Stock entries deleted successfully.'); window.location.href='manage-products.php';</script>";
                exit;
            } else {
                echo "<script>alert('Failed to delete stock.');</script>";
            }
        }

        // Insert stock when form is submitted
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $product_id = intval($_POST['product_id']);
            $quantity = intval($_POST['quantity']);

            $sql = "INSERT INTO `product-stock` (`product_id`, `quantity`) VALUES ($product_id, $quantity)";
            if ($conn->query($sql)) {
                echo "<script>alert('Stock added successfully!'); window.location.href = 'manage-products.php';</script>";
                exit;
            } else {
                echo "<script>alert('Failed to add stock.');</script>";
            }
        }

        ?>


<div class="main-content py-4">
    <div class="container">
        <div class="card shadow-sm p-4">
            <h4 class="text-center mb-4">Inventory Management</h4>

            <!-- Inventory Form -->
            <form action="" method="POST">
                <div class="row justify-content-center">
                    <div class="col-md-5">
                        <div class="mb-3">
                            <select class="form-select" name="product_id" required>
                                <option value="">--Select Product--</option>
                                <?php
                                $sql = "SELECT id, product_code, product_name FROM `add-products` ORDER BY id DESC";
                                $result = $conn->query($sql);
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        echo "<option value='{$row['id']}'>{$row['product_code']} - {$row['product_name']}</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-5">
                        <div class="mb-3">
                            <input type="number" name="quantity" class="form-control" placeholder="Add Quantity" required>
                        </div>
                    </div>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-dark">Add Stock</button>
                </div>
            </form>

            <!-- Inventory Table -->
            <div class="table-responsive mt-4">
                <table class="table table-striped table-hover text-dark">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Product Name</th>
                            <th>Current Stock</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "
                            SELECT 
                                p.id,
                                p.product_code,
                                p.product_name,
                                IFNULL(SUM(s.quantity), 0) AS current_stock
                            FROM `add-products` p
                            LEFT JOIN `product-stock` s ON p.id = s.product_id
                            GROUP BY p.id
                            ORDER BY p.id DESC";


                        $result = $conn->query($sql);
                        $sn = 1;

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>
                                    <td>{$sn}</td>
                                    <td>{$row['product_code']} - {$row['product_name']}</td>
                                    <td>{$row['current_stock']}</td>
                                    <td>
                                        <a href='manage-products.php?id={$row['id']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Delete all stock entries for this product?')\">Delete</a>
                                    </td>
                                </tr>";
                                $sn++;
                            }
                        } else {
                            echo "<tr><td colspan='4'>No inventory data found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>



    

 









    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>