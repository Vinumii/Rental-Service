<?php
session_start();
error_reporting(0);
include('includes/config.php');

// Define base URL
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https://" : "http://";
$base_url = $protocol . $_SERVER['HTTP_HOST'] . '/';

// MARK-ADMIN-READ FUNCTIONALITY
if(isset($_REQUEST['bid'])) {
    $bookingId = intval($_GET['bid']);
    
    // Update the admin_read status
    $sql = "UPDATE booking SET admin_read = 1 WHERE id = :bid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':bid', $bookingId, PDO::PARAM_INT);
    $query->execute();
    
    // Redirect to the booking page
    header("Location: manage-bookings.php");
    exit();
}

if(strlen($_SESSION['alogin'])==0) {    
    header('location:index.php');
} else {
    if(isset($_REQUEST['eid'])) {
        $eid = intval($_GET['eid']);
        $status = "2";
        $sql = "UPDATE booking SET Status=:status WHERE id=:eid";
        $query = $dbh->prepare($sql);
        $query->bindParam(':status', $status, PDO::PARAM_STR);
        $query->bindParam(':eid', $eid, PDO::PARAM_STR);
        $query->execute();

        $msg = "Booking Successfully Cancelled";
    }

    if(isset($_REQUEST['aeid'])) {
        $aeid = intval($_GET['aeid']);
        $status = 1;

        $sql = "UPDATE booking SET Status=:status WHERE id=:aeid";
        $query = $dbh->prepare($sql);
        $query->bindParam(':status', $status, PDO::PARAM_STR);
        $query->bindParam(':aeid', $aeid, PDO::PARAM_STR);
        $query->execute();

        $msg = "Booking Successfully Confirmed";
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
    <title>Manage-Bookings | Quick Rentals</title>

    <link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" href="../assets/images/favicon-icon/favicon.svg">
    <link rel="stylesheet" href="css/manage-bookings.css">

</head>
<body>
    <?php include('includes/header.php');?>

    <div class="ts-main-content">
        <?php include('includes/leftbar.php');?>
        <div class="content-wrapper manage-bookings">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="page-title">Manage Bookings</h2>

                        <!-- Zero Configuration Table -->
                        <div class="panel panel-default">
                            <div class="panel-heading">Bookings Info</div>
                            <div class="panel-body">
                                <table id="zctb" class="display table table-striped table-bordered table-hover" cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Vehicle</th>
                                            <th>From Date</th>
                                            <th>To Date</th>
                                            <th>Rental Type</th>
                                            <th>Total Price</th>
                                            <th>Message</th>
                                            <th>Documents</th>
                                            <th>Invoice</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php 
                                        $sql = "SELECT users.FullName, brands.BrandName, vehicles.VehiclesTitle, 
                                                booking.FromDate, booking.ToDate, booking.message, booking.VehicleId as vid, 
                                                booking.Status, booking.RentalType, booking.TotalPrice, booking.invoice_pdf, 
                                                booking.nic_front, booking.nic_back, booking.utility_bill, booking.id  
                                                FROM booking 
                                                JOIN vehicles ON vehicles.id = booking.VehicleId 
                                                JOIN users ON users.EmailId = booking.userEmail 
                                                JOIN brands ON vehicles.VehiclesBrand = brands.id 
                                                ORDER BY booking.id DESC"; // Newest first
                                        $query = $dbh->prepare($sql);
                                        $query->execute();
                                        $results = $query->fetchAll(PDO::FETCH_OBJ);
                                        $cnt = 1;
                                        if($query->rowCount() > 0) {
                                            foreach($results as $result) { ?>    
                                                <tr>
                                                    <td><?php echo htmlentities($cnt);?></td>
                                                    <td><?php echo htmlentities($result->FullName);?></td>
                                                    <td><a style="color: #3498db; font-weight: 600;">
                                                        <?php echo htmlentities($result->BrandName);?>, <?php echo htmlentities($result->VehiclesTitle);?>
                                                    </a></td>
                                                    <td><?php echo htmlentities($result->FromDate);?></td>
                                                    <td><?php echo htmlentities($result->ToDate);?></td>
                                                    <td><?php echo htmlentities(ucfirst($result->RentalType)); ?></td>
                                                    <td style="font-weight: 700; color: #27ae60;">Rs. <?php echo number_format($result->TotalPrice, 2); ?></td>
                                                    <td><?php echo htmlentities($result->message);?></td>
                                                    <td class="documents-column">
                                                        <?php if(!empty($result->nic_front)): ?>
                                                            <a href="<?php echo $base_url; ?>admin/uploads/documents/<?php echo htmlentities($result->nic_front); ?>" download>NIC Front</a>
                                                        <?php endif; ?>
                                                        <?php if(!empty($result->nic_back)): ?>
                                                            <a href="<?php echo $base_url; ?>admin/uploads/documents/<?php echo htmlentities($result->nic_back); ?>" download>NIC Back</a>
                                                        <?php endif; ?>
                                                        <?php if(!empty($result->utility_bill)): ?>
                                                            <a href="<?php echo $base_url; ?>admin/uploads/documents/<?php echo htmlentities($result->utility_bill); ?>" download>Utility Bill</a>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if(!empty($result->invoice_pdf)): ?>
                                                            <a class="invoice-link" href="<?php echo $base_url . htmlentities($result->invoice_pdf); ?>" download>Download</a>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="action-buttons">
                                                        <?php if($result->Status == 0): ?>
                                                            <a href="manage-bookings.php?aeid=<?php echo htmlentities($result->id);?>" 
                                                               onclick="return confirm('Do you really want to Confirm this booking')" 
                                                               class="btn btn-success btn-xs">Confirm</a>
                                                            <a href="manage-bookings.php?eid=<?php echo htmlentities($result->id);?>" 
                                                               onclick="return confirm('Do you really want to Cancel this Booking')" 
                                                               class="btn btn-danger btn-xs">Cancel</a>
                                                        <?php elseif($result->Status == 1): ?>
                                                            <span class="status-badge status-confirmed">Confirmed</span>
                                                        <?php else: ?>
                                                            <span class="status-badge status-cancelled">Cancelled</span>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php 
                                            $cnt++;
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