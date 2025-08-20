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


    <!-- Sidebar -->
    <div class="sidebar border-end border-2">
        <div class="logo text-center p-3 border-bottom">
            <img src="images/LOGO-VMC.jpg" alt="Logo">
        </div>

        <div class="nav flex-column">
            <a class="nav-link text-white" href="index.php"><i class="fas fa-home me-2"></i>Dashboard</a>

            <a class="nav-link text-white" data-bs-toggle="collapse" href="#inventoryMenu" role="button">
                <i class="fas fa-boxes me-2"></i>Inventory
            </a>
            <div class="collapse" id="inventoryMenu">
                <a class="nav-link ps-3 text-warning" href="add-category.php"><i class="bi bi-plus-circle"></i> Add Category</a>
                <a class="nav-link ps-3 text-warning" href="add-product.php"><i class="bi bi-plus-circle"></i> Add Product</a>
                <a class="nav-link ps-3 text-warning" href="view.products.php"><i class="bi bi-plus-circle"></i> View Product</a>
                <a class="nav-link ps-3 text-warning" href="manage-products.php"><i class="bi bi-plus-circle"></i> Manage Product</a>
            </div>

            <a class="nav-link text-white" data-bs-toggle="collapse" href="#galleryMenu" role="button">
                <i class="fas fa-image me-2"></i>Gallery
            </a>
            <div class="collapse" id="galleryMenu">
                <a class="nav-link ps-3 text-warning" href="add-gallery.php"><i class="bi bi-plus-circle"></i> Gallery Setup</a>
                <a class="nav-link ps-3 text-warning" href="view-gallery-members.php"><i class="bi bi-plus-circle"></i> Gallery Members</a>
            </div>

            <a class="nav-link text-white" data-bs-toggle="collapse" href="#distributorMenu" role="button">
                <i class="fas fa-users me-2"></i>Distributor
            </a>
            <div class="collapse" id="distributorMenu">
                <a class="nav-link ps-3 text-warning" href="#"><i class="bi bi-plus-circle"></i> Distributor Sale</a>
                <a class="nav-link ps-3 text-warning" href="#"><i class="bi bi-plus-circle"></i> Commision's </a>
                <a class="nav-link ps-3 text-warning" href="#"><i class="bi bi-plus-circle"></i> Team</a>
            </div>

            <a class="nav-link text-white" data-bs-toggle="collapse" href="#ordersMenu" role="button">
                <i class="fas fa-lock me-2"></i>Orders
            </a>
            <div class="collapse" id="ordersMenu">
                <a class="nav-link ps-3 text-warning" href="add-invoice.php"><i class="bi bi-plus-circle"></i> Add Invioce</a>
                <a class="nav-link ps-3 text-warning" href="view-invioce.php"><i class="bi bi-plus-circle"></i> View Invioce</a>
            </div>

            <a class="nav-link text-white" data-bs-toggle="collapse" href="#reportsMenu" role="button">
                <i class="fas fa-table me-2"></i>Reports
            </a>
            <div class="collapse" id="reportsMenu">
                <a class="nav-link ps-3 text-warning" href="stock-product.php"><i class="bi bi-plus-circle"></i> Stock</a>
                <a class="nav-link ps-3 text-warning" href="#"><i class="bi bi-plus-circle"></i> Orders</a>
                <a class="nav-link ps-2 text-warning" href="#"><i class="bi bi-plus-circle"></i> Gallerywise order's
                </a>
            </div>

            <a class="nav-link text-white" data-bs-toggle="collapse" href="#usersMenu" role="button">
                <i class="fas fa-user me-2"></i>Users
            </a>
            <div class="collapse" id="usersMenu">
                <a class="nav-link ps-2 text-warning" href="#"><i class="bi bi-plus-circle"></i> Direct Customers</a>
                <a class="nav-link ps-2 text-warning" href="#"><i class="bi bi-plus-circle"></i> Customers Orders</a>
            </div>

            <a class="nav-link text-white" data-bs-toggle="collapse" href="#websiteMenu" role="button">
                <i class="fas fa-globe me-2"></i>Website Setup
            </a>
            <div class="collapse" id="websiteMenu">
                <a class="nav-link ps-5 text-warning" href="#">Slider</a>
                <a class="nav-link ps-5 text-warning" href="#">Footer</a>
            </div>

            <a class="nav-link text-white" href="logout.php"><i class="fas fa-power-off me-2"></i>Logout</a>
        </div>
    </div>


    <!-- Main Content -->
    <div class="main-content">
        <nav class="navbar w-100 position-relative px-5"
            style="background-color: #faf8f8e4; border-bottom: 1px solid #ddd; height: 70px;">
            <div class="d-flex gap-4 mx-auto">
                <a class="nav-link" href="index.php">Home</a>
                <a class="nav-link" href="add-product.php">Add Product</a>
                <a class="nav-link" href="stock-product.php">Reports</a>
            </div>
            <div class="position-absolute end-0 me-4 admin-name">
                <i class="fas fa-user-circle"></i> Super Admin
            </div>
        </nav>



       
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>