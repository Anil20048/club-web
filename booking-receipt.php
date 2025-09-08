<?php
require('fpdf186/fpdf.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $payment_id      = $_POST['payment_id'];
  $name            = $_POST['name'];
  $mobile          = $_POST['mobile'];
  $email           = $_POST['email'];
  $booking_type    = $_POST['booking_type'];
  $booking_datetime= $_POST['booking_datetime'];
  $people_count    = $_POST['people_count'];
  $special_requests= $_POST['special_requests'];
  $amount          = $_POST['amount'];

  $pdf = new FPDF();
  $pdf->AddPage();


  $pdf->Image('fpdf186/logo.png', 10, 8, 30);


  $pdf->SetFont('Arial', '', 11);
  $pdf->SetTextColor(50,50,50);
  $pdf->SetXY(150, 10);
  $pdf->MultiCell(55, 6, " +91-9876543210\n support@midnightclub.com", 0, 'R');

 
  $pdf->SetFont('Arial', 'B', 18);
  $pdf->SetTextColor(0,0,0);
  $pdf->SetXY(35, 15);
  $pdf->Cell(110, 10, 'Midnight Club Booking Receipt', 0, 0, 'C');


  $pdf->SetDrawColor(50,50,50);
  $pdf->Line(10, 40, 200, 40);
  $pdf->Ln(30);


  $pdf->SetFont('Arial', 'B', 14);
  $pdf->Cell(0, 10, 'Booking Details:', 0, 1);


  $pdf->SetFont('Arial','',12);
  $pdf->SetTextColor(0,0,0);

  $pdf->Cell(60, 10, 'Payment ID:', 1, 0);
  $pdf->Cell(0, 10, $payment_id, 1, 1);

  $pdf->Cell(60, 10, 'Name:', 1, 0);
  $pdf->Cell(0, 10, $name, 1, 1);

  $pdf->Cell(60, 10, 'Mobile:', 1, 0);
  $pdf->Cell(0, 10, $mobile, 1, 1);

  $pdf->Cell(60, 10, 'Email:', 1, 0);
  $pdf->Cell(0, 10, $email, 1, 1);

  $pdf->Cell(60, 10, 'Booking Type:', 1, 0);
  $pdf->Cell(0, 10, $booking_type, 1, 1);

  $pdf->Cell(60, 10, 'Date & Time:', 1, 0);
  $pdf->Cell(0, 10, $booking_datetime, 1, 1);

  $pdf->Cell(60, 10, 'People Count:', 1, 0);
  $pdf->Cell(0, 10, $people_count, 1, 1);

  $pdf->Cell(60, 10, 'Special Requests:', 1, 0);
  $pdf->Cell(0, 10, ($special_requests ? $special_requests : 'N/A'), 1, 1);

  $pdf->Cell(60, 10, 'Amount Paid:', 1, 0);
  $pdf->Cell(0, 10, 'Rs.' . $amount, 1, 1);

  $pdf->Ln(10);


  $pdf->SetFont('Arial', 'I', 12);
  $pdf->SetTextColor(60,60,60);
  $pdf->MultiCell(0, 8, "Thank you for your booking with Midnight Club!\nWe look forward to seeing you");


  $pdf->SetY(-35);
  $pdf->SetDrawColor(50,50,50);
  $pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY()); 

  $pdf->SetFont('Arial','',10);
  $pdf->SetTextColor(80,80,80);


  $pdf->SetXY(10, $pdf->GetY()+5);
  $pdf->Cell(95, 8, 'Address: Midnight Club, Sector 21, New Delhi, India', 0, 0, 'L');


  $pdf->SetXY(105, $pdf->GetY());
  $pdf->Cell(95, 8, 'Generated on: ' . date('d-m-Y H:i:s'), 0, 0, 'R');


  $pdf->SetY(-22);
  $pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());



  $pdf->Output('D', 'Booking_Receipt_'.$payment_id.'.pdf');
  exit;
} else {
  echo "Invalid Request!";
}
?>
