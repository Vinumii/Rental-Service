<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0) {    
    header('location:index.php');
} else {
    if(isset($_POST['submit'])) {
        $driver = $_POST['driver'];
        $rating = $_POST['rating'];
        $driver_img = '';

        // Handle image upload
        if(isset($_FILES['driver_img']) && $_FILES['driver_img']['error'] === UPLOAD_ERR_OK) {
            $target_dir = "img/driver_images/";
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            $file_ext = pathinfo($_FILES['driver_img']['name'], PATHINFO_EXTENSION);
            $file_name = "driver_" . uniqid() . ".$file_ext";
            $target_file = $target_dir . $file_name;
            
            if(move_uploaded_file($_FILES['driver_img']['tmp_name'], $target_file)) {
                $driver_img = $target_file;
            }
        }

        $sql = "INSERT INTO drivers(DriverName, driver_img, rating) VALUES(:driver, :driver_img, :rating)";
        $query = $dbh->prepare($sql);
        $query->bindParam(':driver', $driver, PDO::PARAM_STR);
        $query->bindParam(':driver_img', $driver_img, PDO::PARAM_STR);
        $query->bindParam(':rating', $rating, PDO::PARAM_STR);
        $query->execute();
        $lastInsertId = $dbh->lastInsertId();
        if($lastInsertId) {
            $msg = "Driver added successfully";
        } else {
            $error = "Something went wrong. Please try again";
        }
    }
?>

<!doctype html>
<html lang="en" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="theme-color" content="#3e454c">
    <title>Add Driver | Quick Rentals</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/create-brand.css">
    <link rel="icon" href="../assets/images/favicon-icon/favicon.svg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .no-image {
            font-style: italic;
            color: #888;
        }
        
        .star-rating {
            display: flex;
            align-items: center;
        }
        
        .stars {
            display: inline-flex;
            margin-right: 5px;
        }
        
        .fa-star {
            color: #ddd;
            font-size: 16px;
        }
        
        .fa-star.full {
            color: gold;
        }
        
        .fa-star.half {
            position: relative;
            color: #ddd;
        }
        
        .fa-star.half::before {
            content: "\f089";
            position: absolute;
            color: gold;
            overflow: hidden;
            width: 50%;
        }
        
        .rating-value {
            font-weight: bold;
            color: #333;
        }
        
        .driver-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #ddd;
        }
    </style>
</head>

<body>
    <?php include('includes/header.php');?>
    <div class="ts-main-content">
        <?php include('includes/leftbar.php');?>
        <div class="content-wrapper create-brand">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="page-title">Add Driver</h2>
                        <div class="row">
                            <div class="col-md-10">
                                <div class="panel">
                                    <div class="panel-heading">Add New Driver</div>
                                    <div class="panel-body">
                                        <form method="post" name="chngpwd" class="brand-form" enctype="multipart/form-data">
                                            <?php if($error){ ?>
                                                <div class="errorWrap"><strong>ERROR</strong>: <?php echo htmlentities($error); ?> </div>
                                            <?php } else if($msg){ ?>
                                                <div class="succWrap"><strong>SUCCESS</strong>: <?php echo htmlentities($msg); ?> </div>
                                            <?php } ?>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Driver Name</label>
                                                <input type="text" class="form-input" name="driver" id="driver" required placeholder="Enter driver name">
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Driver Image</label>
                                                <input type="file" class="form-input" name="driver_img" accept="image/*">
                                                <small class="form-text">Upload a clear photo of the driver (JPEG, PNG, JPG)</small>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Rating</label>
                                                <select class="form-input" name="rating" required>
                                                    <option value="5">★★★★★ (5.0)</option>
                                                    <option value="4.5">★★★★½ (4.5)</option>
                                                    <option value="4">★★★★ (4.0)</option>
                                                    <option value="3.5">★★★½ (3.5)</option>
                                                    <option value="3">★★★ (3.0)</option>
                                                </select>
                                            </div>
                                            
                                            <button class="submit-btn" name="submit" type="submit">
                                                <i class="fas fa-plus-circle"></i> Submit
                                            </button>
                                        </form>

                                        <div class="brands-table">
                                            <h3><i class="fas fa-user"></i> Existing Drivers</h3>
                                            
                                            <div class="brand-table-container">
                                                <table class="brand-table">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Driver Name</th>
                                                            <th>Driver Image</th>
                                                            <th>Rating</th>
                                                            <th>Creation Date</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
                                                        $sql = "SELECT * FROM drivers ORDER BY CreationDate DESC";
                                                        $query = $dbh->prepare($sql);
                                                        $query->execute();
                                                        $results = $query->fetchAll(PDO::FETCH_OBJ);
                                                        $cnt = 1;
                                                        if ($query->rowCount() > 0) {
                                                            foreach ($results as $result) {
                                                        ?>
                                                        <tr>
                                                            <td><?php echo htmlentities($cnt); ?></td>
                                                            <td><?php echo htmlentities($result->DriverName); ?></td>
                                                            <td>
                                                                <?php if($result->driver_img && file_exists($result->driver_img)): ?>
                                                                    <img src="<?php echo htmlentities($result->driver_img); ?>" class="driver-image" alt="Driver Image">
                                                                <?php else: ?>
                                                                    <span class="no-image">No Image</span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td>
                                                                <div class="star-rating">
                                                                    <div class="stars">
                                                                        <?php
                                                                        $rating = (float)$result->rating;
                                                                        $fullStars = floor($rating);
                                                                        $halfStar = ($rating - $fullStars) >= 0.5;
                                                                        $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                                                                        
                                                                        for ($i = 0; $i < $fullStars; $i++) {
                                                                            echo '<i class="fas fa-star full"></i>';
                                                                        }
                                                                        if ($halfStar) {
                                                                            echo '<i class="fas fa-star half"></i>';
                                                                        }
                                                                        for ($i = 0; $i < $emptyStars; $i++) {
                                                                            echo '<i class="fas fa-star"></i>';
                                                                        }
                                                                        ?>
                                                                    </div>
                                                                    <span class="rating-value"><?php echo htmlentities($rating); ?></span>
                                                                </div>
                                                            </td>
                                                            <td><?php echo htmlentities($result->CreationDate); ?></td>
                                                        </tr>
                                                        <?php 
                                                                $cnt++;
                                                            }
                                                        } else {
                                                            echo '<tr><td colspan="5" class="no-drivers">No Drivers found. Add your first driver above!</td></tr>';
                                                        }
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

	<script src="js/jquery.min.js"></script>
	<script src="js/bootstrap-select.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="js/jquery.dataTables.min.js"></script>
	<script src="js/dataTables.bootstrap.min.js"></script>
	<script src="js/Chart.min.js"></script>
	<script src="js/fileinput.js"></script>
	<script src="js/chartData.js"></script>
	<script src="js/main.js"></script>

<script>
  $(document).ready(function() {
    $('.brand-table').DataTable();
  });
</script>
</body>
</html>
<?php } ?>