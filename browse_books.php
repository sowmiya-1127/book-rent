<?php
session_start();
include('../includes/db.php');

// Redirect if not logged in
if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle search safely
$search = "";
$sql = "SELECT * FROM books WHERE available > 0";

if(isset($_GET['search']) && $_GET['search'] != ""){
    $search = trim($_GET['search']);
    $sql = "SELECT * FROM books WHERE available > 0 AND (title LIKE ? OR author LIKE ?)";
    $stmt = $conn->prepare($sql);
    $like_search = "%".$search."%";
    $stmt->bind_param("ss", $like_search, $like_search);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = mysqli_query($conn, $sql) or die("SQL Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Browse Books - Mannargudi Book Rental</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#f4f6f9;text-align:center;}
.navbar{background:#ffffff;padding:15px 60px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 3px 15px rgba(0,0,0,0.1);}
.logo{font-size:22px;font-weight:700;color:#6a11cb;}
.search-box form{display:flex;}
.search-box input{padding:8px 12px;width:220px;border-radius:25px 0 0 25px;border:1px solid #ccc;outline:none;}
.search-box button{padding:8px 15px;border:none;background:#6a11cb;color:white;border-radius:0 25px 25px 0;cursor:pointer;}
.nav-links a{margin-left:25px;text-decoration:none;font-weight:600;color:#333;}
.nav-links a:hover{color:#6a11cb;}
.container{margin-top:20px;}
.book-card{background:white;width:260px;padding:15px;margin:15px;display:inline-block;border-radius:10px;box-shadow:0 4px 10px rgba(0,0,0,0.1);position:relative;}
.book-img{position:relative;}
.book-img img{width:150px;height:200px;border-radius:8px;}
.like{position:absolute;top:8px;right:10px;font-size:20px;color:#e91e63;}
.book-title{font-size:18px;font-weight:bold;margin-top:10px;}
.price{color:green;font-weight:bold;}
.low-stock{color:red;font-weight:bold;}
.action-area{margin-top:10px;display:flex;justify-content:center;align-items:center;gap:10px;}
.btn{padding:8px 15px;background:green;color:white;text-decoration:none;border-radius:5px;}
.btn:hover{background:darkgreen;}
.cart{font-size:22px;color:#ff9800;}
.back{display:inline-block;margin-top:30px;padding:8px 15px;background:#3498db;color:white;text-decoration:none;border-radius:5px;}
</style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <div class="logo">📚 Mannargudi Books</div>
    <div class="search-box">
        <form action="browse_books.php" method="GET">
            <input type="text" name="search" placeholder="Search books..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">Search</button>
        </form>
    </div>
    <div class="nav-links">
        <a href="../index.php">Home</a>
        <a href="profile.php">Profile</a>
        <a href="">Cart</a>
        <a href="">Wishlist</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<!-- Book Cards -->
<div class="container">
<?php
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
?>
    <div class="book-card">
        <div class="book-img">
            <a class="like" href="add_wishlist.php?id=<?php echo $row['id']; ?>"><i class="fa-solid fa-heart"></i></a>
            <img src="../<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
        </div>
        <div class="book-title"><?php echo htmlspecialchars($row['title']); ?></div>
        <p>Author: <?php echo htmlspecialchars($row['author']); ?></p>
        <p class="price">Rent per day: ₹<?php echo htmlspecialchars($row['rent_per_day']); ?></p>
        <p>Available: <?php echo htmlspecialchars($row['available']); ?></p>

        <?php if($row['available'] == 1){ ?>
            <p class="low-stock">🔥 Only 1 Copy Left!</p>
        <?php } ?>

        <div class="action-area">
            <a class="btn" href="rent_book.php?id=<?php echo $row['id']; ?>">Rent Now</a>
            <a class="cart" href="add_cart.php?id=<?php echo $row['id']; ?>"><i class="fa-solid fa-cart-shopping"></i></a>
        </div>
    </div>
<?php
    }
} else {
    echo "<h3>No Books Found</h3>";
}
?>
</div>

<a class="back" href="dashboard.php">⬅ Back to Dashboard</a>

</body>
</html>

<?php
// Close prepared statement if used
if(isset($stmt)) $stmt->close();
$conn->close();
?>