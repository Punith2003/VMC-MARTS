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



    <?php
        include "db.php"; // Your DB connection file

// Handle form submission
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $category_name = mysqli_real_escape_string($conn, $_POST['category_name']);

            // Upload image
            $targetDir = "uploads/";
            if (!is_dir($targetDir)) mkdir($targetDir);

            $fileName = basename($_FILES["file"]["name"]);
            $targetFile = $targetDir . uniqid() . "_" . $fileName;
            move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile);

            $created_at = date("Y-m-d H:i:s");

            $sql = "INSERT INTO categories (category_name, image, created_at)
                    VALUES ('$category_name', '$targetFile', '$created_at')";

            if ($conn->query($sql) === TRUE) {
                $message = "<div class='alert alert-success text-center'>Category added successfully!</div>";
            } else {
                $message = "<div class='alert alert-danger text-center'>Error: " . $conn->error . "</div>";
            }
        }

// Fetch all categories
        $categories = [];
        $result = $conn->query("SELECT * FROM categories ORDER BY id DESC");
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $categories[] = $row;
            }
        }
    ?>

    <?php
include "db.php"; // Ensure this is present

// Handle delete category
if (isset($_GET['id'])) {
    $catId = intval($_GET['id']);

    // First get the image path
    $getQuery = "SELECT image FROM categories WHERE id = $catId";
    $getResult = mysqli_query($conn, $getQuery);
    $imagePath = '';
    if ($getResult && mysqli_num_rows($getResult) > 0) {
        $row = mysqli_fetch_assoc($getResult);
        $imagePath = $row['image'];

        // Delete from DB
        $deleteQuery = "DELETE FROM categories WHERE id = $catId";
        if (mysqli_query($conn, $deleteQuery)) {
            // Also delete image file
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
            $message = '<div class="alert alert-success">Category deleted successfully.</div>';
        } else {
            $message = '<div class="alert alert-danger">Failed to delete category.</div>';
        }
    } else {
        $message = '<div class="alert alert-warning">Category not found.</div>';
    }
}
?>




<div class="main-content">
    <div class="container mt-3">
        <div class="row">
            <div class="col-md-10 mx-auto">

                <?php if (isset($message)) echo $message; ?>

                <div class="card p-4 mb-5">
                    <h4 class="mb-4">Add New Category</h4>
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-5 mb-3">
                                <input type="text" name="category_name" class="form-control" placeholder="Enter Category Name" required>
                            </div>
                            <div class="col-md-5 mb-3">
                                <input type="file" name="file" class="form-control" required>
                            </div>
                            <div class="col-md-2 mb-3 d-grid">
                                <button type="submit" class="btn btn-dark">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="card p-4">
                    <h4 class="mb-4">All Categories</h4>
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>S.No</th>
                                <th>Category Name</th>
                                <th>Image</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            foreach ($categories as $cat):
                            ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= htmlspecialchars($cat['category_name']) ?></td>
                                    <td><img src="<?= $cat['image'] ?>" width="60" height="60"></td>
                                    <td><a href="add-category.php?id=<?= $cat['id'] ?>" class="btn btn-sm btn-danger">Delete</a></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (count($categories) == 0): ?>
                                <tr><td colspan="4" class="text-center">No categories found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>




  

   

    

 









    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>