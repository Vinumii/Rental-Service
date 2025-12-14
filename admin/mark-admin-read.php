<?php
session_start();
include('includes/config.php');

if(isset($_GET['bid'])) {
    $bookingId = intval($_GET['bid']);
    
    // Update the admin_read status
    $sql = "UPDATE booking SET admin_read = 1 WHERE id = :bid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':bid', $bookingId, PDO::PARAM_INT);
    $query->execute();
    
    // Redirect to the booking page
    header("Location: manage-bookings.php");
    exit();
} else {
    header("Location: dashboard.php");
    exit();
}
?>