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

        .table th, .table td {
            vertical-align: middle;
        }

        .bi-eye-fill:hover,
        .bi-printer-fill:hover {
            cursor: pointer;
            opacity: 0.8;
        }

    </style>
</head>

<body>
    <?php include "header.php" ?>

    <div class="main-content">
        <div class="container py-4">
            <div class="row justify-content-center">
                <div class="col-lg-11 bg-white shadow p-4 rounded">

                    <h4 class="mb-4">View Invoice</h4>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover text-dark" style="font-size: 14px;">
                            <thead class="table-dark">
                                <tr>
                                    <th>S.No</th>
                                    <th>Date</th>
                                    <th>Gallery</th>
                                    <th>Order ID</th>
                                    <th>Actual Total</th>
                                    <th>Percentage</th>
                                    <th>Grand Total</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    include "db.php";
                                    $sql = "SELECT 
                                                i.id AS invoice_id,
                                                i.created_at,
                                                i.customer_id,
                                                i.subtotal,
                                                i.gst_amount,
                                                i.grand_total,
                                                g.customer_name,
                                                g.percentage
                                            FROM invoices i
                                            JOIN galleries g ON i.customer_id = g.id
                                            ORDER BY i.id DESC";

                                    $result = mysqli_query($conn, $sql);
                                    $sno = 1;
                                    if ($result && mysqli_num_rows($result) > 0) {
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            $date = date('Y-m-d', strtotime($row['created_at']));
                                            $invoiceId = $row['invoice_id'];
                                            $galleryName = $row['customer_name'];
                                            $orderId = str_pad($invoiceId, 6, '0', STR_PAD_LEFT); // e.g. 000123
                                            $subtotal = $row['subtotal'];
                                            $percentage = $row['percentage'];
                                            $grandTotal = $row['grand_total'];
                                            $status = "Confirmed"; // You can add a `status` column in your DB for dynamic status

                                            echo "<tr>
                                                    <td>{$sno}</td>
                                                    <td>{$date}</td>
                                                    <td>{$galleryName}</td>
                                                    <td>{$orderId}</td>
                                                    <td><i class='bi bi-currency-rupee'></i>{$subtotal}/-</td>
                                                    <td>{$percentage}%</td>
                                                    <td><i class='bi bi-currency-rupee'></i>{$grandTotal}/-</td>
                                                    <td>{$status}</td>
                                                    <td>
                                                        <a href='view-invioce.php?id={$invoiceId}' class='text-primary'><i class='bi bi-eye-fill'></i></a>
                                                        <a href='view-invioce.php?id={$invoiceId}' class='text-success ms-2'><i class='bi bi-printer-fill'></i></a>
                                                    </td>
                                                </tr>";
                                            $sno++;
                                        }
                                    } else {
                                        echo "<tr><td colspan='9' class='text-center text-danger'>No invoices found</td></tr>";
                                    }
                                ?>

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