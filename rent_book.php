<?php
session_start();
include("../includes/db.php");

if(!isset($_GET['id'])){
    header("Location: browse_books.php");
    exit();
}

$book_id = intval($_GET['id']);
$result = mysqli_query($conn,"SELECT * FROM books WHERE id=$book_id");
$book = mysqli_fetch_assoc($result);

$step2 = false;
$total_rent = 0;
$days = 1;

if(isset($_POST['confirm_rent'])){
    $days = intval($_POST['days']);
    if($days<1) $days=1;

    $total_rent = $book['rent_per_day'] * $days;
    $step2 = true;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Rent Book</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
body{
    font-family: 'Poppins', sans-serif;
    margin:0;
    min-height:100vh;
    background:url('https://images.unsplash.com/photo-1507842217343-583bb7270b66') no-repeat center center/cover;
    background-size: cover;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}

/* Card container */
.container{
    max-width:450px;
    width:90%;
    margin:auto;
    background:white;  /* White card */
    padding:30px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.35);
    text-align:center;
}

/* Book image */
img{
    width:150px;
    height:200px;
    object-fit:cover;
    border-radius:8px;
    margin-bottom:15px;
}

/* Headings */
h2, h3{
    color:#27ae60; /* Green headings */
    margin:5px 0;
}

/* Paragraph text */
p{
    color:#2c3e50;
    font-weight:500;
}

/* Inputs & Select */
input, select{
    width:90%;
    padding:12px;
    margin:8px 0;
    font-size:16px;
    border-radius:6px;
    border:1px solid #ccc;
    color:#2c3e50;
}

/* Buttons */
.btn{
    padding:12px 25px;
    background:#27ae60; /* Green */
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-size:16px;
    font-weight:600;
    margin-top:15px;
    transition:0.3s;
}

.btn:hover{
    background:#219150; /* Darker green hover */
}
</style>

<script>
function calculateTotal(){
    var rentPerDay = <?php echo $book['rent_per_day']; ?>;
    var days = parseInt(document.getElementById('days').value);
    if(days<1) days=1;

    var total = rentPerDay * days;
    document.getElementById('total').innerText="Total Rent: ₹"+total;

    var today=new Date();
    var returnDate=new Date();
    returnDate.setDate(today.getDate()+days-1);

    var options={day:'2-digit',month:'2-digit',year:'numeric'};
    document.getElementById('rent_date').innerText="Rent Date: "+today.toLocaleDateString('en-GB',options);
    document.getElementById('return_date').innerText="Return Date: "+returnDate.toLocaleDateString('en-GB',options);
}

function showPaymentField(){
    var method=document.getElementById("payment_method").value;

    document.getElementById("upi_box").style.display="none";
    document.getElementById("card_box").style.display="none";

    if(method=="UPI"){
        document.getElementById("upi_box").style.display="block";
    }
    if(method=="Card"){
        document.getElementById("card_box").style.display="block";
    }
}
</script>

</head>
<body>

<div class="container">

<h2>Rent Book</h2>
<img src="../<?php echo $book['image']; ?>">
<h3><?php echo $book['title']; ?></h3>
<p>Author: <?php echo $book['author']; ?></p>
<p>Rent per day: ₹<?php echo $book['rent_per_day']; ?></p>

<?php if(!$step2): ?>
<!-- STEP 1 -->
<form method="post">
<input type="number" id="days" name="days" value="1" min="1"
       onchange="calculateTotal()" onkeyup="calculateTotal()">

<p id="rent_date"></p>
<p id="return_date"></p>
<p id="total">Total Rent: ₹<?php echo $book['rent_per_day']; ?></p>

<button type="submit" name="confirm_rent" class="btn">Confirm Rent</button>
</form>
<?php else: ?>
<!-- STEP 2 -->
<h3>Total Amount: ₹<?php echo $total_rent; ?></h3>

<form method="post" action="payment.php">
<input type="hidden" name="book_id" value="<?php echo $book_id; ?>">
<input type="hidden" name="total_amount" value="<?php echo $total_rent; ?>">

<input type="text" name="fullname" placeholder="Full Name" required>
<input type="text" name="mobile" placeholder="Mobile Number" required>
<input type="text" value="Mannargudi" readonly>
<input type="text" name="address" placeholder="Full Address" required>
<input type="text" name="pincode" placeholder="Pincode" required>

<select name="payment_method" id="payment_method" onchange="showPaymentField()" required>
<option value="">Select Payment Method</option>
<option value="UPI">UPI</option>
<option value="Card">Debit/Credit Card</option>
</select>

<div id="upi_box" style="display:none;">
<input type="text" name="upi_number" placeholder="Enter UPI ID">
</div>

<div id="card_box" style="display:none;">
<input type="text" name="card_number" placeholder="Enter Card Number">
</div>

<button type="submit" class="btn">Proceed to Pay</button>
</form>
<?php endif; ?>

</div>

<script>calculateTotal();</script>

</body>
</html>