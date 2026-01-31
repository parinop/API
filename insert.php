<?php
include_once "connect.php";

$p_name  = $_POST['p_name'];
$p_price = $_POST['p_price'];
$p_des   = $_POST['p_des'];

$query = "INSERT INTO p_products (p_name, p_price, p_des)
          VALUES ('$p_name', '$p_price', '$p_des')";

if (mysqli_query($conn, $query)) {
    echo "Data inserted successfully";
} else {
    echo "Insert failed";
}
?>