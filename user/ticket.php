<?php

include "../config/db.php";
include "../includes/auth.php";

require('../fpdf/fpdf.php');

$booking_id = $_GET['id'];

$stmt = $conn->prepare("
SELECT b.booking_id, b.status, b.booking_date,
u.name, u.email,
t.title, t.location, t.price, t.duration
FROM bookings b
JOIN users u ON b.user_id = u.user_id
JOIN tours t ON b.tour_id = t.tour_id
WHERE b.booking_id = ?
");

$stmt->bind_param("i",$booking_id);
$stmt->execute();

$result = $stmt->get_result();
$data = $result->fetch_assoc();

/* Create PDF */

$pdf = new FPDF();
$pdf->AddPage();

/* Title */

$pdf->SetFont('Arial','B',18);
$pdf->Cell(0,10,'Tour Booking Ticket',0,1,'C');

$pdf->Ln(10);

/* User Details */

$pdf->SetFont('Arial','',12);

$pdf->Cell(50,10,'Booking ID:',0);
$pdf->Cell(100,10,$data['booking_id'],0,1);

$pdf->Cell(50,10,'Customer Name:',0);
$pdf->Cell(100,10,$data['name'],0,1);

$pdf->Cell(50,10,'Email:',0);
$pdf->Cell(100,10,$data['email'],0,1);

$pdf->Ln(5);

/* Tour Details */

$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'Tour Details',0,1);

$pdf->SetFont('Arial','',12);

$pdf->Cell(50,10,'Tour:',0);
$pdf->Cell(100,10,$data['title'],0,1);

$pdf->Cell(50,10,'Location:',0);
$pdf->Cell(100,10,$data['location'],0,1);

$pdf->Cell(50,10,'Duration:',0);
$pdf->Cell(100,10,$data['duration'],0,1);

$pdf->Cell(50,10,'Price:',0);
$pdf->Cell(100,10,"Rs ".$data['price'],0,1);

$pdf->Ln(5);

$pdf->Cell(50,10,'Booking Date:',0);
$pdf->Cell(100,10,$data['booking_date'],0,1);

$pdf->Cell(50,10,'Status:',0);
$pdf->Cell(100,10,$data['status'],0,1);

$pdf->Ln(15);

$pdf->Cell(0,10,'Thank you for booking with us!',0,1,'C');

$pdf->Output();