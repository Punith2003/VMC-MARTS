<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
?>
<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Escape all inputs
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    $district = mysqli_real_escape_string($conn, $_POST['district']);
    $sub = mysqli_real_escape_string($conn, $_POST['sub']);
    $name = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $mart = mysqli_real_escape_string($conn, $_POST['mart_id']);
    $customer_id = mysqli_real_escape_string($conn, $_POST['customer_id']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $gallery = mysqli_real_escape_string($conn, $_POST['gallery']);
    $per = mysqli_real_escape_string($conn, $_POST['per']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    // Check if contact already exists
    $check_sql = "SELECT id FROM galleries WHERE contact = '$contact'";
    $check_result = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        echo "<script>alert('Contact number already registered'); window.history.back();</script>";
        exit();
    }

    // Insert data
    $insert_sql = "INSERT INTO galleries (state_id, district_id, sub_district_id, customer_name, mart_id, customer_id, contact, password, email, gallery_type, percentage, status, address)
                   VALUES ('$state', '$district', '$sub', '$name', '$mart', '$customer_id', '$contact', '$password', '$email', '$gallery', '$per', '$status', '$address')";

    if (mysqli_query($conn, $insert_sql)) {
        echo "<script>alert('Gallery registered successfully'); window.location.href='add-gallery.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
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

    

    
    <!-- Gallery Setup Section -->
    <section class="main-content">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 bg-white p-5 rounded shadow-sm border">
                    <h4 class="mb-4 text-center text-uppercase">Gallery Setup</h4>

                    <form action="" method="POST">

                        <div class="row g-3">
                            <div class="col-md-4">
                                <select class="form-control" name="state" required>
                                    <option value="">--Select State--</option>
                                    <option value="1">Telangana</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <select class="form-control" name="district" required>
                                    <option value="">--Select District--</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <select class="form-control" name="sub" required>
                                    <option value="">--Select Sub-District--</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <input type="text" name="customer_name" class="form-control" placeholder="Customer Name"
                                    required>
                            </div>

                            <div class="col-md-4">
                                <input type="text" name="mart_id" class="form-control" value="VMC" readonly>
                            </div>

                            <div class="col-md-4">
                                <input type="text" name="customer_id" class="form-control p-2 shadow" placeholder="Customer ID" readonly>

                            </div>

                            <div class="col-md-4">
                                <input type="text" name="contact" class="form-control" placeholder="Contact Number"
                                    required>
                            </div>

                            <div class="col-md-4">
                                <input type="password" name="password" class="form-control" placeholder="Enter Password"
                                    required>
                            </div>

                            <div class="col-md-4">
                                <input type="email" name="email" class="form-control" placeholder="Contact Email"
                                    required>
                            </div>

                            <div class="col-md-4">
                                <select class="form-control" name="gallery" required>
                                    <option value="">--Select Gallery--</option>
                                    <option value="Mini Gallery">Mini Gallery</option>
                                    <option value="Gallery">Gallery</option>
                                    <option value="Super Gallery">Super Gallery</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <input type="text" name="per" class="form-control" placeholder="Gallery % for Product"
                                    required>
                            </div>

                            <div class="col-md-4">
                                <select class="form-control" name="status" required>
                                    <option value="">--Select Status--</option>
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>

                            <div class="col-md-12">
                                <textarea class="form-control" name="address" rows="3" placeholder="Address"
                                    required></textarea>
                            </div>

                            <div class="col-12 text-center">
                                <button type="submit" class="btn btn-dark mt-3 px-5">Submit</button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </section>











    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const input = document.querySelector('input[name="customer_id"]');
            if (input) {
                const randomId = Math.floor(50000 + Math.random() * 50000); // random between 50000 and 99999
                input.value = randomId;
            }
        });
    </script>
    <script>
        document.querySelector('[name="state"]').addEventListener("change", function () {
            fetchLocations("district", this.value, "district");
        });

        document.querySelector('[name="district"]').addEventListener("change", function () {
            fetchLocations("sub_district", this.value, "sub");
        });

        function fetchLocations(type, id, targetSelectName) {
            fetch('fetch-locations.php', {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: `type=${type}&id=${id}`
            })
                .then(res => res.text())
                .then(html => {
                    document.querySelector(`[name="${targetSelectName}"]`).innerHTML = html;
                });
        }
    </script>





</body>

</html>
