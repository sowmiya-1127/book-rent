<?php
session_start();
include "../includes/db.php";

if(!isset($_SESSION['admin_login'])){
    header("Location: login.php");
    exit();
}

$result = mysqli_query($conn,"SELECT * FROM books");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Books</title>
<style>
body{
    font-family:Arial;
    background:#f4f4f4;
}
.container{
    width:80%;
    margin:40px auto;
}
table{
    width:100%;
    border-collapse:collapse;
    background:white;
}
th,td{
    padding:10px;
    border:1px solid #ddd;
    text-align:center;
}
th{
    background:#28a745;
    color:white;
}
a{
    padding:5px 10px;
    text-decoration:none;
    color:white;
    border-radius:4px;
}
.edit{ background:orange; }
.delete{ background:red; }
.addbtn{
    background:green;
    padding:8px 15px;
    display:inline-block;
    margin-bottom:15px;
}
</style>
</head>
<body>

<div class="container">
<h2>Manage Books</h2>

<a class="addbtn" href="add_book.php">+ Add New Book</a>

<table>
<tr>
<th>ID</th>
<th>Title</th>
<th>Author</th>
<th>Price</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['author']; ?></td>
<td>₹<?php echo $row['price']; ?></td>
<td>
<a class="edit" href="edit_book.php?id=<?php echo $row['id']; ?>">Edit</a>
<a class="delete" href="delete_book.php?id=<?php echo $row['id']; ?>" 
onclick="return confirm('Delete this book?')">Delete</a>
</td>
</tr>
<?php } ?>

</table>
</div>

</body>
</html>