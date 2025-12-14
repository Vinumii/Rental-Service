<?php 
session_start();
include('includes/config.php');
error_reporting(0);

if(isset($_POST['submit'])){

    $fromdate=$_POST['fromdate'];
    $todate=$_POST['todate']; 
    $message=$_POST['message'];
    $useremail=$_SESSION['login'];
    $status=0;
    $vhid=$_GET['vhid'];
    $sql="INSERT INTO  booking(userEmail,VehicleId,FromDate,ToDate,message,Status) VALUES(:useremail,:vhid,:fromdate,:todate,:message,:status)";
    $query = $dbh->prepare($sql);
    $query->bindParam(':useremail',$useremail,PDO::PARAM_STR);
    $query->bindParam(':vhid',$vhid,PDO::PARAM_STR);
    $query->bindParam(':fromdate',$fromdate,PDO::PARAM_STR);
    $query->bindParam(':todate',$todate,PDO::PARAM_STR);
    $query->bindParam(':message',$message,PDO::PARAM_STR);
    $query->bindParam(':status',$status,PDO::PARAM_STR);
    $query->execute();
    $lastInsertId = $dbh->lastInsertId();
    
    if($lastInsertId)
    {
        echo "<script>alert('Booking successfull.');</script>";
    }
    else 
    {
        echo "<script>alert('Something went wrong. Please try again');</script>";
    }
}
?>

<!DOCTYPE HTML>
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="keywords" content="">
<meta name="description" content="">
<title>Vehicle-Details | Quick Rentals</title>

<link rel="stylesheet" href="assets/css/bootstrap.min.css" type="text/css">
<link rel="stylesheet" href="assets/css/style.css" type="text/css">
<link rel="stylesheet" href="assets/css/vehicle-details.css" type="text/css">
<link href="assets/css/bootstrap-slider.min.css" rel="stylesheet">
<link href="assets/css/font-awesome.min.css" rel="stylesheet">
<link href="assets/css/slick.css" rel="stylesheet">
<link rel="icon" href="assets/images/favicon-icon/favicon.svg">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

<style>
  .slick-prev, .slick-next {
    z-index: 1;
    text-align: center;
    margin: 0px 40px;
}

.slick-prev:before, .slick-next:before {
    font-size: 40px;
    color: #007bff;
    
}

.slick-dots {
    margin-bottom: 30px;
    color: #007bff;
}

.tabs-section {
    margin-top: 30px;
    clear: both;
}

