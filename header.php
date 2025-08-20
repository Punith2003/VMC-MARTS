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
            <a class="nav-link ps-3 text-warning" href="add-category.php"><i class="bi bi-plus-circle"></i> Add
                Category</a>
            <a class="nav-link ps-3 text-warning" href="add-product.php"><i class="bi bi-plus-circle"></i> Add
                Product</a>
            <a class="nav-link ps-3 text-warning" href="view.products.php"><i class="bi bi-plus-circle"></i> View
                Product</a>
            <a class="nav-link ps-3 text-warning" href="manage-products.php"><i class="bi bi-plus-circle"></i> Manage
                Product</a>
        </div>

        <a class="nav-link text-white" data-bs-toggle="collapse" href="#galleryMenu" role="button">
            <i class="fas fa-image me-2"></i>Gallery
        </a>
        <div class="collapse" id="galleryMenu">
            <a class="nav-link ps-3 text-warning" href="add-gallery.php"><i class="bi bi-plus-circle"></i> Gallery
                Setup</a>
            <a class="nav-link ps-3 text-warning" href="view-gallery-members.php"><i class="bi bi-plus-circle"></i>
                Gallery Members</a>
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