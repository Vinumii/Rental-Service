<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['login'])==0)
{
    header('location:index.php');
    exit;
}

$useremail = $_SESSION['login'];

// Fetch user details first
$userSql = "SELECT * FROM users WHERE EmailId=:useremail";
$userQuery = $dbh->prepare($userSql);
$userQuery->bindParam(':useremail', $useremail, PDO::PARAM_STR);
$userQuery->execute();
$userResult = $userQuery->fetch(PDO::FETCH_OBJ);

if (isset($_POST['cancel_booking']) && !empty($_POST['cancel_booking_id'])) {
    $cancel_id = intval($_POST['cancel_booking_id']);

    // Only allow cancel if the booking is still pending
    $checkSql = "SELECT Status FROM booking WHERE id = :id AND userEmail = :useremail";
    $checkQuery = $dbh->prepare($checkSql);
    $checkQuery->bindParam(':id', $cancel_id, PDO::PARAM_INT);
    $checkQuery->bindParam(':useremail', $useremail, PDO::PARAM_STR);
    $checkQuery->execute();

    if ($checkQuery->rowCount() > 0) {
        $status = $checkQuery->fetch(PDO::FETCH_OBJ)->Status;
        if ($status == 0) {
            $delSql = "DELETE FROM booking WHERE id = :id AND userEmail = :useremail";
            $delQuery = $dbh->prepare($delSql);
            $delQuery->bindParam(':id', $cancel_id, PDO::PARAM_INT);
            $delQuery->bindParam(':useremail', $useremail, PDO::PARAM_STR);
            $delQuery->execute();

            // Optional: show a success message
            echo "<script>alert('Booking successfully cancelled.'); window.location.href='my-booking.php';</script>";
            exit;
        }
    }
}
?>

<!DOCTYPE HTML>
<html lang="en">
<head>
<meta charset="utf-8">
<title>My Booking | Quick Rentals</title>

<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/my-booking.css">
<link rel="stylesheet" href="assets/css/bootstrap.min.css" type="text/css">
<link rel="icon" href="assets/images/favicon-icon/favicon.svg">
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

</head>
<body>

<?php include('includes/header.php');?>

<section class="page-header profile_page">
  <div class="container">
    <div class="page-header_wrap">
      <div class="page-heading">
        <h1>My Booking</h1>
      </div>
      <ul class="coustom-breadcrumb">
        <li><a href="index.php">Home</a></li>
        <li>My Booking</li>
      </ul>
    </div>
  </div>
</section>

