<?php 
session_start();
include('includes/config.php');
error_reporting(0);

$upload_dir = 'admin/uploads/documents/';

if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

if(isset($_POST['submit'])) {
    $fromdate = $_POST['fromdate'];
    $todate = $_POST['todate']; 
    $pickuptime = $_POST['pickuptime'];
    $pickupoutlet = $_POST['pickupoutlet'];
    $message = $_POST['message'];
    $useremail = $_SESSION['login'];
    $status = 0;
    $vhid = intval($_GET['vhid']);
    $rentalType = $_POST['select'];
    $nic_front = $_FILES['f-nic']['name'];
    $nic_back = $_FILES['b-nic']['name'];
    $utility_bill = $_FILES['bill']['name'];
    $payment = $_POST['payment'];
    $totalPrice = $_POST['total_price'];
    $number_of_days = $_POST['number_of_days'];
    $driver_id = $_POST['selected_driver_id'] ?? 0;
    $driver_name = $_POST['selected_driver_name'] ?? '';

    $nic_front_name = uniqid().'_'.basename($nic_front);
    $nic_back_name = uniqid().'_'.basename($nic_back);
    $utility_bill_name = uniqid().'_'.basename($utility_bill);

    $allowed_types = ['image/jpeg', 'image/png', 'application/pdf'];
    $upload_ok = true;

    foreach(['f-nic', 'b-nic', 'bill'] as $file) {
        if(!in_array($_FILES[$file]['type'], $allowed_types)) {
            $upload_ok = false;
            echo "<script>alert('Only JPG, PNG, and PDF files are allowed.');</script>";
            break;
        }
    }

    if($upload_ok) {
        move_uploaded_file($_FILES['f-nic']['tmp_name'], $upload_dir.$nic_front_name);
        move_uploaded_file($_FILES['b-nic']['tmp_name'], $upload_dir.$nic_back_name);
        move_uploaded_file($_FILES['bill']['tmp_name'], $upload_dir.$utility_bill_name);

        // Create DateTime objects for date calculations
        $fromDateObj = DateTime::createFromFormat('d/m/Y', $fromdate);
        $toDateObj = DateTime::createFromFormat('d/m/Y', $todate);
        
        // Calculate number of days
        $interval = $fromDateObj->diff($toDateObj);
        $numberOfDays = $interval->days;
        
        $from = $fromDateObj->format('Y-m-d');
        $to = $toDateObj->format('Y-m-d');

        // Check for existing bookings
        $check_sql = "SELECT * FROM booking 
              WHERE VehicleId = :vhid 
              AND Status != 2
              AND STR_TO_DATE(FromDate, '%d/%m/%Y') <= :to 
              AND STR_TO_DATE(ToDate, '%d/%m/%Y') >= :from";

$check_query = $dbh->prepare($check_sql);
$check_query->bindParam(':vhid', $vhid, PDO::PARAM_INT);
$check_query->bindParam(':from', $from);
$check_query->bindParam(':to', $to);
$check_query->execute();

if($check_query->rowCount() > 0) {
    $conflicts = [];
    while($row = $check_query->fetch(PDO::FETCH_ASSOC)) {
        $conflicts[] = $row['FromDate'] . " to " . $row['ToDate'];
    }
    
    $message = "Previously booked date range:\n";
    foreach($conflicts as $conflict) {
        $message .= "- " . $conflict . "\n";
    }
    $message .= "\nAlready booked";
    
    echo "<script>
        alert(" . json_encode($message) . ");
        window.history.back();
    </script>";
    exit;
}

if ($driver_id > 0) {
    $driver_check_sql = "SELECT * FROM booking 
                         WHERE driver_id = :driver_id 
                         AND Status IN (0,1)
                         AND STR_TO_DATE(FromDate, '%d/%m/%Y') <= :to 
                         AND STR_TO_DATE(ToDate, '%d/%m/%Y') >= :from";
    
    $driver_check_query = $dbh->prepare($driver_check_sql);
    $driver_check_query->bindParam(':driver_id', $driver_id, PDO::PARAM_INT);
    $driver_check_query->bindParam(':from', $from);
    $driver_check_query->bindParam(':to', $to);
    $driver_check_query->execute();

    if ($driver_check_query->rowCount() > 0) {
        $driver_conflicts = [];
        while ($row = $driver_check_query->fetch(PDO::FETCH_ASSOC)) {
            $driver_conflicts[] = $row['FromDate'] . " to " . $row['ToDate'];
        }
        
        $message = "The driver is already booked during:\n";
        foreach($driver_conflicts as $conflict) {
            $message .= "- " . $conflict . "\n";
        }
        $message .= "\nPlease choose another driver.";
        
        echo "<script>
            alert(" . json_encode($message) . ");
            window.history.back();
        </script>";
        exit;
    }
}

    $sql = "INSERT INTO booking(
        userEmail, VehicleId, FromDate, ToDate, PickupTime, PickupOutlet,
        Payment, nic_front, nic_back, utility_bill, message, Status, RentalType, 
        TotalPrice, number_of_days, driver_id, driver_name)
        VALUES(:useremail, :vhid, :fromdate, :todate, :pickuptime, :pickupoutlet,
        :payment, :nic_front, :nic_back, :utility_bill, :message, :status, :rentalType, 
        :totalPrice, :number_of_days, :driver_id, :driver_name)";
    $query = $dbh->prepare($sql);
    $query->bindParam(':useremail', $useremail, PDO::PARAM_STR);
    $query->bindParam(':vhid', $vhid, PDO::PARAM_INT);
    $query->bindParam(':fromdate', $fromdate, PDO::PARAM_STR);
    $query->bindParam(':todate', $todate, PDO::PARAM_STR);
    $query->bindParam(':pickuptime', $pickuptime, PDO::PARAM_STR);
    $query->bindParam(':pickupoutlet', $pickupoutlet, PDO::PARAM_STR);
    $query->bindParam(':nic_front', $nic_front_name, PDO::PARAM_STR);
    $query->bindParam(':nic_back', $nic_back_name, PDO::PARAM_STR);
    $query->bindParam(':utility_bill', $utility_bill_name, PDO::PARAM_STR);
    $query->bindParam(':message', $message, PDO::PARAM_STR);
    $query->bindParam(':status', $status, PDO::PARAM_INT);
    $query->bindParam(':rentalType', $rentalType, PDO::PARAM_STR);
    $query->bindParam(':payment', $payment, PDO::PARAM_STR);
    $query->bindParam(':totalPrice', $totalPrice, PDO::PARAM_INT);
    $query->bindParam(':number_of_days', $numberOfDays, PDO::PARAM_INT);
    $query->bindParam(':driver_id', $driver_id, PDO::PARAM_INT);
    $query->bindParam(':driver_name', $driver_name, PDO::PARAM_STR);
    $query->execute();
    $lastInsertId = $dbh->lastInsertId();

if ($lastInsertId) {

    $invoicePath = 'admin/uploads/invoices/invoice_' . $lastInsertId . '.pdf';

    $updateInvoice = $dbh->prepare("UPDATE booking SET invoice_pdf = :path WHERE id = :id");
    $updateInvoice->bindParam(':path', $invoicePath);
    $updateInvoice->bindParam(':id', $lastInsertId);
    $updateInvoice->execute();

    // Get user and vehicle info explicitly again here
    $useremail = $_SESSION['login'];
    $vhid = intval($_GET['vhid']);

    $stmtUser = $dbh->prepare("SELECT FullName FROM users WHERE EmailId = :email");
    $stmtUser->bindParam(':email', $useremail);
    $stmtUser->execute();
    $userData = $stmtUser->fetch(PDO::FETCH_OBJ);

    $stmtVehicle = $dbh->prepare("SELECT VehiclesTitle FROM vehicles WHERE id = :vhid");
    $stmtVehicle->bindParam(':vhid', $vhid);
    $stmtVehicle->execute();
    $vehicleData = $stmtVehicle->fetch(PDO::FETCH_OBJ);

    // Set session variables
    $_SESSION['user_name'] = $userData->FullName;
    $_SESSION['vehicle_title'] = $vehicleData->VehiclesTitle;
    $_SESSION['selected_package'] = $_POST['select'];
    $_SESSION['from_date'] = $fromdate;
    $_SESSION['to_date'] = $todate;
    $_SESSION['total_price'] = $_POST['payment'];

    if ($lastInsertId) {
    // Redirect with booking ID
    header("Location: booking.php?vhid=" . $vhid . "&success=1&booking_id=" . $lastInsertId);
    exit;
}

}

}
}

