<?php
include("connection.php");

$p_id   = $_POST['p_id'];
$p_name = $_POST['p_name'];
$p_price = $_POST['p_price'];
$p_des  = $_POST['p_des'];

$sql = "UPDATE p_products 
        SET p_name='$p_name', p_price='$p_price', p_des='$p_des' 
        WHERE id='$p_id'";

if(mysqli_query($conn, $sql)){
    echo json_encode(["status"=>"success","message"=>"Product updated"]);
}else{
    echo json_encode(["status"=>"error","message"=>mysqli_error($conn)]);
}
?>
