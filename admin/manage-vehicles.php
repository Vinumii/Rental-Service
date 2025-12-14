<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
	{	
header('location:index.php');
}
else{

if(isset($_REQUEST['del']))
{
    $delid = intval($_GET['del']);
    $sql = "DELETE FROM vehicles WHERE id = :delid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':delid', $delid, PDO::PARAM_INT);
    $query->execute();
    $msg = "Vehicle record deleted successfully";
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
    <title>Manage Vehicles | Quick Rentals</title>

    <link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
	<link rel="stylesheet" href="css/manage-vehicles.css">
    <link rel="icon" href="../assets/images/favicon-icon/favicon.svg">

</head>

<body>
    <?php include('includes/header.php');?>

    <div class="ts-main-content">
        <?php include('includes/leftbar.php');?>
        <div class="content-wrapper manage-vehicles">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="page-title">Manage Vehicles</h2>

                        <!-- Vehicle Details Table -->
                        <div class="panel panel-default">
                            <div class="panel-heading">Vehicle Details</div>
                            <div class="panel-body">
                                <?php if($error){?><div class="errorWrap"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                                else if($msg){?><div class="succWrap"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
                                <table id="zctb" class="display table table-striped table-bordered table-hover" cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
											<th>Category</th>
											<th>Brand</th>
                                            <th>Vehicle Title</th>
                                            <th>Fuel Type</th>
                                            <th>Model Year</th>
											<th>Transmission</th>
											<th>Engine CC</th>
											<th>Price Self drive</th>
											<th>Price With driver</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php $sql = "SELECT vehicles.VehiclesTitle,brands.BrandName,vehicles.EngineCapacity,vehicles.PriceWithDriver,vehicles.PricePerDay,vehicles.FuelType,vehicles.ModelYear,vehicles.VehicleType,vehicles.TransmissionType,vehicles.id from vehicles join brands on brands.id=vehicles.VehiclesBrand";
                                        $query = $dbh -> prepare($sql);
                                        $query->execute();
                                        $results=$query->fetchAll(PDO::FETCH_OBJ);
                                        $cnt=1;
                                        if($query->rowCount() > 0) {
                                            foreach($results as $result) { ?>    
                                                <tr>
                                                    <td><?php echo htmlentities($cnt);?></td>
													<td><?php echo htmlentities($result->VehicleType);?></td>
													<td><?php echo htmlentities($result->BrandName);?></td>
                                                    <td><?php echo htmlentities($result->VehiclesTitle);?></td>
                                                    <td><?php echo htmlentities($result->FuelType);?></td>
                                                    <td><?php echo htmlentities($result->ModelYear);?></td>
													<td><?php echo htmlentities($result->TransmissionType);?></td>
													<td><?php echo htmlentities($result->EngineCapacity);?></td>
													<td>Rs. <?php echo htmlentities($result->PricePerDay);?></td>
													<td>Rs. <?php echo htmlentities($result->PriceWithDriver);?></td>
                                                    <td class="action-buttons">
                                                        <a href="edit-vehicle.php?id=<?php echo $result->id;?>" class="edit-btn">
                                                            <i class="fa fa-edit"></i> Edit
                                                        </a>
                                                        <a href="manage-vehicles.php?del=<?php echo $result->id;?>" onclick="return confirm('Do you want to delete this vehicle?');" class="delete-btn">
                                                            <i class="fa fa-close"></i> Delete
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php $cnt=$cnt+1; 
                                            } 
                                        } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Scripts -->
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap-select.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.dataTables.min.js"></script>
    <script src="js/dataTables.bootstrap.min.js"></script>
    <script src="js/Chart.min.js"></script>
    <script src="js/fileinput.js"></script>
    <script src="js/chartData.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
<?php } ?>