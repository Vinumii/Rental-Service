<?php
session_start();
require "includes/config.php";

if(isset($_GET['bid']) && isset($_SESSION['login'])) {
    $bid = intval($_GET['bid']);
    $useremail = $_SESSION['login'];
    
    // Mark notification as read
    $sql = "UPDATE booking SET is_read = 1 WHERE id = :bid AND userEmail = :useremail";
    $query = $dbh->prepare($sql);
    $query->bindParam(':bid', $bid, PDO::PARAM_INT);
    $query->bindParam(':useremail', $useremail, PDO::PARAM_STR);
    $query->execute();
    
    // Redirect to booking in my-bookings
    header("Location: my-booking.php#booking-".$bid);
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>