    <?php
    session_start();
    error_reporting(0);
    include('includes/config.php');
    if(strlen($_SESSION['alogin'])==0) {    
        header('location:index.php');
    } else {
        if(isset($_POST['update'])) {
            $vimage1=$_FILES["img2"]["name"];
            $id=intval($_GET['imgid']);
            move_uploaded_file($_FILES["img2"]["tmp_name"],"img/vehicleimages/".$_FILES["img2"]["name"]);
            $sql="update vehicles set Vimage2=:vimage1 where id=:id";
            $query = $dbh->prepare($sql);
            $query->bindParam(':vimage1',$vimage1,PDO::PARAM_STR);
            $query->bindParam(':id',$id,PDO::PARAM_STR);
            $query->execute();
            $msg="Image updated successfully";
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
    <title>Update-Image | Quick Rentals</title>
    
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
	<link rel="stylesheet" href="css/change-image.css">
    <link rel="icon" href="../assets/images/favicon-icon/favicon.svg">

</head>

<body>

    <?php include('includes/header.php');?>
    <div class="ts-main-content">
        <?php include('includes/leftbar.php');?>
        <div class="content-wrapper">
            <div class="container-fluid change-image-page">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="page-title">Update Vehicle Image</h2>
                        
                        <div class="row">
                            <div class="col-md-10 col-md-offset-1">
                                <div class="panel panel-default">
                                    <div class="panel-heading">Vehicle Image Details</div>
                                    <div class="panel-body">
                                        <form method="post" class="form-horizontal" enctype="multipart/form-data">
                                            <?php if($error){?><div class="errorWrap"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                                            else if($msg){?><div class="succWrap"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
                                            
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Current Vehicle Image</label>
                                                <?php 
                                                $id=intval($_GET['imgid']);
                                                $sql ="SELECT Vimage2 from vehicles where vehicles.id=:id";
                                                $query = $dbh -> prepare($sql);
                                                $query-> bindParam(':id', $id, PDO::PARAM_STR);
                                                $query->execute();
                                                $results=$query->fetchAll(PDO::FETCH_OBJ);
                                                $cnt=1;
                                                if($query->rowCount() > 0) {
                                                    foreach($results as $result) {	
                                                ?>
                                                <div class="col-sm-8">
                                                    <div class="current-image-container">
                                                        <span class="current-image-label">Current Image Preview</span>
                                                        <img src="img/vehicleimages/<?php echo htmlentities($result->Vimage2);?>" 
                                                             class="current-image" 
                                                             alt="Current Vehicle Image">
                                                    </div>
                                                </div>
                                                <?php }}?>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Upload New Image<span style="color:red">*</span></label>
                                                <div class="col-sm-8">
                                                    <div class="file-upload">
                                                        <div class="file-upload-icon">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#3498db" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                                <polyline points="17 8 12 3 7 8"></polyline>
                                                                <line x1="12" y1="3" x2="12" y2="15"></line>
                                                            </svg>
                                                        </div>
                                                        <span class="file-upload-label">Click to browse or drag & drop your image</span>
                                                        <span class="file-upload-text">Supports JPG, PNG formats (Max 5MB)</span>
                                                        <input type="file" name="img2" required>
                                                    </div>
                                                    <img id="imagePreview" class="image-preview" alt="Image preview">
                                                </div>
                                            </div>
                                            
                                            <div class="hr-dashed"></div>
                                            
                                            <div class="form-group btn-container">
                                                <button class="btn" name="update" type="submit">Update Image</button>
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
        document.querySelector('input[type="file"]').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('imagePreview');
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>
<?php } ?>