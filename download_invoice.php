<?php
session_start();
include('includes/config.php');

// First get booking details
$booking_id = intval($_GET['booking_id']);

$sql = "SELECT b.*, u.FullName, u.ContactNo, u.EmailId, u.Address, 
               v.VehiclesTitle, v.PricePerDay, v.PriceWithDriver,
               v.additional_days_price, v.additional_days_price_driver,
               v.package_price_wedding, v.package_price_1000km, 
               v.package_price_1month, v.package_price_3months
        FROM booking b
        JOIN users u ON b.userEmail = u.EmailId
        JOIN vehicles v ON b.VehicleId = v.id
        WHERE b.id = :booking_id";
        
$query = $dbh->prepare($sql);
$query->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
$query->execute();
$booking = $query->fetch(PDO::FETCH_OBJ);

if (!$booking) die("Booking not found.");

// Verify authorization
if ($_SESSION['login'] != $booking->userEmail) die("Unauthorized access.");

require('assets/fpdf/fpdf.php');

// Calculate package details
$packageDetails = [
    'rent' => ['name' => 'Self Drive', 'price' => $booking->PricePerDay, 'mileage' => '100km/day', 'additional' => $booking->additional_days_price],
    'hire' => ['name' => 'With Driver', 'price' => $booking->PriceWithDriver, 'mileage' => '100km/day', 'additional' => $booking->additional_days_price_driver],
    'wedding' => ['name' => 'Wedding Package', 'price' => $booking->package_price_wedding, 'mileage' => '100km/day', 'additional' => $booking->additional_days_price_driver],
    '1000km' => ['name' => '1000km Package', 'price' => $booking->package_price_1000km, 'mileage' => '1000km total', 'additional' => $booking->additional_days_price],
    '1month' => ['name' => '1 Month Package', 'price' => $booking->package_price_1month, 'mileage' => 'Unlimited', 'additional' => 0],
    '3month' => ['name' => '3 Month Package', 'price' => $booking->package_price_3months, 'mileage' => 'Unlimited', 'additional' => 0]
];

$selectedPackage = $packageDetails[$booking->RentalType] ?? 
                   ['name' => 'Unknown', 'price' => 0, 'mileage' => '-', 'additional' => 0];

// Create PDF
$pdf = new FPDF();
$pdf->AddPage();

// Header
$pdf->Image('assets/images/logo.png', 10, 10, 50);
$pdf->SetFont('Arial','B',18);
$pdf->Cell(0,10,'Car Rental Port',0,1,'R');
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,10,'Invoice #'.$booking_id,0,1,'R');
$pdf->Ln(20);

// Customer Details
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'Customer Details',0,1);
$pdf->SetFont('Arial','',12);
$pdf->Cell(50,10,'Name:',0,0); $pdf->Cell(0,10,$booking->FullName,0,1);
$pdf->Cell(50,10,'Contact:',0,0); $pdf->Cell(0,10,$booking->ContactNo,0,1);
$pdf->Cell(50,10,'Email:',0,0); $pdf->Cell(0,10,$booking->EmailId,0,1);
$pdf->Cell(50,10,'Address:',0,0); $pdf->Cell(0,10,$booking->Address,0,1);
$pdf->Ln(15);

// Booking Details
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'Booking Details',0,1);
$pdf->SetFont('Arial','',12);

$pdf->Cell(50,10,'Vehicle:',0,0); $pdf->Cell(0,10,$booking->VehiclesTitle,0,1);
$pdf->Cell(50,10,'Package:',0,0); $pdf->Cell(0,10,$selectedPackage['name'],0,1);
// Add Driver if name exists
if (!empty(trim($booking->driver_name))) {
    $pdf->Cell(50,10,'Driver:',0,0); 
    $pdf->Cell(0,10,trim($booking->driver_name),0,1);
}
$pdf->Cell(50,10,'Daily Mileage:',0,0); $pdf->Cell(0,10,$selectedPackage['mileage'],0,1);
$pdf->Cell(50,10,'Additional 1km cost:',0,0); 
$pdf->Cell(0,10,$selectedPackage['additional'] ? 'LKR '.$selectedPackage['additional'].'/extra 1km' : 'None',0,1);

$pdf->Cell(50,10,'Pickup Date:',0,0); $pdf->Cell(0,10,$booking->FromDate,0,1);
$pdf->Cell(50,10,'Drop-off Date:',0,0); $pdf->Cell(0,10,$booking->ToDate,0,1);
$pdf->Cell(50,10,'Pickup Time:',0,0); $pdf->Cell(0,10,$booking->PickupTime,0,1);
$pdf->Cell(50,10,'Pickup Outlet:',0,0); $pdf->Cell(0,10,$booking->PickupOutlet,0,1);
$pdf->Ln(15);

// Payment Summary
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'Payment Summary',0,1);
$pdf->SetFont('Arial','',12);

// Calculate days
$fromDate = DateTime::createFromFormat('d/m/Y', $booking->FromDate);
$toDate = DateTime::createFromFormat('d/m/Y', $booking->ToDate);
$days = $toDate->diff($fromDate)->days;

// Display details based on package type
if (in_array($booking->RentalType, ['rent', 'hire', 'wedding'])) {
    $dailyRate = $selectedPackage['price'];
    $totalPrice = $dailyRate * $days;
    
    $pdf->Cell(140,10,'Days:',0,0); $pdf->Cell(50,10,$days,0,1,'R');
    $pdf->Cell(140,10,'Daily Rate:',0,0); $pdf->Cell(50,10,'LKR '.number_format($dailyRate, 2),0,1,'R');
    $pdf->Cell(140,10,'Total Amount:',0,0); $pdf->Cell(50,10,'LKR '.number_format($totalPrice, 2),0,1,'R');
} else {
    $pdf->Cell(140,10,'Package Price:',0,0); $pdf->Cell(50,10,'LKR '.number_format($selectedPackage['price'], 2),0,1,'R');
}

$pdfPath = 'admin/uploads/invoices/invoice_' . $booking_id . '.pdf';
$pdf->Output('F', $pdfPath); // Save file to server
$pdf->Output('D', 'invoice_' . $booking_id . '.pdf'); // Trigger download

exit;