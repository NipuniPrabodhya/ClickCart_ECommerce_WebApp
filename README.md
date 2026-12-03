# ClickCart – E-Commerce Web Application

A PHP and MySQL multi-category sample marketplace, with a focus on shopping cart management and customer inquiries.

## Setup with XAMPP

1. Extract the project into `C:\xampp\htdocs\ClickCart`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/phpmyadmin/`.
4. For an existing `luxe_db` database, back it up and import **only** `database/contact_migration.sql`. Do not reimport the original sample tables.
5. For a fresh installation, import `database.sql` instead.
6. Confirm local credentials in `config/db.php` (default XAMPP root with blank password; not for production).
7. Visit `http://localhost/ClickCart/`.

For optional multi-category sample products, import `database/marketplace_demo.sql` after backing up your database. It does not delete existing products. Sample product images are placeholders; replace them with your own photos.

## Features

- Database-driven catalogue and featured products
- Session-based cart with stock-limited quantity updates, removal and totals
- Contact form with server-side validation, CSRF token and prepared INSERT
- Existing account registration and login
- Responsive navy and orange marketplace storefront

Contact messages are visible in phpMyAdmin under `luxe_db > contact_messages > Browse`. No emails are sent. Checkout is a simulation; it does not save orders, collect payments or reserve stock. Cart contents are stored in PHP sessions, not in SQL tables.

The original archive did not contain product images. A neutral product placeholder is included as a fallback. Add actual product images to `assets/img/` using the filenames in the database.

## Manual test checklist

- Open the home page and shop; verify the three original products.
- Add an item twice; verify the cart count and subtotal.
- Update quantity; verify the total. Try exceeding available stock.
- Remove all items; verify the empty-cart state.
- Submit an invalid email and then a valid contact inquiry; verify one saved row in phpMyAdmin.
- Refresh after submitting; verify the message is not inserted again.
- Test login, registration and demo checkout.
- Check pages on a narrow browser window.

PHP syntax was checked. Live database and browser integration tests must be performed locally.

## V3 update
For an existing database, import `database/order_migration.sql` in phpMyAdmin before placing orders. Back up your database first. Existing `orders`, `order_items`, `products` and `users` tables must use InnoDB for transactional checkout. Checkout stores delivery information, order lines and totals, reduces stock and redirects to My orders. Payment is cash on delivery only; no payment gateway or actual delivery service is connected. Product illustrations are local demo assets, not photographs. Test order placement, insufficient stock, login redirect, and account-specific order history on XAMPP.

## V4 marketplace design

The shared header and footer have been redesigned. The demo catalogue uses remote Unsplash photo URLs, with bundled placeholders if a photo fails to load. Internet access is required for these photos; their availability and exact product match have not been verified. Replace them with your own licensed product photography before production. Existing valid local image paths take priority. No database migration is needed when upgrading from V3. Checkout, order history, and contact handlers are unchanged.

## V5 upgrade

Back up the existing project and database. Replace the project files with V5. In phpMyAdmin select `luxe_db` and import `database/catalogue_v5.sql` once (safe to rerun for the demo names). For a fresh install follow the original setup first, including the marketplace demo SQL. The new script adds 15 sample products and updates original demo watch image references; no orders or accounts are deleted. The home page displays up to 10 latest products. Sample Unsplash photos are illustrative and require internet; they are not verified exact product photos. Local raster images in assets/img take priority.