.accessories-box {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.accessories-card {
    text-align: center;
    padding: 15px;
    border-radius: 8px;
    background: #f8f9fa;
    transition: all 0.3s ease;
}

.accessories-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.accessories-card i {
    font-size: 24px;
    margin-bottom: 10px;
    color: #007bff;
}

.accessories-card p {
    margin-bottom: 5px;
    font-weight: 500;
}

.fa-check {
    color: #28a745;
}

.fa-close {
    color: #dc3545;
}
</style>

</head>

<body>

<?php include('includes/header.php');?>

<!--Page Header-->
<section class="page-header listing_page">
  <div class="container">
    <div class="page-header_wrap">
      <div class="page-heading">
        <h1>Vehicle Details</h1>
      </div>
      <ul class="coustom-breadcrumb">
        <li><a href="index.php">Home</a></li>
        <li>Vehicle Details</li>
      </ul>
    </div>
  </div>
</section>

<!--Listing-Image-Slider-->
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
        
        // Determine which price to display
        $displayPrice = $result->PricePerDay;
        $priceLabel = "Per Day";
        
        if($displayPrice == 0) {
            // Check different price options
            if($result->PriceWithDriver != 0) {
                $displayPrice = $result->PriceWithDriver;
                $priceLabel = "With Driver";
            }
            elseif($result->package_price_wedding != 0) {
                $displayPrice = $result->package_price_wedding;
                $priceLabel = "Wedding Package";
            }
            elseif($result->package_price_1000km != 0) {
                $displayPrice = $result->package_price_1000km;
                $priceLabel = "Package (1000km)";
            }
            elseif($result->package_price_1month != 0) {
                $displayPrice = $result->package_price_1month;
                $priceLabel = "Package (1 Month)";
            }
            elseif($result->package_price_3months != 0) {
                $displayPrice = $result->package_price_3months;
                $priceLabel = "Package (3 Months)";
            }
            else {
                // Fallback if all prices are 0
                $displayPrice = "Contact for price";
                $priceLabel = "";
            }
        }
?>  

<section class="compact-layout">

<div class="listing_img_slider">
    <div><img src="admin/img/vehicleimages/<?= htmlentities($result->Vimage1) ?>" class="img-responsive" alt="Vehicle image"></div>
    <div><img src="admin/img/vehicleimages/<?= htmlentities($result->Vimage2) ?>" class="img-responsive" alt="Vehicle image"></div>
    <div><img src="admin/img/vehicleimages/<?= htmlentities($result->Vimage3) ?>" class="img-responsive" alt="Vehicle image"></div>
    <div><img src="admin/img/vehicleimages/<?= htmlentities($result->Vimage4) ?>" class="img-responsive" alt="Vehicle image"></div>
    <?php if(!empty($result->Vimage5)): ?>
        <div><img src="admin/img/vehicleimages/<?= htmlentities($result->Vimage5) ?>" class="img-responsive" alt="Vehicle image"></div>
    <?php endif; ?>
</div>

            <!-- Details Column -->
            <div class="vehicle-details">
                <div class="vehicle-header">
                    <h1><?= htmlentities($result->BrandName) ?> <?= htmlentities($result->VehiclesTitle) ?></h1>
                    <div class="price-box">
                        <p>LKR <?= htmlentities($displayPrice) ?></p>
                        <small><?= htmlentities($priceLabel) ?></small>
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
                
                <div>
                <?php if(isset($_SESSION['login'])): ?>
                    <a href="booking.php?vhid=<?php echo htmlentities($result->id);?>" class="btn">Book Now</a>
                    <?php else: ?>
                        <a href="#loginform" data-toggle="modal" data-target="#loginform" class="btn" onclick="alert('Please log in to book this vehicle.');">Book Now</a>
                <?php endif; ?>
                </div>
            </div>
</section>

<!-- vehicle-overview -->
<section class="box-container">
        <div class="listing_more_info">
          <div class="listing_detail_wrap"> 
            <h5>Vehicle Overview </h5>
            <div class="tab-content"> 
              <div role="tabpanel" class="tab-pane active" id="vehicle-overview">
                <p><?php echo htmlentities($result->VehiclesOverview);?></p>
              </div>
            </div>
          </div>
        </div>
</section>

<!-- Accessories -->
<section class="box-accessories">
<div role="tabpanel" class="accessories-tab" id="accessories"> 
    <h5>Options</h5>
    <div role="tabpanel" class="accessories-box" id="accessories"> 

        <div class="accessories">
            <div class="accessories-card">
                <i class="fas fa-snowflake"></i>
                <p>Air Conditioner</p>
                <?php if($result->AirConditioner==1): ?>
                    <i class="fa fa-check" aria-hidden="true"></i>
                <?php else: ?> 
                    <i class="fa fa-close" aria-hidden="true"></i>
                <?php endif; ?>
            </div>
        </div>

        <div class="accessories">
            <div class="accessories-card">
                <i> <img src="assets/images/seat.png" style=" width: 30px; height: 30px; object-fit: contain; vertical-align: middle;" alt=""> </i>
                <p>Leather Seats</p>
                <?php if($result->LeatherSeats==1): ?>
                    <i class="fa fa-check" aria-hidden="true"></i>
                <?php else: ?> 
                    <i class="fa fa-close" aria-hidden="true"></i>
                <?php endif; ?>
            </div>
        </div>

        <div class="accessories">
            <div class="accessories-card">
                <i> <img src="assets/images/abs.png" style=" width: 30px; height: 30px; object-fit: contain; vertical-align: middle;" alt=""> </i>
                <p>AntiLock Braking System</p>
                <?php if($result->AntiLockBrakingSystem==1): ?>
                    <i class="fa fa-check" aria-hidden="true"></i>
                <?php else: ?> 
                    <i class="fa fa-close" aria-hidden="true"></i>
                <?php endif; ?>
            </div>
        </div>

        <div class="accessories">
            <div class="accessories-card">
                <i> <img src="assets/images/steering.png" style=" width: 30px; height: 30px; object-fit: contain; vertical-align: middle;" alt=""> </i>
                <p>Power Steering</p>
                <?php if($result->PowerSteering==1): ?>
                    <i class="fa fa-check" aria-hidden="true"></i>
                <?php else: ?> 
                    <i class="fa fa-close" aria-hidden="true"></i>
                <?php endif; ?>
            </div>
        </div>

        <div class="accessories">
            <div class="accessories-card">
                <i> <img src="assets/images/window.png" style=" width: 30px; height: 30px; object-fit: contain; vertical-align: middle;" alt=""> </i>
                <p>Power Windows</p>
                <?php if($result->PowerWindows==1): ?>
                    <i class="fa fa-check" aria-hidden="true"></i>
                <?php else: ?> 
                    <i class="fa fa-close" aria-hidden="true"></i>
                <?php endif; ?>
            </div>
        </div>

        <div class="accessories">
            <div class="accessories-card">
                <i class="fas fa-lock"></i>
                <p>Central Locking</p>
                <?php if($result->CentralLocking==1): ?>
                    <i class="fa fa-check" aria-hidden="true"></i>
                <?php else: ?> 
                    <i class="fa fa-close" aria-hidden="true"></i>
                <?php endif; ?>
            </div>
        </div>

        <div class="accessories">
            <div class="accessories-card">
                <i> <img src="assets/images/camera.png" style=" width: 30px; height: 30px; object-fit: contain; vertical-align: middle;" alt=""> </i>
                <p>Reverse Camera</p>
                <?php if($result->ReverseCamera==1): ?>
                    <i class="fa fa-check" aria-hidden="true"></i>
                <?php else: ?> 
                    <i class="fa fa-close" aria-hidden="true"></i>
                <?php endif; ?>
            </div>
        </div>

        <div class="accessories">
        <div class="accessories-card">
        <i> <img src="assets/images/brake-as.png" style=" width: 30px; height: 30px; object-fit: contain; vertical-align: middle;" alt=""> </i>
        <p>Brake Assist</p>
        <?php 
        if(isset($result->BrakeAssist) && $result->BrakeAssist == 1) {
            echo '<i class="fa fa-check" aria-hidden="true"></i>';
        } else {
            echo '<i class="fa fa-close" aria-hidden="true"></i>';
        }
        ?>
    </div>
</div>
        <div class="accessories">
            <div class="accessories-card">
                <i class="fas fa-user-shield"></i>
                <p>Dual Airbag</p>
                <?php if($result->DriverAirbag==1): ?>
                    <i class="fa fa-check" aria-hidden="true"></i>
                <?php else: ?> 
                    <i class="fa fa-close" aria-hidden="true"></i>
                <?php endif; ?>
            </div>
        </div>

        <div class="accessories">
            <div class="accessories-card">
                <i class="fas fa-exclamation-triangle"></i>
                <p>Crash Sensor</p>
                <?php if($result->CrashSensor==1): ?>
                    <i class="fa fa-check" aria-hidden="true"></i>
                <?php else: ?> 
                    <i class="fa fa-close" aria-hidden="true"></i>
                <?php endif; ?>
            </div>
        </div>

        <div class="accessories">
            <div class="accessories-card">
                <i> <img src="assets/images/push-s.png" style="width: 30px; height: 30px; object-fit: contain; vertical-align: middle;" alt=""> </i>
                <p>Push Start</p>
                <?php if($result->PushStart==1): ?>
                    <i class="fa fa-check" aria-hidden="true"></i>
                <?php else: ?> 
                    <i class="fa fa-close" aria-hidden="true"></i>
                <?php endif; ?>
            </div>
        </div>

        <div class="accessories">
            <div class="accessories-card">
                <i> <img src="assets/images/a-door.png" style=" width: 30px; height: 30px; object-fit: contain; vertical-align: middle;" alt=""> </i>
                <p>Auto Door</p>
                <?php if($result->AutoDoor==1): ?>
                    <i class="fa fa-check" aria-hidden="true"></i>
                <?php else: ?> 
                    <i class="fa fa-close" aria-hidden="true"></i>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>
</section>

<?php }} ?>

    <div class="space-20"></div>
    <div class="divider"></div>
    
