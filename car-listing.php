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

// Pagination logic
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$vehiclesPerPage = 6;
$offset = ($page - 1) * $vehiclesPerPage;
?>

<!DOCTYPE HTML>
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Car-Listing | Quick Rentals</title>

<link rel="stylesheet" href="assets/css/bootstrap.min.css" type="text/css">
<link rel="stylesheet" href="assets/css/style.css" type="text/css">
<link rel="stylesheet" href="assets/css/car-listing.css" type="text/css">
<link href="assets/css/font-awesome.min.css" rel="stylesheet">
<link rel="icon" href="assets/images/favicon-icon/favicon.svg">

<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

</head>
<body>

<?php include('includes/header.php'); ?>

<!-- Page Header -->
<section class="page-header profile_page">
  <div class="container">
    <div class="page-header_wrap">
      <div class="page-heading">
        <h1>Car Listing</h1>
      </div>
      <ul class="coustom-breadcrumb">
        <li><a href="index.php">Home</a></li>
        <li>Car Listing</li>
      </ul>
    </div>
  </div>
</section>

<!-- Listing -->
<section class="listing-page">
  <div class="container">
    <div class="row">

      <!-- Sidebar -->
      <aside class="col-md-4">
        <div class="sidebar_widget">
          <div class="widget_heading">
            <h5><i class="fa fa-filter" aria-hidden="true"></i> Find Your Vehicle </h5>
          </div>
          <div class="sidebar_filter">
            <form action="car-listing.php" method="get">
              <!-- Vehicle Category Filter -->
              <div class="form-group select">
                <select class="form-control" name="vehicletype">
                  <option value="">Select Vehicle Category</option>
                  <option value="Car" <?php if(isset($_GET['vehicletype']) && $_GET['vehicletype'] == 'Car') echo 'selected'; ?>>Car</option>
                  <option value="Van" <?php if(isset($_GET['vehicletype']) && $_GET['vehicletype'] == 'Van') echo 'selected'; ?>>Van</option>
                  <option value="SUV" <?php if(isset($_GET['vehicletype']) && $_GET['vehicletype'] == 'SUV') echo 'selected'; ?>>SUV</option>
                  <option value="Bus" <?php if(isset($_GET['vehicletype']) && $_GET['vehicletype'] == 'Bus') echo 'selected'; ?>>Bus</option>
                </select>
              </div>

              <!-- Brand Filter -->
              <div class="form-group select">
                <select class="form-control" name="brand">
                  <option value="">Select Brand</option>
                  <?php 
                  $sql = "SELECT * FROM brands";
                  $query = $dbh->prepare($sql);
                  $query->execute();
                  $brands = $query->fetchAll(PDO::FETCH_OBJ);
                  foreach($brands as $brandOption) {
                  ?>
                    <option value="<?php echo htmlentities($brandOption->id); ?>" <?php if(isset($_GET['brand']) && $_GET['brand'] == $brandOption->id) echo 'selected'; ?>>
                      <?php echo htmlentities($brandOption->BrandName); ?>
                    </option>
                  <?php } ?>
                </select>
              </div>

              <!-- Fuel Type Filter -->
              <div class="form-group select">
                <select class="form-control" name="fueltype">
                  <option value="">Select Fuel Type</option>
                  <option value="Petrol" <?php if(isset($_GET['fueltype']) && $_GET['fueltype'] == 'Petrol') echo 'selected'; ?>>Petrol</option>
                  <option value="Diesel" <?php if(isset($_GET['fueltype']) && $_GET['fueltype'] == 'Diesel') echo 'selected'; ?>>Diesel</option>
                  <option value="Hybrid" <?php if(isset($_GET['fueltype']) && $_GET['fueltype'] == 'Hybrid') echo 'selected'; ?>>Hybrid</option>
                  <option value="Electric" <?php if(isset($_GET['fueltype']) && $_GET['fueltype'] == 'Electric') echo 'selected'; ?>>Electric</option>
                </select>
              </div>

              <!-- Submit Button -->
              <div class="form-group">
                <button type="submit" class="btn btn-block filter-btn">
                  <i class="fa fa-search" aria-hidden="true"></i> Filter Car
                </button>
              </div>
            </form>
          </div>
        </div>

        <div class="sidebar_widget">
          <div class="widget_heading">
            <h5><i class="fa fa-car" aria-hidden="true"></i> New Arrivals</h5>
          </div>
          <div class="recent_addedcars">
            <ul>
              <?php 
              $sql = "SELECT vehicles.*, brands.BrandName, brands.id as bid FROM vehicles JOIN brands ON brands.id = vehicles.VehiclesBrand ORDER BY vehicles.id DESC LIMIT 4";
              $query = $dbh->prepare($sql);
              $query->execute();
              $recentCars = $query->fetchAll(PDO::FETCH_OBJ);
              foreach($recentCars as $recent) {
                  $priceInfo = getDisplayPrice($recent);
              ?>
              <li class="gray-bg">
                <div class="recent_post_img"> 
                  <a href="vehical-details.php?vhid=<?php echo htmlentities($recent->id); ?>">
                    <img src="admin/img/vehicleimages/<?php echo htmlentities($recent->Vimage1); ?>" alt="image">
                  </a> 
                </div>
                <div class="recent_post_title"> 
                  <a href="vehical-details.php?vhid=<?php echo htmlentities($recent->id); ?>">
                    <?php echo htmlentities($recent->BrandName); ?> , <?php echo htmlentities($recent->VehiclesTitle); ?>
                  </a>
                  <p class="widget_price">LKR <?php echo htmlentities($priceInfo['price']); ?>/=
                  <?php if (!empty($priceInfo['label'])): ?>
                    <br><small><?php echo htmlentities($priceInfo['label']); ?></small>
                  <?php endif; ?>
                  </p>
                </div>
              </li>
              <?php } ?>
            </ul>
          </div>
        </div>
      </aside>
      <!-- /Sidebar -->

      <!-- Main Content -->
      <div class="col-md-8">
        <div class="result-sorting-wrapper">
          <div class="sorting-count">
            <?php
            // Apply filters
            $brand = isset($_GET['brand']) ? $_GET['brand'] : '';
            $fueltype = isset($_GET['fueltype']) ? $_GET['fueltype'] : '';
            $vehicletype = isset($_GET['vehicletype']) ? $_GET['vehicletype'] : '';

            $where = [];
            $params = [];

            if (!empty($brand)) {
                $where[] = "vehicles.VehiclesBrand = :brand";
                $params[':brand'] = $brand;
            }

            if (!empty($fueltype)) {
                $where[] = "vehicles.FuelType = :fueltype";
                $params[':fueltype'] = $fueltype;
            }

            if (!empty($vehicletype)) {
                $where[] = "vehicles.VehicleType = :vehicletype";
                $params[':vehicletype'] = $vehicletype;
            }

            $title = isset($_GET['title']) ? $_GET['title'] : '';
            if (!empty($title)) {
                $where[] = "vehicles.VehiclesTitle LIKE :title";
                $params[':title'] = "%$title%";
            }

            // Base query for count
            $sql_count = "SELECT COUNT(*) as total 
                          FROM vehicles 
                          JOIN brands ON brands.id = vehicles.VehiclesBrand";

            if(count($where) > 0) {
              $sql_count .= " WHERE " . implode(" AND ", $where);
            }

            $query = $dbh->prepare($sql_count);
            foreach($params as $key => $val) {
              $query->bindValue($key, $val);
            }
            $query->execute();
            $countResult = $query->fetch(PDO::FETCH_OBJ);
            $totalVehicles = $countResult->total;

            // Base query for paginated results
            $sql = "SELECT vehicles.*, brands.BrandName, brands.id as bid 
                    FROM vehicles 
                    JOIN brands ON brands.id = vehicles.VehiclesBrand";

            if(count($where) > 0) {
              $sql .= " WHERE " . implode(" AND ", $where);
            }

            $sql .= " LIMIT :limit OFFSET :offset";

            $query = $dbh->prepare($sql);
            
            // Bind parameters
            foreach($params as $key => $val) {
              $query->bindValue($key, $val);
            }
            
            // Bind pagination parameters
            $query->bindValue(':limit', $vehiclesPerPage, PDO::PARAM_INT);
            $query->bindValue(':offset', $offset, PDO::PARAM_INT);
            
            $query->execute();
            $results = $query->fetchAll(PDO::FETCH_OBJ);
            $totalResults = count($results);
            ?>

            <p><span><?php echo htmlentities($totalVehicles); ?> Listings</span></p>
          </div>
        </div>

        <?php 
          if($totalResults > 0) {
              foreach($results as $result) { 
                  $priceInfo = getDisplayPrice($result);
              ?>
              <div class="product-listing-m gray-bg">
                  <div class="product-listing-img">
                      <img src="admin/img/vehicleimages/<?php echo htmlentities($result->Vimage1);?>" class="img-responsive" alt="Image" />
                  </div>
                  <div class="product-listing-content">
                      <h5><a href="vehical-details.php?vhid=<?php echo htmlentities($result->id); ?>">
                          <?php echo htmlentities($result->BrandName); ?> , <?php echo htmlentities($result->VehiclesTitle); ?>
                      </a></h5>
                      <p class="list-price">LKR <?php echo htmlentities($priceInfo['price']); ?>/=
                      <?php if (!empty($priceInfo['label'])): ?>
                          <br><small><?php echo htmlentities($priceInfo['label']); ?></small>
                      <?php endif; ?>
                      </p>
                      <ul>
                          <li><i class="fa fa-calendar" aria-hidden="true"></i><?php echo htmlentities($result->ModelYear); ?> model</li>
                          <li><i class="fa fa-gas-pump" aria-hidden="true"></i><?php echo htmlentities($result->FuelType); ?></li>
                          <li><i class="fa fa-user" aria-hidden="true"></i><?php echo htmlentities($result->SeatingCapacity); ?> seats</li>
                      </ul>
                      <a href="vehical-details.php?vhid=<?php echo htmlentities($result->id); ?>" class="btn">View Details 
                          <span class="angle_arrow"><i class="fa fa-angle-right" aria-hidden="true"></i></span>
                      </a>
                  </div>
              </div>
              <?php 
              }
          } else { 
          ?>
              <div class="no-results">
                  <i class="fas fa-car-alt"></i>
                  <h4>No Cars Found</h4>
                  <p>We couldn't find any vehicles matching your criteria.</p>
                  <a href="car-listing.php" class="btn filter-btn">Reset Filters</a>
              </div>
          <?php } ?>

        <!-- Pagination -->
        <div class="pagination-container">
          <?php
          // Calculate total pages
          $totalPages = ceil($totalVehicles / $vehiclesPerPage);
          
          // Build query string for pagination links (preserves filters)
          $queryParams = $_GET;
          unset($queryParams['page']);
          $queryString = http_build_query($queryParams);
          $queryString = $queryString ? "?{$queryString}&" : "?";
          
          if ($totalPages > 1) {
            // Previous button
            if ($page > 1) {
              echo "<a href='{$queryString}page=".($page - 1)."' class='pagination-btn'>
                      <i class='fas fa-arrow-left'></i> Previous
                    </a>";
            }
            
            // Next button
            if ($page < $totalPages) {
              echo "<a href='{$queryString}page=".($page + 1)."' class='pagination-btn'>
                      Next <i class='fas fa-arrow-right'></i>
                    </a>";
            }
          }
          ?>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include('includes/footer.php'); ?>

<!-- Back to top -->
<div id="back-top" class="back-top"> 
  <a href="#top"><i class="fa fa-angle-up" aria-hidden="true"></i></a> 
</div>

<!-- Scripts -->
<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script> 
<script src="assets/js/interface.js"></script>
<script src="assets/js/bootstrap-slider.min.js"></script> 
<script src="assets/js/slick.min.js"></script> 
<script src="assets/js/owl.carousel.min.js"></script>

</body>
</html>