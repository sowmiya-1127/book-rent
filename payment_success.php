<?php  
session_start();  
include("../includes/db.php");

if(!isset($_POST['amount'])){
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$book_id = $_POST['book_id'];
$amount = $_POST['amount'];

$transaction_id = "TXN" . rand(100000,999999);
$date = date("d-m-Y");
$time = date("h:i A");

/* Rent date & return date */
$rent_date = date("Y-m-d");
$return_date = date("Y-m-d", strtotime("+7 days"));

/* Insert into rentals table */
mysqli_query($conn,"INSERT INTO rentals(user_id,book_id,rent_date,return_date,status)
VALUES('$user_id','$book_id','$rent_date','$return_date','Rented')");

/* Reduce available books */
mysqli_query($conn,"UPDATE books SET available = available - 1 WHERE id='$book_id'");
?>  

<!DOCTYPE html>
<html>
<head>
<title>Payment Successful</title>

<style>
body{
margin:0;
font-family:Arial;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:url('https://images.unsplash.com/photo-1507842217343-583bb7270b66') no-repeat center center/cover;
}

.card{
background:white;
padding:40px;
width:420px;
text-align:center;
border-radius:15px;
box-shadow:0 10px 30px rgba(0,0,0,0.2);
animation:pop 0.4s ease-in-out;
}

@keyframes pop{
0%{transform:scale(0.7);opacity:0;}
100%{transform:scale(1);opacity:1;}
}

.icon{
font-size:60px;
color:green;
}

h2{
margin-top:10px;
color:#333;
}

.details{
margin-top:20px;
text-align:left;
font-size:15px;
}

.details p{
margin:6px 0;
}

.details p b{
color:green;
}

.btn{
margin-top:20px;
padding:10px 20px;
background:#27ae60;
color:white;
border:none;
border-radius:8px;
cursor:pointer;
}

.btn:hover{
background:#219150;
}
</style>
</head>

<body onload="playSound()">

<div class="card">

<div class="icon">✔</div>

<h2>Payment Successful!</h2>

<div class="details">
<p><b>Transaction ID:</b> <?php echo $transaction_id; ?></p>
<p><b>Amount Paid:</b> ₹<?php echo $amount; ?></p>
<p><b>Date:</b> <?php echo $date; ?></p>
<p><b>Time:</b> <?php echo $time; ?></p>
<p><b>Status:</b> Rent Confirmed</p>
<p><b>Delivery:</b> Within 2-3 Days</p>
</div>

<button class="btn" onclick="goRentals()">View My Rentals</button>

</div>

<audio id="successSound">
<source src="../success.mp3" type="audio/mpeg">
</audio>

<script>
function playSound(){
document.getElementById("successSound").play();
}

function goRentals(){
window.location.href="my_rentals.php";
}
</script>

</body>
</html>