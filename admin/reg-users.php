<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0) {    
    header('location:index.php');
} else {
    // Handle block/unblock actions
    if(isset($_GET['block'])) {
        $id = $_GET['block'];
        $sql = "UPDATE users SET is_blocked = 1 WHERE id = :id";
        $query = $dbh->prepare($sql);
        $query->bindParam(':id', $id, PDO::PARAM_INT);
        $query->execute();
        $msg = "User blocked successfully";
    }

    if(isset($_GET['unblock'])) {
        $id = $_GET['unblock'];
        $sql = "UPDATE users SET is_blocked = 0 WHERE id = :id";
        $query = $dbh->prepare($sql);
        $query->bindParam(':id', $id, PDO::PARAM_INT);
        $query->execute();
        $msg = "User unblocked successfully";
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
    <title>Manage-Users | Quick Rentals</title>

    <link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
	<link rel="stylesheet" href="css/reg-users.css">
    <link rel="icon" href="../assets/images/favicon-icon/favicon.svg">
</head>

<body>
    <?php include('includes/header.php');?>

    <div class="ts-main-content">
        <?php include('includes/leftbar.php');?>
    <div class="content-wrapper reg-users-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <h2 class="page-title">Registered Users</h2>
                    <div class="panel panel-default">
                        <div class="panel-heading">Registered Users List</div>
                        <div class="panel-body">
                            <?php if($error){?><div class="errorWrap"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                            else if($msg){?><div class="succWrap"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
                            <table id="zctb" class="display table table-striped table-bordered table-hover" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Contact no</th>
                                        <th>DOB</th>
                                        <th>Address</th>
                                        <th>City</th>
                                        <th>Country</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                        <th>Reg Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $sql = "SELECT * FROM users";
                                    $query = $dbh->prepare($sql);
                                    $query->execute();
                                    $results = $query->fetchAll(PDO::FETCH_OBJ);
                                    $cnt = 1;
                                    if($query->rowCount() > 0) {
                                        foreach($results as $result) { 
                                    ?>  
                                    <tr>
                                        <td><?php echo htmlentities($cnt);?></td>
                                        <td><?php echo htmlentities($result->FullName);?></td>
                                        <td class="email-cell"><?php echo htmlentities($result->EmailId);?></td>
                                        <td><?php echo htmlentities($result->ContactNo);?></td>
                                        <td><?php echo htmlentities($result->dob);?></td>
                                        <td><?php echo htmlentities($result->Address);?></td>
                                        <td><?php echo htmlentities($result->City);?></td>
                                        <td><?php echo htmlentities($result->Country);?></td>
                                        <td>
                                            <span class="status-badge <?php echo ($result->is_blocked == 1) ? 'status-blocked' : 'status-active'; ?>">
                                                <?php echo ($result->is_blocked == 1) ? 'Blocked' : 'Active'; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if($result->is_blocked == 1) { ?>
                                                <a href="reg-users.php?unblock=<?php echo $result->id; ?>" class="action-btn unblock-btn">Unblock</a>
                                            <?php } else { ?>
                                                <a href="reg-users.php?block=<?php echo $result->id; ?>" class="action-btn block-btn">Block</a>
                                            <?php } ?>
                                        </td>
                                        <td><?php echo htmlentities($result->RegDate);?></td>
                                    </tr>
                                    <?php 
                                            $cnt++;
                                        } 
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