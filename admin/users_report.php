<?php

include "../config/db.php";
include "../includes/admin_auth.php";

require('../fpdf/fpdf.php');

$result = $conn->query("SELECT name,email FROM users WHERE role='user'");

$pdf = new FPDF();
$pdf->AddPage();

$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Users Report',0,1,'C');

$pdf->Ln(5);

$pdf->SetFont('Arial','B',12);

$pdf->Cell(90,10,'Name',1);
$pdf->Cell(90,10,'Email',1);

$pdf->Ln();

$pdf->SetFont('Arial','',11);

while($row = $result->fetch_assoc()){

$pdf->Cell(90,10,$row['name'],1);
$pdf->Cell(90,10,$row['email'],1);

$pdf->Ln();

}

$pdf->Output();