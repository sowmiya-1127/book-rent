<?php
include('../includes/db.php');
$rental_id=$_GET['id'];

$query=mysqli_query($conn,"SELECT * FROM rentals WHERE rental_id='$rental_id'");
$row=mysqli_fetch_assoc($query);

$today=date('Y-m-d');
$fine=0;

if($today>$row['return_date']){
$late_days=(strtotime($today)-strtotime($row['return_date']))/(60*60*24);
$fine=$late_days*10;
}

mysqli_query($conn,"UPDATE rentals SET status='returned',fine_amount='$fine' WHERE rental_id='$rental_id'");
mysqli_query($conn,"UPDATE books SET available=available+1 WHERE book_id='".$row['book_id']."'");

mysqli_query($conn,"INSERT INTO payments(user_id,rental_id,amount)
VALUES('".$row['user_id']."','$rental_id','$fine')");

echo "Returned Successfully. Fine: ₹".$fine;
?>