// Get all booked dates for this vehicle
$booked_dates = [];
$booking_sql = "SELECT FromDate, ToDate FROM booking 
                WHERE VehicleId = :vhid 
                AND Status != 2";
$booking_query = $dbh->prepare($booking_sql);
$booking_query->bindParam(':vhid', $vhid, PDO::PARAM_INT);
$booking_query->execute();
$bookings = $booking_query->fetchAll(PDO::FETCH_OBJ);

foreach($bookings as $booking) {
    $start = DateTime::createFromFormat('d/m/Y', $booking->FromDate)->format('Y-m-d');
    $end = DateTime::createFromFormat('d/m/Y', $booking->ToDate)->format('Y-m-d');
    $booked_dates[] = ["from" => $start, "to" => $end];
}

echo "<script>
    const bookedDates = ".json_encode($booked_dates).";
    </script>";
?>


<!DOCTYPE HTML>
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="keywords" content="">
<meta name="description" content="">
<title>Vehicle-Booking | Quick Rentals</title>

<link rel="stylesheet" href="assets/css/bootstrap.min.css" type="text/css">
<link rel="stylesheet" href="assets/css/style.css" type="text/css">
<link rel="stylesheet" href="assets/css/booking.css" type="text/css">
<link rel="icon" href="assets/images/favicon-icon/favicon.svg">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<!-- Slick Slider CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css">

