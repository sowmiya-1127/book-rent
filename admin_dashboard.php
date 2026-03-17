<?php
session_start();

if(!isset($_SESSION['admin_login'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background-image:url('../images/library.jpg');
    background-size:cover;
    background-position:center;
}

/* overlay */
.overlay{
    background:rgba(0,0,0,0.6);
    height:100vh;
    width:100%;
    display:flex;
    justify-content:center;
    align-items:center;
}

/* dashboard box */
.dashboard{
    background:white;
    padding:40px;
    border-radius:10px;
    text-align:center;
    width:400px;
    box-shadow:0px 0px 15px black;
}

h2{
    margin-bottom:25px;
}

a{
    display:block;
    padding:12px;
    margin:10px 0;
    background:green;
    color:white;
    text-decoration:none;
    border-radius:5px;
    font-size:16px;
}

a:hover{
    background:darkgreen;
}

.logout{
    background:red;
}

.logout:hover{
    background:darkred;
}

</style>
</head>

<body>

<div class="overlay">

<div class="dashboard">

<h2>Welcome Admin 👑</h2>

<a href="add_book.php">Add Books</a>
<a href="manage_books.php">Manage Books</a>
<a href="rentals.php">View Rentals</a>
<a href="users.php">View Users</a>

<a class="logout" href="../logout.php">Logout</a>

</div>

</div>

</body>
</html>