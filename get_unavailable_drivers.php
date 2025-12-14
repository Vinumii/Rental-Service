<?php
include('includes/config.php');
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$from = $data['from'];
$to = $data['to'];

$sql = "SELECT DISTINCT driver_id FROM booking 
        WHERE driver_id > 0 
        AND Status IN (0,1) 
        AND STR_TO_DATE(FromDate, '%d/%m/%Y') <= :to 
        AND STR_TO_DATE(ToDate, '%d/%m/%Y') >= :from";

$query = $dbh->prepare($sql);
$query->bindParam(':from', $from);
$query->bindParam(':to', $to);
$query->execute();

$unavailableDrivers = [];
while ($row = $query->fetch(PDO::FETCH_ASSOC)) {
    $unavailableDrivers[] = (int)$row['driver_id'];
}

echo json_encode($unavailableDrivers);
?>