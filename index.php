<?php
require_once __DIR__ . '/php/auth.php';
$user = current_user();
$category = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ElectroStore - Latest Electronics & Gadgets</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'includes/header.php'; ?>

<?php if ($user): ?>
<div class="welcome-banner show">
    <div class="container">
        Welcome back, <?= htmlspecialchars($user['full_name']) ?> — your saved cart and orders are right where you left them.
    </div>
</div>
<?php endif; ?>

<?php if (!$category && !$search): ?>
<section class="hero">
    <div class="container">
        <h1>Power Up Your World</h1>
        <p>Smartphones, laptops, audio & more — at prices that make sense.</p>
    </div>
</section>
<?php endif; ?>

<main class="container">
    <?php if (!$category && !$search): ?>
        <h2 class="section-title">Featured Deals</h2>
        <div class="product-grid" id="featuredGrid"></div>
    <?php endif; ?>

    <h2 class="section-title">
        <?php if ($search): ?>
            Search results for "<?= htmlspecialchars($search) ?>"
        <?php elseif ($category): ?>
            <?= htmlspecialchars(ucfirst($category)) ?>
        <?php else: ?>
            All Products
        <?php endif; ?>
    </h2>
    <div class="product-grid" id="productGrid"></div>
</main>

<?php include 'includes/footer.php'; ?>
</body>
</html>
