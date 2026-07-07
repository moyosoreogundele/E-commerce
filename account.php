<?php
require_once __DIR__ . '/php/auth.php';
if (!is_logged_in()) {
    header('Location: login.php?redirect=account.php');
    exit;
}
$user = current_user();
$pdo = getDB();

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user['id']]);
$orders = $stmt->fetchAll();

$itemStmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Account - ElectroStore</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'includes/header.php'; ?>

<main class="container" style="padding:30px 0 60px">
    <h1>My Account</h1>
    <div style="background:#fff;padding:20px;border-radius:10px;box-shadow:var(--shadow);margin:20px 0;max-width:420px">
        <p><strong>Name:</strong> <?= htmlspecialchars($user['full_name']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
    </div>

    <h2 id="orders" class="section-title">My Orders</h2>
    <?php if (!$orders): ?>
        <p style="color:#64748b">You haven't placed any orders yet.</p>
    <?php else: ?>
        <?php foreach ($orders as $order): $itemStmt->execute([$order['id']]); $items = $itemStmt->fetchAll(); ?>
        <div style="background:#fff;padding:18px;border-radius:10px;box-shadow:var(--shadow);margin-bottom:14px">
            <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px">
                <strong>Order #<?= $order['id'] ?></strong>
                <span style="text-transform:capitalize;color:var(--success)"><?= htmlspecialchars($order['status']) ?></span>
                <span><?= date('M j, Y', strtotime($order['created_at'])) ?></span>
                <span style="font-weight:700">$<?= number_format($order['total'], 2) ?></span>
            </div>
            <ul style="margin-top:10px;font-size:14px;color:#64748b">
                <?php foreach ($items as $it): ?>
                    <li><?= $it['quantity'] ?>× <?= htmlspecialchars($it['product_name']) ?> — $<?= number_format($it['price'], 2) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>
</body>
</html>