<!-- Slick Slider JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

<!-- Add Flatpickr CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<style>
/* Updated driver slider styles */
.driver-selection {
    margin-top: 20px;
    padding: 15px;
    background-color: #f9f9f9;
    border-radius: 8px;
    border: 1px solid #eee;
    display: none;
}

.drivers-slider {
    margin: 15px 0;
}

.driver-card {
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin: 0 5px;
    text-align: center;
    transition: transform 0.3s ease;
    height: 250px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    cursor: pointer;
}

.driver-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.driver-card.selected {
    border: 2px solid #007bff;
    box-shadow: 0 0 10px rgba(0,123,255,0.5);
}

.driver-image-container {
    height: 150px;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f0f0f0;
}

.driver-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.driver-info {
    padding: 10px;
}

.driver-info h5 {
    margin: 0;
    font-size: 16px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.driver-rating {
    color: #ffc107;
    margin-top: 5px;
    font-size: 14px;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 3px;
}

.driver-rating .far {
    color: #ddd;
}

/* Slick slider arrows */
.slick-prev, .slick-next {
    background: rgba(0,0,0,0.5);
    width: 30px;
    height: 30px;
    border-radius: 50%;
    z-index: 1;
    transition: all 0.3s;
}

.slick-prev:hover, .slick-next:hover {
    background: rgba(0,0,0,0.8);
}

.slick-prev:before, .slick-next:before {
    font-family: 'Font Awesome 5 Free';
    font-weight: 900;
    color: white;
    font-size: 16px;
}

.slick-prev:before {
    content: '\f053';
}

.slick-next:before {
    content: '\f054';
}

.slick-prev {
    left: 10px;
}

.slick-next {
    right: 10px;
}

.no-drivers {
    text-align: center;
    padding: 20px;
    color: #6c757d;
}

.driver-card.locked {
    position: relative;
    filter: grayscale(100%);
}

.driver-locked {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: rgba(0,0,0,0.7);
    color: white;
    padding: 5px 10px;
    border-radius: 5px;
    font-weight: bold;
}
</style>
</head>

<body>

<?php include('includes/header.php');?>

<!-- Page Header -->
<section class="page-header profile_page">
  <div class="container">
    <div class="page-header_wrap">
      <div class="page-heading">
        <h1>Vehicle Booking</h1>
      </div>
      <ul class="coustom-breadcrumb">
        <li><a href="index.php">Home</a></li>
        <li>Vehicle Booking</li>
      </ul>
    </div>
  </div>
</section>

<?php if (isset($_GET['success']) && $_GET['success'] == '1' && isset($_GET['booking_id'])): ?>
    <div class="success-message">Booking successful! Your invoice is being downloaded...</div>
    
<script>
    window.onload = function() {
        var bookingId = <?php echo json_encode($_GET['booking_id']); ?>;
        var link = document.createElement('a');
        link.href = 'download_invoice.php?booking_id=' + bookingId;
        link.download = 'invoice_' + bookingId + '.pdf';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        // Optional: Remove success message after 5 seconds
        setTimeout(() => {
            document.querySelector('.success-message').style.display = 'none';
        }, 5000);
    };
</script>
<?php endif; ?>

<?php 
$vhid = intval($_GET['vhid']);
$sql = "SELECT vehicles.*, brands.BrandName FROM vehicles 
        JOIN brands ON brands.id = vehicles.VehiclesBrand 
        WHERE vehicles.id = :vhid";
$query = $dbh->prepare($sql);
$query->bindParam(':vhid', $vhid, PDO::PARAM_STR);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);

