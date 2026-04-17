<?php

include "../config/db.php";
include "../includes/admin_auth.php";

require('../fpdf/fpdf.php');

/* Fetch Approved Bookings */

$result = $conn->query("
SELECT b.booking_id, u.name, t.title, t.price
FROM bookings b
JOIN users u ON b.user_id = u.user_id
JOIN tours t ON b.tour_id = t.tour_id
WHERE b.status='Approved'
ORDER BY b.booking_id DESC
");

/* Calculate Total Revenue */

$total = 0;

while($row = $result->fetch_assoc()){
    $total += $row['price'];
}

/* Run query again for PDF */

$result = $conn->query("
SELECT b.booking_id, u.name, t.title, t.price
FROM bookings b
JOIN users u ON b.user_id = u.user_id
JOIN tours t ON b.tour_id = t.tour_id
WHERE b.status='Approved'
ORDER BY b.booking_id DESC
");

/* Create PDF */

$pdf = new FPDF();
$pdf->AddPage();

$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Revenue Report',0,1,'C');

$pdf->Ln(5);

$pdf->SetFont('Arial','B',12);

$pdf->Cell(20,10,'ID',1);
$pdf->Cell(50,10,'User',1);
$pdf->Cell(70,10,'Tour',1);
$pdf->Cell(40,10,'Price',1);

$pdf->Ln();

/* Rows */

$pdf->SetFont('Arial','',11);

while($row = $result->fetch_assoc()){

$pdf->Cell(20,10,$row['booking_id'],1);
$pdf->Cell(50,10,$row['name'],1);
$pdf->Cell(70,10,$row['title'],1);
$pdf->Cell(40,10,"Rs ".$row['price'],1);

$pdf->Ln();

}

/* Total Revenue */

$pdf->Ln(5);

$pdf->SetFont('Arial','B',14);
$pdf->Cell(140,10,'Total Revenue',1);
$pdf->Cell(40,10,"Rs ".$total,1);

$pdf->Output();