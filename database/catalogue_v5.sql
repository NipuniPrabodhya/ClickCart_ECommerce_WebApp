USE luxe_db;

-- Adds sample products without deleting or overwriting existing products.
START TRANSACTION;

INSERT INTO categories (name)
SELECT 'Electronics' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Electronics');

INSERT INTO products (name, description, price, stock, image, category_id)
SELECT 'Wireless Mouse', 'Compact wireless mouse for everyday computing.', 24.99, 20,
       'https://images.unsplash.com/photo-1527814050087-3793815479db?w=900&q=80&fit=crop', id
FROM categories
WHERE name = 'Electronics'
  AND NOT EXISTS (SELECT 1 FROM products WHERE name = 'Wireless Mouse')
ORDER BY id LIMIT 1;

INSERT INTO categories (name)
SELECT 'Electronics' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Electronics');

INSERT INTO products (name, description, price, stock, image, category_id)
SELECT 'Mechanical Keyboard', 'Comfortable keyboard for work and gaming.', 69.99, 20,
       'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=900&q=80&fit=crop', id
FROM categories
WHERE name = 'Electronics'
  AND NOT EXISTS (SELECT 1 FROM products WHERE name = 'Mechanical Keyboard')
ORDER BY id LIMIT 1;

INSERT INTO categories (name)
SELECT 'Electronics' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Electronics');

INSERT INTO products (name, description, price, stock, image, category_id)
SELECT 'Digital Camera', 'A compact camera for everyday photography.', 199.99, 20,
       'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=900&q=80&fit=crop', id
FROM categories
WHERE name = 'Electronics'
  AND NOT EXISTS (SELECT 1 FROM products WHERE name = 'Digital Camera')
ORDER BY id LIMIT 1;

INSERT INTO categories (name)
SELECT 'Electronics' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Electronics');

INSERT INTO products (name, description, price, stock, image, category_id)
SELECT 'Laptop', 'Portable computer for study and work.', 599.99, 20,
       'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=900&q=80&fit=crop', id
FROM categories
WHERE name = 'Electronics'
  AND NOT EXISTS (SELECT 1 FROM products WHERE name = 'Laptop')
ORDER BY id LIMIT 1;

INSERT INTO categories (name)
SELECT 'Fashion' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Fashion');

INSERT INTO products (name, description, price, stock, image, category_id)
SELECT 'Classic Denim Jacket', 'Casual denim outerwear.', 49.99, 20,
       'https://images.unsplash.com/photo-1543076447-215ad9ba6923?w=900&q=80&fit=crop', id
FROM categories
WHERE name = 'Fashion'
  AND NOT EXISTS (SELECT 1 FROM products WHERE name = 'Classic Denim Jacket')
ORDER BY id LIMIT 1;

INSERT INTO categories (name)
SELECT 'Accessories' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Accessories');

INSERT INTO products (name, description, price, stock, image, category_id)
SELECT 'Classic Sunglasses', 'Everyday sunglasses with a classic frame.', 19.99, 20,
       'https://images.unsplash.com/photo-1511499767150-a48a237f0083?w=900&q=80&fit=crop', id
FROM categories
WHERE name = 'Accessories'
  AND NOT EXISTS (SELECT 1 FROM products WHERE name = 'Classic Sunglasses')
ORDER BY id LIMIT 1;

INSERT INTO categories (name)
SELECT 'Accessories' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Accessories');

INSERT INTO products (name, description, price, stock, image, category_id)
SELECT 'Leather Handbag', 'A practical everyday handbag.', 54.99, 20,
       'https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=900&q=80&fit=crop', id
FROM categories
WHERE name = 'Accessories'
  AND NOT EXISTS (SELECT 1 FROM products WHERE name = 'Leather Handbag')
ORDER BY id LIMIT 1;

INSERT INTO categories (name)
SELECT 'Footwear' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Footwear');

INSERT INTO products (name, description, price, stock, image, category_id)
SELECT 'Running Shoes', 'Lightweight shoes for active days.', 59.99, 20,
       'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=900&q=80&fit=crop', id
FROM categories
WHERE name = 'Footwear'
  AND NOT EXISTS (SELECT 1 FROM products WHERE name = 'Running Shoes')
ORDER BY id LIMIT 1;

INSERT INTO categories (name)
SELECT 'Home & Living' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Home & Living');

INSERT INTO products (name, description, price, stock, image, category_id)
SELECT 'Indoor Plant', 'A decorative indoor plant for your space.', 18.99, 20,
       'https://images.unsplash.com/photo-1485955900006-10f4d324d411?w=900&q=80&fit=crop', id
