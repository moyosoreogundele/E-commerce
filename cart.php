<?php
require_once __DIR__ . '/php/auth.php';
if (!is_logged_in()) {
    header('Location: login.php?redirect=cart.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Your Cart - ElectroStore</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'includes/header.php'; ?>

<main class="container cart-page">
    <h1>Your Cart</h1>
    <div id="cartContainer"><p style="padding:30px 0;color:#64748b">Loading your cart...</p></div>
</main>

<?php include 'includes/footer.php'; ?>
<script>
async function renderCart() {
    const container = document.getElementById('cartContainer');
    try {
        const items = await Store.api('api/cart.php');
        if (!items.length) {
            container.innerHTML = `<div class="empty-cart">
                <p>Your cart is empty.</p>
                <a href="index.php" class="btn btn-primary" style="margin-top:14px;display:inline-block">Start Shopping</a>
            </div>`;
            return;
        }

        let total = 0;
        const rows = items.map(item => {
            const subtotal = item.price * item.quantity;
            total += subtotal;
            return `
            <div class="cart-item" data-id="${item.id}">
                <img src="${item.image_url}" alt="${Store.escapeHTML(item.name)}">
                <div>
                    <div style="font-weight:600">${Store.escapeHTML(item.name)}</div>
                    <div style="color:#64748b;font-size:13px">$${Number(item.price).toFixed(2)} each</div>
                </div>
                <div class="qty-selector">
                    <button type="button" class="qty-dec">−</button>
                    <input type="number" class="qty-val" value="${item.quantity}" min="1">
                    <button type="button" class="qty-inc">+</button>
                </div>
                <div style="font-weight:700">$${subtotal.toFixed(2)}</div>
                <button class="btn btn-danger btn-small remove-btn">Remove</button>
            </div>`;
        }).join('');

        container.innerHTML = rows + `
            <div class="cart-summary">
                <div class="row"><span>Subtotal</span><span>$${total.toFixed(2)}</span></div>
                <div class="row"><span>Shipping</span><span>Free</span></div>
                <div class="row total-row"><span>Total</span><span>$${total.toFixed(2)}</span></div>
                <button class="btn btn-primary btn-full" id="checkoutBtn" style="margin-top:14px">Proceed to Checkout</button>
            </div>`;

        document.getElementById('checkoutBtn').addEventListener('click', doCheckout);
    } catch (e) {
        container.innerHTML = '<p style="color:#dc2626">Could not load cart.</p>';
    }
}

document.addEventListener('click', async (e) => {
    const item = e.target.closest('.cart-item');
    if (!item) return;
    const productId = Number(item.dataset.id);

    if (e.target.classList.contains('remove-btn')) {
        await Store.api('api/cart.php', { method: 'DELETE', body: JSON.stringify({ product_id: productId }) });
        Store.toast('Item removed');
        renderCart(); Store.refreshCartCount();
    }
    if (e.target.classList.contains('qty-inc') || e.target.classList.contains('qty-dec')) {
        const input = item.querySelector('.qty-val');
        let val = Number(input.value);
        val = e.target.classList.contains('qty-inc') ? val + 1 : Math.max(1, val - 1);
        input.value = val;
        await Store.api('api/cart.php', { method: 'PUT', body: JSON.stringify({ product_id: productId, quantity: val }) });
        renderCart(); Store.refreshCartCount();
    }
});

async function doCheckout() {
    const address = prompt('Enter your shipping address to complete checkout:');
    if (!address) return;
    try {
        const res = await Store.api('api/checkout.php', { method: 'POST', body: JSON.stringify({ address }) });
        Store.toast('Order placed! #' + res.order_id);
        Store.refreshCartCount();
        setTimeout(() => location.href = 'account.php#orders', 1200);
    } catch (e) {
        Store.toast(e.error || 'Checkout failed', 'error');
    }
}

renderCart();
</script>
</body>
</html>
