<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_code = mysqli_real_escape_string($conn, $_POST['product_code']);
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $product_status = mysqli_real_escape_string($conn, $_POST['product_status']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $actual_price = mysqli_real_escape_string($conn, $_POST['actual_price']);
    $sell_price = mysqli_real_escape_string($conn, $_POST['sell_price']);
    $bv_price = mysqli_real_escape_string($conn, $_POST['bv_price']);
    $discount = mysqli_real_escape_string($conn, $_POST['discount']);
    $cgst = mysqli_real_escape_string($conn, $_POST['cgst']);
    $sgst = mysqli_real_escape_string($conn, $_POST['sgst']);
    $mini_gallery = mysqli_real_escape_string($conn, $_POST['mini_gallery']);
    $gallery = mysqli_real_escape_string($conn, $_POST['gallery']);
    $super_gallery = mysqli_real_escape_string($conn, $_POST['super_gallery']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);

    // Uploads
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) mkdir($targetDir);

    function uploadFile($fileInput) {
        global $targetDir;
        $fileName = basename($_FILES[$fileInput]["name"]);
        if ($fileName != '') {
            $targetFile = $targetDir . uniqid() . "_" . $fileName;
            move_uploaded_file($_FILES[$fileInput]["tmp_name"], $targetFile);
            return $targetFile;
        }
        return '';
    }

    $img1 = uploadFile('file1');
    $img2 = uploadFile('file2');
    $img3 = uploadFile('file3');

    // SQL Query
    $sql = "INSERT INTO `add-products` (
        product_code, product_name, product_status, category, actual_price, 
        sell_price, bv_price, discount, cgst, sgst, mini_gallery, gallery, super_gallery,  description, image1, image2, image3
    ) VALUES (
        '$product_code', '$product_name', '$product_status', '$category', '$actual_price', 
        '$sell_price', '$bv_price', '$discount', '$cgst', '$sgst', '$mini_gallery', '$gallery', '$super_gallery', '$desc', '$img1', '$img2', '$img3'
    )";

    // Show Bootstrap popup alert
    echo "<div class='position-fixed top-50 start-50 translate-middle alert ";
    if ($conn->query($sql) === TRUE) {
        echo "alert-success";
        $message = "Product added successfully!";
    } else {
        echo "alert-danger";
        $message = "Error: " . $conn->error;
    }
    echo " text-center shadow-lg' style='z-index: 1050; width: 400px;' role='alert'>
            $message
        </div>
        <script>
          setTimeout(function () {
            let alertBox = document.querySelector('.alert');
            if (alertBox) alertBox.remove();
          }, 3000);
        </script>";
}
?>





<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Super Admin Dashboard</title>

  <!-- Bootstrap CSS + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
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
      border-right: 2px solid #ddd;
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
    }

    .navbar {
      background-color: #faf8f8e4;
      border-bottom: 1px solid #ddd;
      height: 70px;
      padding: 0 30px;
    }

    .navbar .nav-link {
      color: #000;
      margin-right: 20px;
    }

    .admin-name {
      font-weight: 600;
    }

    .logo img {
      width: 100px;
      margin: 10px auto;
    }

    /* Form Section Styling */
    section {
      margin-left: 230px;
      padding: 30px;
    }

    .form-container {
      max-width: 1000px;
      margin: auto;
      background-color: #ffffff;
      border-radius: 10px;
      padding: 30px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
      border: 1px solid #dee2e6;
    }

    .form-container h4 {
      font-weight: bold;
      margin-bottom: 25px;
      border-bottom: 2px solid #333;
      padding-bottom: 10px;
    }

    .image-preview {
      width: 100%;
      max-height: 150px;
      margin-top: 10px;
      display: none;
      object-fit: contain;
      border: 1px dashed #ccc;
      padding: 5px;
      background-color: #f9f9f9;
    }
  </style>
</head>

