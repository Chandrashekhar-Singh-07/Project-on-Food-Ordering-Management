<?php
require '../config.php';
require '../includes/helpers.php';
require '../includes/admin_auth.php';

$activePage = 'dashboard';
$orderId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$order = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM orders WHERE id = $orderId"));
if (!$order) {
    header('Location: dashboard.php');
    exit;
}

$lineItems = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id = $orderId");

$statuses = ['Pending','Confirmed','Preparing','Out for Delivery','Delivered','Cancelled'];
?>
<!DOCTYPE html>
<html lang="hi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order #<?php echo $order['id']; ?> — Tadka Express Admin</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="admin-shell">
    <?php include '_sidebar.php'; ?>
    <main class="admin-main">
        <div class="admin-topbar">
            <h1>Order #<?php echo str_pad($order['id'], 5, '0', STR_PAD_LEFT); ?></h1>
            <a href="dashboard.php" style="font-weight:600;">&larr; Back to Orders</a>
        </div>

        <div class="cart-layout">
            <div>
                <div class="form-card" style="margin-bottom:20px;">
                    <h3 style="margin-bottom:12px;">Customer Details</h3>
                    <p><strong>Name:</strong> <?php echo h($order['customer_name']); ?></p>
                    <p><strong>Phone:</strong> <?php echo h($order['phone']); ?></p>
                    <p><strong>Address:</strong> <?php echo h($order['address']); ?></p>
                    <p><strong>Payment:</strong> <?php echo h($order['payment_method']); ?></p>
                    <p><strong>Placed On:</strong> <?php echo date('d M Y, h:i A', strtotime($order['created_at'])); ?></p>
                </div>

                <table class="admin-table">
                    <thead>
                        <tr><th>Item</th><th>Price</th><th>Qty</th><th>Line Total</th></tr>
                    </thead>
                    <tbody>
                        <?php while ($li = mysqli_fetch_assoc($lineItems)): ?>
                        <tr>
                            <td><?php echo h($li['item_name']); ?></td>
                            <td>₹<?php echo number_format($li['price'], 0); ?></td>
                            <td><?php echo $li['quantity']; ?></td>
                            <td>₹<?php echo number_format($li['price'] * $li['quantity'], 0); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <div class="summary-card">
                <h3>Update Status</h3>
                <p style="margin-bottom:14px; color:#D9D2C6;">Current: <span class="status-pill status-<?php echo status_class($order['status']); ?>"><?php echo h($order['status']); ?></span></p>
                <form action="update_status.php" method="POST">
                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                    <div class="form-group">
                        <select name="status" style="background:#fff; color:#2B2420;">
                            <?php foreach ($statuses as $s): ?>
                                <option value="<?php echo $s; ?>" <?php echo $order['status'] === $s ? 'selected' : ''; ?>><?php echo $s; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="checkout-btn" style="border:none;">Update Status</button>
                </form>
                <div class="summary-total" style="margin-top:20px;"><span>Total</span><span>₹<?php echo number_format($order['total_amount'], 0); ?></span></div>
            </div>
        </div>
    </main>
</div>
</body>
</html>
