
<?php
session_start();
include "db.php";

// Initialize session array for invoice items
if (!isset($_SESSION['invoice_items'])) {
    $_SESSION['invoice_items'] = [];
}

// Cancel order: Clear session
if (isset($_POST['cancel_order'])) {
    unset($_SESSION['invoice_items']);
    echo "<script>alert('Order cancelled.'); window.location.href='add-invoice.php?member={$_GET['member']}';</script>";
    exit;
}

// Add product to session
if (isset($_POST['add_product']) && isset($_GET['product'])) {
    $productId = $_GET['product'];
    $quantity = $_POST['quantity'] ?? 1;

    // Check current stock
    $stockQuery = "SELECT IFNULL(SUM(quantity), 0) AS stock FROM `product-stock` WHERE product_id = '$productId'";
    $stockResult = mysqli_query($conn, $stockQuery);
    $stockRow = mysqli_fetch_assoc($stockResult);
    $currentStock = $stockRow['stock'];

    if ($currentStock <= 0) {
        echo "<script>alert('This product is out of stock!'); window.location.href='add-invoice.php?member={$_GET['member']}&category={$_GET['category']}';</script>";
        exit;
    }

    // Fetch product details if stock is available
    $productQuery = "SELECT * FROM `add-products` WHERE id = '$productId' AND product_status = 'active'";
    $result = mysqli_query($conn, $productQuery);

    if ($row = mysqli_fetch_assoc($result)) {
        $item = [
            'product_id' => $row['id'],
            'product_name' => $row['product_name'],
            'dp_price' => $row['sell_price'],
            'gst' => $row['cgst'] + $row['sgst'],
            'mrp' => $row['actual_price'],
            'quantity' => $quantity,
            'total_price' => ($row['sell_price'] + $row['cgst'] + $row['sgst']) * $quantity
        ];
        $_SESSION['invoice_items'][] = $item;

        $redirect = "add-invoice.php?member={$_GET['member']}";
        if (isset($_GET['category'])) $redirect .= "&category={$_GET['category']}";
        if (isset($_GET['product'])) $redirect .= "&product={$_GET['product']}";
        header("Location: $redirect");
        exit;
    }
}


if (isset($_POST['confirm_order']) && isset($_SESSION['invoice_items']) && isset($_GET['member'])) {
    $memberId = $_GET['member'];
    $items = $_SESSION['invoice_items'];

    $subtotal = 0;
    $gst_amount = 0;
    $total_quantity = 0;
    foreach ($items as $item) {
        $subtotal += $item['dp_price'] * $item['quantity'];
        $gst_amount += $item['gst'] * $item['quantity'];
        $total_quantity += $item['quantity'];
    }
    $grand_total = $subtotal + $gst_amount;

    $invoiceSql = "INSERT INTO invoices (customer_id, subtotal, gst_amount, grand_total) 
                   VALUES ('$memberId', '$subtotal', '$gst_amount', '$grand_total')";

    if (mysqli_query($conn, $invoiceSql)) {
        $invoiceId = mysqli_insert_id($conn);

        foreach ($items as $item) {
            $product_id = $item['product_id'];
            $qty = $item['quantity'];
            $dp = $item['dp_price'];
            $gst = $item['gst'];
            $total = $item['total_price'];

            // Insert into invoice_items table
            $itemSql = "INSERT INTO invoice_items (invoice_id, product_id, quantity, dp_price, gst, total_price)
                        VALUES ('$invoiceId', '$product_id', '$qty', '$dp', '$gst', '$total')";
            mysqli_query($conn, $itemSql);

            // Subtract stock logic
            $stockUpdate = "INSERT INTO `product-stock` (product_id, quantity) VALUES ('$product_id', -$qty)";
            mysqli_query($conn, $stockUpdate);
        }

        unset($_SESSION['invoice_items']);
        echo "<script>alert('order confirm successfully!'); window.location.href = 'add-invoice.php?member=$memberId';</script>";
        exit;
    } else {
        echo "<script>alert('Error saving invoice.');</script>";
    }
}

