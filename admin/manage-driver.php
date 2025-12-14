<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0) {    
    header('location:index.php');
} else {
    if(isset($_GET['del'])) {
        $id = $_GET['del'];
        $sql = "delete from drivers WHERE id=:id";
        $query = $dbh->prepare($sql);
        $query->bindParam(':id', $id, PDO::PARAM_STR);
        $query->execute();
        $msg = "Driver deleted successfully";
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
    <title>Manage Drivers | Quick Rentals</title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/manage-brands.css">
    <link rel="icon" href="../assets/images/favicon-icon/favicon.svg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <?php include('includes/header.php');?>

    <div class="ts-main-content">
        <?php include('includes/leftbar.php');?>
        <div class="content-wrapper manage-brands">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="page-title">Manage Drivers</h2>

                        <!-- Zero Configuration Table -->
                        <div class="panel panel-default">
                            <div class="panel-heading">Driver List</div>
                            <div class="panel-body">
                                <?php if($error){?><div class="errorWrap"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                                else if($msg){?><div class="succWrap"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
                                
                                <div class="table-responsive">
                                    <table id="zctb" class="display table table-striped table-bordered table-hover" cellspacing="0" width="100%">
                                        <thead>
                                            <tr class="table-header">
                                                <th>#</th>
                                                <th>Driver Image</th>
                                                <th>Driver Name</th>
                                                <th>Rating</th>
                                                <th>Creation Date</th>
                                                <th>Updation Date</th>
                                                <th class="action-header">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $sql = "SELECT * from drivers ORDER BY CreationDate DESC";
                                            $query = $dbh->prepare($sql);
                                            $query->execute();
                                            $results = $query->fetchAll(PDO::FETCH_OBJ);
                                            $cnt = 1;
                                            if($query->rowCount() > 0) {
                                                foreach($results as $result) {  
                                            ?>  
                                            <tr>
                                                <td><?php echo htmlentities($cnt);?></td>
                                                <td>
                                                    <?php if($result->driver_img && file_exists($result->driver_img)): ?>
                                                        <img src="<?php echo htmlentities($result->driver_img); ?>" class="driver-image" alt="Driver Image">
                                                    <?php else: ?>
                                                        <div class="no-image">
                                                            <i class="fas fa-user"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo htmlentities($result->DriverName);?></td>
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
                                                <td><?php echo htmlentities($result->CreationDate);?></td>
                                                <td><?php echo htmlentities($result->UpdationDate);?></td>
                                                <td class="action-buttons">
                                                    <a href="edit-driver.php?id=<?php echo $result->id;?>" class="edit-btn" title="Edit Driver">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                    <a href="manage-driver.php?del=<?php echo $result->id; ?>" 
                                                       onclick="return confirm('Do you want to delete this driver?');" 
                                                       class="delete-btn" 
                                                       title="Delete driver">
                                                        <i class="fa fa-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php 
                                            $cnt++;
                                            }} else { ?>
                                            <tr>
                                                <td colspan="7" class="text-center" style="padding: 30px;">
                                                    <div class="alert alert-info">
                                                        <i class="fas fa-info-circle"></i> No drivers found. 
                                                        <a href="add-driver.php" class="alert-link">Add your first driver</a> to get started.
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php } ?>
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
    
    <script>
        $(document).ready(function() {
            $('#zctb').DataTable({
                "pageLength": 10,
                "order": [[0, 'asc']],
                "language": {
                    "lengthMenu": "Show _MENU_ drivers per page",
                    "zeroRecords": "No drivers found",
                    "info": "Showing _START_ to _END_ of _TOTAL_ drivers",
                    "infoEmpty": "No drivers available",
                    "infoFiltered": "(filtered from _MAX_ total drivers)",
                    "search": "Search drivers:",
                    "paginate": {
                        "first": "First",
                        "last": "Last",
                        "next": "Next",
                        "previous": "Previous"
                    }
                }
            });
            
            // Auto-dismiss success/error messages after 5 seconds
            setTimeout(function() {
                $('.succWrap, .errorWrap').fadeOut('slow');
            }, 5000);
        });
    </script>
</body>
</html>
<?php } ?>