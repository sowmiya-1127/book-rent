<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mannargudi Book Rental</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

/* NAVBAR */
.navbar{
    background:#ffffff;
    padding:15px 60px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    position:sticky;
    top:0;
    z-index:1000;
    box-shadow:0 3px 15px rgba(0,0,0,0.1);
}

.logo{
    font-size:22px;
    font-weight:700;
    color:#6a11cb;
}

/* SEARCH BAR */
.search-box form{
    display:flex;
}

.search-box input{
    padding:10px 15px;
    width:250px;
    border-radius:25px 0 0 25px;
    border:1px solid #ccc;
    outline:none;
}

.search-box button{
    padding:10px 20px;
    border:none;
    background:#6a11cb;
    color:white;
    border-radius:0 25px 25px 0;
    cursor:pointer;
}

/* NAV LINKS */
.nav-links a{
    margin-left:25px;
    text-decoration:none;
    font-weight:600;
    color:#333;
    transition:0.3s;
}

.nav-links a:hover{
    color:#6a11cb;
}

/* HERO SECTION */
.hero{
    height:90vh;
    background:url('https://images.unsplash.com/photo-1507842217343-583bb7270b66') no-repeat center center/cover;
    display:flex;
    align-items:center;
    padding-left:100px;
    color:white;
    position:relative;
}

.hero::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.45);
}

.hero-content{
    position:relative;
    max-width:500px;
}

.hero-content h1{
    font-size:48px;
    margin-bottom:15px;
}

.hero-content p{
    font-size:18px;
    margin-bottom:25px;
}

/* BUTTON */
.cta-btn{
    display:inline-block;
    padding:14px 30px;
    background:linear-gradient(to right,#ff512f,#dd2476);
    color:white;
    border-radius:30px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
}

.cta-btn:hover{
    transform:scale(1.08);
}

/* FOOTER */
footer{
    text-align:center;
    padding:15px;
    background:#111;
    color:white;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">

    <div class="logo">📚 Mannargudi Books</div>

    <!-- SEARCH -->
    <div class="search-box">
        <form action="user/browse_books.php" method="GET">
            <input type="text" name="search" placeholder="Search books...">
            <button type="submit">Search</button>
        </form>
    </div>

    <!-- LINKS -->
    <div class="nav-links">
    <?php if(isset($_SESSION['user_id'])): ?>
        <a href="index.php">Home</a>
        <a href="user/profile.php">Profile</a>
        <a href="register.php">Register</a>
    <?php else: ?>
        <a href="index.php">Home</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    <?php endif; ?>
        <a href="admin/login.php">Admin</a>
    </div>

</div>

<!-- HERO -->
<div class="hero">
    <div class="hero-content">
        <h1>Discover & Rent Amazing Books</h1>
        <p>Premium Collection • Affordable Rental • Easy Process</p>
        <a href="user/browse_books.php" class="cta-btn">Browse Books</a>
    </div>
</div>

<footer>
© <?php echo date("Y"); ?> Online Book Rental System💻🔥
</footer>

</body>
</html>