<?php
require '../config.php';
require '../includes/admin_auth.php';

$orderId = isset($_POST['order_id']) ? (int) $_POST['order_id'] : 0;
$status  = $_POST['status'] ?? '';

$allowed = ['Pending','Confirmed','Preparing','Out for Delivery','Delivered','Cancelled'];

if ($orderId > 0 && in_array($status, $allowed)) {
    $statusEsc = mysqli_real_escape_string($conn, $status);
    mysqli_query($conn, "UPDATE orders SET status = '$statusEsc' WHERE id = $orderId");
}

header('Location: order_details.php?id=' . $orderId);
exit;
