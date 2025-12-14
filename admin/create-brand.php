<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0) {    
    header('location:index.php');
} else {
    if(isset($_POST['submit'])) {
        $brand = $_POST['brand'];
        $sql = "INSERT INTO brands(BrandName) VALUES(:brand)";
        $query = $dbh->prepare($sql);
        $query->bindParam(':brand', $brand, PDO::PARAM_STR);
        $query->execute();
        $lastInsertId = $dbh->lastInsertId();
        if($lastInsertId) {
            $msg = "Brand Created successfully";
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
    <title>Create Brand | Quick Rentals</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/create-brand.css">
    <link rel="icon" href="../assets/images/favicon-icon/favicon.svg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>

<body>
    <?php include('includes/header.php');?>
    <div class="ts-main-content">
        <?php include('includes/leftbar.php');?>
        <div class="content-wrapper create-brand">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="page-title">Create Brand</h2>
                        <div class="row">
                            <div class="col-md-10">
                                <div class="panel">
                                    <div class="panel-heading">Create New Vehicle Brand</div>
                                    <div class="panel-body">
                                        <form method="post" name="chngpwd" class="brand-form">
                                            <?php if($error){ ?>
                                                <div class="errorWrap"><strong>ERROR</strong>: <?php echo htmlentities($error); ?> </div>
                                            <?php } else if($msg){ ?>
                                                <div class="succWrap"><strong>SUCCESS</strong>: <?php echo htmlentities($msg); ?> </div>
                                            <?php } ?>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Brand Name</label>
                                                <input type="text" class="form-input" name="brand" id="brand" required placeholder="Enter brand name">
                                            </div>
                                            
                                            <button class="submit-btn" name="submit" type="submit">
                                                <i class="fas fa-plus-circle"></i> Create Brand
                                            </button>
                                        </form>

                                        <div class="brands-table">
                                            <h3><i class="fas fa-car"></i> Existing Brands</h3>
                                            
                                            <div class="brand-table-container">
                                                <table class="brand-table">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Brand Name</th>
                                                            <th>Creation Date</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
                                                        $sql = "SELECT * FROM brands ORDER BY CreationDate DESC";
                                                        $query = $dbh->prepare($sql);
                                                        $query->execute();
                                                        $results = $query->fetchAll(PDO::FETCH_OBJ);
                                                        $cnt = 1;
                                                        if ($query->rowCount() > 0) {
                                                            foreach ($results as $result) {
                                                        ?>
                                                        <tr>
                                                            <td><?php echo htmlentities($cnt); ?></td>
                                                            <td><?php echo htmlentities($result->BrandName); ?></td>
                                                            <td><?php echo htmlentities($result->CreationDate); ?></td>
                                                        </tr>
                                                        <?php 
                                                                $cnt++;
                                                            }
                                                        } else {
                                                            echo '<tr><td colspan="3" class="no-brands">No brands found. Create your first brand above!</td></tr>';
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
    $('#brandTable').DataTable();
  });
</script>
</body>
</html>
<?php } ?>