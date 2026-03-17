<?php
if(session_status() == PHP_SESSION_NONE){
session_start();
}
?>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>

.navbar{
background:#ffffff;
padding:8px 50px;
position:sticky;
top:0;
z-index:1000;
display:flex;
justify-content:space-between;
align-items:center;
box-shadow:0 3px 15px rgba(0,0,0,0.1);
}

.logo{
font-size:22px;
font-weight:700;
color:#6a11cb;
}

.search-box form{
display:flex;
align-items:center;
margin-top:3px;
}

.search-box input{
padding:10px 15px;
align-items:center;
width:250px;
height:36px;
border-radius:25px 0 0 25px;
border:1px solid #ccc;
border-right:none;
outline:none;
}

.search-box button{
height:36px;
padding:0px 18px;
border:none;
background:#6a11cb;
color:white;
border-radius:0 25px 25px 0;
cursor:pointer;
font-weight:600;
}

.nav-links a{
margin-left:25px;
text-decoration:none;
font-weight:600;
color:#333;
}

.nav-links a:hover{
color:#6a11cb;
}

</style>


<div class="navbar">

<div class="logo">📚 Mannargudi Books</div>

<div class="search-box">
<form action="user/browse_books.php" method="GET">
<input type="text" name="search" placeholder="Search books...">
<button type="submit">Search</button>
</form>
</div>

<div class="nav-links">
<a href="index.php">Home</a>
<a href="login.php">Login</a>
<a href="register.php">Register</a>
<a href="admin/login.php">Admin</a>
</div>

</div>