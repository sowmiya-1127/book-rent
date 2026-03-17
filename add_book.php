<?php
session_start();
include "../includes/db.php";

if(!isset($_SESSION['admin_login'])){
    header("Location: login.php");
    exit();
}

$message = "";

if(isset($_POST['add']))
{
    // Input values safe
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $rent = floatval($_POST['rent_per_day']);
    $available = intval($_POST['available']);
    $price = floatval($_POST['price']);

    // Image upload
    if(isset($_FILES['image']) && $_FILES['image']['name'] != ""){
        $image_name = $_FILES['image']['name'];
        $tmp_name = $_FILES['image']['tmp_name'];

        move_uploaded_file($tmp_name, "../images/".$image_name);
    } else {
        $image_name = "";
    }

    // Insert into DB
    $sql = "INSERT INTO books(title, author, rent_per_day, available, price, image)
            VALUES('$title', '$author', '$rent', '$available', '$price', '$image_name')";

    if(mysqli_query($conn,$sql)){
        $message = "Book Added Successfully!";
    } else {
        $message = "Error: ".mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add New Book</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
    font-family: 'Poppins', sans-serif;
    background:#f4f6f9;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}

.container{
    width:400px;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
    text-align:center;
}

h2{
    color:#27ae60;
    margin-bottom:20px;
}

input[type=text],
input[type=number],
input[type=file]{
    width:90%;
    padding:12px;
    margin:10px 0;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:16px;
}

button{
    width:95%;
    padding:12px;
    background:#27ae60;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-size:16px;
    font-weight:bold;
    transition:0.3s;
}

button:hover{
    background:#219150;
}

.back{
    display:inline-block;
    margin-top:15px;
    background:#3498db;
    color:white;
    padding:10px 15px;
    text-decoration:none;
    border-radius:5px;
}

.message{
    font-weight:bold;
    color:green;
    margin-bottom:10px;
}
</style>

</head>
<body>

<div class="container">
<h2>Add New Book</h2>

<?php if($message != "") { echo "<p class='message'>$message</p>"; } ?>

<form method="POST" enctype="multipart/form-data">
<input type="text" name="title" placeholder="Book Title" required>
<input type="text" name="author" placeholder="Author Name" required>
<input type="number" step="0.01" name="price" placeholder="Book Price (₹)" required>
<input type="number" step="0.01" name="rent_per_day" placeholder="Rent per Day (₹)" required>
<input type="number" name="available" placeholder="Available Copies" required>
<input type="file" name="image" accept="image/*" required>
<button type="submit" name="add">Add Book</button>
</form>

<a class="back" href="manage_books.php">⬅ Back to Manage Books</a>
</div>

</body>
</html>