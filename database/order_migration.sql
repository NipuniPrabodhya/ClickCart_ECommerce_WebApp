USE luxe_db;
CREATE TABLE IF NOT EXISTS order_shipping (
    order_id INT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    address VARCHAR(255) NOT NULL,
    city VARCHAR(100) NOT NULL,
    payment_method VARCHAR(30) NOT NULL DEFAULT 'Cash on delivery',
    FOREIGN KEY (order_id) REFERENCES orders(id)
) ENGINE=InnoDB;
