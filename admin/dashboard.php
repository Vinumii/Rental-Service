<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
{    
header('location:index.php');
}
else{
?>
<!doctype html>
<html lang="en" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
    <title>Dashboard | Quick Rentals</title>
    
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" href="../assets/images/favicon-icon/favicon.svg">
    
</head>
<body>
<?php include('includes/header.php');?>

<div class="ts-main-content">
    <?php include('includes/leftbar.php');?>
    <div class="content-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <h2 class="page-title">Dashboard Overview</h2>
                    
                    <div class="dashboard-stats">
                        <!-- Brands Card -->
                        <div class="stat-card stat-card-warning">
                            <i class="fas fa-tag stat-icon"></i>
                            <div class="stat-content">
                                <?php 
                                $sql3 ="SELECT id from brands";
                                $query3= $dbh -> prepare($sql3);
                                $query3->execute();
                                $brands=$query3->rowCount();
                                ?>
                                <div class="stat-number"><?php echo htmlentities($brands);?></div>
                                <div class="stat-title">Listed Brands</div>
                                <a href="manage-brands.php" class="stat-link">
                                    View Details <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Vehicles Card -->
                        <div class="stat-card stat-card-success">
                            <i class="fas fa-car stat-icon"></i>
                            <div class="stat-content">
                                <?php 
                                $sql1 ="SELECT id from vehicles";
                                $query1 = $dbh -> prepare($sql1);
                                $query1->execute();
                                $totalvehicle=$query1->rowCount();
                                ?>
                                <div class="stat-number"><?php echo htmlentities($totalvehicle);?></div>
                                <div class="stat-title">Listed Vehicles</div>
                                <a href="manage-vehicles.php" class="stat-link">
                                    View Details <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Bookings Card -->
                        <div class="stat-card stat-card-info">
                            <i class="fas fa-calendar-check stat-icon"></i>
                            <div class="stat-content">
                                <?php 
                                $sql2 ="SELECT id from booking";
                                $query2= $dbh -> prepare($sql2);
                                $query2->execute();
                                $bookings=$query2->rowCount();
                                ?>
                                <div class="stat-number"><?php echo htmlentities($bookings);?></div>
                                <div class="stat-title">Total Bookings</div>
                                <a href="manage-bookings.php" class="stat-link">
                                    View Details <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Users Card -->
                        <div class="stat-card stat-card-primary">
                            <i class="fas fa-users stat-icon"></i>
                            <div class="stat-content">
                                <?php 
                                $sql ="SELECT id from users";
                                $query = $dbh -> prepare($sql);
                                $query->execute();
                                $regusers=$query->rowCount();
                                ?>
                                <div class="stat-number"><?php echo htmlentities($regusers);?></div>
                                <div class="stat-title">Registered Users</div>
                                <a href="reg-users.php" class="stat-link">
                                    View Details <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>
<?php } ?>