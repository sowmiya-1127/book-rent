<?php
session_start();
include('../includes/db.php');

// Check if user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch wishlist items for the user
$sql = "SELECT w.id AS wishlist_id, b.* 
        FROM wishlist w 
        JOIN books b ON w.book_id = b.id 
        WHERE w.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Wishlist - Mannargudi Book Rental</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#f4f6f9;text-align:center;}
.navbar{background:#ffffff;padding:15px 60px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 3px 15px rgba(0,0,0,0.1);}
.logo{font-size:22px;font-weight:700;color:#6a11cb;}
.nav-links a{margin-left:25px;text-decoration:none;font-weight:600;color:#333;}
.nav-links a:hover{color:#6a11cb;}
.container{margin-top:20px;}
.book-card{background:white;width:260px;padding:15px;margin:15px;display:inline-block;border-radius:10px;box-shadow:0 4px 10px rgba(0,0,0,0.1);position:relative;}
.book-img img{width:150px;height:200px;border-radius:8px;}
.book-title{font-size:18px;font-weight:bold;margin-top:10px;}
.price{color:green;font-weight:bold;}
.action-area{margin-top:10px;display:flex;justify-content:center;align-items:center;gap:10px;}
.btn{padding:8px 15px;background:green;color:white;text-decoration:none;border-radius:5px;}
.btn:hover{background:darkgreen;}
.remove{padding:8px 15px;background:red;color:white;text-decoration:none;border-radius:5px;}
.remove:hover{background:darkred;}
.back{display:inline-block;margin-top:30px;padding:8px 15px;background:#3498db;color:white;text-decoration:none;border-radius:5px;}
</style>
</head>

<body>

<!-- Navbar -->
<div class="navbar">
    <div class="logo">📚 Mannargudi Books</div>
    <div class="nav-links">
        <a href="../index.php">Home</a>
        <a href="profile.php">Profile</a>
        <a href="my_rentals.php">My Rentals</a>
        <a href="cart.php">Cart</a>
        <a href="wishlist.php">Wishlist</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
<?php
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
?>
    <div class="book-card">
        <div class="book-img">
            <img src="../<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
        </div>
        <div class="book-title"><?php echo htmlspecialchars($row['title']); ?></div>
        <p>Author: <?php echo htmlspecialchars($row['author']); ?></p>
        <p class="price">Rent per day: ₹<?php echo htmlspecialchars($row['rent_per_day']); ?></p>
        <div class="action-area">
            <a class="btn" href="add_cart.php?id=<?php echo $row['id']; ?>">Move to Cart</a>
            <a class="remove" href="remove_wishlist.php?id=<?php echo $row['wishlist_id']; ?>">Remove</a>
        </div>
    </div>
<?php
    }
} else {
    echo "<h3>Your wishlist is empty!</h3>";
}
?>
</div>

<a class="back" href="browse_books.php">⬅ Back to Browse Books</a>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>