if($query->rowCount() > 0) {
    foreach($results as $result) {  
        $_SESSION['brndid'] = $result->bid;  
?>  

<?php }} ?>

<?php
$vhid = intval($_GET['vhid']);
$sql = "SELECT vehicles.*, brands.BrandName FROM vehicles 
        JOIN brands ON brands.id = vehicles.VehiclesBrand 
        WHERE vehicles.id = :vhid";
$query = $dbh->prepare($sql);
$query->bindParam(':vhid', $vhid, PDO::PARAM_STR);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);

if($query->rowCount() > 0) {
    foreach($results as $result) {  
      $_SESSION['brndid'] = $result->VehiclesBrand;
?>

<div class="box-container">
  <form action="" method="post" enctype="multipart/form-data">
    <div class="content1">
      <div class="left-section">
        <img src="admin/img/vehicleimages/<?php echo htmlentities($result->Vimage1);?>" class="img-responsive" alt="Vehicle Image"/>
      </div>
      
      <div class="right-section">
        <div class="vehicle-header">
          <h3><?= htmlentities($result->BrandName) ?> <?= htmlentities($result->VehiclesTitle) ?></h3>
          
          <div class="price-box">
            <p id="top-price">LKR <?= htmlentities($result->PricePerDay) ?></p>
            <small id="top-price-label">Self Drive</small>
          </div>
        </div>
        
        <div class="spec-grid">
          <div class="spec-card">
            <i class="fa fa-calendar"></i>
            <h3><?= htmlentities($result->ModelYear) ?></h3>
            <p>Model Year</p>
          </div>
          
          <div class="spec-card">
            <i class="fa fa-gas-pump"></i>
            <h3><?= htmlentities($result->FuelType) ?></h3>
            <p>Fuel Type</p>
          </div>

          <div class="spec-card">
            <i> <img src="assets/images/transmission.png" style=" width: 30px; height: 30px; object-fit: contain; vertical-align: middle;" alt=""> </i>
            <h3><?= htmlentities($result->TransmissionType) ?></h3>
            <p>Transmission Type</p>
          </div>

          <div class="spec-card">
            <i> <img src="assets/images/engine.png" style=" width: 30px; height: 30px; object-fit: contain; vertical-align: middle;" alt=""> </i>
            <h3><?= htmlentities($result->EngineCapacity) ?>cc</h3>
            <p>Engine Capacity</p>
          </div>

          <div class="spec-card">
            <i> <img src="assets/images/seat.png" style=" width: 30px; height: 30px; object-fit: contain; vertical-align: middle;" alt=""> </i>
            <h3><?= htmlentities($result->SeatingCapacity) ?></h3>
            <p>Seating Capacity</p>
          </div>

          <div class="spec-card">
            <i> <img src="assets/images/door.png" style=" width: 30px; height: 30px; object-fit: contain; vertical-align: middle;" alt=""> </i>
            <h3><?= htmlentities($result->DoorCapacity) ?></h3>
            <p>Door Capacity</p>
          </div>
        </div>
      </div>
    </div>

<?php 
// In your vehicle query section
$sql = "SELECT * FROM vehicles WHERE id = :vhid";
$query = $dbh->prepare($sql);
$query->bindParam(':vhid', $vhid, PDO::PARAM_INT);
$query->execute();
$vehicle = $query->fetch(PDO::FETCH_OBJ);

// Pass vehicle data to JavaScript
echo "<script>
const vehicleData = {
    rentPrice: {$vehicle->PricePerDay},
    hirePrice: {$vehicle->PriceWithDriver},
    additionalRent: {$vehicle->additional_days_price},
    additionalHire: {$vehicle->additional_days_price_driver},
    weddingPrice: {$vehicle->package_price_wedding},
    package1000km: {$vehicle->package_price_1000km},
    package1month: {$vehicle->package_price_1month},
    package3months: {$vehicle->package_price_3months}
};
</script>";
?>

<div class="package-section">
    <div class="package-card">
        <div class="package-header">
            <i class="fas fa-car-side"></i>
            <h3>Standard Package</h3>
        </div>
        <div class="package-body">
            <div class="option-grid">
                <label class="package-option">
                    <input type="radio" name="select" value="rent" required>
                    <div class="option-content">
                        <i class="fas fa-car"></i>
                        <span>Self Drive</span>
                        <small>Includes basic insurance</small>
                    </div>
                </label>
                <label class="package-option">
                    <input type="radio" name="select" value="hire">
                    <div class="option-content">
                        <i class="fas fa-user-tie"></i>
                        <span>With Driver</span>
                        <small>Professional chauffeur</small>
                    </div>
                </label>
                <label class="package-option">
                    <input type="radio" name="select" value="wedding">
                    <div class="option-content">
                        <i> <img src="assets/images/wedding-car.png" style=" width: 30px; height: 30px; object-fit: contain; vertical-align: middle;" alt=""> </i>
                        <span>Wedding</span>
                        <small>Luxury experience</small>
                    </div>
                </label>
            </div>
            <div class="price-summary">
                <div class="price-item">
                    <i class="fas fa-tag"></i>
                    <div>
                        <span>Daily Rate</span>
                        <strong>LKR <span id="standardPrice">-</span>/= day</strong>
                    </div>
                </div>
                  <div class="price-item">
                    <i class="fas fa-road"></i>
                    <div>
                        <span>Daily Milage</span>
                        <strong>100km</strong>
                    </div>
                </div>
                <div class="price-item">
                    <i class="fas fa-plus-circle"></i>
                    <div>
                        <span>Additional 1km cost</span>
                        <strong>LKR <span id="standardAdditional">-</span>/=</strong>
                    </div>
                </div>
                <div class="price-item">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <span>Includes</span>
                        <strong id="standardIncludes">-</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="package-card premium">
        <div class="package-header">
            <i class="fas fa-gem"></i>
            <h3>Premium Package</h3>
        </div>
        <div class="package-body">
            <div class="option-grid">
                <label class="package-option">
                    <input type="radio" name="select" value="1000km">
                    <div class="option-content">
                        <i class="fas fa-road"></i>
                        <span>Long Distance</span>
                        <small>1000km included</small>
                    </div>
                </label>
                <label class="package-option">
                    <input type="radio" name="select" value="1month">
                    <div class="option-content">
                        <i class="fa-solid fa-calendar-minus"></i>
                        <span>1 Month</span>
                        <small>Extended rental</small>
                    </div>
                </label>
                <label class="package-option">
                    <input type="radio" name="select" value="3month">
                    <div class="option-content">
                        <i class="fa-solid fa-calendar-days"></i>
                        <span>3 Months</span>
                        <small>Long-term contract</small>
                    </div>
                </label>
            </div>
            <div class="price-summary">
                <div class="price-item">
                    <i class="fas fa-crown"></i>
                    <div>
                        <span>Package Price</span>
                        <strong>LKR <span id="premiumPrice">-</span>/=</strong>
                    </div>
                </div>

                <div class="price-item" id="dailyMileage" style="display: none;">
                  <i class="fas fa-road"></i>
                  <div>
                    <span>Daily Mileage</span>
                    <strong>1000km</strong>
                  </div>
                </div>
                
                <div class="price-item" id="premiumAdditionalText">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>
                        <span>Additional 1km cost</span>
                        <strong>LKR <span id="premiumAdditional">-</span>/=</strong>
                    </div>
                </div>

                <div class="price-item" id="unlimitedMileage" style="display: none;">
                  <i class="fas fa-infinity"></i>
                  <div>
                    <span>Mileage</span>
                    <strong>Unlimited</strong>
                  </div>
                </div>

                <div class="price-item" id="noAdditionalCost" style="display: none;">
                  <i class="fas fa-check-circle"></i>
                  <div>
                    <span>Additional 1km cost</span>
                    <strong>No additional cost</strong>
                  </div>
                </div>
                <div class="price-item">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <span>Includes</span>
                        <strong id="premiumIncludes">-</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <?php 
$useremail=$_SESSION['login'];
$sql = "SELECT * from users where EmailId=:useremail";
$query = $dbh->prepare($sql);
$query->bindParam(':useremail',$useremail, PDO::PARAM_STR);
$query->execute();
$userResults=$query->fetchAll(PDO::FETCH_OBJ);

if($query->rowCount() > 0) {
    foreach($userResults as $userResult) { ?>


<?php }} ?>
    
<div class="content2">
    <h3 class="center-heading">Enter Your Details</h3>
    <div class="user-info split-columns">
        <div class="detail-with-edit">
            <p>
                <i class="fas fa-user"></i>
                <span><?php echo htmlentities($userResult->FullName);?></span>
                <a href="edit_profile.php" class="edit-button"><i class="fas fa-pencil-alt"></i></a>
            </p>
        </div>

        <div class="detail-with-edit">
            <p>
                <i class="fas fa-phone"></i>
                <span><?php echo htmlentities($userResult->ContactNo);?></span>
                <a href="edit_profile.php" class="edit-button"><i class="fas fa-pencil-alt"></i></a>
            </p>
        </div>
    
        <p><i class="fas fa-envelope"></i><span><?php echo htmlentities($userResult->EmailId);?></span></p>
    
        <div class="detail-with-edit">
            <p>
                <i class="fas fa-map-marker-alt"></i>
                <span><?php echo htmlentities($userResult->Address);?></span>
                <a href="edit_profile.php" class="edit-button"><i class="fas fa-pencil-alt"></i></a>
            </p>
        </div>
        
        <div class="pick-date">
            <label>Pick-up date <span style="color:red" class="required">*</span></label>
            <input type="text" class="form-control datepicker" id="fromdate" name="fromdate" placeholder="Select date" required>
        </div>
        
        <div class="drop-date">
            <label>Drop-off date <span style="color:red" class="required">*</span></label>
            <input type="text" class="form-control datepicker" id="todate" name="todate" placeholder="Select date" required>
        </div>

        <div class="pick-time">
            <label>Pick-up Time <span style="color:red" class="required">*</span></label>
            <input type="text" class="form-control timepicker" id="pickuptime" name="pickuptime" placeholder="Select time" required>
        </div>
        
        <div class="location-box">
            <label for="pickup-location">Pick-up Outlet <span style="color:red" class="required">*</span></label>
            <select id="pickupoutlet" name="pickupoutlet" required>
                <option value="">Select pick-up location</option>
                <option value="Katunayake">Katunayake</option>
                <option value="Kiribathgoda">Kiribathgoda</option>
                <option value="Piliyandala">Piliyandala</option>
            </select>
        </div>
    </div>

<div class="img-upoad">
    <h4>Document Upload</h4>
    <div class="img-con">
        <label>NIC/Driving License Front <span style="color:red" class="required">*</span></label>
        <input type="file" name="f-nic" accept=".jpg,.jpeg,.png,.pdf" required>
        <small>Accepted formats: JPG, PNG, PDF (Max 2MB)</small>
    </div>
    
    <div class="img-con">
        <label>NIC/Driving License Back <span style="color:red" class="required">*</span></label>
        <input type="file" name="b-nic" accept=".jpg,.jpeg,.png,.pdf" required>
        <small>Accepted formats: JPG, PNG, PDF (Max 2MB)</small>
    </div>
    
    <div class="img-con">
        <label>Utility Bill (Water/Electricity) <span style="color:red" class="required">*</span></label>
        <input type="file" name="bill" accept=".jpg,.jpeg,.png,.pdf" required>
        <small>Accepted formats: JPG, PNG, PDF (Max 2MB)</small>
    </div>
</div>

<?php }} ?>

    <label>Add message (Optional)</label>
      <div class="form-group">
        <textarea rows="4" class="form-control" name="message" placeholder="Write your message here..."></textarea>
      </div>
      
      <!-- Driver selection section (only for with driver and wedding packages) -->
