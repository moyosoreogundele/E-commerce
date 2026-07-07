# ElectroStore — PHP/MySQL/JS E-Commerce Demo

A full electronics store: vanilla HTML/CSS/JS frontend, PHP backend (PDO + sessions),
MySQL database, JSON APIs. Returning visitors are recognized automatically via a
secure "remember me" cookie checked server-side on every page load.

## 1. Upload to your host
Upload the entire folder to your web root (e.g. `public_html/`).

## 2. Create the database
In phpMyAdmin (or `mysql` CLI), import `database.sql`. It creates the `electrostore`
database, all tables, and seeds 10 demo products with real Unsplash photo URLs.

```bash
mysql -u yourUser -p < database.sql
```

## 3. Set your DB credentials
Edit `php/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'electrostore');
define('DB_USER', 'your_cpanel_db_user');
define('DB_PASS', 'your_cpanel_db_password');
```

## 4. Requirements
- PHP 7.4+ (PDO MySQL extension enabled — standard on shared hosting)
- MySQL 5.7+ / MariaDB
- HTTPS recommended (the remember-me cookie is set with the `secure` flag,
  so it will only work over HTTPS — if testing locally over plain HTTP,
  change `true` to `false` in the `setcookie(..., true, true)` calls in `php/auth.php`)

## How user recognition works
`php/auth.php` is included at the top of every page. It checks for a `remember_me`
cookie containing a selector/validator pair, looks the user up in `auth_tokens`,
and — if valid — logs them into `$_SESSION` **before the page renders**. The header
then prints `window.CURRENT_USER = {...}` directly into the HTML, so JavaScript
knows the user instantly with zero extra requests. This is what makes the user
"recognized immediately" rather than via a slow client-side check.

## File map
```
index.php          Home / product listing
product.php         Single product page
cart.php             Cart (loads via JSON from api/cart.php)
checkout via cart.php -> api/checkout.php
login.php / register.php / logout.php   Auth + remember-me
account.php          Profile + order history
php/config.php       DB credentials
php/auth.php         Session + remember-me logic
api/products.php     GET products (JSON, supports ?category= ?search= ?featured=)
api/cart.php         GET/POST/PUT/DELETE cart items (JSON)
api/checkout.php     POST -> creates order from cart
css/style.css        All styling
js/app.js            Cart UI, search, toasts, product rendering
database.sql         Full schema + seed data
```

## Swapping in your own product images
Edit `image_url` in the `products` table (or `database.sql` before import) to any
image URL, or point it to files you upload into the `images/` folder, e.g.
`images/my-product.jpg`.

## Security notes already built in
- Passwords hashed with `password_hash()` / verified with `password_verify()`
- Remember-me uses hashed validator + selector pattern (not a raw token in DB)
- All SQL via PDO prepared statements (no injection)
- Output escaped with `htmlspecialchars()`
- Cookies set `httponly` + `secure`
