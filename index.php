<?php 
session_start();
include('includes/config.php');
error_reporting(0);

// Function to determine display price and label
function getDisplayPrice($vehicle) {
    $displayPrice = $vehicle->PricePerDay;
    $priceLabel = "Per Day";

    if ($displayPrice == 0) {
        // Check alternative prices in priority order
        if ($vehicle->PriceWithDriver != 0) {
            $displayPrice = $vehicle->PriceWithDriver;
            $priceLabel = "With Driver";
        }
        elseif ($vehicle->package_price_wedding != 0) {
            $displayPrice = $vehicle->package_price_wedding;
            $priceLabel = "Wedding Package";
        }
        elseif ($vehicle->package_price_1000km != 0) {
            $displayPrice = $vehicle->package_price_1000km;
            $priceLabel = "Package (1000km)";
        }
        elseif ($vehicle->package_price_1month != 0) {
            $displayPrice = $vehicle->package_price_1month;
            $priceLabel = "Package (1 Month)";
        }
        elseif ($vehicle->package_price_3months != 0) {
            $displayPrice = $vehicle->package_price_3months;
            $priceLabel = "Package (3 Months)";
        }
        else {
            $displayPrice = "Contact for price";
            $priceLabel = "";
        }
    }

    return [
        'price' => $displayPrice,
        'label' => $priceLabel
    ];
}
?>

<!DOCTYPE HTML>
<html lang="en">

<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="keywords" content="car rental, luxury cars, affordable vehicles">
<meta name="description" content="Premium car rental service with wide selection of vehicles">
<title>Quick Rentals</title>

<link rel="stylesheet" href="assets/css/bootstrap.min.css" type="text/css">
<link rel="stylesheet" href="assets/css/style.css" type="text/css">
<link rel="stylesheet" href="assets/css/index.css">
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="icon" href="assets/images/favicon-icon/favicon.svg">
</head>

<body>

<?php include('includes/header.php');?>

<!-- Banners --> 
<section class="home" id="home">
    <div class="swiper-container home-slider">
        <div class="swiper-wrapper wrapper">
            <div class="swiper-slide slide">
                <div class="banner1">
                    <div class="banner-content1">
                    </div>
                </div>
            </div>

            <div class="swiper-slide slide">
                <div class="banner2">
                    <div class="banner-content2">
                    </div>
                </div>
            </div>

            <div class="swiper-slide slide">
                <div class="banner3">
                    <div class="banner-content3">
                    </div>
                </div>
            </div>
        </div>
        <div class="swiper-pagination"></div>
    </div>

<!-- Search Bar -->
<section class="search-bar">
    <div class="container">
        <div class="search-container">
            <form action="car-listing.php" method="get">
                <div class="search-row">
                    <div class="search-group">
                        <label for="vehicle-title"><i class="fas fa-car"></i> Vehicle Title</label>
                        <input type="text" id="vehicle-title" name="title" placeholder="Enter vehicle name">
                    </div>
                    <div class="search-group">
                        <label for="vehicle-brand"><i class="fas fa-tag"></i> Vehicle Brand</label>
                        <select id="vehicle-brand" name="brand">
                            <option value="">Select Brand</option>
                            <?php 
                                $sql = "SELECT * FROM brands";
                                $query = $dbh->prepare($sql);
                                $query->execute();
                                $brands = $query->fetchAll(PDO::FETCH_OBJ);
                                if ($query->rowCount() > 0) {
                                    foreach($brands as $brand) {
                            ?>
                            <option value="<?php echo htmlentities($brand->id);?>">
                                <?php echo htmlentities($brand->BrandName);?>
                            </option>
                            <?php }} ?>
                        </select>
                    </div>

                    <div class="search-group">
                        <button type="submit" class="search-btn">
                            <i class="fas fa-search"></i> Find Cars
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Enhanced Why Choose Quick Rentals -->
<section class="about-section">
    <div class="container">
        <div class="section-header text-center">
            <h2>Why Choose Quick Rentals</h2>
            <p class="section-subtitle">Experience premium service with unbeatable benefits</p>
        </div>
        
        <div class="about-content">
            <div class="about-image">
                <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80" 
                     alt="Premium Car Rental Fleet">
            </div>
            
            <div class="about-text">
                <h3>Best Car Rental Service in the Country</h3>
                <p>We offer a wide range of meticulously maintained vehicles to suit every need, from compact city cars to luxurious SUVs for family vacations.</p>
                
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div class="feature-content">
                            <h4>Comprehensive Insurance</h4>
                            <p>All rentals include full coverage protection</p>
                        </div>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <div class="feature-content">
                            <h4>24/7 Roadside Assistance</h4>
                            <p>Help is just a call away anytime</p>
                        </div>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-tachometer-alt"></i>
                        </div>
                        <div class="feature-content">
                            <h4>Unlimited Mileage</h4>
                            <p>Drive without distance restrictions</p>
                        </div>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-sync"></i>
                        </div>
                        <div class="feature-content">
                            <h4>Flexible Cancellation</h4>
                            <p>Change plans with no penalties</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Recent Cars-->