<div class="driver-selection" id="driverSelection">
    <h4>Select a Driver <span style="color:red" class="required">*</span></h4>
    <p>Choose a driver for your package. All drivers are professionally trained and experienced.</p>
    
<div class="drivers-slider">
    <?php 
    $sql_drivers = "SELECT * FROM drivers";
    $query_drivers = $dbh->prepare($sql_drivers);
    $query_drivers->execute();
    $drivers = $query_drivers->fetchAll(PDO::FETCH_OBJ);
    
    if ($query_drivers->rowCount() > 0) {
        foreach ($drivers as $driver) { 
            // Remove the extra path prefix
            $driverImage = str_replace('admin/', '', $driver->driver_img);
    ?>
    <div class="driver-card" class="required" data-driver-id="<?php echo $driver->id; ?>" data-driver-name="<?php echo htmlentities($driver->DriverName); ?>">
        <div class="driver-image-container">
            <?php if (!empty($driver->driver_img)): ?>
                <!-- Use corrected path -->
                <img src="admin/<?php echo htmlentities($driverImage); ?>" alt="<?php echo htmlentities($driver->DriverName); ?>" class="driver-image">
            <?php else: ?>
                <div class="driver-placeholder">No Image</div>
            <?php endif; ?>
        </div>
            <div class="driver-info">
                <h5><?php echo htmlentities($driver->DriverName); ?></h5>
                <div class="driver-rating">
                    <?php
                    $rating = $driver->rating;
                    $fullStars = floor($rating);
                    $halfStar = ($rating - $fullStars) >= 0.5;
                    $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                    
                    for ($i = 0; $i < $fullStars; $i++) {
                        echo '<i class="fas fa-star"></i>';
                    }
                    if ($halfStar) {
                        echo '<i class="fas fa-star-half-alt"></i>';
                    }
                    for ($i = 0; $i < $emptyStars; $i++) {
                        echo '<i class="far fa-star"></i>';
                    }
                    ?>
                    <span><?php echo number_format($rating, 1); ?></span>
                </div>
            </div>
        </div>
        <?php 
            }
        } else {
            echo '<p class="no-drivers">No drivers available</p>';
        }
        ?>
    </div>
