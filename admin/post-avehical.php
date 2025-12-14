<?php
session_start();
error_reporting(0);

include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
	{	
header('location:index.php');
}
else{ 

	if(isset($_POST['submit'])) {
		$vehicletitle=$_POST['vehicletitle'];
		$vehicletype=$_POST['vehicletype'];
		$brand=$_POST['brandname'];
		$vehicleoverview=$_POST['vehicalorcview'];
		$priceperday=$_POST['priceperday'];
		$pricewithdriver=$_POST['pricewithdriver'];
		$transmissiontype=$_POST['transmissiontype'];
		$fueltype=$_POST['fueltype'];
		$enginecapacity=$_POST['enginecapacity'];
		$modelyear=$_POST['modelyear'];
		$seatingcapacity=$_POST['seatingcapacity'];
		$doorcapacity=$_POST['doorcapacity'];
		$additional_days_price = $_POST['additional_days_price'];
		$additional_days_price_driver = $_POST['additional_days_price_driver'];
		$package_price_wedding = $_POST['package_price_wedding'];
		$package_price_1000km = $_POST['package_price_1000km'];
		$package_price_1month = $_POST['package_price_1month'];
		$package_price_3months = $_POST['package_price_3months'];
		$vimage1=$_FILES["img1"]["name"];
		$vimage2=$_FILES["img2"]["name"];
		$vimage3=$_FILES["img3"]["name"];
		$vimage4=$_FILES["img4"]["name"];
		$vimage5=$_FILES["img5"]["name"];
		$airconditioner=isset($_POST['airconditioner']) ? 1 : 0;
		$reversecamera=isset($_POST['reversecamera']) ? 1 : 0;
		$antilockbrakingsys=isset($_POST['antilockbrakingsys']) ? 1 : 0;
		$brakeassist=isset($_POST['brakeassist']) ? 1 : 0;
		$powersteering=isset($_POST['powersteering']) ? 1 : 0;
		$driverairbag=isset($_POST['driverairbag']) ? 1 : 0;
		$pushstart=isset($_POST['pushstart']) ? 1 : 0;
		$powerwindow=isset($_POST['powerwindow']) ? 1 : 0;
		$autodoor=isset($_POST['autodoor']) ? 1 : 0;
		$centrallocking=isset($_POST['centrallocking']) ? 1 : 0;
		$crashcensor=isset($_POST['crashcensor']) ? 1 : 0;
		$leatherseats=isset($_POST['leatherseats']) ? 1 : 0;
	  
		move_uploaded_file($_FILES["img1"]["tmp_name"],"img/vehicleimages/".$vimage1);
		move_uploaded_file($_FILES["img2"]["tmp_name"],"img/vehicleimages/".$vimage2);
		move_uploaded_file($_FILES["img3"]["tmp_name"],"img/vehicleimages/".$vimage3);
		move_uploaded_file($_FILES["img4"]["tmp_name"],"img/vehicleimages/".$vimage4);
		move_uploaded_file($_FILES["img5"]["tmp_name"],"img/vehicleimages/".$vimage5);
	  
        $sql="INSERT INTO vehicles(
        VehiclesTitle, VehicleType, VehiclesBrand, VehiclesOverview,
        PricePerDay, PriceWithDriver, TransmissionType, FuelType, EngineCapacity,
        ModelYear, SeatingCapacity, DoorCapacity, additional_days_price,
        additional_days_price_driver, package_price_wedding, package_price_1000km, package_price_1month, package_price_3months,
        Vimage1, Vimage2, Vimage3, Vimage4, Vimage5,
        AirConditioner, ReverseCamera, AntiLockBrakingSystem,
        BrakeAssist, PowerSteering, DriverAirbag, PushStart,
        PowerWindows, AutoDoor, CentralLocking, CrashSensor, LeatherSeats
      ) VALUES(
        :vehicletitle, :vehicletype, :brand, :vehicleoverview,
        :priceperday, :pricewithdriver, :transmissiontype, :fueltype, :enginecapacity,
        :modelyear, :seatingcapacity, :doorcapacity, :additional_days_price,
        :additional_days_price_driver, :package_price_wedding, :package_price_1000km, :package_price_1month, :package_price_3months,
        :vimage1, :vimage2, :vimage3, :vimage4, :vimage5,
        :airconditioner, :reversecamera, :antilockbrakingsys,
        :brakeassist, :powersteering, :driverairbag, :pushstart,
        :powerwindow, :autodoor, :centrallocking, :crashcensor, :leatherseats
      )";
	  
		$query = $dbh->prepare($sql);
		$query->bindParam(':vehicletitle',$vehicletitle,PDO::PARAM_STR);
		$query->bindParam(':vehicletype',$vehicletype,PDO::PARAM_STR);
		$query->bindParam(':brand',$brand,PDO::PARAM_STR);
		$query->bindParam(':vehicleoverview',$vehicleoverview,PDO::PARAM_STR);
		$query->bindParam(':priceperday',$priceperday,PDO::PARAM_INT);
		$query->bindParam(':pricewithdriver',$pricewithdriver,PDO::PARAM_INT);
		$query->bindParam(':transmissiontype',$transmissiontype,PDO::PARAM_STR);
		$query->bindParam(':fueltype',$fueltype,PDO::PARAM_STR);
		$query->bindParam(':enginecapacity',$enginecapacity,PDO::PARAM_INT);
		$query->bindParam(':modelyear',$modelyear,PDO::PARAM_INT);
		$query->bindParam(':seatingcapacity',$seatingcapacity,PDO::PARAM_INT);
		$query->bindParam(':doorcapacity',$doorcapacity,PDO::PARAM_INT);
		$query->bindParam(':additional_days_price', $additional_days_price, PDO::PARAM_INT);
		$query->bindParam(':additional_days_price_driver', $additional_days_price_driver, PDO::PARAM_INT);
		$query->bindParam(':package_price_wedding', $package_price_wedding, PDO::PARAM_INT);
        $query->bindParam(':package_price_1000km', $package_price_1000km, PDO::PARAM_INT);
		$query->bindParam(':package_price_1month', $package_price_1month, PDO::PARAM_INT);
		$query->bindParam(':package_price_3months', $package_price_3months, PDO::PARAM_INT);
		$query->bindParam(':vimage1',$vimage1,PDO::PARAM_STR);
		$query->bindParam(':vimage2',$vimage2,PDO::PARAM_STR);
		$query->bindParam(':vimage3',$vimage3,PDO::PARAM_STR);
		$query->bindParam(':vimage4',$vimage4,PDO::PARAM_STR);
		$query->bindParam(':vimage5',$vimage5,PDO::PARAM_STR);
		$query->bindParam(':airconditioner',$airconditioner,PDO::PARAM_INT);
		$query->bindParam(':reversecamera',$reversecamera,PDO::PARAM_INT);
		$query->bindParam(':antilockbrakingsys',$antilockbrakingsys,PDO::PARAM_INT);
		$query->bindParam(':brakeassist',$brakeassist,PDO::PARAM_INT);
		$query->bindParam(':powersteering',$powersteering,PDO::PARAM_INT);
		$query->bindParam(':driverairbag',$driverairbag,PDO::PARAM_INT);
		$query->bindParam(':pushstart',$pushstart,PDO::PARAM_INT);
		$query->bindParam(':powerwindow',$powerwindow,PDO::PARAM_INT);
		$query->bindParam(':autodoor',$autodoor,PDO::PARAM_INT);
		$query->bindParam(':centrallocking',$centrallocking,PDO::PARAM_INT);
		$query->bindParam(':crashcensor',$crashcensor,PDO::PARAM_INT);
		$query->bindParam(':leatherseats',$leatherseats,PDO::PARAM_INT);
		
		$query->execute();
		$lastInsertId = $dbh->lastInsertId();
	  
		if($lastInsertId){
		  $msg="Vehicle posted successfully";
		} else {
		  $error="Something went wrong. Please try again";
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
    <title>Post Vehicle | Quick Rentals</title>
    
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
	<link rel="stylesheet" href="css/post-avehical.css">
    <link rel="icon" href="../assets/images/favicon-icon/favicon.svg">

</head>

<body>
    <?php include('includes/header.php');?>
    <div class="ts-main-content">
        <?php include('includes/leftbar.php');?>
        <div class="content-wrapper post-vehicle">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="page-title">Post A Vehicle</h2>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="panel panel-default">
                                    <div class="panel-heading">Vehicle Information</div>
                                    <?php if($error){?><div class="errorWrap"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                                    else if($msg){?><div class="succWrap"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>

                                    <div class="panel-body">
                                        <form method="post" class="form-horizontal" enctype="multipart/form-data">

                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">Vehicle Category<span style="color:red">*</span></label>
                                                <div class="col-sm-4">
                                                    <select class="form-control" name="vehicletype" required>
                                                        <option value="">Select Vehicle Category</option>
                                                        <option value="Car">Car</option>
                                                        <option value="Van">Van</option>
                                                        <option value="SUV">SUV</option>
                                                        <option value="Bus">Bus</option>
                                                    </select>
                                                </div>

                                                <label class="col-sm-2 control-label">Select Brand<span style="color:red">*</span></label>
                                                <div class="col-sm-4">
                                                    <select class="form-control" name="brandname" required>
                                                        <option value=""> Select Brand </option>
                                                        <?php $ret="select id,BrandName from brands";
                                                        $query= $dbh -> prepare($ret);
                                                        $query-> execute();
                                                        $results = $query -> fetchAll(PDO::FETCH_OBJ);
                                                        if($query -> rowCount() > 0)
                                                        {
                                                        foreach($results as $result)
                                                        {
                                                        ?>
                                                        <option value="<?php echo htmlentities($result->id);?>"><?php echo htmlentities($result->BrandName);?></option>
                                                        <?php }} ?>
                                                    </select>
                                                </div>
                                            </div>
                                                                            
                                            <div class="hr-dashed"></div>

                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">Vehicle Title<span style="color:red">*</span></label>
                                                <div class="col-sm-4">
                                                    <input type="text" name="vehicletitle" class="form-control" required>
                                                </div>

                                                <label class="col-sm-2 control-label">Model Year<span style="color:red">*</span></label>
                                                <div class="col-sm-4">
                                                    <input type="text" name="modelyear" class="form-control" required>
                                                </div>
                                            </div>

                                            <div class="hr-dashed"></div>

                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">Transmission Type<span style="color:red">*</span></label>
                                                <div class="col-sm-4">
                                                    <select class="form-control" name="transmissiontype" required>
                                                        <option value="">Select Transmission Type</option>
                                                        <option value="Automatic">Automatic</option>
                                                        <option value="Manual">Manual</option>
                                                        <option value="Tiptronic">Tiptronic</option>
                                                    </select>
                                                </div>

                                                <label class="col-sm-2 control-label">Fuel Type<span style="color:red">*</span></label>
                                                <div class="col-sm-4">
                                                    <select class="form-control" name="fueltype" required>
                                                        <option value="">Select Fuel Type</option>
                                                        <option value="Petrol">Petrol</option>
                                                        <option value="Diesel">Diesel</option>
                                                        <option value="Electric">Electric</option>
                                                        <option value="Hybrid">Hybrid</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="hr-dashed"></div>

                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">Engine Capacity<span style="color:red">*</span></label>
                                                <div class="col-sm-4">
                                                    <input type="text" name="enginecapacity" class="form-control" required>
                                                </div>

                                                <label class="col-sm-2 control-label">Seating Capacity<span style="color:red">*</span></label>
                                                <div class="col-sm-4">
                                                    <input type="text" name="seatingcapacity" class="form-control" required>
                                                </div>
                                            </div>

                                            <div class="hr-dashed"></div>

                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">Door Capacity<span style="color:red">*</span></label>
                                                <div class="col-sm-4">
                                                    <input type="text" name="doorcapacity" class="form-control" required>
                                                </div>
                                            </div>

                                            <div class="hr-dashed"></div>
                                            
                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">Vehicle Overview<span style="color:red">*</span></label>
                                                <div class="col-sm-10">
                                                    <textarea class="form-control" name="vehicalorcview" rows="3" required></textarea>
                                                </div>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">Self drive Price</label>
                                                <div class="col-sm-4">
                                                    <input type="number" name="priceperday" class="form-control">
                                                    <small class="text-muted">Base price for 100km/day</small>
                                                </div>

                                                <label class="col-sm-2 control-label">Additional 1km Price</label>
                                                <div class="col-sm-4">
                                                    <input type="number" name="additional_days_price" class="form-control">
                                                    <small class="text-muted">Price per extra 1km (Self Drive)</small>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">With driver Price</label>
                                                <div class="col-sm-4">
                                                    <input type="number" name="pricewithdriver" class="form-control">
                                                    <small class="text-muted">Base price for 100km/day</small>
                                                </div>

                                                <label class="col-sm-2 control-label">Additional 1km Price</label>
                                                <div class="col-sm-4">
                                                    <input type="number" name="additional_days_price_driver" class="form-control">
                                                    <small class="text-muted">Price per extra 1km (With Driver)</small>
                                                </div>
                                            </div>

                                            <!-- Package Section -->
                                            <div class="col-sm-12">
                                                <h4>Package Options</h4>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">Wedding Package Price</label>
                                                <div class="col-sm-4">
                                                    <input type="number" name="package_price_wedding" class="form-control">
                                                </div>

                                                <label class="col-sm-2 control-label">1000km Package Price</label>
                                                <div class="col-sm-4">
                                                    <input type="number" name="package_price_1000km" class="form-control">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">1 Month Package Price</label>
                                                <div class="col-sm-4">
                                                    <input type="number" name="package_price_1month" class="form-control">
                                                </div>

                                                <label class="col-sm-2 control-label">3 Months Package Price</label>
                                                <div class="col-sm-4">
                                                    <input type="number" name="package_price_3months" class="form-control">
                                                </div>
                                            </div>

                                            <div class="hr-dashed"></div>


                                            <div class="form-group">
                                                <div class="col-sm-12">
                                                    <h4><b>Upload Vehicle Images</b></h4>
                                                </div>
                                            </div>


                                            <div class="form-group">
                                                <div class="col-sm-4">
                                                    <div class="file-upload">
                                                        <label>Image 1 <span style="color:red">*</span></label>
                                                        <input type="file" name="img1" required>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="file-upload">
                                                        <label>Image 2 <span style="color:red">*</span></label>
                                                        <input type="file" name="img2" required>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="file-upload">
                                                        <label>Image 3 <span style="color:red">*</span></label>
                                                        <input type="file" name="img3" required>
                                                    </div>
                                                </div>
                                            </div>


                                            <div class="form-group">
                                                <div class="col-sm-4">
                                                    <div class="file-upload">
                                                        <label>Image 4 <span style="color:red">*</span></label>
                                                        <input type="file" name="img4" required>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="file-upload">
                                                        <label>Image 5</label>
                                                        <input type="file" name="img5">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="hr-dashed"></div>									
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                            

                        <div class="row">
                            <div class="col-md-12">
                                <div class="panel panel-default">
                                    <div class="panel-heading">Vehicle Features & Accessories</div>
                                    <div class="panel-body">
                                        <div class="form-group">
                                            <div class="col-sm-3">
                                                <div class="checkbox checkbox-inline">
                                                    <input type="checkbox" id="airconditioner" name="airconditioner" value="1">
                                                    <label for="airconditioner"> Air Conditioner </label>
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="checkbox checkbox-inline">
                                                    <input type="checkbox" id="reversecamera" name="reversecamera" value="1">
                                                    <label for="reversecamera"> Reverse Camera </label>
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="checkbox checkbox-inline">
                                                    <input type="checkbox" id="antilockbrakingsys" name="antilockbrakingsys" value="1">
                                                    <label for="antilockbrakingsys"> AntiLock Braking System </label>
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="checkbox checkbox-inline">
                                                    <input type="checkbox" id="brakeassist" name="brakeassist" value="1">
                                                    <label for="brakeassist"> Brake Assist </label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <div class="col-sm-3">
                                                <div class="checkbox checkbox-inline">
                                                    <input type="checkbox" id="powersteering" name="powersteering" value="1">
                                                    <label for="powersteering"> Power Steering </label>
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="checkbox checkbox-inline">
                                                    <input type="checkbox" id="driverairbag" name="driverairbag" value="1">
                                                    <label for="driverairbag">Dual Airbag</label>
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="checkbox checkbox-inline">
                                                    <input type="checkbox" id="pushstart" name="pushstart" value="1">
                                                    <label for="pushstart"> Push Start </label>
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="checkbox checkbox-inline">
                                                    <input type="checkbox" id="powerwindow" name="powerwindow" value="1">
                                                    <label for="powerwindow"> Power Windows </label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <div class="col-sm-3">
                                                <div class="checkbox checkbox-inline">
                                                    <input type="checkbox" id="autodoor" name="autodoor" value="1">
                                                    <label for="autodoor"> Auto Door </label>
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="checkbox checkbox-inline">
                                                    <input type="checkbox" id="centrallocking" name="centrallocking" value="1">
                                                    <label for="centrallocking">Central Locking</label>
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="checkbox checkbox-inline">
                                                    <input type="checkbox" id="crashcensor" name="crashcensor" value="1">
                                                    <label for="crashcensor"> Crash Sensor </label>
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="checkbox checkbox-inline">
                                                    <input type="checkbox" id="leatherseats" name="leatherseats" value="1">
                                                    <label for="leatherseats"> Leather Seats </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="col-sm-8 col-sm-offset-2 text-center">
                                                <button class="btn btn-primary" name="submit" type="submit">Post Vehicle</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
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