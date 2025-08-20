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


        /* Enhanced Table Styling */
        .custom-table-container {
            margin-left: 230px;
            padding: 30px;
        }

        .custom-table-container h4 {
            font-weight: bold;
            border-bottom: 2px solid #34344a;
            padding-bottom: 10px;
            margin-bottom: 25px;
        }

        .table-custom {
            background-color: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
        }

        .table thead {
            background-color: #34344a;
            color: #fff;
        }

        .table tbody tr:hover {
            background-color: #f1f1f1;
        }

        .table td, .table th {
            vertical-align: middle;
            text-align: center;
        }

        .bi-whatsapp {
            color: #25d366;
            font-size: 1.2rem;
            cursor: pointer;
        }

     


    </style>
</head>

<body>

    <?php include "header.php" ?>
    

    

    <!-- View Members Table -->
    <div class="custom-table-container">
        <h4>View Members</h4>
        <div class="table-responsive table-custom">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Name</th>
                        <th>Gallery</th>
                        <th>Contact</th>
                        <th>Percentage</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    
                    <?php
                    include "db.php";

                    $sql = "SELECT * FROM galleries ORDER BY id DESC";
                    $result = mysqli_query($conn, $sql);
                    $sn = 1;

                    while ($row = mysqli_fetch_assoc($result)) {
                        $statusClass = $row['status'] == 1 ? 'success' : 'secondary';
                        $statusText = $row['status'] == 1 ? 'Active' : 'Inactive';
                        echo "<tr>
                            <td>{$sn}</td>
                            <td>{$row['customer_name']}<br><small class='text-muted'>{$row['customer_id']}</small></td>
                            <td>{$row['gallery_type']}</td>
                            <td>{$row['contact']}</td>
                            <td>{$row['percentage']}%</td>
                            <td><span class='badge bg-{$statusClass}'>{$statusText}</span></td>
                            <td><a href='https://wa.me/91{$row['contact']}' target='_blank'><i class='bi bi-whatsapp'></i></a></td>
                        </tr>";
                        $sn++;
                    }
                    ?>


                </tbody>
            </table>
        </div>
    </div>













    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>





</body>

</html>