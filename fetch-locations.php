<?php
include "db.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $type = $_POST['type'];
    $id = intval($_POST['id']);

    if ($type == "district") {
        $query = "SELECT * FROM districts WHERE state_id = $id";
    } elseif ($type == "sub_district") {
        $query = "SELECT * FROM sub_districts WHERE district_id = $id";
    } else {
        exit;
    }

    $result = $conn->query($query);

    echo '<option value="">--Select--</option>';
    while ($row = $result->fetch_assoc()) {
        echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
    }
}
?>