// Handle delete item from session
if (isset($_POST['delete_item'])) {
    $deleteKey = $_POST['delete_item'];
    if (isset($_SESSION['invoice_items'][$deleteKey])) {
        unset($_SESSION['invoice_items'][$deleteKey]);
        $_SESSION['invoice_items'] = array_values($_SESSION['invoice_items']); // Reindex array
    }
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

    <div class="main-content">
        <div class="container py-4">
            <div class="row justify-content-center">
                <div class="col-lg-10 bg-white p-4 shadow rounded">

                    <h4 class="mb-4">Add Invoice</h4>

                    <!-- Member Selection -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <select name="member" class="form-control" onchange="location.href=this.value" required>
                                <option value="">--Select Gallery Member--</option>
                                <?php
                            include "db.php"; // Make sure the path is correct
                            $sql = "SELECT id, customer_id, customer_name FROM galleries ORDER BY id DESC";
                            $result = mysqli_query($conn, $sql);
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<option value='add-invoice.php?member={$row['id']}'>{$row['customer_id']} - {$row['customer_name']}</option>";
                            }
                            ?>
                            </select>

                        </div>
                    </div>

                    <!-- Customer Info Table -->
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Customer name</th>
                                    <th>Customer ID</th>
                                    <th>Contact</th>
                                    <th>Percentage</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                            if (isset($_GET['member'])) {
                                include "db.php";
                                $memberId = $_GET['member'];
                                $query = "SELECT customer_name, customer_id, contact, percentage FROM galleries WHERE id = '$memberId'";
                                $res = mysqli_query($conn, $query);

                                if ($res && mysqli_num_rows($res) > 0) {
                                    $row = mysqli_fetch_assoc($res);
                                    echo "<tr>";
                                    echo "<td>{$row['customer_name']}</td>";
                                    echo "<td>{$row['customer_id']}</td>";
                                    echo "<td>{$row['contact']}</td>";
                                    echo "<td>{$row['percentage']}%</td>";
                                    echo "</tr>";
                                } else {
                                    echo "<tr><td colspan='4' class='text-center text-danger'>Member not found</td></tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4' class='text-center'>Please select a member</td></tr>";
                            }
                            ?>
                            </tbody>

                        </table>
                    </div>

                    <!-- Product Entry Form -->
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="row g-3 mb-4">
                            <div class="col-md-3">
                                <select name="category" class="form-control" required onchange="this.form.submit()">
                                    <option value="">--Select Category--</option>
                                    <?php
                                include "db.php";
                                $res = mysqli_query($conn, "SELECT * FROM categories ORDER BY id DESC");
                                $selectedCategoryId = $_POST['category'] ?? '';
                                while ($row = mysqli_fetch_assoc($res)) {
                                    $selected = ($selectedCategoryId == $row['id']) ? "selected" : "";
                                    echo "<option value='{$row['id']}' $selected>{$row['category_name']}</option>";
                                }
                                ?>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <?php
                                include "db.php";

                                // Optional: Use selected category to filter
                                $selectedCategoryId = $_GET['category'] ?? '';
                            ?>

                                <select name="product" class="form-control" required
                                    onchange="location.href='add-invoice.php?member=<?= $_GET['member'] ?? '' ?>&category=<?= $selectedCategoryId ?>&product='+this.value">
                                    <option value="">--Select Product--</option>

                                    <?php
                                $productQuery = "SELECT * FROM `add-products` WHERE product_status = 'active'";
                                if (!empty($selectedCategoryId)) {
                                    $productQuery .= " AND category = '$selectedCategoryId'";
                                }
                                $productQuery .= " ORDER BY id DESC";

                                $productResult = mysqli_query($conn, $productQuery);

                                if (mysqli_num_rows($productResult) > 0) {
                                    while ($row = mysqli_fetch_assoc($productResult)) {
                                        $selected = ($_GET['product'] ?? '') == $row['id'] ? "selected" : "";
                                        echo "<option value='{$row['id']}' $selected>{$row['product_name']} (₹{$row['sell_price']})</option>";
                                    }
                                } else {
                                    echo "<option disabled>No products available</option>";
                                }
                                ?>
                                </select>

                            </div>
                            <div class="col-md-2">
                                <input type="number" name="quantity" class="form-control" placeholder="Quantity"
                                    required>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" name="add_product" class="btn btn-dark w-100">Add</button>
                            </div>
                        </div>
                    </form>

                    <h5>Your Products!</h5>
                    <div class="table-responsive">
                        <table id="invoiceTable" style="font-size: 14px;" class="table table-striped table-hover text-dark">
                            <thead>
                                <tr class="text-dark">
                                    <th>S.No</th>
                                    <th>Product Name</th>
                                    <th>M.R.P</th>
                                    <th>DP</th>
                                    <th>Quantity</th>
                                    <th>GST</th>
                                    <th>Total Cost</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $totalQuantity = 0;
                                    $subtotal = 0;
                                    $gstAmount = 0;
                                    $bv = 0;

                                    if (isset($_SESSION['invoice_items'])) {
                                        $sno = 1;
                                        foreach ($_SESSION['invoice_items'] as $key => $item) { // ✅ use $key
                                            $qty = $item['quantity'];
                                            $total = $item['total_price'];
                                            $subtotal += $total;
                                            $gstAmount += $item['gst'] * $qty;
                                            $totalQuantity += $qty;
                                            $bv += 25 * $qty; // 25 BV per product as example

                                            echo "<tr>
                                                <td>{$sno}</td>
                                                <td>{$item['product_name']}</td>
                                                <td>{$item['mrp']}</td>
                                                <td>{$item['dp_price']}</td>
                                                <td>{$item['quantity']}</td>
                                                <td>{$item['gst']}%</td>
                                                <td>{$total}/-</td>
                                                <td>
                                                    <form method='post'>
                                                        <button name='delete_item' value='{$key}' class='btn btn-sm btn-danger'>Delete</button>
                                                    </form>
                                                </td>
                                            </tr>";
                                            $sno++;
                                        }

                                        $discount = round($subtotal * 0.0826, 2); // 8.26% as example
                                        $grandTotal = $subtotal - $discount;
                                        $save = $subtotal - $grandTotal;
                                    }
                                ?>

                                <tr class="text-dark">
                                    <td colspan="8">
                                        <table class="table table-borderless w-50 ms-auto">
                                            <tbody>
                                                <tr>
                                                    <td><strong>Subtotal Price:</strong></td>
                                                    <td class="text-right"><?php echo number_format($subtotal, 2); ?>/-</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Total Quantity:</strong></td>
                                                    <td class="text-right"><?php echo $totalQuantity; ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Total BV Points Value:</strong></td>
                                                    <td class="text-right"><?php echo $bv; ?>/-</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Total Discount (8.26%):</strong></td>
                                                    <td class="text-right"><?php echo number_format($discount, 2); ?>/-</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Actual Total:</strong></td>
                                                    <td class="text-right"><span style="text-decoration: line-through;">
                                                            <?php echo number_format($subtotal, 2); ?>/-</span></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Grand Total (after Discount):</strong></td>
                                                    <td class="text-right"><strong><?php echo number_format($grandTotal, 2); ?>/-</strong></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Total GST Amount:</strong></td>
                                                    <td class="text-right"><?php echo number_format($gstAmount, 2); ?>/-</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>You save amount:</strong></td>
                                                    <td class="text-right"><strong><?php echo number_format($save, 2); ?>/-</strong></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>


                    <!-- Action Buttons -->
                    <form method="POST" class="mt-3">
                        <button type="submit" name="confirm_order" class="btn btn-success">Confirm Order</button>
                        <button type="submit" name="cancel_order" class="btn btn-danger">Cancel Order</button>
                        <button type="button" onclick="printTable()" class="btn btn-dark">Print Invoice</button>
                    </form>






                    <script>
                        function printTable() {
                            var originalContents = document.body.innerHTML;
                            var printContents = document.getElementById("invoiceTable").outerHTML;
                            document.body.innerHTML = printContents;
                            window.print();
                            document.body.innerHTML = originalContents;
                            window.location.reload();
                        }
                    </script>

                </div>
            </div>
        </div>
    </div>









    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>