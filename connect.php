<?php
$conn = mysqli_connect("localhost","root","","shop");

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}
?>
