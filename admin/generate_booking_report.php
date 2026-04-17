<?php

include "../config/db.php";
require('../fpdf/fpdf.php');

$pdf = new FPDF();
$pdf->AddPage();

/* Title */

$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Tourism Booking Report',0,1,'C');

$pdf->Ln(5);

/* Table Header */

$pdf->SetFont('Arial','B',12);

$pdf->Cell(20,10,'ID',1);
$pdf->Cell(50,10,'User',1);
$pdf->Cell(50,10,'Tour',1);
$pdf->Cell(30,10,'Price',1);
$pdf->Cell(40,10,'Status',1);

$pdf->Ln();

/* Fetch Data */

$result = $conn->query("
SELECT b.booking_id, u.name, t.title, t.price, b.status
FROM bookings b
JOIN users u ON b.user_id = u.user_id
JOIN tours t ON b.tour_id = t.tour_id
");

/* Rows */

$pdf->SetFont('Arial','',11);

while($row = $result->fetch_assoc()){

$pdf->Cell(20,10,$row['booking_id'],1);
$pdf->Cell(50,10,$row['name'],1);
$pdf->Cell(50,10,$row['title'],1);
$pdf->Cell(30,10,$row['price'],1);
$pdf->Cell(40,10,$row['status'],1);

$pdf->Ln();

}

$pdf->Output();