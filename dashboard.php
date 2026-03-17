<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$username = isset($_SESSION['username']) ? $_SESSION['username'] : "User";
?>

<!DOCTYPE html>
<html>
<head>
<title>User Dashboard</title>

<style>
body{
    margin:0;
    font-family:Arial, sans-serif;
    background:linear-gradient(to right,#1d976c,#93f9b9);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.container{
    background:white;
    padding:40px;
    width:400px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
    text-align:center;
    animation:fade 0.5s ease-in-out;
}

@keyframes fade{
    from{opacity:0; transform:translateY(-20px);}
    to{opacity:1; transform:translateY(0);}
}

h2{
    margin-bottom:30px;
    color:#333;
}

.menu a{
    display:block;
    padding:12px;
    margin:12px 0;
    text-decoration:none;
    color:white;
    border-radius:8px;
    font-weight:bold;
    transition:0.3s;
}

.browse{
    background:#3498db;
}
.browse:hover{
    background:#2980b9;
}

.rentals{
    background:#27ae60;
}
.rentals:hover{
    background:#1e8449;
}

.logout{
    background:#e74c3c;
}
.logout:hover{
    background:#c0392b;
}

.footer{
    margin-top:20px;
    font-size:13px;
    color:gray;
}
</style>

</head>
<body>

<div class="container">

<h2>Welcome, <?php echo $username; ?> 👋</h2>

<div class="menu">
    <a href="browse_books.php" class="browse">📚 Browse Books</a>
    <a href="my_rentals.php" class="rentals">📖 My Rentals</a>
    <a href="../logout.php" class="logout">🚪 Logout</a>
</div>

<div class="footer">
    Online Book Rental System © 2026
</div>

</div>

</body>
</html>