<?php
session_start();
include "../includes/db.php";

if(!isset($_SESSION['admin_login'])){
header("Location: login.php");
exit();
}

$id=$_GET['id'];

$result=mysqli_query($conn,"SELECT * FROM books WHERE id=$id");
$row=mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
$title=$_POST['title'];
$author=$_POST['author'];
$price=$_POST['price'];

mysqli_query($conn,"UPDATE books SET 
title='$title',
author='$author',
price='$price'
WHERE id=$id");

echo "<script>alert('Book Updated Successfully'); window.location='manage_books.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Book</title>

<style>

body{
font-family:Arial;
background:#f4f4f4;
}

.container{
width:350px;
margin:120px auto;
background:white;
padding:30px;
text-align:center;
box-shadow:0px 0px 10px gray;
border-radius:8px;
}

h2{
margin-bottom:20px;
}

input{
width:90%;
padding:10px;
margin:10px 0;
border:1px solid #ccc;
border-radius:5px;
}

button{
width:95%;
padding:10px;
background:#007bff;
color:white;
border:none;
border-radius:5px;
font-size:16px;
cursor:pointer;
}

button:hover{
background:#0056b3;
}

.back{
display:inline-block;
margin-top:15px;
text-decoration:none;
background:green;
color:white;
padding:8px 15px;
border-radius:5px;
}

.back:hover{
background:darkgreen;
}

</style>

</head>

<body>

<div class="container">

<h2>Edit Book</h2>

<form method="POST">

<input type="text" name="title" value="<?php echo $row['title']; ?>" required>

<input type="text" name="author" value="<?php echo $row['author']; ?>" required>

<input type="number" name="price" value="<?php echo $row['price']; ?>" required>

<button name="update">Update Book</button>

</form>

<a class="back" href="manage_books.php">⬅ Back</a>

</div>

</body>
</html>