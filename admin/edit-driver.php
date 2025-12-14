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
    $driver = $_POST['driver'];
    $rating = $_POST['rating'];
    $id = $_GET['id'];
    $updationDate = date('Y-m-d H:i:s');

    // Handle file upload
    $driver_img = '';
    if(isset($_FILES['driver_img']) && $_FILES['driver_img']['error'] == 0) {
        $target_dir = "img/driver_images/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_name = basename($_FILES['driver_img']['name']);
        $target_file = $target_dir . "driver_" . uniqid() . '_' . $file_name;
        
        // Move the uploaded file
        if(move_uploaded_file($_FILES['driver_img']['tmp_name'], $target_file)) {
            $driver_img = $target_file;
        }
    }

    // Prepare SQL update
    $sql = "UPDATE drivers SET DriverName = :driver, rating = :rating, UpdationDate = :updationDate";
    if(!empty($driver_img)) {
        $sql .= ", driver_img = :driver_img";
    }
    $sql .= " WHERE id = :id";
    
    $query = $dbh->prepare($sql);
    $query->bindParam(':driver', $driver, PDO::PARAM_STR);
    $query->bindParam(':rating', $rating, PDO::PARAM_STR);
    $query->bindParam(':updationDate', $updationDate, PDO::PARAM_STR);
    $query->bindParam(':id', $id, PDO::PARAM_STR);
    if(!empty($driver_img)) {
        $query->bindParam(':driver_img', $driver_img, PDO::PARAM_STR);
    }
    
    $query->execute();
    $msg = "Driver updated successfully";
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
    <title>Edit-Driver | Quick Rentals</title>

    <link rel="stylesheet" href="css/style.css">
	<link rel="stylesheet" href="css/edit-brand.css">
    <link rel="icon" href="../assets/images/favicon-icon/favicon.svg">
</head>

<body>
    <?php include('includes/header.php');?>
    <div class="ts-main-content">
        <?php include('includes/leftbar.php');?>
        <div class="content-wrapper">
            <div class="container-fluid edit-brand-wrapper">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="page-title">Edit Driver Name</h2>

                        <div class="row">
                            <div class="col-md-10">
                                <div class="panel panel-default">
                                    <div class="panel-heading">Driver Information</div>
                                    <div class="panel-body">
<form method="post" name="chngpwd" class="form-horizontal" enctype="multipart/form-data" onSubmit="return valid();">
    <?php if($error){?><div class="errorWrap"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
    else if($msg){?><div class="succWrap"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>

    <?php  
    $id=$_GET['id'];
    $ret="select * from drivers where id=:id";
    $query= $dbh -> prepare($ret);
    $query->bindParam(':id',$id, PDO::PARAM_STR);
    $query-> execute();
    $results = $query -> fetchAll(PDO::FETCH_OBJ);
    $cnt=1;
    if($query -> rowCount() > 0) {
        foreach($results as $result) {
    ?>

    <div class="form-group">
        <label class="col-sm-4 control-label">Driver Image</label>
        <div class="col-sm-8">
            <?php if($result->driver_img && file_exists($result->driver_img)): ?>
                <img src="<?php echo htmlentities($result->driver_img); ?>" class="driver-image-preview" style="max-width: 150px; margin-bottom: 15px;">
            <?php else: ?>
                <div class="no-image" style="background: #f0f0f0; width: 150px; height: 150px; display: flex; align-items: center; justify-content: center; margin-bottom: 15px;">
                    <i class="fas fa-user" style="font-size: 4rem; color: #777;"></i>
                </div>
            <?php endif; ?>
            <input type="file" class="form-control" name="driver_img" id="driver_img" accept="image/*">
            <small>Leave blank to keep existing image</small>
        </div>
    </div>
    <div class="hr-dashed"></div>

    <div class="form-group">
        <label class="col-sm-4 control-label">Driver Name</label>
        <div class="col-sm-8">
            <input type="text" class="form-control" value="<?php echo htmlentities($result->DriverName);?>" name="driver" id="driver" required>
        </div>
    </div>
    <div class="hr-dashed"></div>
    
    <div class="form-group">
        <label class="col-sm-4 control-label">Rating</label>
        <div class="col-sm-8">
            <input type="number" class="form-control" value="<?php echo htmlentities($result->rating);?>" name="rating" id="rating" min="0" max="5" step="0.1" required>
            <small>Enter a value between 0.0 and 5.0</small>
        </div>
    </div>
    <div class="hr-dashed"></div>
    
    <?php }} ?>
    
    <div class="form-group">
        <div class="col-sm-8 col-sm-offset-4">
            <button class="btn btn-primary" name="submit" type="submit">Update Driver</button>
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