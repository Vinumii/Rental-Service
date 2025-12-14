<?php
session_start();
error_reporting(0);
include('includes/config.php');
?>

<!DOCTYPE HTML>
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="keywords" content="">
<meta name="description" content="">
<title>Profile | Quick Rentals</title>

<link rel="stylesheet" href="assets/css/profile.css" type="text/css">
<link rel="stylesheet" href="assets/css/style.css" type="text/css">
<link rel="stylesheet" href="assets/css/bootstrap.min.css" type="text/css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"> 
<link rel="icon" href="assets/images/favicon-icon/favicon.svg">

</head>
<body>

<?php include('includes/header.php');?>

<!--Page Header-->
<section class="page-header profile_page">
  <div class="container">
    <div class="page-header_wrap">
      <div class="page-heading">
        <h1>Your Profile</h1>
      </div>
      <ul class="coustom-breadcrumb">
        <li><a href="index.php">Home</a></li>
        <li>Profile</li>
      </ul>
    </div>
  </div>
</section>
<!-- /Page Header--> 

<?php 
$useremail=$_SESSION['login'];
$sql = "SELECT * from users where EmailId=:useremail";
$query = $dbh -> prepare($sql);
$query -> bindParam(':useremail',$useremail, PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{ ?> <?php }} ?>
<div class="user_profile_info gray-bg padding_4x4_40">
  <div class="profile-container">
    <!-- Left Profile Section -->
    <div class="profile-left">
      <div class="upload_user_logo">
        <?php
          $profileImage = !empty($result->ProfilePic) ? "admin/uploads/user/" . htmlentities($result->ProfilePic) : $defaultImage;
        ?>
        <img src="<?php echo $profileImage; ?>" alt="profile image">
      </div>

      <div class="booking-section">
        <h4 class="booking-title">Manage Your Profile</h4>
        <a href="edit_profile.php" class="booking-button">
          <button class="profile-action-btn">Update Profile </button>
        </a>
      </div>
    </div>

    <!-- Right Profile Info Section -->
    <div class="dealer_info">
      <div class="name-row">
        <h5 class="user-name"><?php echo htmlentities($result->FullName);?></h5>
        <a href="my-booking.php" class="update-button">
          <button class="profile-action-btn">My Bookings</button>
        </a>
      </div>

      <p class="user-email"><?php echo htmlentities($result->EmailId);?></p>

      <!-- User Details Card -->
      <div class="user-details-card">
        <h4 class="details-title">Personal Information</h4>
        <div class="details-grid">
          <div class="detail-item">
            <span class="detail-label">Full Name:</span>
            <span class="detail-value"><?php echo htmlentities($result->FullName);?></span>
          </div>
          <div class="detail-item">
            <span class="detail-label">Email:</span>
            <span class="detail-value"><?php echo htmlentities($result->EmailId);?></span>
          </div>
          <div class="detail-item">
            <span class="detail-label">Contact:</span>
            <span class="detail-value"><?php echo htmlentities($result->ContactNo);?></span>
          </div>
          <div class="detail-item">
            <span class="detail-label">Address:</span>
            <span class="detail-value"><?php echo htmlentities($result->Address);?></span>
          </div>
          <div class="detail-item">
            <span class="detail-label">Country:</span>
            <span class="detail-value"><?php echo htmlentities($result->Country);?></span>
          </div>
          <div class="detail-item">
            <span class="detail-label">Birth Date:</span>
            <span class="detail-value"><?php echo htmlentities($result->dob);?></span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div id="back-top" class="back-top"> <a href="#top"><i class="fa fa-angle-up" aria-hidden="true"></i> </a> </div>

<?php include('includes/footer.php');?>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/interface.js"></script> 
<script src="assets/js/bootstrap-slider.min.js"></script> 
<script src="assets/js/slick.min.js"></script> 
<script src="assets/js/owl.carousel.min.js"></script>

</body>
</html>