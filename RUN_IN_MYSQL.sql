-- Copy and paste this entire code into MySQL (phpMyAdmin, MySQL Workbench, or MySQL command line)

USE ECommerce;

-- Create Order_Items table
CREATE TABLE IF NOT EXISTS Order_Items (
    item_id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    unit_price DECIMAL(10,2) NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES Orders(order_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (product_id) REFERENCES Products(product_id)
        ON DELETE CASCADE ON UPDATE CASCADE
);

-- Add index for faster queries
CREATE INDEX idx_order_items_order_id ON Order_Items(order_id);
CREATE INDEX idx_order_items_product_id ON Order_Items(product_id);

-- Verify table was created
SHOW TABLES LIKE 'Order_Items';
DESCRIBE Order_Items;