FROM categories
WHERE name = 'Home & Living'
  AND NOT EXISTS (SELECT 1 FROM products WHERE name = 'Indoor Plant')
ORDER BY id LIMIT 1;

INSERT INTO categories (name)
SELECT 'Home & Living' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Home & Living');

INSERT INTO products (name, description, price, stock, image, category_id)
SELECT 'Coffee Mug', 'Ceramic mug for hot drinks.', 12.99, 20,
       'https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?w=900&q=80&fit=crop', id
FROM categories
WHERE name = 'Home & Living'
  AND NOT EXISTS (SELECT 1 FROM products WHERE name = 'Coffee Mug')
ORDER BY id LIMIT 1;

INSERT INTO categories (name)
SELECT 'Beauty' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Beauty');

INSERT INTO products (name, description, price, stock, image, category_id)
SELECT 'Everyday Perfume', 'A fragrance for everyday wear.', 39.99, 20,
       'https://images.unsplash.com/photo-1541643600914-78b084683601?w=900&q=80&fit=crop', id
FROM categories
WHERE name = 'Beauty'
  AND NOT EXISTS (SELECT 1 FROM products WHERE name = 'Everyday Perfume')
ORDER BY id LIMIT 1;

INSERT INTO categories (name)
SELECT 'Watches' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Watches');

INSERT INTO products (name, description, price, stock, image, category_id)
SELECT 'Classic Wristwatch', 'A classic watch with a simple dial.', 89.99, 20,
       'https://images.unsplash.com/photo-1524805444758-089113d48a6d?w=900&q=80&fit=crop', id
FROM categories
WHERE name = 'Watches'
  AND NOT EXISTS (SELECT 1 FROM products WHERE name = 'Classic Wristwatch')
ORDER BY id LIMIT 1;

INSERT INTO categories (name)
SELECT 'Watches' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Watches');

INSERT INTO products (name, description, price, stock, image, category_id)
SELECT 'Minimal Wristwatch', 'A minimalist timepiece for daily wear.', 79.99, 20,
       'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=900&q=80&fit=crop', id
FROM categories
WHERE name = 'Watches'
  AND NOT EXISTS (SELECT 1 FROM products WHERE name = 'Minimal Wristwatch')
ORDER BY id LIMIT 1;

INSERT INTO categories (name)
SELECT 'Jewelry' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Jewelry');

INSERT INTO products (name, description, price, stock, image, category_id)
SELECT 'Silver Necklace', 'A simple necklace for everyday styling.', 29.99, 20,
       'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=900&q=80&fit=crop', id
FROM categories
WHERE name = 'Jewelry'
  AND NOT EXISTS (SELECT 1 FROM products WHERE name = 'Silver Necklace')
ORDER BY id LIMIT 1;

INSERT INTO categories (name)
SELECT 'Sports' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Sports');

INSERT INTO products (name, description, price, stock, image, category_id)
SELECT 'Basketball', 'A ball for recreational basketball.', 25.99, 20,
       'https://images.unsplash.com/photo-1546519638-68e109498ffc?w=900&q=80&fit=crop', id
FROM categories
WHERE name = 'Sports'
  AND NOT EXISTS (SELECT 1 FROM products WHERE name = 'Basketball')
ORDER BY id LIMIT 1;

-- Replace demo watch sketches or missing original demo files with photo references.
UPDATE products
SET image = 'https://images.unsplash.com/photo-1524805444758-089113d48a6d?w=900&q=80&fit=crop'
WHERE name = 'Royal Oak Gold'
  AND (image IS NULL OR image = '' OR image IN ('assets/img/watch.svg', 'assets/img/product1.png', 'assets/img/product2.png', 'assets/img/product3.png', 'assets/img/product-placeholder.svg'));

UPDATE products
SET image = 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=900&q=80&fit=crop'
WHERE name = 'Midnight Series'
  AND (image IS NULL OR image = '' OR image IN ('assets/img/watch.svg', 'assets/img/product1.png', 'assets/img/product2.png', 'assets/img/product3.png', 'assets/img/product-placeholder.svg'));

UPDATE products
SET image = 'https://images.unsplash.com/photo-1533139502658-0198f920d8e8?w=900&q=80&fit=crop'
WHERE name = 'The Chrono Luxe'
  AND (image IS NULL OR image = '' OR image IN ('assets/img/watch.svg', 'assets/img/product1.png', 'assets/img/product2.png', 'assets/img/product3.png', 'assets/img/product-placeholder.svg'));

COMMIT;
