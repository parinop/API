<?php
include 'connect.php';

if(isset($_POST['p_id'])) {

    $p_id = $_POST['p_id'];

    $sql = "DELETE FROM p_products WHERE p_id='$p_id'";

    if(mysqli_query($conn, $sql)){
        echo "Deleted Successfully";
    } else {
        echo "Delete Failed: " . mysqli_error($conn);
    }

} else {
    echo "No ID received. Send p_id in Body.";
}
?>
