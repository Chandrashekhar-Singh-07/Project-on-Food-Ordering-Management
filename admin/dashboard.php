<?php
require '../config.php';
require '../includes/helpers.php';
require '../includes/admin_auth.php';

$activePage = 'dashboard';

// ---- Stats ----
$totalOrders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM orders"))['c'];
$pendingOrders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM orders WHERE status = 'Pending'"))['c'];
$deliveredOrders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM orders WHERE status = 'Delivered'"))['c'];
$todayRevenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(total_amount),0) s FROM orders WHERE DATE(created_at) = CURDATE() AND status != 'Cancelled'"))['s'];

// ---- Optional status filter ----
$filter = $_GET['status'] ?? '';
$where = '';
if ($filter !== '' && in_array($filter, ['Pending','Confirmed','Preparing','Out for Delivery','Delivered','Cancelled'])) {
    $filterEsc = mysqli_real_escape_string($conn, $filter);
    $where = "WHERE status = '$filterEsc'";
}

$orders = mysqli_query($conn, "SELECT * FROM orders $where ORDER BY created_at DESC LIMIT 100");
?>
<!DOCTYPE html>
<html lang="hi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard — Tadka Express</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="admin-shell">
    <?php include '_sidebar.php'; ?>
    <main class="admin-main">
        <div class="admin-topbar">
            <h1>Orders</h1>
            <span>Welcome, <?php echo h($_SESSION['admin_username']); ?></span>
        </div>

        <div class="stat-cards">
            <div class="stat-card"><div class="num"><?php echo $totalOrders; ?></div><div class="lbl">Total Orders</div></div>
            <div class="stat-card"><div class="num"><?php echo $pendingOrders; ?></div><div class="lbl">Pending</div></div>
            <div class="stat-card"><div class="num"><?php echo $deliveredOrders; ?></div><div class="lbl">Delivered</div></div>
            <div class="stat-card"><div class="num">₹<?php echo number_format($todayRevenue, 0); ?></div><div class="lbl">Today's Revenue</div></div>
        </div>

        <div style="margin-bottom:16px;">
            <a href="dashboard.php" style="margin-right:12px; font-size:0.85rem; font-weight:600; <?php echo $filter==='' ? 'color:#C0392B;' : ''; ?>">All</a>
            <?php foreach (['Pending','Confirmed','Preparing','Out for Delivery','Delivered','Cancelled'] as $s): ?>
                <a href="dashboard.php?status=<?php echo urlencode($s); ?>" style="margin-right:12px; font-size:0.85rem; font-weight:600; <?php echo $filter===$s ? 'color:#C0392B;' : ''; ?>"><?php echo $s; ?></a>
            <?php endforeach; ?>
        </div>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Placed On</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($orders) === 0): ?>
                    <tr><td colspan="7" style="text-align:center; color:#6B5D4F; padding:26px;">Koi order nahi mila.</td></tr>
                <?php else: while ($o = mysqli_fetch_assoc($orders)): ?>
                    <tr>
                        <td>#<?php echo str_pad($o['id'], 5, '0', STR_PAD_LEFT); ?></td>
                        <td><?php echo h($o['customer_name']); ?></td>
                        <td><?php echo h($o['phone']); ?></td>
                        <td>₹<?php echo number_format($o['total_amount'], 0); ?></td>
                        <td><span class="status-pill status-<?php echo status_class($o['status']); ?>"><?php echo h($o['status']); ?></span></td>
                        <td><?php echo date('d M, h:i A', strtotime($o['created_at'])); ?></td>
                        <td><a href="order_details.php?id=<?php echo (int)$o['id']; ?>" style="font-weight:600; color:#C0392B;">View →</a></td>
                    </tr>
                <?php endwhile; endif; ?>
            </tbody>
        </table>
    </main>
</div>
</body>
</html>
