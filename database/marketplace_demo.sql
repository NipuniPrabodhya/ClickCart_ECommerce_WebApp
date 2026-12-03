USE luxe_db;

-- Optional demo catalogue. Existing rows are not deleted.

START TRANSACTION;

INSERT INTO categories (name)
SELECT 'Electronics' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Electronics');

INSERT INTO products (name, description, price, stock, image, category_id)
SELECT 'Wireless Headphones', 'Sample marketplace product.', 49.99, 20, 'assets/img/product-placeholder.svg', id
FROM categories WHERE name = 'Electronics'
AND NOT EXISTS (SELECT 1 FROM products WHERE name = 'Wireless Headphones')
ORDER BY id LIMIT 1;

INSERT INTO products (name, description, price, stock, image, category_id)
SELECT 'Portable Speaker', 'Sample marketplace product.', 34.99, 20, 'assets/img/product-placeholder.svg', id
FROM categories WHERE name = 'Electronics'
AND NOT EXISTS (SELECT 1 FROM products WHERE name = 'Portable Speaker')
ORDER BY id LIMIT 1;

INSERT INTO categories (name)
SELECT 'Fashion' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Fashion');

INSERT INTO products (name, description, price, stock, image, category_id)
SELECT 'Everyday Cotton T-Shirt', 'Sample marketplace product.', 19.99, 20, 'assets/img/product-placeholder.svg', id
FROM categories WHERE name = 'Fashion'
AND NOT EXISTS (SELECT 1 FROM products WHERE name = 'Everyday Cotton T-Shirt')
ORDER BY id LIMIT 1;

INSERT INTO products (name, description, price, stock, image, category_id)
SELECT 'Casual Backpack', 'Sample marketplace product.', 29.99, 20, 'assets/img/product-placeholder.svg', id
FROM categories WHERE name = 'Fashion'
AND NOT EXISTS (SELECT 1 FROM products WHERE name = 'Casual Backpack')
ORDER BY id LIMIT 1;

INSERT INTO categories (name)
SELECT 'Footwear' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Footwear');

INSERT INTO products (name, description, price, stock, image, category_id)
SELECT 'Everyday Sneakers', 'Sample marketplace product.', 44.99, 20, 'assets/img/product-placeholder.svg', id
FROM categories WHERE name = 'Footwear'
AND NOT EXISTS (SELECT 1 FROM products WHERE name = 'Everyday Sneakers')
ORDER BY id LIMIT 1;

INSERT INTO categories (name)
SELECT 'Home & Living' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Home & Living');

INSERT INTO products (name, description, price, stock, image, category_id)
SELECT 'Ceramic Table Lamp', 'Sample marketplace product.', 39.99, 20, 'assets/img/product-placeholder.svg', id
FROM categories WHERE name = 'Home & Living'
AND NOT EXISTS (SELECT 1 FROM products WHERE name = 'Ceramic Table Lamp')
ORDER BY id LIMIT 1;

INSERT INTO products (name, description, price, stock, image, category_id)
SELECT 'Insulated Water Bottle', 'Sample marketplace product.', 15.99, 20, 'assets/img/product-placeholder.svg', id
FROM categories WHERE name = 'Home & Living'
AND NOT EXISTS (SELECT 1 FROM products WHERE name = 'Insulated Water Bottle')
ORDER BY id LIMIT 1;

INSERT INTO categories (name)
SELECT 'Beauty' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Beauty');

INSERT INTO products (name, description, price, stock, image, category_id)
SELECT 'Daily Skincare Set', 'Sample marketplace product.', 24.99, 20, 'assets/img/product-placeholder.svg', id
FROM categories WHERE name = 'Beauty'
AND NOT EXISTS (SELECT 1 FROM products WHERE name = 'Daily Skincare Set')
ORDER BY id LIMIT 1;

INSERT INTO categories (name)
SELECT 'Sports' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Sports');

INSERT INTO products (name, description, price, stock, image, category_id)
SELECT 'Exercise Mat', 'Sample marketplace product.', 22.99, 20, 'assets/img/product-placeholder.svg', id
FROM categories WHERE name = 'Sports'
AND NOT EXISTS (SELECT 1 FROM products WHERE name = 'Exercise Mat')
ORDER BY id LIMIT 1;

COMMIT;