<?php
$bookingSql = "SELECT vehicles.Vimage1 as Vimage1, vehicles.VehiclesTitle, vehicles.id as vid, brands.BrandName, 
                CASE 
                    WHEN booking.RentalType = 'wedding' THEN vehicles.package_price_wedding
                    WHEN booking.RentalType = '1000km' THEN vehicles.package_price_1000km
                    WHEN booking.RentalType = '1month' THEN vehicles.package_price_1month
                    WHEN booking.RentalType = '3months' THEN vehicles.package_price_3months
                    WHEN booking.RentalType = 'hire' THEN vehicles.PriceWithDriver
                    ELSE vehicles.PricePerDay
                END AS Price,
                booking.id as booking_id,
                booking.TotalPrice,
                booking.invoice_pdf,
                booking.FromDate, booking.ToDate, booking.PickupTime, booking.PickupOutlet, booking.message, booking.Status, booking.RentalType 
               FROM booking 
               JOIN vehicles ON booking.VehicleId = vehicles.id 
               JOIN brands ON brands.id = vehicles.VehiclesBrand 
               WHERE booking.userEmail = :useremail";
               
               $bookingQuery = $dbh->prepare($bookingSql);
               $bookingQuery->bindParam(':useremail', $useremail, PDO::PARAM_STR);
               $bookingQuery->execute();
               $bookings = $bookingQuery->fetchAll(PDO::FETCH_OBJ);
               
               if($bookingQuery->rowCount() > 0){
               foreach($bookings as $result){
                ?>

<section class="user_profile inner_pages">
  <div class="container">
    <div class="booking-container" id="booking-<?php echo $result->booking_id; ?>">
      <div class="main-booking-box">
        <div class="booking-left">
          <img src="admin/img/vehicleimages/<?php echo htmlentities($result->Vimage1); ?>" alt="Vehicle Image" class="booking-image">
        </div>

        <div class="booking-right">

          <!-- Box 1 - Vehicle Info -->
          <div class="info-box box1">
            <div class="vehicle-header">
              <h4 class="brand-title"><?php echo htmlentities($result->BrandName); ?> <?php echo htmlentities($result->VehiclesTitle); ?></h4>
              <div class="price-section">
                <div class="price-left">
                  <span class="price-label">Total Price:</span>
                  <span class="price-value"> LKR <?php echo number_format($result->TotalPrice, 2); ?>/=</span>
                  <span <?php echo ($result->RentalType == 'wedding' || $result->RentalType == '1000km' || $result->RentalType == '1month' || $result->RentalType == '3months') ? '' : '/day'; ?></span>
                </div>
                <div class="rental-type">
                  <?php echo strtoupper(htmlentities($result->RentalType)); ?>
                </div>
              </div>

              <div class="date-grid">
                <div class="date-item">
                  <span class="date-label">From:</span>
                  <span class="date-value"><?php echo htmlentities($result->FromDate); ?></span>
                </div>
                <div class="date-item">
                  <span class="date-label">To:</span>
                  <span class="date-value"><?php echo htmlentities($result->ToDate); ?></span>
                </div>
                <div class="date-item">
                  <span class="date-label">Pickup Time:</span>
                  <span class="date-value">
                    <?php 
                    $pickupTime = $result->PickupTime;
                    if ($pickupTime == '00:00:00' || $pickupTime == '') {
                        echo 'N/A';
                    } else {
                        echo date('h:i A', strtotime($pickupTime));
                    }
                    ?>
                  </span>
                </div>
                <div class="date-item">
                  <span class="date-label">Pickup Location:</span>
                  <span class="date-value"><?php echo ($result->PickupOutlet) ? htmlentities($result->PickupOutlet) : 'N/A'; ?></span>
                </div>
              </div>

                <div class="down-btn">
                  <?php if (!empty($result->invoice_pdf) && file_exists($result->invoice_pdf)) : ?>
                    <a href="<?php echo htmlentities($result->invoice_pdf); ?>" class="inv-btn" download>Download Invoice</a>

                    <?php else : ?>
                      <p style="color: gray;">Invoice not available</p>
                      <?php endif; ?>
                </div>
              
            </div>
          </div>

          <!-- Box 2 - User Info -->
          <div class="info-box box2">
            <div class="user-info-top">
              <div class="user-item">
                <span class="user-label">Name:</span>
                <span class="user-value"><?php echo htmlentities($userResult->FullName); ?></span>
              </div>
              <div class="user-item">
                <span class="user-label">Contact:</span>
                <span class="user-value"><?php echo htmlentities($userResult->ContactNo); ?></span>
              </div>
            </div>

            <div class="user-email">
              <i class="fas fa-envelope"></i>
              <?php echo htmlentities($userResult->EmailId); ?>
            </div>

            <div class="order-status-bottom">
              <h5>Order Status</h5>
              <?php if($result->Status == 1): ?>
                <div class="status-badge confirmed">Confirmed</div>
              <?php elseif($result->Status == 2): ?>
                <div class="status-badge cancelled">Cancelled</div>
              <?php else: ?>
                <div class="status-badge pending">Pending Confirmation</div>
              <?php endif; ?>
            </div>
            
            <div class="cnl-btn">
                <?php if ($result->Status == 0): ?>
                  <form method="post" onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                    <input type="hidden" name="cancel_booking_id" value="<?php echo $result->booking_id; ?>">
                    <button type="submit" name="cancel_booking" class="delete-btn">Cancel Booking</button>
                  </form>
                <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php 
    }
} else {
    echo "<p style='text-align:center;'>No bookings found.</p>";
}

include('includes/footer.php');
?>

<div id="back-top" class="back-top"> <a href="#top"><i class="fa fa-angle-up" aria-hidden="true"></i> </a> </div>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/interface.js"></script>
<script src="assets/js/interface.js"></script> 
<script src="assets/js/bootstrap-slider.min.js"></script> 
<script src="assets/js/slick.min.js"></script> 
<script src="assets/js/owl.carousel.min.js"></script>
    
<script>
document.querySelectorAll('.faq-item .question').forEach((question) => {
    question.addEventListener('click', () => {
        const faqItem = question.parentElement;
        faqItem.classList.toggle('active');
        
        // Smooth scroll to keep question visible when opening
        if(faqItem.classList.contains('active')) {
            faqItem.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });
});
</script>

</body>
</html>