<body>

  <?php include "header.php" ?>

  <?php
    include "db.php"; // Make sure DB connection is included

    // Fetch all categories
    $categories = [];
    $sql = "SELECT id, category_name FROM categories ORDER BY id DESC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }
    }
  ?>




  <!-- Section: Add Product -->
  <section>
    <div class="form-container text-dark">
      <h4>Add Product</h4>
      <form action="" method="POST" enctype="multipart/form-data">
        <div class="row mt-3">
          <div class="col-md-3 mb-3">
            <input type="text" name="product_code" class="form-control" placeholder="Product Code" required>
          </div>
          <div class="col-md-3 mb-3">
            <input type="text" name="product_name" class="form-control" placeholder="Product Name" required>
          </div>
          <div class="col-md-3 mb-3">
            <select class="form-select" name="product_status" required>
              <option value="">--Select Status--</option>
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>
          <div class="col-md-3 mb-3">
            <select class="form-select" name="category" required>
              <option value="">--Select Category--</option>
              <?php foreach ($categories as $cat): ?>
              <option value="<?= $cat['id'] ?>">
                <?= htmlspecialchars($cat['category_name']) ?>
              </option>
              <?php endforeach; ?>
            </select>

          </div>
        </div>

        <div class="row">
          <div class="col-md-4 mb-3">
            <input type="number" name="actual_price" class="form-control" placeholder="MRP" required>
          </div>
          <div class="col-md-4 mb-3">
            <input type="number" name="sell_price" class="form-control" placeholder="DP" required>
          </div>
          <div class="col-md-4 mb-3">
            <input type="number" name="bv_price" class="form-control" placeholder="BV POINTS" required>
          </div>
        </div>

        <div class="row">
          <div class="col-md-4 mb-3">
            <input type="number" name="discount" class="form-control" placeholder="Discount" required>
          </div>
          <div class="col-md-4 mb-3">
            <input type="number" name="cgst" class="form-control" placeholder="CGST" required>
          </div>
          <div class="col-md-4 mb-3">
            <input type="number" name="sgst" class="form-control" placeholder="SGST" required>
          </div>
        </div>

        <div class="row">
          <div class="col-md-4 mb-3">
            <input type="number" name="mini_gallery" class="form-control" placeholder="Mini Gallery (%)" required>
          </div>
          <div class="col-md-4 mb-3">
            <input type="number" name="gallery" class="form-control" placeholder="Gallery (%)" required>
          </div>
          <div class="col-md-4 mb-3">
            <input type="number" name="super_gallery" class="form-control" placeholder="Super Gallery (%)" required>
          </div>
        </div>


        <div class="mb-3">
          <label class="form-label"><b>About Product</b></label>
          <textarea class="form-control" name="description" rows="5"></textarea>
        </div>

        <div class="row">
          <div class="col-md-4 mb-3">
            <input type="file" name="file1" class="form-control" onchange="previewImage(event, 'preview1')">
            <img id="preview1" class="image-preview" src="#" alt="Image 1 Preview">
          </div>
          <div class="col-md-4 mb-3">
            <input type="file" name="file2" class="form-control" onchange="previewImage(event, 'preview2')">
            <img id="preview2" class="image-preview" src="#" alt="Image 2 Preview">
          </div>
          <div class="col-md-4 mb-3">
            <input type="file" name="file3" class="form-control" onchange="previewImage(event, 'preview3')">
            <img id="preview3" class="image-preview" src="#" alt="Image 3 Preview">
          </div>
        </div>

        <button type="submit" class="btn btn-dark mt-2">Submit</button>
      </form>
    </div>
  </section>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- JS for Image Preview -->
  <script>
    function previewImage(event, previewId) {
      const input = event.target;
      const preview = document.getElementById(previewId);
      if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
          preview.src = e.target.result;
          preview.style.display = "block";
        };
        reader.readAsDataURL(input.files[0]);
      }
    }
  </script>

</body>

</html>