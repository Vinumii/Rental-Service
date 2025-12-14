<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
	{	
header('location:index.php');
}
else{ 

if(isset($_POST['submit']))
  {
$vehicletitle=$_POST['vehicletitle'];
$vehicletype = $_POST['vehicletype'];
$pricewithdriver = $_POST['pricewithdriver'];
$additional_days_price = $_POST['additional_days_price'];
$additional_days_price_driver = $_POST['additional_days_price_driver'];
$package_price_wedding = $_POST['package_price_wedding'];
$package_price_1000km = $_POST['package_price_1000km'];
$package_price_1month = $_POST['package_price_1month'];
$package_price_3months = $_POST['package_price_3months'];
$brand=$_POST['brandname'];
$vehicleoverview=$_POST['vehicalorcview'];
$priceperday=$_POST['priceperday'];
$transmissiontype=$_POST['transmissiontype'];
$fueltype=$_POST['fueltype'];
$enginecapacity=$_POST['enginecapacity'];
$modelyear=$_POST['modelyear'];
$seatingcapacity=$_POST['seatingcapacity'];
$doorcapacity=$_POST['doorcapacity'];
$airconditioner=$_POST['airconditioner'];
$reversecamera=$_POST['reversecamera'];
$antilockbrakingsys=$_POST['antilockbrakingsys'];
$brakeassist=$_POST['brakeassist'];
$powersteering=$_POST['powersteering'];
$driverairbag=$_POST['driverairbag'];
$pushstart=$_POST['pushstart'];
$powerwindow=$_POST['powerwindow'];
$autodoor=$_POST['autodoor'];
$centrallocking=$_POST['centrallocking'];
$crashcensor=$_POST['crashcensor'];
$leatherseats=$_POST['leatherseats'];
$id=intval($_GET['id']);

$sql="UPDATE vehicles SET 
  VehiclesTitle=:vehicletitle,
  VehicleType=:vehicletype,
  VehiclesBrand=:brand,
  VehiclesOverview=:vehicleoverview,
  PricePerDay=:priceperday,
  PriceWithDriver=:pricewithdriver,
  additional_days_price=:additional_days_price,
  additional_days_price_driver=:additional_days_price_driver,
  package_price_wedding=:package_price_wedding,
  package_price_1000km=:package_price_1000km,
  package_price_1month=:package_price_1month,
  package_price_3months=:package_price_3months,
  TransmissionType=:transmissiontype,
  FuelType=:fueltype,
  EngineCapacity=:enginecapacity,
  ModelYear=:modelyear,
  SeatingCapacity=:seatingcapacity,
  DoorCapacity=:doorcapacity,
  AirConditioner=:airconditioner,
  ReverseCamera=:reversecamera,
  AntiLockBrakingSystem=:antilockbrakingsys,
  BrakeAssist=:brakeassist,
  PowerSteering=:powersteering,
  DriverAirbag=:driverairbag,
  PushStart=:pushstart,
  PowerWindows=:powerwindow,
  AutoDoor=:autodoor,
  CentralLocking=:centrallocking,
  CrashSensor=:crashcensor,
  LeatherSeats=:leatherseats
  WHERE id=:id";

$query = $dbh->prepare($sql);
$query->bindParam(':vehicletitle',$vehicletitle,PDO::PARAM_STR);
$query->bindParam(':vehicletype',$vehicletype,PDO::PARAM_STR);
$query->bindParam(':pricewithdriver',$pricewithdriver,PDO::PARAM_INT);
$query->bindParam(':additional_days_price',$additional_days_price,PDO::PARAM_INT);
$query->bindParam(':additional_days_price_driver',$additional_days_price_driver,PDO::PARAM_INT);
$query->bindParam(':package_price_wedding', $package_price_wedding, PDO::PARAM_INT);
$query->bindParam(':package_price_1000km',$package_price_1000km,PDO::PARAM_INT);
$query->bindParam(':package_price_1month',$package_price_1month,PDO::PARAM_INT);
$query->bindParam(':package_price_3months',$package_price_3months,PDO::PARAM_INT);
$query->bindParam(':brand',$brand,PDO::PARAM_STR);
$query->bindParam(':vehicleoverview',$vehicleoverview,PDO::PARAM_STR);
$query->bindParam(':priceperday',$priceperday,PDO::PARAM_STR);
$query->bindParam(':transmissiontype',$transmissiontype,PDO::PARAM_STR);
$query->bindParam(':fueltype',$fueltype,PDO::PARAM_STR);
$query->bindParam(':enginecapacity',$enginecapacity,PDO::PARAM_INT);
$query->bindParam(':modelyear',$modelyear,PDO::PARAM_STR);
$query->bindParam(':seatingcapacity',$seatingcapacity,PDO::PARAM_STR);
$query->bindParam(':doorcapacity',$doorcapacity,PDO::PARAM_INT);
$query->bindParam(':airconditioner',$airconditioner,PDO::PARAM_STR);
$query->bindParam(':reversecamera',$reversecamera,PDO::PARAM_STR);
$query->bindParam(':antilockbrakingsys',$antilockbrakingsys,PDO::PARAM_STR);
$query->bindParam(':brakeassist',$brakeassist,PDO::PARAM_STR);
$query->bindParam(':powersteering',$powersteering,PDO::PARAM_STR);
$query->bindParam(':driverairbag',$driverairbag,PDO::PARAM_STR);
$query->bindParam(':pushstart',$pushstart,PDO::PARAM_STR);
$query->bindParam(':powerwindow',$powerwindow,PDO::PARAM_STR);
$query->bindParam(':autodoor',$autodoor,PDO::PARAM_STR);
$query->bindParam(':centrallocking',$centrallocking,PDO::PARAM_STR);
$query->bindParam(':crashcensor',$crashcensor,PDO::PARAM_STR);
$query->bindParam(':leatherseats',$leatherseats,PDO::PARAM_STR);
$query->bindParam(':id',$id,PDO::PARAM_STR);
$query->execute();

$msg="Data updated successfully";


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
    <title>Edit Vehicle Info | Quick Rentals</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" href="../assets/images/favicon-icon/favicon.svg">
    <link rel="stylesheet" href="css/edit-vehicle.css">
    
</head>

<body>
    <?php include('includes/header.php');?>
    <div class="ts-main-content">
        <?php include('includes/leftbar.php');?>
        <div class="content-wrapper">
            <div class="edit-vehicle-container">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="page-title">Edit Vehicle</h2>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="panel panel-default">
                                    <div class="panel-heading">Basic Info</div>
                                    <div class="panel-body">
                                        <?php if($msg){?><div class="succWrap"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php } ?>
                                        <?php 
                                        $id=intval($_GET['id']);
                                        $sql ="SELECT vehicles.*,brands.BrandName,brands.id as bid from vehicles join brands on brands.id=vehicles.VehiclesBrand where vehicles.id=:id";
                                        $query = $dbh -> prepare($sql);
                                        $query-> bindParam(':id', $id, PDO::PARAM_STR);
                                        $query->execute();
                                        $results=$query->fetchAll(PDO::FETCH_OBJ);
                                        $cnt=1;
                                        if($query->rowCount() > 0)
                                        {
                                        foreach($results as $result)
                                        {	?>

                                        <form method="post" class="form-horizontal" enctype="multipart/form-data">

                                            <div class="form-group">
                                                <div class="form-column">
                                                    <label class="control-label">Vehicle Category<span class="required-star"></span></label>
                                                    <select class="form-control" name="vehicletype">
                                                        <option value="<?php echo htmlentities($result->VehicleType); ?>"><?php echo htmlentities($result->VehicleType); ?></option>
                                                        <option value="Car">Car</option>
                                                        <option value="Van">Van</option>
                                                        <option value="SUV">SUV</option>
                                                        <option value="Bus">Bus</option>
                                                    </select>
                                                </div>

                                                <div class="form-column">
                                                    <label class="control-label">Select Brand<span class="required-star"></span></label>
                                                    <select class="form-control" name="brandname">
                                                        <option value="<?php echo htmlentities($result->bid);?>"><?php echo htmlentities($bdname=$result->BrandName); ?> </option>
                                                        <?php $ret="select id,BrandName from brands";
                                                        $query= $dbh -> prepare($ret);
                                                        $query-> execute();
                                                        $resultss = $query -> fetchAll(PDO::FETCH_OBJ);
                                                        if($query -> rowCount() > 0)
                                                        {
                                                        foreach($resultss as $results)
                                                        {
                                                        if($results->BrandName==$bdname)
                                                        {
                                                        continue;
                                                        } else{
                                                        ?>
                                                        <option value="<?php echo htmlentities($results->id);?>"><?php echo htmlentities($results->BrandName);?></option>
                                                        <?php }}} ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="hr-dashed"></div>

                                            <div class="form-group">
                                                <div class="form-column">
                                                    <label class="control-label">Vehicle Title<span class="required-star"></span></label>
                                                    <input type="text" name="vehicletitle" class="form-control" value="<?php echo htmlentities($result->VehiclesTitle)?>">
                                                </div>

                                                <div class="form-column">
                                                    <label class="control-label">Model Year<span class="required-star"></span></label>
                                                    <input type="text" name="modelyear" class="form-control" value="<?php echo htmlentities($result->ModelYear);?>">
                                                </div>
                                            </div>

                                            <div class="hr-dashed"></div>

                                            <div class="form-group">
                                                <div class="form-column">
                                                    <label class="control-label">Transmission Type<span class="required-star"></span></label>
                                                    <select class="form-control" name="transmissiontype">
                                                        <option value="<?php echo htmlentities($result->TransmissionType); ?>"><?php echo htmlentities($result->TransmissionType); ?></option>
                                                        <option value="Automatic">Automatic</option>
                                                        <option value="Manual">Manual</option>
                                                        <option value="Tiptronic">Tiptronic</option>
                                                    </select>
                                                </div>

                                                <div class="form-column">
                                                    <label class="control-label">Select Fuel Type<span class="required-star"></span></label>
                                                    <select class="form-control" name="fueltype">
                                                        <option value="Petrol" <?php if($result->FuelType == 'Petrol') echo 'selected'; ?>>Petrol</option>
                                                        <option value="Diesel" <?php if($result->FuelType == 'Diesel') echo 'selected'; ?>>Diesel</option>
                                                        <option value="Electric" <?php if($result->FuelType == 'Electric') echo 'selected'; ?>>Electric</option>
                                                        <option value="Hybrid" <?php if($result->FuelType == 'Hybrid') echo 'selected'; ?>>Hybrid</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="hr-dashed"></div>

                                            <div class="form-group">
                                                <div class="form-column">
                                                    <label class="control-label">Engine Capacity<span class="required-star"></span></label>
                                                    <input type="text" name="enginecapacity" class="form-control" value="<?php echo htmlentities($result->EngineCapacity);?>">
                                                </div>

                                                <div class="form-column">
                                                    <label class="control-label">Seating Capacity<span class="required-star"></span></label>
                                                    <input type="text" name="seatingcapacity" class="form-control" value="<?php echo htmlentities($result->SeatingCapacity);?>">
                                                </div>
                                            </div>
                                                                                        
                                            <div class="hr-dashed"></div>

                                            <div class="form-group">
                                                <div class="form-column">
                                                    <label class="control-label">Door Capacity<span class="required-star"></span></label>
                                                    <input type="text" name="doorcapacity" class="form-control" value="<?php echo htmlentities($result->DoorCapacity);?>">
                                                </div>
                                            </div>

                                            <div class="hr-dashed"></div>

                                            <div class="form-group">
                                                <label class="control-label">Vehicle Overview<span class="required-star"></span></label>
                                                <textarea class="form-control" name="vehicalorcview" rows="3"><?php echo htmlentities($result->VehiclesOverview);?></textarea>
                                            </div>

                                            <div class="form-group">
                                                <div class="form-column">
                                                    <label class="control-label">Self drive Price<span class="required-star"></span></label>
                                                    <input type="text" name="priceperday" class="form-control" value="<?php echo htmlentities($result->PricePerDay);?>">
                                                </div>

                                                <div class="form-column">
                                                    <label class="control-label">Additional 1km Price<span class="required-star"></span></label>
                                                    <input type="number" name="additional_days_price" class="form-control" value="<?php echo htmlentities($result->additional_days_price); ?>">
                                                    <small class="text-muted">Price per extra 1km (Self Drive)</small>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <div class="form-column">
                                                    <label class="control-label">With driver Price<span class="required-star"></span></label>
                                                    <input type="number" name="pricewithdriver" class="form-control" value="<?php echo htmlentities($result->PriceWithDriver); ?>">
                                                </div>

                                                <div class="form-column">
                                                    <label class="control-label">Additional 1km Price<span class="required-star"></span></label>
                                                    <input type="number" name="additional_days_price_driver" class="form-control" value="<?php echo htmlentities($result->additional_days_price_driver); ?>">
                                                    <small class="text-muted">Price per extra 1km (With Driver)</small>
                                                </div>

                                                
                                            </div>

                                            <h4>Package Options</h4>

                                            <div class="form-group">
                                                <div class="form-column">
                                                    <label class="control-label">Wedding Package Price</label>
                                                    <input type="number" name="package_price_wedding" class="form-control" value="<?php echo htmlentities($result->package_price_wedding); ?>">
                                                </div>

                                                <div class="form-column">
                                                    <label class="control-label">1000km Package Price</label>
                                                    <input type="number" name="package_price_1000km" class="form-control" value="<?php echo htmlentities($result->package_price_1000km); ?>">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <div class="form-column">
                                                    <label class="control-label">1 Month Package Price</label>
                                                    <input type="number" name="package_price_1month" class="form-control" value="<?php echo htmlentities($result->package_price_1month); ?>">
                                                </div>

                                                <div class="form-column">
                                                    <label class="control-label">3 Months Package Price</label>
                                                    <input type="number" name="package_price_3months" class="form-control" value="<?php echo htmlentities($result->package_price_3months); ?>">
                                                </div>
                                            </div>

                                            <div class="hr-dashed"></div>		

                                            <h4>Vehicle Images</h4>

                                            <div class="image-grid">
                                                <div class="image-container">
                                                    Image 1
                                                    <img src="img/vehicleimages/<?php echo htmlentities($result->Vimage1);?>" width="300" height="200">
                                                    <a href="changeimage1.php?imgid=<?php echo htmlentities($result->id)?>">Change Image 1</a>
                                                </div>
                                                <div class="image-container">
                                                    Image 2
                                                    <img src="img/vehicleimages/<?php echo htmlentities($result->Vimage2);?>" width="300" height="200">
                                                    <a href="changeimage2.php?imgid=<?php echo htmlentities($result->id)?>">Change Image 2</a>
                                                </div>
                                                <div class="image-container">
                                                    Image 3
                                                    <img src="img/vehicleimages/<?php echo htmlentities($result->Vimage3);?>" width="300" height="200">
                                                    <a href="changeimage3.php?imgid=<?php echo htmlentities($result->id)?>">Change Image 3</a>
                                                </div>
                                            </div>

                                            <div class="image-grid">
                                                <div class="image-container">
                                                    Image 4
                                                    <img src="img/vehicleimages/<?php echo htmlentities($result->Vimage4);?>" width="300" height="200">
                                                    <a href="changeimage4.php?imgid=<?php echo htmlentities($result->id)?>">Change Image 4</a>
                                                </div>
                                                <div class="image-container">
                                                    Image 5
                                                    <?php if($result->Vimage5=="")
                                                    {
                                                    echo htmlentities("File not available");
                                                    } else {?>
                                                    <img src="img/vehicleimages/<?php echo htmlentities($result->Vimage5);?>" width="300" height="200">
                                                    <a href="changeimage5.php?imgid=<?php echo htmlentities($result->id)?>">Change Image 5</a>
                                                    <?php } ?>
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
                                        <div class="checkbox-grid">
                                            <div class="checkbox-item">
                                                <?php if($result->AirConditioner==1)
                                                {?>
                                                <input type="checkbox" id="airconditioner" name="airconditioner" checked value="1">
                                                <label for="airconditioner"> Air Conditioner </label>
                                                <?php } else { ?>
                                                <input type="checkbox" id="airconditioner" name="airconditioner" value="1">
                                                <label for="airconditioner"> Air Conditioner </label>
                                                <?php } ?>
                                            </div>
                                            <div class="checkbox-item">
                                                <?php if($result->ReverseCamera==1)
                                                {?>
                                                <input type="checkbox" id="reversecamera" name="reversecamera" checked value="1">
                                                <label for="reversecamera"> Reverse Camera </label>
                                                <?php } else {?>
                                                <input type="checkbox" id="reversecamera" name="reversecamera" value="1">
                                                <label for="reversecamera"> Reverse Camera </label>
                                                <?php }?>
                                            </div>
                                            <div class="checkbox-item">
                                                <?php if($result->AntiLockBrakingSystem==1)
                                                {?>
                                                <input type="checkbox" id="antilockbrakingsys" name="antilockbrakingsys" checked value="1">
                                                <label for="antilockbrakingsys"> AntiLock Braking System </label>
                                                <?php } else {?>
                                                <input type="checkbox" id="antilockbrakingsys" name="antilockbrakingsys" value="1">
                                                <label for="antilockbrakingsys"> AntiLock Braking System </label>
                                                <?php } ?>
                                            </div>
                                            <div class="checkbox-item">
                                                <?php if($result->BrakeAssist==1)
                                                {
                                                    ?>
                                                <input type="checkbox" id="brakeassist" name="brakeassist" checked value="1">
                                                <label for="brakeassist"> Brake Assist </label>
                                                <?php } else {?>
                                                <input type="checkbox" id="brakeassist" name="brakeassist" value="1">
                                                <label for="brakeassist"> Brake Assist </label>
                                                <?php } ?>
                                            </div>
                                            <div class="checkbox-item">
                                                <?php if($result->PowerSteering==1)
                                                {
                                                    ?>
                                                <input type="checkbox" id="powersteering" name="powersteering" checked value="1">
                                                <label for="powersteering"> Power Steering </label>
                                                <?php } else {?>
                                                <input type="checkbox" id="powersteering" name="powersteering" value="1">
                                                <label for="powersteering"> Power Steering </label>
                                                <?php } ?>
                                            </div>
                                            <div class="checkbox-item">
                                                <?php if($result->DriverAirbag==1)
                                                {
                                                ?>
                                                <input type="checkbox" id="driverairbag" name="driverairbag" checked value="1">
                                                <label for="driverairbag">Driver Airbag</label>
                                                <?php } else { ?>
                                                <input type="checkbox" id="driverairbag" name="driverairbag" value="1">
                                                <label for="driverairbag">Driver Airbag</label>
                                                <?php } ?>
                                            </div>
                                            <div class="checkbox-item">
                                                <?php if($result->PushStart==1)
                                                {
                                                ?>
                                                <input type="checkbox" id="pushstart" name="pushstart" checked value="1">
                                                <label for="pushstart"> Push Start </label>
                                                <?php } else { ?>
                                                <input type="checkbox" id="pushstart" name="pushstart" value="1">
                                                <label for="pushstart"> Push Start </label>
                                                <?php } ?>
                                            </div>
                                            <div class="checkbox-item">
                                                <?php if($result->PowerWindows==1)
                                                {
                                                ?>
                                                <input type="checkbox" id="powerwindow" name="powerwindow" checked value="1">
                                                <label for="powerwindow"> Power Windows </label>
                                                <?php } else { ?>
                                                <input type="checkbox" id="powerwindow" name="powerwindow" value="1">
                                                <label for="powerwindow"> Power Windows </label>
                                                <?php } ?>
                                            </div>
                                            <div class="checkbox-item">
                                                <?php if($result->AutoDoor==1)
                                                {
                                                ?>
                                                <input type="checkbox" id="autodoor" name="autodoor" checked value="1">
                                                <label for="autodoor"> Auto Door </label>
                                                <?php } else {?>
                                                <input type="checkbox" id="autodoor" name="autodoor" value="1">
                                                <label for="autodoor"> Auto Door </label>
                                                <?php } ?>
                                            </div>
                                            <div class="checkbox-item">
                                                <?php if($result->CentralLocking==1)
                                                {
                                                ?>
                                                <input type="checkbox" id="centrallocking" name="centrallocking" checked value="1">
                                                <label for="centrallocking">Central Locking</label>
                                                <?php } else { ?>
                                                <input type="checkbox" id="centrallocking" name="centrallocking" value="1">
                                                <label for="centrallocking">Central Locking</label>
                                                <?php } ?>
                                            </div>
                                            <div class="checkbox-item">
                                                <?php if($result->CrashSensor==1)
                                                {
                                                ?>
                                                <input type="checkbox" id="crashcensor" name="crashcensor" checked value="1">
                                                <label for="crashcensor"> Crash Sensor </label>
                                                <?php } else {?>
                                                <input type="checkbox" id="crashcensor" name="crashcensor" value="1">
                                                <label for="crashcensor"> Crash Sensor </label>
                                                <?php } ?>
                                            </div>
                                            <div class="checkbox-item">
                                                <?php if($result->LeatherSeats==1)
                                                {
                                                ?>
                                                <input type="checkbox" id="leatherseats" name="leatherseats" checked value="1">
                                                <label for="leatherseats"> Leather Seats </label>
                                                <?php } else { ?>
                                                <input type="checkbox" id="leatherseats" name="leatherseats" value="1">
                                                <label for="leatherseats"> Leather Seats </label>
                                                <?php } ?>
                                            </div>
                                        </div>

                                        <?php }} ?>

                                        <div class="form-group">
                                            <button class="btn" name="submit" type="submit">Save changes</button>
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