<section class="section-padding gray-bg">
  <div class="container">
    <div class="section-header text-center">
      <h2>Find the Best Car For You</h2>
      <p>Discover the joy of hassle-free travel with our premium car rental service. <br> 
         Whether you're planning a weekend getaway or a business trip, we have the perfect vehicle for you.</p>
    </div>

    <div class="row"> 
      <div class="tab-content">
        <div role="tabpanel" class="tab-pane active" id="resentnewcar">

    <?php
    $sql = "SELECT vehicles.*, brands.BrandName 
            FROM vehicles 
            JOIN brands ON brands.id = vehicles.VehiclesBrand 
            LIMIT 8";
    $query = $dbh->prepare($sql);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);
    $cnt = 1;
    if ($query->rowCount() > 0) {
        foreach ($results as $result) {  
            $priceInfo = getDisplayPrice($result);
    ?> 

<div class="col-list-3">
    <div class="recent-car-list">
        <div class="car-info-box">
            <a href="vehical-details.php?vhid=<?php echo htmlentities($result->id);?>">
                <img src="admin/img/vehicleimages/<?php echo htmlentities($result->Vimage1);?>" class="img-responsive" alt="image">
            </a>
            <ul>
                <li><i class="fa fa-calendar" aria-hidden="true"></i><?php echo htmlentities($result->ModelYear);?> Model</li>
                <li><i class="fa fa-gas-pump" aria-hidden="true"></i><?php echo htmlentities($result->FuelType);?></li>
                <li><i class="fa fa-user" aria-hidden="true"></i><?php echo htmlentities($result->SeatingCapacity);?> seats</li>
            </ul>
        </div>
        <div class="car-title-m">
            <h6><a href="vehical-details.php?vhid=<?php echo htmlentities($result->id);?>"><?php echo htmlentities($result->BrandName);?> , <?php echo htmlentities($result->VehiclesTitle);?></a></h6>
            <span class="price">LKR <?php echo htmlentities($priceInfo['price']);?>/=
                <?php if (!empty($priceInfo['label'])): ?>
                    <small><?php echo htmlentities($priceInfo['label']);?></small>
                <?php endif; ?>
            </span>

        </div>
        <div class="inventory_info_m">
            <p><?php echo substr($result->VehiclesOverview,0,70);?></p>
        </div>
        <div class="car-meta-btm">
            <a href="vehical-details.php?vhid=<?php echo htmlentities($result->id);?>" class="btn-primary btn-block">View Details</a>
        </div>
    </div>
</div>
<?php }}?>
       
      </div>
    </div>
  </div>
</section>