<!--Similar-Cars-->
<section class="box-similar">
    <div class="similar_cars">
        <h3>Similar Vehicles</h3>
        <div class="similar-vehicles-container">
            <?php 
            $bid = $_SESSION['brndid'];
            $sql = "SELECT vehicles.*, brands.BrandName 
                    FROM vehicles 
                    JOIN brands ON brands.id = vehicles.VehiclesBrand 
                    WHERE vehicles.VehiclesBrand = :bid 
                    AND vehicles.id != :vhid";
            
            $query = $dbh->prepare($sql);
            $query->bindParam(':bid', $bid, PDO::PARAM_INT);
            $query->bindParam(':vhid', $vhid, PDO::PARAM_INT);
            $query->execute();
            $results = $query->fetchAll(PDO::FETCH_OBJ);
            $similarCount = $query->rowCount();
            ?>
            
            <?php if ($similarCount > 0): ?>
                <div class="similar-vehicles-grid <?= $similarCount <= 2 ? 'centered' : '' ?>">
                    <?php foreach ($results as $result): 
                        // Determine which price to display for each similar vehicle
                        $displayPrice = $result->PricePerDay;
                        $priceLabel = "Per Day";
                        
                        if($displayPrice == 0) {
                            if($result->PriceWithDriver != 0) {
                                $displayPrice = $result->PriceWithDriver;
                                $priceLabel = "With Driver";
                            }
                            elseif($result->package_price_wedding != 0) {
                                $displayPrice = $result->package_price_wedding;
                                $priceLabel = "Wedding Package";
                            }
                            elseif($result->package_price_1000km != 0) {
                                $displayPrice = $result->package_price_1000km;
                                $priceLabel = "Package (1000km)";
                            }
                            elseif($result->package_price_1month != 0) {
                                $displayPrice = $result->package_price_1month;
                                $priceLabel = "Package (1 Month)";
                            }
                            elseif($result->package_price_3months != 0) {
                                $displayPrice = $result->package_price_3months;
                                $priceLabel = "Package (3 Months)";
                            }
                            else {
                                $displayPrice = "Contact for price";
                                $priceLabel = "";
                            }
                        }
                    ?>
                    <div class="vehicle-item">
                        <div class="recent-car-list">
                            <div class="car-info-box">
                                <a href="vehical-details.php?vhid=<?php echo htmlentities($result->id);?>">
                                    <img src="admin/img/vehicleimages/<?php echo htmlentities($result->Vimage1);?>" class="img-responsive" alt="image" />
                                </a>
                                <ul>
                                    <li><i class="fa fa-calendar" aria-hidden="true"></i><?php echo htmlentities($result->ModelYear);?> model </li>
                                    <li><i class="fa fa-gas-pump" aria-hidden="true"></i><?php echo htmlentities($result->FuelType);?></li>
                                    <li><i class="fa fa-user" aria-hidden="true"></i><?php echo htmlentities($result->SeatingCapacity);?> seats </li>
                                </ul>
                            </div>
                            <div class="car-title-m">
                                <h5><a href="vehical-details.php?vhid=<?php echo htmlentities($result->id);?>"><?php echo htmlentities($result->BrandName);?>, <?php echo htmlentities($result->VehiclesTitle);?></a></h5>
                                <p class="price">LKR <?= htmlentities($displayPrice) ?>/=
                                <?php if (!empty($priceLabel)): ?>
                                    <small><?= htmlentities($priceLabel) ?></small>
                                <?php endif; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <?php if ($similarCount > 2): ?>
                    <div class="slider-controls">
                        <button class="slider-prev"><i class="fas fa-chevron-left"></i></button>
                        <button class="slider-next"><i class="fas fa-chevron-right"></i></button>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <p class="no-similar">No similar vehicles found.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!--/Listing-detail--> 

