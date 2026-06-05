<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/fpdf.php';

requireLogin();

$order_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$order_id, $user_id]);
$order = $stmt->fetch();

if (!$order) exit('Unauthorized');

$stmt = $pdo->prepare("
    SELECT oi.*, p.name
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
");
$stmt->execute([$order_id]);
$items = $stmt->fetchAll();

$pdf = new FPDF();
define('FPDF_FONTPATH', '../includes/font/');
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 20);
$pdf->Cell(0, 10, 'NexaMart Invoice', 0, 1, 'C');
$pdf->Ln(10);

$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, 'Order ID: #' . $order_id, 0, 1);
$pdf->Cell(0, 10, 'Date: ' . $order['created_at'], 0, 1);
$pdf->Cell(0, 10, 'Customer ID: ' . $user_id, 0, 1);
$pdf->Ln(10);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(100, 10, 'Product', 1);
$pdf->Cell(30, 10, 'Qty', 1);
$pdf->Cell(60, 10, 'Price', 1);
$pdf->Ln();

$pdf->SetFont('Arial', '', 12);
foreach ($items as $item) {
    $pdf->Cell(100, 10, $item['name'], 1);
    $pdf->Cell(30, 10, $item['quantity'], 1);
    $pdf->Cell(60, 10, '$' . number_format($item['price'] * $item['quantity'], 2), 1);
    $pdf->Ln();
}

$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(130, 10, 'Total Amount', 0);
$pdf->Cell(60, 10, '$' . number_format($order['final_amount'], 2), 0, 1);

$pdf->Output('D', 'NexaMart_Invoice_' . $order_id . '.pdf');
?>