<!-- Reviews Section -->
<section class="reviews-section">
  <div class="container">
    <div class="section-header text-center">
      <h2>Customer Experiences</h2>
      <p class="section-subtitle">Don't just take our word for it - hear what our clients say about their journeys.</p>
    </div>
    <div class="row">
      <div class="col-lg-3 col-md-6">
        <div class="review-card">
          <div class="review-header">
            <div class="reviewer-img-container">
              <img src="assets/images/rev1.jpg" alt="John Smith" class="reviewer-img">
            </div>
            <div class="reviewer-meta">
              <h5>John Smith</h5>
              <p class="reviewer-role">Business Traveler</p>
              <div class="rating">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
              </div>
            </div>
          </div>
          <p class="review-text">"The BMW I rented was impeccable - clean, powerful, and exactly as advertised. The pickup process took less than 5 minutes! Impressive."</p>
          <div class="review-date">March 15, 2023</div>
        </div>
      </div>
      
      <div class="col-lg-3 col-md-6">
        <div class="review-card">
          <div class="review-header">
            <div class="reviewer-img-container">
              <img src="assets/images/rev2.jpg" alt="Vinu" class="reviewer-img">
            </div>
            <div class="reviewer-meta">
              <h5>Vinu</h5>
              <p class="reviewer-role">Family Vacation</p>
              <div class="rating">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
              </div>
            </div>
          </div>
          <p class="review-text">"We got a spacious SUV perfect for our family trip. The child seats were properly installed and the staff was extremely helpful."</p>
          <div class="review-date">February 28, 2023</div>
        </div>
      </div>
      
      <div class="col-lg-3 col-md-6">
        <div class="review-card">
          <div class="review-header">
            <div class="reviewer-img-container">
              <img src="assets/images/rev3.jpg" alt="Michael" class="reviewer-img">
            </div>
            <div class="reviewer-meta">
              <h5>Michael</h5>
              <p class="reviewer-role">Weekend Getaway</p>
              <div class="rating">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
              </div>
            </div>
          </div>
          <p class="review-text">"The Mercedes convertible made our coastal drive unforgettable. Flawless service."</p>
          <div class="review-date">January 10, 2023</div>
        </div>
      </div>
      
      <div class="col-lg-3 col-md-6">
        <div class="review-card">
          <div class="review-header">
            <div class="reviewer-img-container">
              <img src="assets/images/rev4.jpg" alt="Emily Perera" class="reviewer-img">
            </div>
            <div class="reviewer-meta">
              <h5>Emily Perera</h5>
              <p class="reviewer-role">Wonderful Experience</p>
              <div class="rating">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
              </div>
            </div>
          </div>
          <p class="review-text">"As a frequent renter, I can confidently say this service stands out. I've only had positive experiences."</p>
          <div class="review-date">April 5, 2023</div>
        </div>
      </div>
    </div>
</section>

<!-- Enhanced Trusted Brands -->
<section class="brands-section">
    <div class="container">
        <div class="section-header text-center">
            <h2>Our Trusted Partners</h2>
            <p class="section-subtitle">We collaborate with the world's leading automotive brands</p>
        </div>
        
        <div class="brands-showcase">
            <div class="brand-card">
                <img src="assets/images/brands/toyota.png" alt="Toyota">
                <div class="brand-overlay">
                    <h4>Toyota</h4>
                    <p>Reliability Redefined</p>
                </div>
            </div>
            
            <div class="brand-card">
                <img src="assets/images/brands/Honda.jpg" alt="Honda">
                <div class="brand-overlay">
                    <h4>Honda</h4>
                    <p>Engineering Excellence</p>
                </div>
            </div>
            
            <div class="brand-card">
                <img src="assets/images/brands/bmw.png" alt="BMW">
                <div class="brand-overlay">
                    <h4>BMW</h4>
                    <p>Ultimate Driving Machines</p>
                </div>
            </div>
            
            <div class="brand-card">
                <img src="assets/images/brands/benz.png" alt="Mercedes">
                <div class="brand-overlay">
                    <h4>Mercedes-Benz</h4>
                    <p>Luxury Perfected</p>
                </div>
            </div>
            
            <div class="brand-card">
                <img src="assets/images/brands/audi.png" alt="Audi">
                <div class="brand-overlay">
                    <h4>Audi</h4>
                    <p>Innovation & Performance</p>
                </div>
            </div>
            
            <div class="brand-card">
                <img src="assets/images/brands/ford.jpg" alt="Ford">
                <div class="brand-overlay">
                    <h4>Ford</h4>
                    <p>Built Tough</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include('includes/footer.php');?>

<div id="back-top" class="back-top"> <a href="#top"><i class="fa fa-angle-up" aria-hidden="true"></i> </a> </div>

<!-- Scripts --> 
<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/interface.js"></script> 
<script src="assets/js/bootstrap-slider.min.js"></script> 
<script src="assets/js/slick.min.js"></script> 
<script src="assets/js/owl.carousel.min.js"></script>
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

<script>
    var swiper = new Swiper(".home-slider", {
        spaceBetween: 30,
        centeredSlides: true,
        autoplay: {
            delay: 7500,
            disableOnInteraction: false,
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        loop: true,
    });
    
    // Initialize brands slider
    $('.brands-slider').slick({
        slidesToShow: 5,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 2000,
        arrows: false,
        dots: false,
        responsive: [
            {
                breakpoint: 992,
                settings: {
                    slidesToShow: 4
                }
            },
            {
                breakpoint: 768,
                settings: {
                    slidesToShow: 3
                }
            },
            {
                breakpoint: 576,
                settings: {
                    slidesToShow: 2
                }
            }
        ]
    });
</script>

</body>
</html>