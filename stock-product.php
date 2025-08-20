<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
?>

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

    <div class="main-content d-flex justify-content-center mt-4">
        <div class="card shadow p-4 bg-white" style="width: 90%; max-width: 1000px;">
            <h4 class="mb-4 text-center text-dark border-bottom pb-2">Productwise Stock Report</h4>

            <form action="" method="POST" class="row g-3 mb-4">
                <div class="col-md-7">
                    <?php
                    include "db.php"; // Make sure database connection is included
                    ?>

                    <select name="category" class="form-select" required>
                        <option value="">--Select Category--</option>
                        <?php
                        $category_query = "SELECT id, category_name FROM categories ORDER BY category_name ASC";
                        $result = mysqli_query($conn, $category_query);

                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo '<option value="' . $row['id'] . '">' . htmlspecialchars($row['category_name']) . '</option>';
                            }
                        } else {
                            echo '<option value="">No categories found</option>';
                        }
                        ?>
                    </select>

                </div>
                <div class="col-md-3">
                    <button class="btn btn-dark w-100" name="search">Search</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-striped text-center align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>S.No</th>
                            <th>Product Category</th>
                            <th>Product Name</th>
                            <th>Available Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include "db.php";

                        $whereClause = "";
                        $categoryName = "";

                        if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST['category'])) {
                            $selectedCategoryId = intval($_POST['category']);

                            // Get the category name from the ID
                            $catQuery = "SELECT category_name FROM categories WHERE id = $selectedCategoryId";
                            $catResult = $conn->query($catQuery);

                            if ($catResult && $catResult->num_rows > 0) {
                                $catRow = $catResult->fetch_assoc();
                                $categoryName = $conn->real_escape_string($catRow['category_name']);
                                $whereClause = "WHERE p.category = $selectedCategoryId";

                            }
                        }

                        // Main stock query
                        $sql = "
                            SELECT 
                                p.id,
                                p.product_name,
                                c.category_name,
                                IFNULL(SUM(s.quantity), 0) AS available_stock
                            FROM `add-products` p
                            LEFT JOIN `product-stock` s ON p.id = s.product_id
                            LEFT JOIN `categories` c ON p.category = c.id
                            $whereClause
                            GROUP BY p.id
                            ORDER BY p.id DESC";


                        // Debugging
                        // echo "<pre><b>DEBUG SQL:</b> $sql</pre>";

                        $result = $conn->query($sql);
                        $sn = 1;

                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>
                                    <td>{$sn}</td>
                                    <td>" . htmlspecialchars($row['category_name']) . "</td>
                                    <td>" . htmlspecialchars($row['product_name']) . "</td>
                                    <td>" . htmlspecialchars($row['available_stock']) . "</td>
                                </tr>";
                                $sn++;
                            }
                        } else {
                            echo "<tr><td colspan='4'>No stock data available.</td></tr>";
                        }
                        ?>              

                        

                    </tbody>



                </table>
            </div>
        </div>
    </div>







    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>