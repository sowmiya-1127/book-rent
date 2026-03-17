<?php
session_start();
include "../includes/db.php";

if(!isset($_SESSION['admin_login'])){
header("Location: login.php");
exit();
}

$query = "SELECT rentals.*, users.name, books.title 
FROM rentals
JOIN users ON rentals.user_id = users.id
JOIN books ON rentals.book_id = books.id";

$result = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>
<head>
<title>View Rentals</title>

<style>

body{
font-family:Arial;
background:#f4f4f4;
}

.container{
width:90%;
margin:40px auto;
}

table{
width:100%;
border-collapse:collapse;
background:white;
}

th,td{
padding:10px;
border:1px solid #ddd;
text-align:center;
}

th{
background:#007bff;
color:white;
}

</style>
</head>

<body>

<div class="container">

<h2>View Rentals</h2>

<table>

<tr>
<th>ID</th>
<th>User Name</th>
<th>Book Title</th>
<th>Rent Date</th>
<th>Return Date</th>
<th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['rent_date']; ?></td>
<td><?php echo $row['return_date']; ?></td>
<td><?php echo $row['status']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>