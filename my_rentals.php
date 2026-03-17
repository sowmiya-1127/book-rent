<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle Return action
if(isset($_GET['return_id'])){
    $rental_id = intval($_GET['return_id']);

    $res = mysqli_query($conn, "SELECT book_id FROM rentals WHERE id='$rental_id' AND user_id='$user_id'");
    $row = mysqli_fetch_assoc($res);

    if($row){
        $book_id = $row['book_id'];

        mysqli_query($conn, "UPDATE rentals SET status='Returned' WHERE id='$rental_id'");
        mysqli_query($conn, "UPDATE books SET available = available + 1 WHERE id='$book_id'");
    }

    header("Location: my_rentals.php");
    exit();
}

// Fetch rentals
$query = "SELECT r.id AS rental_id, b.title, b.author, r.rent_date, r.return_date, r.status
          FROM rentals r
          JOIN books b ON r.book_id = b.id
          WHERE r.user_id='$user_id'";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Rentals</title>

<style>
body{
font-family:Arial;
background:#f4f4f4;
text-align:center;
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
padding:12px;
border:1px solid #ddd;
text-align:center;
}

th{
background:#3498db;
color:white;
}

.status-rented{
color:#e67e22;
font-weight:bold;
}

.status-returned{
color:#27ae60;
font-weight:bold;
}

.btn-return{
padding:6px 12px;
background:#e74c3c;
color:white;
border-radius:5px;
text-decoration:none;
font-weight:bold;
}

.btn-return:hover{
background:#c0392b;
}

.back{
display:inline-block;
margin-top:20px;
padding:10px 20px;
background:green;
color:white;
text-decoration:none;
border-radius:5px;
}
</style>
</head>

<body>

<h2>My Rentals</h2>

<div class="container">

<table>

<tr>
<th>S.No</th>
<th>Title</th>
<th>Author</th>
<th>Rent Date</th>
<th>Return Date</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
if(mysqli_num_rows($result) > 0){

$sno = 1;

while($row = mysqli_fetch_assoc($result)){

$status_class = strtolower($row['status']) == 'returned' ? 'status-returned' : 'status-rented';

echo "<tr>";

echo "<td>".$sno++."</td>";
echo "<td>".$row['title']."</td>";
echo "<td>".$row['author']."</td>";
echo "<td>".$row['rent_date']."</td>";
echo "<td>".$row['return_date']."</td>";
echo "<td class='$status_class'>".$row['status']."</td>";

echo "<td>";

if(strtolower($row['status']) == 'rented'){

echo "<a href='my_rentals.php?return_id=".$row['rental_id']."' 
class='btn-return'
onclick=\"return confirm('Are you sure you want to return this book?');\">
Return</a>";

}else{

echo "-";

}

echo "</td>";

echo "</tr>";

}

}else{

echo "<tr><td colspan='7'>No Rentals Found</td></tr>";

}
?>

</table>

</div>

<a class="back" href="browse_books.php">⬅ Back</a>

</body>
</html>