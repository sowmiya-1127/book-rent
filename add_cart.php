<?php
session_start();
include('../includes/db.php');

// Check if user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check if book ID is provided
if(isset($_GET['id']) && is_numeric($_GET['id'])){
    $book_id = intval($_GET['id']);

    // Check if book is already in cart
    $stmt = $conn->prepare("SELECT id FROM cart WHERE user_id=? AND book_id=?");
    $stmt->bind_param("ii", $user_id, $book_id);
    $stmt->execute();
    $stmt->store_result();

    if($stmt->num_rows == 0){
        // Add to cart
        $stmt_insert = $conn->prepare("INSERT INTO cart (user_id, book_id) VALUES (?, ?)");
        $stmt_insert->bind_param("ii", $user_id, $book_id);
        $stmt_insert->execute();
        $stmt_insert->close();
    }

    $stmt->close();
}

// Redirect back to browse_books page
header("Location: browse_books.php");
exit();
?>