</div>

<!-- Hidden fields to store driver selection -->
<input type="hidden" name="selected_driver_id" id="selected_driver_id" value="">
<input type="hidden" name="selected_driver_name" id="selected_driver_name" value="">
</div>
    
<div class="content3">
  <h5>Order Summary</h5>
  <div class="cart">
    
    <div class="cart-row">
        <span><i class="fas fa-car"></i> Vehicle</span>
        <span><?php echo htmlentities($result->VehiclesTitle) ?> (<?php echo htmlentities($result->ModelYear) ?>)</span>
    </div>

    <div class="cart-row">
        <span><i class="fas fa-car-side"></i> Package</span>
        <span id="rentOrHire">-</span>
    </div>

    <div class="cart-row">
      <span><i class="fa fa-calendar"></i> Pick-up date</span>
      <span id="pickupDate">-</span>
    </div>

    <div class="cart-row">
      <span><i class="fa fa-calendar"></i> Drop-off date</span>
      <span id="dropoffDate">-</span>
    </div>

    <div class="cart-row">
      <span><i class="fa-solid fa-clock"></i> Pick-up time</span>
      <span id="pickupTimeDisplay">-</span>
    </div>

    <div class="cart-row">
      <span><i class="fa-solid fa-location-dot"></i> Pick-up Outlet</span>
      <span id="pickupOutletDisplay">-</span>
    </div>

    <div class="cart-row" id="driverRow" style="display: none;">
      <span><i class="fas fa-user-tie"></i> Selected Driver</span>
      <span id="selectedDriverName">-</span>
  </div>

    <div class="price-section">
      <div class="price-breakdown">
        <div class="package-price-row">
            <span>Package Price</span>
            <span id="packagePriceDisplay">LKR 0</span>
        </div>

        <div class="total-days-row" id="totalDaysRow" style="display: none;">
            <span>Total Days</span>
            <span id="daysDisplay">0 days</span>
        </div>

        <div class="calculation-row" id="calculationRow" style="display: none;">
            <span class="price-amount" id="calculationPrice">LKR 0</span>
            <span class="multiply-symbol">×</span>
            <span class="days-count" id="calculationDays">0 days</span>
        </div>

        <div class="total-price">
            <span class="price-label">Total Price</span>
            <input type="hidden" name="total_price" id="total_price" value="0">
            <span class="price-total">LKR 0</span>
        </div>
    </div>

      <div class="package-details">
        <div class="detail-item">
          <i class="fas fa-tachometer-alt"></i>
          <div class="detail-content">
            <span>Daily Mileage</span>
            <strong id="mileageValue">-</strong>
          </div>
        </div>
        <div class="detail-item">
          <i class="fas fa-plus-circle"></i>
          <div class="detail-content">
            <span>Additional 1km cost</span>
            <strong id="additionalCostValue">-</strong>
          </div>
        </div>
      </div>
    </div>

    <div class="user-info-section">
      <h6>Renter Information</h6>
      <div class="user-details">
        <div class="user-detail">
          <i class="fas fa-user"></i>
          <div>
            <span>Name</span>
            <strong><?php echo htmlentities($userResult->FullName); ?></strong>
          </div>
        </div>
        <div class="user-detail">
          <i class="fas fa-phone"></i>
          <div>
            <span>Contact</span>
            <strong><?php echo htmlentities($userResult->ContactNo); ?></strong>
          </div>
        </div>
        <div class="user-detail">
          <i class="fas fa-envelope"></i>
          <div>
            <span>Email</span>
            <strong><?php echo htmlentities($userResult->EmailId); ?></strong>
          </div>
        </div>
      </div>
    </div>

    <div class="payment-section">
      <div class="cart-row payment-method">
        <span><i class="fas fa-credit-card"></i> Payment Method</span>
        <select name="payment" class="payment-select" required>
          <option value="" disabled selected>Select Payment Method</option>
          <option value="Cash Payment">Cash Payment</option>
          <option value="Card Payment">Card Payment</option>
          <option value="Paypal">Paypal</option>
        </select>
      </div>
      
      <?php if ($_SESSION['login']) { ?>
        <div class="btn-box">
          <input type="submit" class="btn" name="submit" value="Book Now">
        </div>
      <?php } ?>

    </div>

  </div>
</div>
    
  </form>
</div>

    <div class="space-20"></div>
    <div class="divider"></div>

<!--/Listing-detail--> 

<?php include('includes/footer.php');?>

<!--Back to top-->
<div id="back-top" class="back-top"> <a href="#top"><i class="fa fa-angle-up" aria-hidden="true"></i> </a> </div>
<!--/Back to top--> 

<script src="assets/js/interface.js"></script>
<script src="assets/js/bootstrap-slider.min.js"></script>
<script src="assets/js/owl.carousel.min.js"></script>
<script src="assets/js/booking.js"></script>

</body>
</html>