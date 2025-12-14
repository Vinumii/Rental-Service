<?php
session_start();
error_reporting(0);
include('includes/config.php');

if (strlen($_SESSION['alogin']) == 0) {
    header('location:index.php');
    exit();
}
?>

<!doctype html>
<html lang="en" class="no-js">
<head>
    <meta charset="UTF-8">
    <title>Contact-Us | Quick Rentals</title>
    
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/contact.css">
    <link rel="icon" href="../assets/images/favicon-icon/favicon.svg">

</head>
<body>
    <?php include('includes/header.php'); ?>
    <div class="ts-main-content">
        <?php include('includes/leftbar.php'); ?>

        <div class="content-wrapper contact-container">
            <h2 class="contact-page-title">Contact Us Submissions</h2>

            <div class="contact-panel">
                <div class="contact-panel-heading">Contact Queries</div>
                <div class="contact-panel-body">
                    <table class="contact-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Contact No</th>
                                <th>Message</th>
                                <th>Date Submitted</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT * FROM contact ORDER BY PostingDate DESC";
                            $query = $dbh->prepare($sql);
                            $query->execute();
                            $results = $query->fetchAll(PDO::FETCH_OBJ);
                            $cnt = 1;

                            if ($query->rowCount() > 0) {
                                foreach ($results as $row) {
                                    $statusClass = (strtotime($row->PostingDate) > strtotime('-1 day')) ? 'status-new' : 'status-read';
                                    $statusText = (strtotime($row->PostingDate) > strtotime('-1 day')) ? 'NEW' : 'READ';
                                    
                                    echo "<tr>
                                        <td>" . htmlentities($cnt) . "</td>
                                        <td>" . htmlentities($row->name) . "</td>
                                        <td>" . htmlentities($row->EmailId) . "</td>
                                        <td>" . htmlentities($row->ContactNumber) . "</td>
                                        <td class='message-cell'>" . nl2br(htmlentities($row->Message)) . "</td>
                                        <td>" . htmlentities($row->PostingDate) . "</td>
                                        <td><span class='status-badge $statusClass'>$statusText</span></td>
                                    </tr>";
                                    $cnt++;
                                }
                            } else {
                                echo "<tr><td colspan='7'>No contact queries found.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>