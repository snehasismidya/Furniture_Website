<?php
session_start();

require('fpdf/fpdf.php');
include "database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['order_id'])) {
    die("Invalid Order ID");
}

$order_id = intval($_GET['order_id']);
$user_id = $_SESSION['user_id'];

$sql = "
SELECT
o.*,
u.name,
u.email,
p.product_name,
p.price,
pay.payment_method,
pay.payment_status
FROM orders o

JOIN usertable u
ON o.user_id=u.id

JOIN products p
ON o.product_id=p.id

LEFT JOIN payments pay
ON o.id=pay.order_id

WHERE o.id='$order_id'
AND o.user_id='$user_id'
";

$result = mysqli_query($con,$sql);

if(mysqli_num_rows($result)==0){
    die("Invoice not found.");
}

$order=mysqli_fetch_assoc($result);

$pdf=new FPDF();

$pdf->AddPage();

$pdf->SetFont('Arial','B',20);

$pdf->Cell(190,10,'EXOS FURNITURE',0,1,'C');

$pdf->SetFont('Arial','',12);

$pdf->Cell(190,8,'Furniture Shopping Invoice',0,1,'C');

$pdf->Ln(5);

$pdf->Cell(190,0,'',1,1);

$pdf->Ln(8);

$pdf->SetFont('Arial','B',12);

$pdf->Cell(95,8,'Invoice No : #'.$order['id'],0,0);

$pdf->Cell(95,8,'Date : '.$order['order_date'],0,1,'R');

$pdf->Ln(5);

$pdf->Cell(190,0,'',1,1);

$pdf->Ln(8);

$pdf->SetFont('Arial','B',14);

$pdf->Cell(190,8,'Customer Details',0,1);

$pdf->SetFont('Arial','',12);

$pdf->Cell(190,8,'Name : '.$order['name'],0,1);

$pdf->Cell(190,8,'Email : '.$order['email'],0,1);

$pdf->Ln(5);

$pdf->Cell(190,0,'',1,1);

$pdf->Ln(8);

$pdf->SetFont('Arial','B',14);

$pdf->Cell(190,8,'Product Details',0,1);

$pdf->SetFont('Arial','',12);

$pdf->Cell(95,8,'Product',1);

$pdf->Cell(95,8,$order['product_name'],1,1);

$pdf->Cell(95,8,'Price',1);

$pdf->Cell(95,8,'Rs. '.$order['price'],1,1);

$pdf->Cell(95,8,'Quantity',1);

$pdf->Cell(95,8,$order['quantity'],1,1);

$pdf->Cell(95,8,'Total Amount',1);

$pdf->Cell(95,8,'Rs. '.$order['total_amount'],1,1);

$pdf->Ln(8);

$pdf->SetFont('Arial','B',14);

$pdf->Cell(190,8,'Payment Details',0,1);

$pdf->SetFont('Arial','',12);

$pdf->Cell(95,8,'Payment Method',1);

$pdf->Cell(95,8,$order['payment_method'],1,1);

$pdf->Cell(95,8,'Payment Status',1);

$pdf->Cell(95,8,$order['payment_status'],1,1);

$pdf->Ln(8);

$pdf->SetFont('Arial','B',14);

$pdf->Cell(190,8,'Delivery Address',0,1);

$pdf->SetFont('Arial','',12);

$pdf->MultiCell(190,8,

$order['address']."\n".
$order['city']."\n".
$order['state']."\n".
$order['country']." - ".$order['postal_code']

);

$pdf->Ln(8);

$pdf->Cell(190,0,'',1,1);

$pdf->Ln(10);

$pdf->SetFont('Arial','B',14);

$pdf->Cell(190,10,'Grand Total : Rs. '.$order['total_amount'],0,1,'R');

$pdf->Ln(15);

$pdf->SetFont('Arial','I',12);

$pdf->Cell(190,8,'Thank you for shopping with EXOS Furniture!',0,1,'C');

$pdf->Cell(190,8,'Visit Again!',0,1,'C');

$pdf->Output('I','Invoice_'.$order_id.'.pdf');
?>