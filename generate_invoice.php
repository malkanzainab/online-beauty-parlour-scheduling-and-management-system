<?php
require_once 'dompdf/autoload.inc.php'; // Ensure you have Dompdf downloaded in this folder
use Dompdf\Dompdf;
include 'config.php';

if (isset($_GET['id'])) {
    $order_id = intval($_GET['id']);
    
    // Fetch Order Data
    $sql = "SELECT * FROM orders WHERE id = $order_id";
    $result = $conn->query($sql);
    $order = $result->fetch_assoc();

    if (!$order) { die("Order not found."); }

    // Create HTML for PDF
    $html = '
    <div style="font-family: sans-serif; padding: 20px;">
        <h1 style="text-align: center; color: #d63384;">BLUSH & BLOOM</h1>
        <h2 style="border-bottom: 1px solid #eee; padding-bottom: 10px;">INVOICE #'.$order['id'].'</h2>
        
        <div style="margin-bottom: 30px;">
            <p><strong>Date:</strong> '.date('M d, Y', strtotime($order['order_date'])).'</p>
            <p><strong>Customer:</strong> '.$order['customer_name'].'</p>
            <p><strong>Email:</strong> '.$order['email'].'</p>
        </div>

        <div style="background: #f9f9f9; padding: 20px; border-radius: 8px;">
            <h3>Shipping Address</h3>
            <p>'.$order['address'].'<br>'.$order['city'].' - '.$order['pincode'].'</p>
        </div>

        <div style="margin-top: 30px; text-align: right;">
            <p><strong>Payment Method:</strong> '.$order['payment_method'].'</p>
            <h2 style="color: #d63384;">Total: ₹'.number_format($order['total_price'], 0).'</h2>
        </div>
        
        <footer style="margin-top: 50px; text-align: center; font-size: 12px; color: #888;">
            Thank you for shopping with Blush & Bloom!
        </footer>
    </div>';

    // Initialize Dompdf
    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    // Output the generated PDF to Browser
    $dompdf->stream("Blush_Bloom_Order_".$order_id.".pdf", array("Attachment" => 1));
}
?>