<!-- Back to top -->
<div id="back-top" class="back-top"> <a href="#top"><i class="fa fa-angle-up" aria-hidden="true"></i> </a> </div>
<!-- /Back to top--> 

<?php include('includes/footer.php');?>


<script src="assets/js/interface.js"></script>
<script src="assets/js/bootstrap-slider.min.js"></script>
<script src="assets/js/owl.carousel.min.js"></script>

<script>
$(document).ready(function(){
        $('.listing_img_slider').slick({
        dots: true,
        arrows: true,
        infinite: true,
        speed: 500,
        autoplay: true,
        autoplaySpeed: 2000,
        slidesToShow: 1,
        slidesToScroll: 1
    });
    
// Only initialize slider for >2 vehicles
const $slider = $('.similar-vehicles-grid:not(.centered)');
const vehicleCount = $slider.children('.vehicle-item').length;

if (vehicleCount > 2) {
    $slider.slick({
        infinite: true,
        slidesToShow: 4,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 3000,
        arrows: false,
        dots: false,
        responsive: [
            {
                breakpoint: 1200,
                settings: {
                    slidesToShow: 3,
                    slidesToScroll: 1
                }
            },
            {
                breakpoint: 992,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 1
                }
            },
            {
                breakpoint: 768,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1
                }
            }
        ]
    });
    
    // Custom navigation
    $('.slider-prev').click(function(){
        $slider.slick('slickPrev');
    });
    
    $('.slider-next').click(function(){
        $slider.slick('slickNext');
    });
}
});
</script>

</body>
</html>