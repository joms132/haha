-- BBQ Heaven Complete Database (Updated for Product Images)
USE bbq_heaven_enterprise;

ALTER TABLE `product` ADD COLUMN `image` VARCHAR(255) DEFAULT NULL AFTER `price`;

-- INSERT sample products (run this to create products with images)
INSERT IGNORE INTO `product` (name, price, isActive, image) VALUES 
('Smoky Ribs', 299.00, 1, 'images/653689833_1593784955182881_5736693308322015095_n.jpg'),
('BBQ Chicken', 199.00, 1, 'images/650261218_1467059068351573_1737070171232878270_n.jpg'),
('Beef Brisket', 399.00, 1, 'images/648247440_2523797214683532_8774552676398942399_n.jpg');

ALTER TABLE payments ADD COLUMN card_type VARCHAR(20) AFTER provider;

ALTER TABLE payments ADD COLUMN card_last4 VARCHAR(4) AFTER card_type;
ALTER TABLE orders ADD COLUMN customer_name VARCHAR(100) AFTER customer_id;
ALTER TABLE orders ADD COLUMN customer_phone VARCHAR(20) AFTER customer_name;

SELECT "✅ DB updated for Product Images + Cards!";
