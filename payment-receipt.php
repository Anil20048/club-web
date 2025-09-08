<?php
require('fpdf186/fpdf.php');
require('config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $payment_id = $_POST['payment_id'] ?? '';
    $name       = $_POST['name'] ?? '';
    $phone      = $_POST['phone'] ?? '';
    $email      = $_POST['email'] ?? '';
    $plan       = $_POST['plan'] ?? '';
    $amount     = $_POST['amount'] ?? '';

   
if ((!$name || !$phone) && !empty($email)) {
    $stmt = $conn->prepare("SELECT fullname, phone FROM `club-user` WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->bind_result($db_name, $db_phone);
    if ($stmt->fetch()) {
        if (empty($name))  $name = $db_name;
        if (empty($phone)) $phone = $db_phone;
    }
    $stmt->close();
}


   
    $pdf = new FPDF();
    $pdf->AddPage();

    $pdf->Image('fpdf186/logo.png', 10, 8, 30);

    $pdf->SetFont('Arial', '', 11);
    $pdf->SetTextColor(50, 50, 50);
    $pdf->SetXY(150, 10);
    $pdf->MultiCell(50, 6, " +91-9876543210\nsupport@midnightclub.com", 0, 'R');

    $pdf->SetFont('Arial', 'B', 18);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetXY(40, 15);
    $pdf->Cell(110, 10, 'Midnight Club Membership Receipt', 0, 0, 'C');

    $pdf->SetDrawColor(50, 50, 50);
    $pdf->Line(10, 40, 200, 40);
    $pdf->Ln(30);

    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell(0, 10, 'Receipt Details:', 0, 1);

    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(50, 10, 'Payment ID:', 1, 0);
    $pdf->Cell(0, 10, $payment_id, 1, 1);

    $pdf->Cell(50, 10, 'Name:', 1, 0);
    $pdf->Cell(0, 10, $name, 1, 1);

    $pdf->Cell(50, 10, 'Phone:', 1, 0);
    $pdf->Cell(0, 10, $phone, 1, 1);

    $pdf->Cell(50, 10, 'Email:', 1, 0);
    $pdf->Cell(0, 10, $email, 1, 1);

    $pdf->Cell(50, 10, 'Membership Plan:', 1, 0);
    $pdf->Cell(0, 10, $plan, 1, 1);

    $pdf->Cell(50, 10, 'Amount Paid:', 1, 0);
    $pdf->Cell(0, 10, 'Rs. ' . $amount, 1, 1);

    $pdf->Ln(10);

    $pdf->SetFont('Arial', 'I', 12);
    $pdf->SetTextColor(60, 60, 60);
    $pdf->MultiCell(0, 8, "Thank you for joining the Midnight Club!\nWe hope you enjoy all the exclusive benefits and events.");

    $pdf->SetY(-35);
    $pdf->SetDrawColor(50, 50, 50);
    $pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());

    $pdf->SetFont('Arial', '', 10);
    $pdf->SetTextColor(80, 80, 80);

    $pdf->SetY(-30);
    $pdf->SetXY(10, $pdf->GetY());
    $pdf->Cell(95, 8, 'Address: Midnight Club, Sector 21, New Delhi, India', 0, 0, 'L');
    $pdf->SetXY(105, $pdf->GetY());
    $pdf->Cell(95, 8, 'Generated on: ' . date('d-m-Y H:i:s'), 0, 0, 'R');

    $pdf->SetY(-22);
    $pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());

    $pdf->Output('D', 'Membership_Receipt_' . $payment_id . '.pdf');
    exit;
} else {
    echo "Invalid Request!";
}
?>
