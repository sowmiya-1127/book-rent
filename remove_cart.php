<?php

session_start();
include("../includes/db.php");

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM cart WHERE id='$id'");

header("Location: add_cart.php");

?>