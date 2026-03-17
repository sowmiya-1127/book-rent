<?php
session_start();
include('includes/db.php'); // Make sure this path is correct

$error = '';

if(isset($_POST['register'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if email already exists
    $stmt_check = $conn->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
    $stmt_check->bind_param("s", $email);
    $stmt_check->execute();
    $stmt_check->store_result();

    if($stmt_check->num_rows > 0){
        $error = "Email already registered!";
    } else {
        // Insert new user safely
        $stmt = $conn->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
        $stmt->bind_param("sss", $name, $email, $password);

        if($stmt->execute()){
            header("Location: login.php");
            exit();
        } else {
            $error = "Registration failed: " . $stmt->error;
        }
        $stmt->close();
    }
    $stmt_check->close();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - Mannargudi Book Rental</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
.navbar{background:#ffffff;padding:15px 60px;display:flex;justify-content:space-between;align-items:center;position:sticky;top:0;z-index:1000;box-shadow:0 3px 15px rgba(0,0,0,0.1);}
.logo{font-size:22px;font-weight:700;color:#6a11cb;}
.search-box form{display:flex;}
.search-box input{padding:8px 12px;width:220px;border-radius:25px 0 0 25px;border:1px solid #ccc;outline:none;}
.search-box button{padding:8px 15px;border:none;background:#6a11cb;color:white;border-radius:0 25px 25px 0;cursor:pointer;}
.nav-links a{margin-left:25px;text-decoration:none;font-weight:600;color:#333;}
.nav-links a:hover{color:#6a11cb;}
body{background:#f4f6fb;}
.login-container{display:flex;justify-content:center;align-items:center;height:80vh;}
.login-box{background:white;padding:40px;width:350px;border-radius:10px;box-shadow:0 5px 20px rgba(0,0,0,0.1);}
.login-box h2{text-align:center;margin-bottom:25px;color:#6a11cb;}
.login-box input{width:100%;padding:12px;margin-bottom:15px;border:1px solid #ccc;border-radius:5px;}
.login-box button{width:100%;padding:12px;border:none;background:#6a11cb;color:white;font-weight:600;border-radius:5px;cursor:pointer;}
.login-box button:hover{background:#4e0ca3;}
.error-msg{color:red;text-align:center;margin-bottom:15px;}
.login-link{font-size:14px;text-align:center;margin-top:10px;}
.login-link a{color:#6a11cb;text-decoration:none;}
.login-link a:hover{text-decoration:underline;}
</style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">📚 Mannargudi Books</div>

    <div class="search-box">
        <form action="user/browse_books.php" method="GET">
            <input type="text" name="search" placeholder="Search books...">
            <button type="submit">Search</button>
        </form>
    </div>

    <div class="nav-links">
    <?php if(isset($_SESSION['user_id'])): ?>
        <a href="index.php">Home</a>
        <a href="user/profile.php">Profile</a>
        <a href="user/browse_books.php">Browse Books</a>
        <a href="user/my_rentals.php">My Rentals</a>
        <a href="user/logout.php">Logout</a>
    <?php else: ?>
        <a href="index.php">Home</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    <?php endif; ?>
    <a href="admin/login.php">Admin</a>
    </div>
</div>

<!-- REGISTER FORM -->
<div class="login-container">
    <div class="login-box">
        <h2>User Register</h2>

        <?php if($error != ''): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="text" name="name" placeholder="Enter Name" required>
            <input type="email" name="email" placeholder="Enter Email" required>
            <input type="password" name="password" placeholder="Enter Password" required>
            <button type="submit" name="register">Register</button>

            <!-- Login link below button -->
            <p class="login-link">
                Already have an account? <a href="login.php">Login</a>
            </p>
        </form>
    </div>
</div>

</body>
</html>