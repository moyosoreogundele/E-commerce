<?php
require_once __DIR__ . '/php/auth.php';

$slug = $_GET['slug'] ?? '';
$pdo = getDB();
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p
                        LEFT JOIN categories c ON c.id = p.category_id WHERE p.slug = ?");
$stmt->execute([$slug]);
$product = $stmt->fetch();

if (!$product) {
    http_response_code(404);
    echo "Product not found.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($product['name']) ?> - ElectroStore</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'includes/header.php'; ?>

<main class="container">
    <div class="product-detail">
        <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
        <div>
            <span class="product-cat"><?= htmlspecialchars($product['category_name']) ?></span>
            <h1><?= htmlspecialchars($product['name']) ?></h1>
            <span class="product-rating">★ <?= number_format($product['rating'], 1) ?> rating</span>
            <div class="product-price-row">
                <span class="price">$<?= number_format($product['price'], 2) ?></span>
                <?php if ($product['old_price']): ?>
                    <span class="old-price">$<?= number_format($product['old_price'], 2) ?></span>
                <?php endif; ?>
            </div>
            <p class="description"><?= nl2br(htmlspecialchars($product['description'])) ?></p>
            <p style="font-size:13px;color:#64748b">
                <?= $product['stock'] > 0 ? '✅ In stock (' . $product['stock'] . ' available)' : '❌ Out of stock' ?>
            </p>

            <div class="qty-selector">
                <button type="button" id="qtyMinus">−</button>
                <input type="number" id="qtyInput" value="1" min="1" max="<?= (int)$product['stock'] ?>">
                <button type="button" id="qtyPlus">+</button>
            </div>

            <button class="btn btn-primary" id="addBtn" style="padding:14px 28px;font-size:15px">
                Add to Cart
            </button>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
<script>
document.getElementById('qtyMinus').addEventListener('click', () => {
    const i = document.getElementById('qtyInput');
    i.value = Math.max(1, Number(i.value) - 1);
});
document.getElementById('qtyPlus').addEventListener('click', () => {
    const i = document.getElementById('qtyInput');
    i.value = Number(i.value) + 1;
});
document.getElementById('addBtn').addEventListener('click', () => {
    const qty = Number(document.getElementById('qtyInput').value) || 1;
    Store.addToCart(<?= (int)$product['id'] ?>, qty);
});
</script>
</body>
</html>
