<?php
session_start();
include("../includes/db.php");

if(!isset($_POST['total_amount'])){
    header("Location: browse_books.php");
    exit();
}

$amount = $_POST['total_amount'];
$book_id = $_POST['book_id'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Payment</title>

<style>

body{
font-family:Arial;
background:url('https://images.unsplash.com/photo-1507842217343-583bb7270b66') no-repeat center center/cover;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
margin:0;
}

.container{
background:white;
padding:40px;
width:350px;
text-align:center;
border-radius:10px;
box-shadow:0px 0px 15px rgba(0,0,0,0.4);
}

h2{
color:#27ae60;
margin-bottom:10px;
}

.amount{
font-size:20px;
font-weight:bold;
margin-bottom:20px;
}

input{
width:90%;
padding:12px;
margin-top:10px;
border-radius:5px;
border:1px solid #ccc;
font-size:16px;
}

button{
margin-top:20px;
width:95%;
padding:12px;
background:#27ae60;
color:white;
border:none;
border-radius:6px;
font-size:16px;
cursor:pointer;
}

button:hover{
background:#1e874b;
}

</style>

</head>

<body>

<div class="container">

<h2>Enter Payment PIN</h2>

<div class="amount">
Total Amount: ₹<?php echo $amount; ?>
</div>

<form method="POST" action="payment_success.php">

<input type="hidden" name="amount" value="<?php echo $amount; ?>">
<input type="hidden" name="book_id" value="<?php echo $book_id; ?>">

<input type="password" name="pin" placeholder="Enter 4 Digit PIN" maxlength="4" required>

<button type="submit">Confirm Payment</button>

</form>

</div>

</body>
</html>